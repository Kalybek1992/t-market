<?php

namespace App\Http\Controllers;

use App\Project\Models\BuyerUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationsController extends Controller
{
    private const TYPE_META = [
        'delivered' => ['category' => 'order', 'label' => 'В пункте выдачи', 'icon' => 'package', 'tone' => 'success'],
        'delayed' => ['category' => 'order', 'label' => 'Задержка в пути', 'icon' => 'alert-triangle', 'tone' => 'warning'],
        'order' => ['category' => 'order', 'label' => 'В пути', 'icon' => 'plane', 'tone' => 'info'],
        'promo' => ['category' => 'promo', 'label' => 'Предложение', 'icon' => 'tag', 'tone' => 'promo'],
        'system' => ['category' => 'system', 'label' => 'Система', 'icon' => 'info', 'tone' => 'neutral'],
    ];

    public function index(Request $request)
    {
        $user = BuyerUsers::$user;
        $userId = (int) $user->id;

        $rows = DB::table('user_notifications')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        $today = strtotime('today');
        $yesterday = $today - 86400;
        $counts = ['all' => 0, 'order' => 0, 'promo' => 0, 'system' => 0];
        $unreadCount = 0;
        $notifications = [];

        foreach ($rows as $row) {
            $type = (string) ($row->type ?? 'system');
            $meta = self::TYPE_META[$type] ?? self::TYPE_META['system'];
            $category = $meta['category'];
            $isRead = (int) ($row->is_read ?? 0) === 1;

            $counts['all']++;
            if (isset($counts[$category])) {
                $counts[$category]++;
            }
            if (!$isRead) {
                $unreadCount++;
            }

            $createdAt = (int) ($row->created_at ?? 0);
            if ($createdAt >= $today) {
                $dateLabel = 'Сегодня, ' . date('H:i', $createdAt);
            } elseif ($createdAt >= $yesterday) {
                $dateLabel = 'Вчера, ' . date('H:i', $createdAt);
            } else {
                $dateLabel = date('d.m.Y, H:i', $createdAt);
            }

            $actionUrl = trim((string) ($row->action_url ?? ''));
            if ($actionUrl !== '' && !str_starts_with($actionUrl, 'http') && !str_starts_with($actionUrl, '/')) {
                $actionUrl = '/' . $actionUrl;
            }

            $imageUrl = trim((string) ($row->image_url ?? ''));
            if ($imageUrl !== '' && !str_starts_with($imageUrl, 'http') && !str_starts_with($imageUrl, '/')) {
                $imageUrl = '/' . $imageUrl;
            }

            $notifications[] = (object) [
                'id' => (int) $row->id,
                'type' => $type,
                'category' => $category,
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'tone' => $meta['tone'],
                'title' => (string) $row->title,
                'body' => (string) $row->body,
                'action_label' => trim((string) ($row->action_label ?? '')),
                'action_url' => $actionUrl,
                'image_url' => $imageUrl,
                'is_read' => $isRead,
                'created_at' => $createdAt,
                'date_label' => $dateLabel,
            ];
        }

        return view('User.notifications', [
            'user' => $user,
            'notifications' => $notifications,
            'counts' => $counts,
            'unreadCount' => $unreadCount,
            'filters' => [
                'all' => 'Все',
                'order' => 'Заказы',
                'promo' => 'Предложения',
                'system' => 'Система',
            ],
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

    private function unreadCountFor(int $userId): int
    {
        return (int) DB::table('user_notifications')
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->count();
    }
}
