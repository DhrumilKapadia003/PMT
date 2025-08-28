<?php

namespace App\Http\Controllers;

use App\Models\NewNotificationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminNotification;
use Brackets\AdminAuth\Models\AdminUser;
use DB;

class NewNotificationSettingController extends Controller
{

    public function index()
    {
        $notifications = NewNotificationSetting::all();
        return view('notifications.index', compact('notifications'));
    }
    public function create()
    {
        // Fetch roles and existing notifications
        $roles = DB::table('roles')->select('id', 'name')->get();
        $notifications = NewNotificationSetting::all();

        return view('notifications.create', compact('roles', 'notifications'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'recipients' => 'required|array',   // Role IDs array
            'send_time' => 'required|string',
            'is_active' => 'required|boolean'
        ]);

        // ✅ Convert role IDs to raw string (no quotes)
        $recipientIds = implode(',', array_map('intval', $request->recipients));

        // ✅ Save the notification
        $notification = NewNotificationSetting::create([
            'title' => $request->title,
            'message' => $request->message,
            'recipients' => $recipientIds,     // Save as raw string (1,4)
            'send_time' => $request->send_time,
            'is_active' => $request->is_active,
        ]);

        // ✅ Fetch recipients by role ID
        $recipients = DB::table('admin_users')
            ->whereIn('type', $request->recipients)  // Filter by role IDs
            ->get();

        if ($recipients->count() > 0) {
            Notification::send($recipients, new AdminNotification(
                $notification->title,
                $notification->message
            ));
        }

        return redirect()->route('notifications.create')
            ->with('success', 'Notification saved successfully.');
    }

}
