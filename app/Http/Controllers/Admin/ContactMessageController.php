<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
class ContactMessageController extends Controller
{
    // List messages and optionally filter unread ones.
    public function index(Request $request)
    {
        $search = $request->validate(['search'=>'nullable|string|max:100'])['search'] ?? '';
        $messages = ContactMessage::when($search,fn($q)=>$q->where(fn($q)=>$q->where('name','like',"%$search%")->orWhere('subject','like',"%$search%")))->when($request->boolean('unread'),fn($q)=>$q->where('is_read',false))->latest()->paginate(15)->withQueryString();
        return view('admin.contact-messages.index',compact('messages'));
    }
    // Reading a page does not change data.
    public function show(ContactMessage $message) { return view('admin.contact-messages.show',compact('message')); }
    // Explicit POST/PATCH action to mark a message read.
    public function update(ContactMessage $message) { $message->update(['is_read'=>true]); return back()->with('success','Marked as read.'); }
    // Delete a message only after an explicit admin request.
    public function destroy(ContactMessage $message) { app(ActivityLogger::class)->log('message_deleted',$message); $message->delete(); return redirect()->route('admin.contact-messages.index')->with('success','Message deleted.'); }
}
