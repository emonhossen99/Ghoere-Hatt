<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Order;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $keyword = trim((string) $request->get('keyword', ''));

        $query = AdminNotification::query()->latest('id');

        if ($status === 'unread') {
            $query->where('is_read', false);
        } elseif ($status === 'read') {
            $query->where('is_read', true);
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('message', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('type', 'LIKE', '%' . $keyword . '%');
            });
        }

        $notifications = $query->paginate(15)->withQueryString();
        $totalCount = AdminNotification::count();
        $unreadCount = AdminNotification::where('is_read', false)->count();
        $readCount = max(0, $totalCount - $unreadCount);

        return view('backEnd.notifications.index', compact(
            'notifications',
            'status',
            'keyword',
            'totalCount',
            'unreadCount',
            'readCount'
        ));
    }

    public function show($id)
    {
        $notification = AdminNotification::findOrFail($id);
        if (!$notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        $order = null;
        if ($notification->reference_type === 'order' && $notification->reference_id) {
            $order = Order::with(['customer', 'shipping', 'status', 'payment', 'orderdetails'])
                ->find($notification->reference_id);
        }

        return view('backEnd.notifications.show', compact('notification', 'order'));
    }

    public function markRead($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->update([
            'is_read' => true,
            'read_at' => $notification->read_at ?? now(),
        ]);

        Toastr::success('Notification marked as read', 'Success');
        return redirect()->back();
    }

    public function markUnread($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->update([
            'is_read' => false,
            'read_at' => null,
        ]);

        Toastr::success('Notification marked as unread', 'Success');
        return redirect()->back();
    }

    public function markAllRead()
    {
        AdminNotification::where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        Toastr::success('All notifications marked as read', 'Success');
        return redirect()->back();
    }

    public function destroy($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->delete();

        Toastr::success('Notification deleted', 'Success');
        return redirect()->route('admin.notifications.index');
    }

    public function bulkAction(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []), 'is_numeric');
        $action = $request->input('action');

        if (empty($ids)) {
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Please select at least one notification.'], 422);
            }
            Toastr::error('Please select at least one notification.', 'Error');
            return redirect()->back();
        }

        $message = 'Updated selected notifications.';
        if ($action === 'read') {
            AdminNotification::whereIn('id', $ids)->update(['is_read' => true, 'read_at' => now()]);
            $message = 'Selected notifications marked as read.';
        } elseif ($action === 'unread') {
            AdminNotification::whereIn('id', $ids)->update(['is_read' => false, 'read_at' => null]);
            $message = 'Selected notifications marked as unread.';
        } elseif ($action === 'delete') {
            AdminNotification::whereIn('id', $ids)->delete();
            $message = 'Selected notifications deleted.';
        } else {
            return response()->json(['status' => 'error', 'message' => 'Invalid bulk action.'], 422);
        }

        if ($request->ajax()) {
            return response()->json(['status' => 'success', 'message' => $message]);
        }

        Toastr::success($message, 'Success');
        return redirect()->back();
    }
}