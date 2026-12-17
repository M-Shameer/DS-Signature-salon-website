<?php
namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Staff;
use App\Models\Category;
use App\Models\Service;
use App\Models\BusinessHour;
use App\Models\StaffSchedule;
use App\Models\StaffLeave;
use App\Models\Booking;
use App\Models\Customer;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name'=>'Test Admin','email'=>'test-admin@example.test','password'=>'local-test-only-password','role'=>'admin','is_active'=>true]);
    }

    public function test_guests_and_staff_cannot_access_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $user=$this->admin();
        $user->update(['role'=>'staff']);
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_all_module_lists(): void
    {
        $this->actingAs($this->admin());
        foreach (['','/categories','/services','/packages','/offers','/staff','/staff-schedules','/staff-leaves','/business-hours','/closed-dates','/appointments','/customers','/gallery','/testimonials','/faqs','/contact-messages','/settings','/activity-logs'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
        $this->get('/admin/services/create')->assertOk();
    }

    public function test_login_and_logout(): void
    {
        $this->admin();
        $this->post('/admin/login',['email'=>'test-admin@example.test','password'=>'wrong'])->assertSessionHasErrors('email');
        $this->post('/admin/login',['email'=>'test-admin@example.test','password'=>'local-test-only-password'])->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_faq_create_edit_and_delete(): void
    {
        $this->actingAs($this->admin());
        $data=['question'=>'When do you open?','answer'=>'At nine.','sort_order'=>1,'is_active'=>1];
        $this->post('/admin/faqs',$data)->assertRedirect('/admin/faqs');
        $id=\App\Models\Faq::firstOrFail()->id;
        $this->put('/admin/faqs/'.$id,array_replace($data,['answer'=>'At ten.']))->assertRedirect('/admin/faqs');
        $this->assertDatabaseHas('faqs',['id'=>$id,'answer'=>'At ten.']);
        $this->delete('/admin/faqs/'.$id)->assertRedirect('/admin/faqs');
        $this->assertDatabaseMissing('faqs',['id'=>$id]);
    }

    public function test_duplicate_and_invalid_schedules_are_rejected(): void
    {
        $this->actingAs($this->admin());
        $staff=Staff::create(['name'=>'Test staff','slug'=>'test-staff','is_active'=>true]);
        $data=['staff_id'=>$staff->id,'day_of_week'=>1,'is_working'=>1,'start_time'=>'09:00','end_time'=>'17:00'];
        $this->post('/admin/staff-schedules',array_replace($data,['end_time'=>'08:00']))->assertSessionHasErrors('end_time');
        $this->post('/admin/staff-schedules',$data)->assertRedirect('/admin/staff-schedules');
        $this->post('/admin/staff-schedules',$data)->assertSessionHasErrors('day_of_week');
    }

    private function bookingData(): array
    {
        $category=Category::create(['name'=>'Hair','slug'=>'hair','is_active'=>true]);
        $service=Service::create(['category_id'=>$category->id,'name'=>'Haircut','slug'=>'haircut','price'=>50,'duration_minutes'=>30,'is_active'=>true]);
        $staff=Staff::create(['name'=>'Stylist','slug'=>'stylist','is_active'=>true]);
        $staff->services()->attach($service);
        $date=now('Pacific/Auckland')->addDays(3);
        BusinessHour::create(['day_of_week'=>$date->dayOfWeek,'is_open'=>true,'open_time'=>'09:00','close_time'=>'17:00']);
        StaffSchedule::create(['staff_id'=>$staff->id,'day_of_week'=>$date->dayOfWeek,'is_working'=>true,'start_time'=>'09:00','end_time'=>'17:00']);
        return ['name'=>'Test customer','phone'=>'0211234567','email'=>'customer@example.test','service_id'=>$service->id,'staff_id'=>$staff->id,'booking_date'=>$date->toDateString(),'start_time'=>'10:00','final_price'=>1];
    }

    public function test_booking_uses_server_price_and_refuses_duplicate_slot(): void
    {
        $data=$this->bookingData();
        $service=app(BookingService::class);
        $booking=$service->create($data);
        $this->assertEquals('50.00',$booking->final_price);
        $this->assertEquals('+64211234567',$booking->customer->phone);
        try { $service->create($data); $this->fail('Duplicate slot accepted'); }
        catch (ValidationException $e) { $this->assertArrayHasKey('start_time',$e->errors()); }
        $this->assertEquals(1,Booking::count());
    }

    public function test_staff_leave_and_blocked_customer_prevent_booking(): void
    {
        $data=$this->bookingData();
        $service=app(BookingService::class);
        $leave=StaffLeave::create(['staff_id'=>$data['staff_id'],'date'=>$data['booking_date']]);
        try { $service->create($data); $this->fail('Leave ignored'); }
        catch (ValidationException $e) { $this->assertArrayHasKey('start_time',$e->errors()); }
        $leave->delete();
        Customer::create(['name'=>'Blocked customer','phone'=>'+64211234567','is_blocked'=>true]);
        try { $service->create($data); $this->fail('Blocked customer accepted'); }
        catch (ValidationException $e) { $this->assertArrayHasKey('phone',$e->errors()); }
        $this->assertEquals(0,Booking::count());
    }
}
