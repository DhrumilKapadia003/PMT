<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\AdminUser;
use App\Notifications\AdminNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Brackets\AdminAuth\Models\AdminUser;

class NotificationController extends Controller
{

    public function notificationForm()
    {
        return view('notifications.form');
    }
    public function sendNotification(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'recipient' => 'required',
            'selected_users' => 'nullable|array',
        ]);

        $title = $request->title;
        $description = $request->description;

        if ($request->recipient === 'all') {
            $users = AdminUser::all();
        } else {
            $users = AdminUser::whereIn('id', $request->selected_users)->get();
        }

        foreach ($users as $user) {
            $user->notify(new AdminNotification($title, $description));
        }

        return back()->with('success', 'Notification sent successfully!');
    }

    public function getUnreadNotifications()
    {
        // dd("sadfg");
        $user = auth()->guard('admin')->user();
        $notifications = $user->unreadNotifications->map(function ($notification) {
            // dd($notification);
            $data = $notification->data ?? [];

            // Default link
            $link = null;

            // Check if receiver_id exists and generate the link
            if (isset($data['type']) && $data['type'] === 'driver_proof' && isset($data['receiver_id'])) {
                // $link = url("/admin/drivers/{$data['receiver_id']}/driver-proofs");
                $link = $data['link'];
            } elseif (isset($data['type']) && $data['type'] === 'job') {
                $link = url("/admin/jobs");
            }

            return [
                'id' => $notification->id,
                'title' => $data['title'] ?? '',
                'description' => $data['description'] ?? '',
                'receiver_id' => $data['receiver_id'] ?? null,
                'link' => $link, // Add link here
                'created_at' => $notification->created_at->diffForHumans(),
            ];
        });
        return response()->json($notifications);
    }

    public function markNotificationsRead()
    {
        auth()->guard('admin')->user()->unreadNotifications->markAsRead();
        return response()->json(['message' => 'All notifications marked as read']);
    }

    public function markSingleNotificationRead(Request $request)
    {
        $notificationId = $request->input('id');
        $user = auth()->guard('admin')->user();
        $notification = $user->unreadNotifications()->where('id', $notificationId)->first();

        if ($notification) {
            $notification->markAsRead();
            return response()->json(['success' => true, 'message' => 'Notification marked as read']);
        }

        return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
    }
}
