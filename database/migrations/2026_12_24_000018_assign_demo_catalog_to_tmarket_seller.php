<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PRODUCT_BACKUP = 'tm_demo_product_shop_backup';
    private const NOTIFICATION_BACKUP = 'tm_demo_seller_notice_backup';

    public function up(): void
    {
        if (!Schema::hasTable('user_shop') || !Schema::hasTable('products')) {
            return;
        }

        $shop = DB::table('user_shop as s')
            ->join('buyer_users as u', 'u.id', '=', 's.user_id')
            ->where('s.shop_name', 'T-MARKET Официальный')
            ->where('u.account_type', 'seller')
            ->orderBy('s.id')
            ->first(['s.id', 's.user_id']);

        if (!$shop) {
            return;
        }

        $shopId = (int) $shop->id;
        $sellerUserId = (int) $shop->user_id;

        if (!Schema::hasTable(self::PRODUCT_BACKUP)) {
            Schema::create(self::PRODUCT_BACKUP, function (Blueprint $table) {
                $table->unsignedInteger('product_id')->primary();
                $table->unsignedInteger('shop_id')->nullable();
            });
        }

        DB::table('products')
            ->where(function ($query) use ($shopId) {
                $query->whereNull('shop_id')->orWhere('shop_id', '<>', $shopId);
            })
            ->select(['id', 'shop_id'])
            ->orderBy('id')
            ->chunkById(200, function ($products) {
                $rows = [];
                foreach ($products as $product) {
                    $rows[] = ['product_id' => (int) $product->id, 'shop_id' => $product->shop_id];
                }
                if ($rows) {
                    DB::table(self::PRODUCT_BACKUP)->insertOrIgnore($rows);
                }
            });

        DB::table('products')->update(['shop_id' => $shopId]);

        if (Schema::hasTable('seller_notifications')) {
            if (!Schema::hasTable(self::NOTIFICATION_BACKUP)) {
                Schema::create(self::NOTIFICATION_BACKUP, function (Blueprint $table) {
                    $table->unsignedInteger('notification_id')->primary();
                    $table->unsignedInteger('seller_user_id');
                    $table->unsignedInteger('shop_id');
                });
            }

            DB::table('seller_notifications')
                ->where(function ($query) use ($sellerUserId, $shopId) {
                    $query->where('seller_user_id', '<>', $sellerUserId)
                        ->orWhere('shop_id', '<>', $shopId);
                })
                ->select(['id', 'seller_user_id', 'shop_id'])
                ->orderBy('id')
                ->chunkById(200, function ($notifications) {
                    $rows = [];
                    foreach ($notifications as $notification) {
                        $rows[] = [
                            'notification_id' => (int) $notification->id,
                            'seller_user_id' => (int) $notification->seller_user_id,
                            'shop_id' => (int) $notification->shop_id,
                        ];
                    }
                    if ($rows) {
                        DB::table(self::NOTIFICATION_BACKUP)->insertOrIgnore($rows);
                    }
                });

            DB::table('seller_notifications')->update([
                'seller_user_id' => $sellerUserId,
                'shop_id' => $shopId,
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable(self::PRODUCT_BACKUP) && Schema::hasTable('products')) {
            DB::table(self::PRODUCT_BACKUP)->orderBy('product_id')->chunk(200, function ($products) {
                foreach ($products as $product) {
                    DB::table('products')->where('id', (int) $product->product_id)->update([
                        'shop_id' => $product->shop_id,
                    ]);
                }
            });
            Schema::dropIfExists(self::PRODUCT_BACKUP);
        }

        if (Schema::hasTable(self::NOTIFICATION_BACKUP) && Schema::hasTable('seller_notifications')) {
            DB::table(self::NOTIFICATION_BACKUP)->orderBy('notification_id')->chunk(200, function ($notifications) {
                foreach ($notifications as $notification) {
                    DB::table('seller_notifications')->where('id', (int) $notification->notification_id)->update([
                        'seller_user_id' => (int) $notification->seller_user_id,
                        'shop_id' => (int) $notification->shop_id,
                    ]);
                }
            });
            Schema::dropIfExists(self::NOTIFICATION_BACKUP);
        }
    }
};
