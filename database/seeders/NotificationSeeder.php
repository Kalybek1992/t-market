<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('user_notifications')) {
            return;
        }

        $users = DB::table('buyer_users')->orderBy('id')->get(['id', 'name', 'phone']);
        if ($users->isEmpty()) {
            return;
        }

        $products = $this->loadProducts();

        foreach ($users as $user) {
            $userId = (int) $user->id;
            if (DB::table('user_notifications')->where('user_id', $userId)->exists()) {
                continue;
            }

            $orders = $this->loadOrders($userId);
            $this->createForUser($userId, trim((string) ($user->name ?? '')), $products, $orders);
        }
    }

    /**
     * Стартовые уведомления для только что зарегистрированного покупателя.
     */
    public static function createWelcomeForUser(int $userId, string $userName = ''): void
    {
        if ($userId < 1 || !Schema::hasTable('user_notifications')) {
            return;
        }

        if (DB::table('user_notifications')->where('user_id', $userId)->exists()) {
            return;
        }

        $now = time();
        $greeting = $userName !== '' ? 'Здравствуйте, ' . $userName . '!' : 'Здравствуйте!';

        DB::table('user_notifications')->insert([
            [
                'user_id' => $userId,
                'type' => 'promo',
                'title' => 'Выгодное предложение для новых покупателей',
                'body' => 'Скидки до 30% на популярные товары каталога. Выбирайте то, что давно хотели, по приятной цене — предложение ограничено.',
                'action_label' => 'Смотреть предложения',
                'action_url' => '/catalog',
                'image_url' => '/image/products/product-1.jpg',
                'is_read' => 0,
                'created_at' => $now - 600,
                'read_at' => null,
            ],
            [
                'user_id' => $userId,
                'type' => 'system',
                'title' => 'Добро пожаловать в T-MARKET',
                'body' => $greeting . ' Теперь вам доступны статусы доставки, выгодные предложения и важные уведомления по заказам. Спасибо, что выбираете T-MARKET.',
                'action_label' => 'Перейти в каталог',
                'action_url' => '/catalog',
                'image_url' => null,
                'is_read' => 0,
                'created_at' => $now,
                'read_at' => null,
            ],
        ]);
    }

    private function loadProducts(): array
    {
        $rows = DB::table('products as p')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
            ->orderBy('p.id')
            ->limit(8)
            ->get(['p.id', 'p.name', 'p.slug', 'p.price', 'pi.image_urls']);

        $products = [];
        foreach ($rows as $row) {
            $id = (int) $row->id;
            if ($id < 1) {
                continue;
            }

            $products[] = [
                'id' => $id,
                'name' => (string) $row->name,
                'slug' => (string) ($row->slug ?? ''),
                'price' => (float) ($row->price ?? 0),
                'image' => $this->firstImage($row->image_urls ?? null),
                'url' => product_path(['id' => $id, 'slug' => $row->slug ?? null]),
            ];
        }

        if (!$products) {
            $products[] = [
                'id' => 0,
                'name' => 'Товар T-MARKET',
                'slug' => '',
                'price' => 0,
                'image' => '/image/TestProductImg/product-test.png',
                'url' => '/catalog',
            ];
        }

        return $products;
    }

    private function loadOrders(int $userId): array
    {
        $rows = DB::table('orders as o')
            ->leftJoin('products as p', 'p.id', '=', 'o.product_id')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
            ->where('o.user_id', $userId)
            ->orderByDesc('o.id')
            ->limit(4)
            ->get([
                'o.id as order_id',
                'p.id as product_id',
                'p.name as product_name',
                'p.slug as product_slug',
                'pi.image_urls as image_urls',
            ]);

        $orders = [];
        foreach ($rows as $row) {
            if (!$row->product_name) {
                continue;
            }

            $orders[] = [
                'id' => (int) $row->order_id,
                'product_id' => (int) $row->product_id,
                'product_name' => (string) $row->product_name,
                'product_slug' => (string) ($row->product_slug ?? ''),
                'image' => $this->firstImage($row->image_urls ?? null),
            ];
        }

        return $orders;
    }

    private function createForUser(int $userId, string $userName, array $products, array $orders): void
    {
        $now = time();
        $productAt = static function (int $offset) use ($products): array {
            return $products[$offset % count($products)];
        };

        $items = [];

        if (isset($orders[0])) {
            $delivered = $orders[0];
            $items[] = [
                'user_id' => $userId,
                'type' => 'delivered',
                'title' => 'Заказ № ' . $delivered['id'] . ' в пункте выдачи',
                'body' => 'Ваш заказ «' . $delivered['product_name'] . '» прибыл в пункт выдачи T-MARKET. Спасибо за покупку! Будем рады, если оцените товар и оставите отзыв.',
                'action_label' => 'Посмотреть заказ',
                'action_url' => '/orders#order-' . $delivered['id'],
                'image_url' => $delivered['image'],
                'is_read' => 0,
                'created_at' => $now - 1800,
                'read_at' => null,
            ];
        } else {
            $delivered = $productAt(0);
            $items[] = [
                'user_id' => $userId,
                'type' => 'delivered',
                'title' => 'Ваш товар в пункте выдачи',
                'body' => 'Заказ «' . $delivered['name'] . '» прибыл в пункт выдачи T-MARKET. Спасибо за покупку! Будем рады, если оцените товар и оставите отзыв.',
                'action_label' => 'Оставить отзыв',
                'action_url' => $delivered['url'],
                'image_url' => $delivered['image'],
                'is_read' => 0,
                'created_at' => $now - 1800,
                'read_at' => null,
            ];
        }

        if (isset($orders[1])) {
            $delayed = $orders[1];
            $items[] = [
                'user_id' => $userId,
                'type' => 'delayed',
                'title' => 'Доставка задерживается',
                'body' => 'Ваш заказ «' . $delayed['product_name'] . '» задерживается в пути в пункт выдачи. Мы уже выясняем причину — как только заказ продолжит путь, пришлём новое уведомление.',
                'action_label' => 'Подробнее в заказе',
                'action_url' => '/orders#order-' . $delayed['id'],
                'image_url' => $delayed['image'],
                'is_read' => 0,
                'created_at' => $now - 5400,
                'read_at' => null,
            ];
        } else {
            $delayed = $productAt(1);
            $items[] = [
                'user_id' => $userId,
                'type' => 'delayed',
                'title' => 'Доставка задерживается',
                'body' => 'Ваш заказ «' . $delayed['name'] . '» задерживается в пути в пункт выдачи. Мы уже выясняем причину — как только заказ продолжит путь, пришлём новое уведомление.',
                'action_label' => 'Написать в поддержку',
                'action_url' => '/support',
                'image_url' => $delayed['image'],
                'is_read' => 0,
                'created_at' => $now - 5400,
                'read_at' => null,
            ];
        }

        $promoProduct = $productAt(2);
        $items[] = [
            'user_id' => $userId,
            'type' => 'promo',
            'title' => 'Выгодное предложение недели',
            'body' => 'Скидки до 30% на электронику, товары для дома и красоты. Успейте выбрать то, что давно хотели, по приятной цене — предложение ограничено.',
            'action_label' => 'Смотреть предложения',
            'action_url' => '/catalog',
            'image_url' => $promoProduct['image'],
            'is_read' => 0,
            'created_at' => $now - 14400,
            'read_at' => null,
        ];

        if (isset($orders[2])) {
            $transit = $orders[2];
            $items[] = [
                'user_id' => $userId,
                'type' => 'order',
                'title' => 'Заказ № ' . $transit['id'] . ' в пути в пункт выдачи',
                'body' => 'Ваш заказ «' . $transit['product_name'] . '» направлен в пункт выдачи T-MARKET. Сообщим, когда он поступит и можно будет забрать.',
                'action_label' => 'Отследить заказ',
                'action_url' => '/orders#order-' . $transit['id'],
                'image_url' => $transit['image'],
                'is_read' => 1,
                'created_at' => $now - 86400,
                'read_at' => $now - 85000,
            ];
        } else {
            $transit = $productAt(3);
            $items[] = [
                'user_id' => $userId,
                'type' => 'order',
                'title' => 'Заказ в пути в пункт выдачи',
                'body' => 'Ваш заказ «' . $transit['name'] . '» направлен в пункт выдачи T-MARKET. Сообщим, когда он поступит и можно будет забрать.',
                'action_label' => 'Отследить заказ',
                'action_url' => '/orders',
                'image_url' => $transit['image'],
                'is_read' => 1,
                'created_at' => $now - 86400,
                'read_at' => $now - 85000,
            ];
        }

        $promoSecond = $productAt(4);
        $items[] = [
            'user_id' => $userId,
            'type' => 'promo',
            'title' => 'Бесплатная доставка от 5 000 KGS',
            'body' => 'Соберите заказ на сумму от 5 000 KGS и получите бесплатную доставку по городу. Успейте порадовать себя и близких — предложение действует до конца недели.',
            'action_label' => 'Выбрать товары',
            'action_url' => '/catalog',
            'image_url' => $promoSecond['image'],
            'is_read' => 1,
            'created_at' => $now - 172800,
            'read_at' => $now - 170000,
        ];

        $greeting = $userName !== '' ? 'Здравствуйте, ' . $userName . '!' : 'Здравствуйте!';
        $items[] = [
            'user_id' => $userId,
            'type' => 'system',
            'title' => 'Добро пожаловать в T-MARKET',
            'body' => $greeting . ' Теперь вам доступны статусы доставки, выгодные предложения и важные уведомления по заказам. Спасибо, что выбираете T-MARKET.',
            'action_label' => 'Перейти в каталог',
            'action_url' => '/catalog',
            'image_url' => null,
            'is_read' => 1,
            'created_at' => $now - 432000,
            'read_at' => $now - 430000,
        ];

        DB::table('user_notifications')->insert($items);
    }

    private function firstImage($raw): string
    {
        $images = json_decode((string) ($raw ?? '[]'), true);
        if (is_string($images)) {
            $images = json_decode($images, true);
        }

        if (is_array($images) && count($images) > 0) {
            $first = trim((string) reset($images));
            if ($first !== '') {
                return str_starts_with($first, 'http') || str_starts_with($first, '/')
                    ? $first
                    : '/' . $first;
            }
        }

        return '/image/TestProductImg/product-test.png';
    }
}
