<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Package;
use App\Models\Staff;
use App\Services\BookingMailer;
use App\Services\BookingService;
use App\Services\SlotService;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // List and filter appointments.
    public function index(Request $request)
    {
        $filters = $request->validate(['search'=>'nullable|string|max:100','status'=>'nullable|in:pending,confirmed,completed,cancelled,no_show','date'=>'nullable|date_format:Y-m-d']);
        $bookings = Booking::with(['customer','service','package','staff'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('reference','like',"%$search%")->orWhereHas('customer', fn ($q) => $q->where('name','like',"%$search%"));
                });
            })->when($filters['status'] ?? null, fn ($q,$status) => $q->where('status',$status))
            ->when($filters['date'] ?? null, fn ($q,$date) => $q->whereDate('booking_date',$date))
            ->orderByDesc('booking_date')->orderByDesc('start_time')->paginate(15)->withQueryString();
        return view('admin.appointments.index', compact('bookings'));
    }

    // Prepare a phone or walk-in booking form.
    public function create()
    {
        return view('admin.appointments.create', ['services'=>Service::active()->orderBy('name')->get(),'packages'=>Package::active()->orderBy('name')->get(),'staff'=>Staff::active()->orderBy('name')->get()]);
    }

    // Save an admin booking through the shared service.
    public function store(Request $request, BookingService $service, BookingMailer $mailer)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255','phone'=>'required|string|max:32','email'=>'nullable|email|max:255',
            'service_id'=>'nullable|required_without:package_id|prohibits:package_id|integer|exists:services,id',
            'package_id'=>'nullable|required_without:service_id|integer|exists:packages,id',
            'staff_id'=>'nullable|integer|exists:staff,id','booking_date'=>'required|date_format:Y-m-d','start_time'=>'required|date_format:H:i',
            'offer_code'=>'nullable|string|max:255','customer_notes'=>'nullable|string|max:2000','source'=>'required|in:phone,walk_in',
        ]);
        $booking = $service->create($data, $data['source']);
        app(ActivityLogger::class)->log('booking_created',$booking);
        $mailer->newBooking($booking); // after the transaction, so a mail error can't undo the booking
        return redirect()->route('admin.appointments.show',$booking)->with('success','Appointment created.');
    }

    // Display booking details and management forms.
    public function show(Booking $booking)
    {
        $booking->load(['customer','service','package','staff','offer']);
        $staff = Staff::active()->orderBy('name')->get();
        return view('admin.appointments.show',compact('booking','staff'));
    }

    // Update status without deleting historical bookings.
    public function status(Request $request, Booking $booking, BookingService $service, BookingMailer $mailer)
    {
        $data = $request->validate(['status'=>'required|in:pending,confirmed,completed,cancelled,no_show','cancel_reason'=>'nullable|required_if:status,cancelled|string|max:500','admin_notes'=>'nullable|string|max:2000']);
        $wasCancelled = $booking->status->value === 'cancelled';
        $service->changeStatus($booking,$data['status'],$data['cancel_reason'] ?? null);
        $booking->update(['admin_notes'=>$data['admin_notes'] ?? null]);
        app(ActivityLogger::class)->log('booking_updated',$booking);
        // Email the customer only when the booking has just become cancelled (transaction already finished).
        if (! $wasCancelled && $data['status'] === 'cancelled') {
            $mailer->cancelled($booking->refresh());
        }
        return back()->with('success','Appointment updated.');
    }

    // Recheck availability before changing appointment time or staff.
    public function reschedule(Request $request, Booking $booking, BookingService $service)
    {
        $data = $request->validate(['booking_date'=>'required|date_format:Y-m-d','start_time'=>'required|date_format:H:i','staff_id'=>'nullable|integer|exists:staff,id']);
        $service->reschedule($booking,$data);
        app(ActivityLogger::class)->log('booking_rescheduled',$booking);
        return back()->with('success','Appointment rescheduled.');
    }

    // Return only available slot data for the admin form.
    public function slots(Request $request, SlotService $service)
    {
        $data = $request->validate(['booking_date'=>'required|date_format:Y-m-d','service_id'=>'nullable|integer','package_id'=>'nullable|integer','staff_id'=>'nullable|integer','booking_id'=>'nullable|integer|exists:bookings,id']);
        return response()->json($service->getAvailableSlots(Carbon::parse($data['booking_date'],'Pacific/Auckland'),$data['service_id'] ?? null,$data['package_id'] ?? null,$data['staff_id'] ?? null,$data['booking_id'] ?? null));
    }
}
