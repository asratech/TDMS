<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications for the authenticated user.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->notifications()->with('loanRequest.vehicle');

        // Filter by type if specified
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by read status
        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->unread();
            } elseif ($request->status === 'read') {
                $query->read();
            }
        }

        $notifications = $query->latest()->paginate(15);

        // Get notification counts for badges
        $counts = [
            'total' => $user->notifications()->count(),
            'unread' => $user->unreadNotifications()->count(),
            'overdue' => $user->notifications()->overdue()->unread()->count(),
        ];

        return view('notifications.index', compact('notifications', 'counts'));
    }

    /**
     * Display the specified notification.
     */
    public function show(Notification $notification)
    {
        // Check if user owns this notification
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to notification.');
        }

        // Mark as read if not already read
        if (!$notification->isRead()) {
            $notification->markAsRead();
        }

        return view('notifications.show', compact('notification'));
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(Notification $notification)
    {
        // Check if user owns this notification
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }

    /**
     * Mark all notifications as read for the authenticated user.
     */
    public function markAllAsRead()
    {
        try {
            $user = Auth::user();
            \Log::info('markAllAsRead called for user: ' . ($user ? $user->id : 'null'));

            if (!$user) {
                \Log::error('User not authenticated in markAllAsRead');
                if (request()->wantsJson()) {
                    return response()->json(['error' => 'User not authenticated'], 401);
                }
                return redirect()->back()->with('error', 'User tidak terautentikasi.');
            }

            // Check if user has notifications
            $unreadCount = $user->notifications()->whereNull('read_at')->count();
            \Log::info("User {$user->id} has {$unreadCount} unread notifications");

            // Update all unread notifications for this user
            $updatedCount = $user->notifications()
                                ->whereNull('read_at')
                                ->update(['read_at' => now()]);

            \Log::info("Updated {$updatedCount} notifications for user {$user->id}");

            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Berhasil menandai {$updatedCount} notifikasi sebagai dibaca.",
                    'updated_count' => $updatedCount
                ]);
            }

            return redirect()->back()->with('success', "Berhasil menandai {$updatedCount} notifikasi sebagai dibaca.");

        } catch (\Exception $e) {
            \Log::error('Error in markAllAsRead: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            if (request()->wantsJson()) {
                return response()->json([
                    'error' => 'Terjadi kesalahan saat menandai notifikasi sebagai dibaca.',
                    'details' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menandai semua notifikasi sebagai dibaca.');
        }
    }

    /**
     * Delete the specified notification.
     */
    public function destroy(Notification $notification)
    {
        // Check if user owns this notification
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    /**
     * Get unread notifications count for AJAX requests.
     */
    public function getUnreadCount()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json(['count' => 0, 'error' => 'User not authenticated'], 401);
            }

            $count = $user->unreadNotifications()->count();

            return response()->json(['count' => $count]);

        } catch (\Exception $e) {
            \Log::error('Error in getUnreadCount: ' . $e->getMessage());

            return response()->json(['count' => 0, 'error' => 'Failed to get count'], 500);
        }
    }

    /**
     * Get recent notifications for dropdown.
     */
    public function getRecent()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'notifications' => [],
                    'unread_count' => 0,
                    'error' => 'User not authenticated'
                ], 401);
            }

            $notifications = $user->notifications()
                ->with(['loanRequest' => function($query) {
                    $query->with('vehicle');
                }])
                ->latest()
                ->take(5)
                ->get();

            $unreadCount = $user->unreadNotifications()->count();

            return response()->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in getRecent notifications: ' . $e->getMessage());

            return response()->json([
                'notifications' => [],
                'unread_count' => 0,
                'error' => 'Failed to load notifications'
            ], 500);
        }
    }
}
