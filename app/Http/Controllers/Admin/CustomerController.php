<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\BookingService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CustomerController extends Controller
{
    // Search customers without exposing records publicly.
    public function index(Request $request)
    {
        $search = $request->validate(['search'=>'nullable|string|max:100'])['search'] ?? '';
        $customers = Customer::when($search, fn ($q) => $q->where('name','like',"%$search%")->orWhere('phone','like',"%$search%"))->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.customers.index',compact('customers'));
    }
    // Display customer details and booking history.
    public function show(Customer $customer)
    {
        $bookings = $customer->bookings()->with(['service','package'])->latest('booking_date')->paginate(15);
        return view('admin.customers.show',compact('customer','bookings'));
    }
    // Update customer details and blocked status.
    public function update(Request $request, Customer $customer)
    {
        $request->merge(['phone'=>BookingService::normalizePhone((string) $request->input('phone'))]);
        $data=$request->validate(['name'=>'required|string|max:255','phone'=>['required','string',Rule::unique('customers','phone')->ignore($customer->id)],'email'=>'nullable|email|max:255','notes'=>'nullable|string|max:2000','is_blocked'=>'required|boolean']);
        $customer->update($data);
        app(ActivityLogger::class)->log('customer_updated',$customer);
        return back()->with('success','Customer updated.');
    }
}
