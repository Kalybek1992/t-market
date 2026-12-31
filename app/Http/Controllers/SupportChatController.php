<?php

namespace App\Http\Controllers;

use App\Project\LogicManagerTg\SupportMassageLM;
use App\Project\Models\BuyerUsers;
use App\Project\Services\SupportMessageCounters;
use App\Project\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupportChatController extends Controller
{
    private const CONVERSATION_PAGE_SIZE = 20;

    private const TOPICS = [
        'order' => 'Заказ',
        'delivery' => 'Доставка',
        'return' => 'Возврат товара',
        'product' => 'Товар',
        'other' => 'Другой вопрос',
    ];

    public function storeMessage(Request $request): JsonResponse
    {
        $user = BuyerUsers::$user;
        abort_unless(is_object($user), 401);

        $validated = $request->validate([
            'conversation_id' => ['nullable', 'integer', 'min:1'],
            'topic' => ['nullable', Rule::in(array_keys(self::TOPICS))],
            'message' => ['nullable', 'string', 'max:4000'],
            'reply_to_id' => ['nullable', 'integer', 'min:1'],
            'product_id' => ['nullable', 'integer', 'min:1'],
            'order_id' => ['nullable', 'integer', 'min:1'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,txt,zip'],
        ], [
            'attachment.max' => 'Файл должен быть не больше 10 МБ.',
            'attachment.mimes' => 'Можно прикрепить изображение, PDF, документ, таблицу или ZIP-архив.',
        ]);

        $body = trim((string) ($validated['message'] ?? ''));
        if ($body === '' && !$request->hasFile('attachment')) {
            return response()->json(['message' => 'Напишите сообщение или прикрепите файл.'], 422);
        }

        $userId = (int) $user->id;
        $conversationId = (int) ($validated['conversation_id'] ?? 0);
        $isNew = $conversationId <= 0;
        if ($isNew && empty($validated['topic'])) {
            return response()->json(['message' => 'Выберите тему обращения.'], 422);
        }
        $topic = (string) ($validated['topic'] ?? 'other');
        $context = [];

        if ($isNew) {
            $context = app(SupportController::class)->resolveMessageContext($request, $user);
        }

        $created = DB::transaction(function () use ($request, $validated, $body, $user, $userId, $conversationId, $isNew, $topic, $context) {
            if ($isNew) {
                $product = $context['product'] ?? null;
                $order = $context['order'] ?? null;
                $subject = self::TOPICS[$topic] ?? self::TOPICS['other'];
                if ($order) $subject .= ' · заказ № ' . (int) $order->id;
                elseif ($product) $subject .= ' · ' . trim((string) $product->name);

                $conversationId = (int) DB::table('support_conversations')->insertGetId([
                    'user_id' => $userId,
                    'topic' => $topic,
                    'subject' => mb_substr($subject, 0, 160),
                    'status' => 'open',
                    'context_order_id' => $order->id ?? null,
                    'context_product_id' => $product->id ?? null,
                    'last_message_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $conversation = DB::table('support_conversations')
                    ->where('id', $conversationId)
                    ->where('user_id', $userId)
                    ->first();
                abort_unless($conversation, 404);
                $topic = (string) $conversation->topic;
            }

            $replyToId = (int) ($validated['reply_to_id'] ?? 0);
            if ($replyToId > 0) {
                abort_unless(DB::table('support_messages')->where('id', $replyToId)->where('conversation_id', $conversationId)->exists(), 422);
            }

            $attachment = $request->file('attachment');
            $path = $attachment?->store('support/' . $conversationId, 'local');
            $messageId = (int) DB::table('support_messages')->insertGetId([
                'conversation_id' => $conversationId,
                'user_id' => $userId,
                'sender_type' => 'customer',
                'reply_to_id' => $replyToId > 0 ? $replyToId : null,
                'body' => $body !== '' ? $body : null,
                'attachment_path' => $path,
                'attachment_name' => $attachment?->getClientOriginalName(),
                'attachment_mime' => $attachment?->getMimeType(),
                'attachment_size' => $attachment ? (int) $attachment->getSize() : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('support_conversations')->where('id', $conversationId)->update([
                'status' => 'open',
                'last_message_at' => now(),
                'updated_at' => now(),
            ]);

            return ['conversation_id' => $conversationId, 'message_id' => $messageId, 'topic' => $topic];
        });

        $message = $this->messageRow((int) $created['message_id']);
        $conversation = DB::table('support_conversations')->where('id', (int) $created['conversation_id'])->first();
        $contextPayload = [
            'user_id' => (int) ($user->id ?? 0),
            'topic_label' => self::TOPICS[$created['topic']] ?? self::TOPICS['other'],
            'conversation_id' => (int) $created['conversation_id'],
            'support_message_id' => (int) $created['message_id'],
            'attachment_name' => $message->attachment_name ?? null,
            'reply_preview' => $message->reply_preview ?? null,
        ];
        if ($conversation?->context_product_id) {
            $product = DB::table('products')->where('id', $conversation->context_product_id)->first(['id', 'name']);
            if ($product) $contextPayload += ['product_id' => $product->id, 'product_name' => $product->name];
        }
        if ($conversation?->context_order_id) {
            $contextPayload['order_id'] = (int) $conversation->context_order_id;
            $contextPayload['order_label'] = (int) $conversation->context_order_id;
        }

        SupportMassageLM::supportMassage(
            (string) ($user->phone ?? ''),
            $body !== '' ? $body : 'Покупатель прикрепил файл.',
            $contextPayload
        );

        $serializedMessage = $this->serializeMessage($message);
        \App\Project\Services\SupportRealtime::messageCreated((int) $created['conversation_id'], $serializedMessage);
        WebPushService::notifySupportMessage((int) $created['conversation_id'], 'customer', $body, (int) $created['message_id']);

        return response()->json([
            'success' => true,
            'conversation_id' => (int) $created['conversation_id'],
            'message' => $serializedMessage,
        ], 201);
    }

    public function messages(Request $request, int $conversation): JsonResponse
    {
        $user = BuyerUsers::$user;
        abort_unless(is_object($user), 401);
        $thread = DB::table('support_conversations')->where('id', $conversation)->first();
        abort_unless($thread && ((int) $thread->user_id === (int) $user->id || (bool) ($user->support_operator ?? false)), 404);

        $afterId = max(0, (int) $request->query('after_id', 0));
        $isCustomer = (int) $thread->user_id === (int) $user->id;
        DB::table('support_messages')->where('conversation_id', $conversation)
            ->where('sender_type', $isCustomer ? 'support' : 'customer')
            ->whereNull('read_at')->update(['read_at' => now(), 'updated_at' => now()]);
        $rows = DB::table('support_messages')
            ->where('conversation_id', $conversation)
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();
        $messages = $rows->map(fn ($row) => $this->serializeMessage($this->messageRow((int) $row->id)));

        $payload = ['messages' => $messages];
        if ($isCustomer) {
            $payload['unread_notifications'] = function_exists('notifications_unread_count')
                ? notifications_unread_count((int) $user->id)
                : 0;
            $payload['support_unread_count'] = SupportMessageCounters::forCustomer((int) $user->id);
        } elseif ((bool) ($user->support_operator ?? false)) {
            $payload['operator_support_unread_count'] = SupportMessageCounters::forOperator();
        }

        return response()->json($payload);
    }

    public function attachment(Request $request, int $message)
    {
        $user = BuyerUsers::$user;
        abort_unless(is_object($user), 401);
        $row = DB::table('support_messages as m')
            ->join('support_conversations as c', 'c.id', '=', 'm.conversation_id')
            ->where('m.id', $message)->first(['m.attachment_path', 'm.attachment_name', 'm.attachment_mime', 'c.user_id']);
        abort_unless($row && ((int) $row->user_id === (int) $user->id || (bool) ($user->support_operator ?? false)), 404);
        abort_unless($row->attachment_path && Storage::disk('local')->exists($row->attachment_path), 404);

        return Storage::disk('local')->download($row->attachment_path, $row->attachment_name ?: 'support-file', [
            'Content-Type' => $row->attachment_mime ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function conversations(Request $request): JsonResponse
    {
        $user = BuyerUsers::$user;
        abort_unless(is_object($user), 401);

        if (!\Illuminate\Support\Facades\Schema::hasTable('support_conversations')) {
            return response()->json(['items' => [], 'has_more' => false, 'next_page' => null]);
        }

        $operator = (string) $request->query('mode', 'customer') === 'operator';
        abort_unless(!$operator || (bool) ($user->support_operator ?? false), 403);
        $page = min(50000, max(1, (int) $request->query('page', 1)));
        $rows = $this->conversationsQuery($operator, (int) $user->id)
            ->offset(($page - 1) * self::CONVERSATION_PAGE_SIZE)
            ->limit(self::CONVERSATION_PAGE_SIZE + 1)
            ->get();
        $hasMore = $rows->count() > self::CONVERSATION_PAGE_SIZE;

        $items = $rows->take(self::CONVERSATION_PAGE_SIZE)->map(function ($item) use ($operator) {
            $topic = (string) ($item->topic ?? 'other');
            $dateLabel = $item->last_message_at
                ? \Illuminate\Support\Carbon::parse($item->last_message_at, config('app.timezone'))->format('d.m')
                : '';

            return [
                'id' => (int) $item->id,
                'topic' => $topic,
                'topic_label' => self::TOPICS[$topic] ?? 'Обращение',
                'subject' => (string) ($item->subject ?? ''),
                'status' => (string) ($item->status ?? 'open'),
                'date_label' => $dateLabel,
                'customer_name' => $operator ? (string) ($item->customer_name ?? '') : '',
                'last_body' => (string) ($item->last_body ?? ''),
                'last_attachment' => (string) ($item->last_attachment ?? ''),
                'unread_count' => (int) ($item->unread_count ?? 0),
            ];
        })->values();

        return response()->json([
            'items' => $items,
            'has_more' => $hasMore,
            'next_page' => $hasMore ? $page + 1 : null,
        ]);
    }

    private function conversationsQuery(bool $operator, int $userId)
    {
        $query = DB::table('support_conversations as c')
            ->leftJoin('support_messages as m', function ($join) {
                $join->on('m.conversation_id', '=', 'c.id')
                    ->whereRaw('m.id = (SELECT MAX(sm.id) FROM support_messages sm WHERE sm.conversation_id = c.id)');
            });

        if ($operator) {
            $query->join('buyer_users as u', 'u.id', '=', 'c.user_id')
                ->orderByRaw("CASE WHEN c.status = 'open' THEN 0 ELSE 1 END");
        } else {
            $query->where('c.user_id', $userId);
        }

        $query->orderByDesc('c.last_message_at')
            ->orderByDesc('c.id')
            ->select(['c.id', 'c.user_id', 'c.topic', 'c.subject', 'c.status', 'c.last_message_at', 'm.body as last_body', 'm.attachment_name as last_attachment']);

        if ($operator) {
            $query->addSelect(['u.name as customer_name', 'u.phone as customer_phone']);
        }

        return $query
            ->selectSub(DB::table('support_messages as unread')
                ->selectRaw('COUNT(*)')
                ->whereColumn('unread.conversation_id', 'c.id')
                ->where('unread.sender_type', $operator ? 'customer' : 'support')
                ->whereNull('unread.read_at'), 'unread_count');
    }

    public function operatorIndex(Request $request, ?int $conversation = null): View
    {
        $conversationRows = $this->conversationsQuery(true, (int) BuyerUsers::$user->id)
            ->limit(self::CONVERSATION_PAGE_SIZE + 1)
            ->get();
        $conversationsHasMore = $conversationRows->count() > self::CONVERSATION_PAGE_SIZE;
        $conversations = $conversationRows->take(self::CONVERSATION_PAGE_SIZE)->values();

        $selected = $conversation ? $conversations->firstWhere('id', $conversation) : $conversations->first();
        if ($conversation && !$selected) {
            $selected = $this->conversationsQuery(true, (int) BuyerUsers::$user->id)
                ->where('c.id', $conversation)
                ->first();
            if ($selected) {
                $conversations->push($selected);
            }
        }
        $messages = collect();
        if ($selected) {
            DB::table('support_messages')->where('conversation_id', (int) $selected->id)
                ->where('sender_type', 'customer')->whereNull('read_at')
                ->update(['read_at' => now(), 'updated_at' => now()]);
            $messages = DB::table('support_messages as m')
                ->leftJoin('support_messages as r', 'r.id', '=', 'm.reply_to_id')
                ->where('m.conversation_id', (int) $selected->id)->orderBy('m.id')
                ->get([
                    'm.id', 'm.user_id', 'm.sender_type', 'm.reply_to_id', 'm.body', 'm.attachment_name',
                    'm.attachment_mime', 'm.attachment_size', 'm.created_at', 'r.body as reply_body',
                    'r.attachment_name as reply_attachment_name', 'r.sender_type as reply_sender_type',
                ])
                ->map(fn ($message) => $this->decorateMessage($message));
        }

        $shop = DB::table('user_shop')->where('user_id', (int) BuyerUsers::$user->id)->first();
        return view('Support.operator', [
            'shop' => $shop,
            'conversations' => $conversations,
            'supportConversationsHasMore' => $conversationsHasMore,
            'supportConversation' => $selected,
            'supportMessages' => $messages,
            'supportIsNewConversation' => false,
            'supportIsAuthenticated' => true,
            'supportIsOperator' => true,
        ]);
    }

    public function operatorReply(Request $request, int $conversation): JsonResponse
    {
        $user = BuyerUsers::$user;
        abort_unless(is_object($user) && (bool) ($user->support_operator ?? false), 403);
        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:4000'],
            'reply_to_id' => ['nullable', 'integer', 'min:1'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,txt,zip'],
        ]);
        $body = trim((string) ($validated['message'] ?? ''));
        if ($body === '' && !$request->hasFile('attachment')) {
            return response()->json(['message' => 'Напишите ответ или прикрепите файл.'], 422);
        }

        $thread = DB::table('support_conversations')->where('id', $conversation)->first();
        abort_unless($thread, 404);
        $replyToId = (int) ($validated['reply_to_id'] ?? 0);
        if ($replyToId > 0) {
            abort_unless(DB::table('support_messages')->where('id', $replyToId)->where('conversation_id', $conversation)->exists(), 422);
        }
        $attachment = $request->file('attachment');
        $path = $attachment?->store('support/' . $conversation, 'local');
        $messageId = DB::transaction(function () use ($conversation, $thread, $user, $replyToId, $body, $attachment, $path) {
            $messageId = (int) DB::table('support_messages')->insertGetId([
                'conversation_id' => $conversation,
                'user_id' => (int) $user->id,
                'sender_type' => 'support',
                'reply_to_id' => $replyToId > 0 ? $replyToId : null,
                'body' => $body !== '' ? $body : null,
                'attachment_path' => $path,
                'attachment_name' => $attachment?->getClientOriginalName(),
                'attachment_mime' => $attachment?->getMimeType(),
                'attachment_size' => $attachment ? (int) $attachment->getSize() : null,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('support_conversations')->where('id', $conversation)->update([
                'status' => 'open', 'last_message_at' => now(), 'updated_at' => now(),
            ]);

            return $messageId;
        });

        $message = $this->messageRow($messageId);
        $serializedMessage = $this->serializeMessage($message);
        \App\Project\Services\SupportRealtime::messageCreated($conversation, $serializedMessage);
        WebPushService::notifySupportMessage($conversation, 'support', $body, $messageId);

        return response()->json(['success' => true, 'conversation_id' => $conversation, 'message' => $serializedMessage], 201);
    }

    public function closeConversation(int $conversation): RedirectResponse
    {
        $exists = DB::table('support_conversations')->where('id', $conversation)->exists();
        abort_unless($exists, 404);
        DB::table('support_conversations')->where('id', $conversation)->update(['status' => 'closed', 'updated_at' => now()]);
        return redirect()->route('seller.support.show', $conversation)->with('support_notice', 'Обращение закрыто.');
    }

    public function presentMessage(int $messageId): array
    {
        return $this->serializeMessage($this->messageRow($messageId));
    }

    private function messageRow(int $id)
    {
        $message = DB::table('support_messages as m')
            ->leftJoin('support_messages as r', 'r.id', '=', 'm.reply_to_id')
            ->where('m.id', $id)->first([
                'm.id', 'm.conversation_id', 'm.user_id', 'm.sender_type', 'm.reply_to_id', 'm.body',
                'm.attachment_name', 'm.attachment_mime', 'm.attachment_size', 'm.created_at',
                'r.body as reply_body', 'r.attachment_name as reply_attachment_name', 'r.sender_type as reply_sender_type',
            ]);
        return $this->decorateMessage($message);
    }

    private function decorateMessage($message)
    {
        if (!$message) return null;
        $message->created_label = $message->created_at
            ? \Illuminate\Support\Carbon::parse($message->created_at, config('app.timezone'))->format('d.m.Y, H:i') : '';
        $message->time_label = $message->created_at
            ? \Illuminate\Support\Carbon::parse($message->created_at, config('app.timezone'))->format('H:i') : '';
        $message->attachment_url = $message->attachment_name
            ? route('support.attachments.show', ['message' => $message->id]) : null;
        $message->reply_preview = trim((string) ($message->reply_body ?? ''));
        if ($message->reply_preview === '' && $message->reply_attachment_name) {
            $message->reply_preview = 'Файл: ' . $message->reply_attachment_name;
        }
        return $message;
    }

    private function serializeMessage($message): array
    {
        return [
            'id' => (int) $message->id,
            'sender_type' => (string) $message->sender_type,
            'body' => (string) ($message->body ?? ''),
            'created_label' => (string) ($message->created_label ?? ''),
            'time_label' => (string) ($message->time_label ?? ''),
            'reply_to_id' => $message->reply_to_id ? (int) $message->reply_to_id : null,
            'reply_preview' => (string) ($message->reply_preview ?? ''),
            'reply_sender_type' => $message->reply_sender_type,
            'attachment_name' => $message->attachment_name,
            'attachment_size' => $message->attachment_size ? (int) $message->attachment_size : null,
            'attachment_url' => $message->attachment_url,
        ];
    }
}
