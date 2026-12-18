<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;

class DashboardController extends Controller
{
    public function index()
    {
        // Total appointments in the database.
        $totalAppointments = Booking::count();

        // Total registered customers.
        $totalCustomers = Customer::count();

        // Total active services.
        $totalServices = Service::active()->count();

        // Today's completed appointments.
        $today = now('Pacific/Auckland')->toDateString();

        $todayAppointments = Booking::whereDate(
            'booking_date',
            $today
        )->count();

        // Revenue estimate from completed appointments today.
        $todayRevenue = Booking::whereDate(
            'booking_date',
            $today
        )
            ->where('status', 'completed')
            ->sum('final_price');

        $upcoming = Booking::whereDate('booking_date', '>=', $today)->whereIn('status', ['pending', 'confirmed'])->count();
        $completed = Booking::where('status', 'completed')->count();
        $cancelled = Booking::where('status', 'cancelled')->count();
        $activeStaff = Staff::active()->count();
        $estimatedRevenue = Booking::where('status', 'completed')->sum('final_price');

        // Contact form messages: unread and total.
        $unreadMessages = ContactMessage::where('is_read', false)->count();
        $totalMessages = ContactMessage::count();

        return view('admin.dashboard', compact(
            'totalAppointments',
            'totalCustomers',
            'totalServices',
            'todayAppointments',
            'todayRevenue', 'upcoming', 'completed', 'cancelled', 'activeStaff', 'estimatedRevenue',
            'unreadMessages', 'totalMessages', 'today'
        ));
    }
}
