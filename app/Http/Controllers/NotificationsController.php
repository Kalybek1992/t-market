<?php

namespace App\Http\Controllers;

use App\Project\Models\BuyerUsers;
use App\Project\Services\SupportMessageCounters;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationsController extends Controller
{
    public function index(Request $request)
    {
        return app(CabinetController::class)->renderCabinet($request, 'notifications');
    }

    public function unreadCount(): JsonResponse
    {
        $userId = (int) (BuyerUsers::$user->id ?? 0);

        return response()->json([
            'notifications' => function_exists('notifications_unread_count')
                ? notifications_unread_count($userId)
                : 0,
            'orders' => function_exists('unread_order_status_count')
                ? unread_order_status_count($userId)
                : 0,
            'support' => SupportMessageCounters::forCustomer($userId),
            'support_operator' => (bool) (BuyerUsers::$user->support_operator ?? false)
                ? SupportMessageCounters::forOperator()
                : 0,
        ]);
    }

    public function markRead(Request $request)
    {
        $user = BuyerUsers::$user;
        $userId = (int) $user->id;

        $data = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ], [
            'id.required' => 'Не выбрано уведомление.',
            'id.integer' => 'Некорректное уведомление.',
            'id.min' => 'Некорректное уведомление.',
        ]);

        $id = (int) $data['id'];
        $notification = DB::table('user_notifications')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first(['id', 'is_read']);

        if (!$notification) {
            return response()->json([
                'ok' => false,
                'message' => 'Уведомление не найдено.',
            ], 404);
        }

        if ((int) $notification->is_read !== 1) {
            DB::table('user_notifications')
                ->where('id', $id)
                ->where('user_id', $userId)
                ->update([
                    'is_read' => 1,
                    'read_at' => time(),
                ]);
        }

        return response()->json([
            'ok' => true,
            'id' => $id,
            'unread' => $this->unreadCountFor($userId),
        ]);
    }

    public function markAllRead(Request $request)
    {
        $user = BuyerUsers::$user;
        $userId = (int) $user->id;

        DB::table('user_notifications')
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'read_at' => time(),
            ]);

        return response()->json([
            'ok' => true,
            'unread' => 0,
        ]);
    }

    public function markOrderStatusesRead(): JsonResponse
    {
        $userId = (int) (BuyerUsers::$user->id ?? 0);

        DB::table('user_notifications')
            ->where('user_id', $userId)
            ->where('type', 'order_status')
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'read_at' => time(),
            ]);

        return response()->json([
            'ok' => true,
            'orders' => function_exists('unread_order_status_count')
                ? unread_order_status_count($userId)
                : 0,
            'notifications' => function_exists('notifications_unread_count')
                ? notifications_unread_count($userId)
                : 0,
        ]);
    }

    private function unreadCountFor(int $userId): int
    {
        return (int) DB::table('user_notifications')
            ->where('user_id', $userId)
            ->where('type', '<>', 'support_reply')
            ->where('is_read', 0)
            ->count();
    }
}
