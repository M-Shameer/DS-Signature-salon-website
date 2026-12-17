<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
class ActivityLogController extends Controller
{
    // Logs are read-only, preserving the audit trail.
    public function index() { $logs=ActivityLog::with('user')->latest('created_at')->paginate(25); return view('admin.activity-logs.index',compact('logs')); }
}
