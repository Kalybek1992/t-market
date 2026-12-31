<?php

namespace App\Http\Controllers;


use App\Project\LogicManagerTg\SupportMassageLM;
use App\Project\Models\BuyerUsers;
use App\Project\Services\SupportMessageCounters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    private const CONVERSATION_PAGE_SIZE = 20;

    public function buildSupportData(Request $request, $user = null, bool $markConversationRead = true): array
    {
        $user = $user ?? BuyerUsers::$user;
        $userId = (int) ($user->id ?? 0);
        $conversations = collect();
        $conversation = null;
        $messages = collect();
        // A question opened from an order/product is always a new thread,
        // even when the customer already has other conversations.
        $isNewConversation = $request->boolean('new')
            || (int) $request->query('product_id', 0) > 0
            || (int) $request->query('order_id', 0) > 0;
        $conversationsHasMore = false;

        if ($userId > 0 && \Illuminate\Support\Facades\Schema::hasTable('support_conversations')) {
            $conversationRows = $this->customerConversationsQuery($userId)
                ->limit(self::CONVERSATION_PAGE_SIZE + 1)
                ->get();
            $conversationsHasMore = $conversationRows->count() > self::CONVERSATION_PAGE_SIZE;
            $conversations = $conversationRows->take(self::CONVERSATION_PAGE_SIZE)->values();

            $requestedId = max(0, (int) $request->query('conversation', 0));
            if (!$isNewConversation) {
                $conversation = $requestedId > 0
                    ? $conversations->firstWhere('id', $requestedId)
                    : $conversations->first();

                if ($requestedId > 0 && !$conversation) {
                    $conversation = $this->customerConversationsQuery($userId)
                        ->where('c.id', $requestedId)
                        ->first();
                    if ($conversation) {
                        $conversations->push($conversation);
                    }
                }
            }

            if ($conversation && $markConversationRead) {
                DB::table('support_messages')
                    ->where('conversation_id', (int) $conversation->id)
                    ->where('sender_type', 'support')
                    ->whereNull('read_at')
                    ->update(['read_at' => now(), 'updated_at' => now()]);

            }

            if ($conversation) {

                $messages = $this->loadConversationMessages((int) $conversation->id);
            } elseif ($requestedId > 0) {
                $isNewConversation = true;
            }
        }

        return [
            'supportContext' => $this->resolveSupportContext($request, $user),
            'supportConversations' => $conversations,
            'supportConversationsHasMore' => $conversationsHasMore,
            'supportConversation' => $conversation,
            'supportMessages' => $messages,
            'supportUnreadCount' => SupportMessageCounters::forCustomer($userId),
            'supportIsNewConversation' => $isNewConversation || !$conversation,
            'supportIsAuthenticated' => $userId > 0,
        ];
    }

    private function customerConversationsQuery(int $userId)
    {
        return DB::table('support_conversations as c')
            ->leftJoin('support_messages as m', function ($join) {
                $join->on('m.conversation_id', '=', 'c.id')
                    ->whereRaw('m.id = (SELECT MAX(sm.id) FROM support_messages sm WHERE sm.conversation_id = c.id)');
            })
            ->where('c.user_id', $userId)
            ->orderByDesc('c.last_message_at')
            ->orderByDesc('c.id')
            ->select(['c.id', 'c.topic', 'c.subject', 'c.status', 'c.last_message_at', 'm.body as last_body', 'm.attachment_name as last_attachment'])
            ->selectSub(DB::table('support_messages as unread')
                ->selectRaw('COUNT(*)')
                ->whereColumn('unread.conversation_id', 'c.id')
                ->where('unread.sender_type', 'support')->whereNull('unread.read_at'), 'unread_count');
    }

    private function loadConversationMessages(int $conversationId)
    {
        $rows = DB::table('support_messages as m')
            ->leftJoin('support_messages as r', 'r.id', '=', 'm.reply_to_id')
            ->where('m.conversation_id', $conversationId)
            ->orderBy('m.id')
            ->get([
                'm.id', 'm.user_id', 'm.sender_type', 'm.reply_to_id', 'm.body',
                'm.attachment_name', 'm.attachment_mime', 'm.attachment_size', 'm.created_at',
                'r.body as reply_body', 'r.attachment_name as reply_attachment_name', 'r.sender_type as reply_sender_type',
            ]);

        return $rows->map(function ($message) use ($conversationId) {
            $message->created_label = $message->created_at
                ? \Illuminate\Support\Carbon::parse($message->created_at, config('app.timezone'))->format('d.m.Y, H:i')
                : '';
            $message->time_label = $message->created_at
                ? \Illuminate\Support\Carbon::parse($message->created_at, config('app.timezone'))->format('H:i')
                : '';
            $message->attachment_url = $message->attachment_name
                ? route('support.attachments.show', ['message' => $message->id])
                : null;
            $message->reply_preview = trim((string) ($message->reply_body ?? ''));
            if ($message->reply_preview === '' && $message->reply_attachment_name) {
                $message->reply_preview = 'Файл: ' . $message->reply_attachment_name;
            }
            return $message;
        });
    }

    public function support(Request $request)
    {
        if (BuyerUsers::$user) {
            return app(CabinetController::class)->renderCabinet($request, 'support');
        }

        return view('Support.support', $this->buildSupportData($request));
    }

    public function resolveMessageContext(Request $request, $user = null): array
    {
        return $this->resolveSupportContext($request, $user ?? BuyerUsers::$user);
    }

    public function supportMessage(Request $request)
    {
        $phone = $request->input('phone');
        $message = $request->input('message');
        $context = $this->resolveSupportContext($request, BuyerUsers::$user);

        $telegramContext = [
            'user_id' => (int) (BuyerUsers::$user->id ?? 0),
        ];
        if (!empty($context['product'])) {
            $product = $context['product'];
            $telegramContext['product_id'] = $product->id;
            $telegramContext['product_name'] = $product->name;
        }
        if (!empty($context['order'])) {
            $order = $context['order'];
            $telegramContext['order_id'] = $order->id;
            $telegramContext['order_label'] = $order->id;
            $telegramContext['order_is_cart'] = $order->is_cart;
            $telegramContext['order_date_label'] = $order->date_label;
            $telegramContext['order_items_count'] = $order->items_count;
            $telegramContext['order_quantity'] = $order->quantity;
            $telegramContext['order_total'] = $order->total;

            $itemNames = [];
            foreach ($order->items as $item) {
                $name = trim((string) ($item->name ?? ''));
                if ($name === '') {
                    continue;
                }
                $itemNames[] = $name . ' × ' . (int) ($item->quantity ?? 1);
            }
            if ($itemNames) {
                $telegramContext['order_items_text'] = mb_substr(implode(', ', $itemNames), 0, 500);
            }
        }

        SupportMassageLM::supportMassage($phone, $message, $telegramContext);

        return response()->json(['success' => 'ok']);
    }

    /**
     * Разбирает контекст вопроса: товар из корзины/заказа и заказ текущего пользователя.
     * Заказ ищется только среди заказов текущего пользователя.
     */
    private function resolveSupportContext(Request $request, $user): array
    {
        $productId = max(0, (int) $request->input('product_id', 0));
        $requestedProductId = $productId;
        $orderId = max(0, (int) $request->input('order_id', 0));
        $userId = (int) ($user->id ?? 0);

        $product = null;
        $order = null;
        $orderItems = [];

        if ($orderId > 0 && $userId > 0) {
            try {
                $orderRow = DB::table('orders')
                    ->where('id', $orderId)
                    ->where('user_id', $userId)
                    ->first();

                if (!$orderRow) {
                    $orderRow = DB::table('orders')
                        ->where('created_at', $orderId)
                        ->where('user_id', $userId)
                        ->first();
                }

                if ($orderRow) {
                    $isCart = DB::table('cart_items_order')
                        ->where('orders_id', $orderRow->created_at)
                        ->exists();

                    $query = DB::table('orders as o')
                        ->leftJoin('products as p', 'p.id', '=', 'o.product_id')
                        ->where('o.user_id', $userId)
                        ->orderBy('o.id');

                    if ($isCart) {
                        $query->where('o.created_at', $orderRow->created_at);
                    } else {
                        $query->where('o.id', $orderRow->id);
                    }

                    $rows = $query->get([
                        'o.id as id',
                        'o.product_id as product_id',
                        'o.quantity as quantity',
                        'o.total_amount as total_amount',
                        'o.created_at as created_at',
                        'p.name as product_name',
                    ]);

                    $items = [];
                    $total = 0.0;
                    $quantity = 0;
                    foreach ($rows as $row) {
                        $rowTotal = (float) ($row->total_amount ?? 0);
                        $rowQuantity = (int) ($row->quantity ?? 1);
                        $items[] = (object) [
                            'name' => trim((string) ($row->product_name ?? '')) ?: ('Товар #' . (int) ($row->product_id ?? 0)),
                            'quantity' => $rowQuantity,
                            'total' => $rowTotal,
                            'product_id' => (int) ($row->product_id ?? 0),
                        ];
                        $total += $rowTotal;
                        $quantity += $rowQuantity;
                    }

                    if ($items) {
                        $orderItems = $items;
                        $order = (object) [
                            'id' => (int) $orderRow->id,
                            'is_cart' => (bool) $isCart,
                            'date_ts' => (int) ($orderRow->created_at ?? 0),
                            'date_label' => function_exists('format_order_datetime')
                                ? format_order_datetime((int) ($orderRow->created_at ?? 0))
                                : date('d.m.Y, H:i', (int) ($orderRow->created_at ?? 0)),
                            'items_count' => count($items),
                            'quantity' => $quantity,
                            'total' => $total,
                            'items' => $items,
                        ];

                        if ($productId <= 0 && count($items) === 1 && !empty($items[0]->product_id)) {
                            $productId = (int) $items[0]->product_id;
                        }
                    }
                }
            } catch (\Throwable $e) {
                $order = null;
            }
        }

        if ($productId > 0) {
            try {
                $productRow = DB::table('products as p')
                    ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
                    ->where('p.id', $productId)
                    ->first([
                        'p.id as id',
                        'p.name as name',
                        'p.slug as slug',
                        'p.price as price',
                        'pi.image_urls as image_urls',
                    ]);

                if ($productRow) {
                    $product = (object) [
                        'id' => (int) $productRow->id,
                        'name' => (string) $productRow->name,
                        'slug' => $productRow->slug,
                        'price' => (float) $productRow->price,
                        'image_urls' => $productRow->image_urls,
                    ];
                }
            } catch (\Throwable $e) {
                $product = null;
            }
        }

        $questionType = $requestedProductId > 0 ? 'product' : ($orderId > 0 ? 'order' : null);
        $prefill = '';
        if ($questionType === 'product' && $product && $order) {
            $prefill = 'Здравствуйте! У меня вопрос по товару «' . $product->name . '» из заказа № ' . $order->id . ': ';
        } elseif ($questionType === 'product' && $product) {
            $prefill = 'Здравствуйте! У меня вопрос по товару «' . $product->name . '»: ';
        } elseif ($questionType === 'order' && $order) {
            $prefill = 'Здравствуйте! У меня вопрос по заказу № ' . $order->id . ': ';
        } elseif ($product) {
            $questionType = 'product';
            $prefill = 'Здравствуйте! У меня вопрос по товару «' . $product->name . '»: ';
        }
        if (mb_strlen($prefill) > 250) {
            $prefill = mb_substr($prefill, 0, 250);
        }

        return [
            'product' => $product,
            'order' => $order,
            'prefill' => $prefill,
            'question_type' => $questionType,
        ];
    }
}
