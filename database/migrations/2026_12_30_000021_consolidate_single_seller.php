<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const SELLER_PHONE = '700000015';
    private const SELLER_PASSWORD = 'TMarketSeller26!';

    public function up(): void
    {
        if (!Schema::hasTable('buyer_users') || !Schema::hasTable('user_shop')) {
            return;
        }
        if (DB::table('buyer_users')->count() === 0 && DB::table('user_shop')->count() === 0) {
            return;
        }

        $seller = DB::table('buyer_users')->where('phone', self::SELLER_PHONE)->first();
        $sellerData = [
            'name' => 'T-MARKET Продавец',
            'password' => Hash::make(self::SELLER_PASSWORD),
            'account_type' => 'seller',
        ];
        if (Schema::hasColumn('buyer_users', 'support_operator')) {
            $sellerData['support_operator'] = true;
        }

        if ($seller) {
            DB::table('buyer_users')->where('id', (int) $seller->id)->update($sellerData);
            $sellerId = (int) $seller->id;
        } else {
            $sellerId = (int) DB::table('buyer_users')->insertGetId($sellerData + [
                'phone' => self::SELLER_PHONE,
                'token' => bin2hex(random_bytes(16)),
                'region_id' => 8,
                'district_id' => 42,
                'address' => 'г. Бишкек',
                'created_at' => time(),
            ]);
        }

        if (trim((string) DB::table('buyer_users')->where('id', $sellerId)->value('token')) === '') {
            DB::table('buyer_users')->where('id', $sellerId)->update([
                'token' => bin2hex(random_bytes(16)),
            ]);
        }

        $otherUserUpdate = ['account_type' => 'buyer'];
        if (Schema::hasColumn('buyer_users', 'support_operator')) {
            $otherUserUpdate['support_operator'] = false;
        }
        DB::table('buyer_users')->where('id', '<>', $sellerId)->update($otherUserUpdate);

        $shop = DB::table('user_shop')
            ->where('shop_name', 'T-MARKET Официальный')
            ->orderBy('id')
            ->first();
        if (!$shop) {
            $shop = DB::table('user_shop')->where('user_id', $sellerId)->orderBy('id')->first();
        }

        if ($shop) {
            $shopId = (int) $shop->id;
            DB::table('user_shop')->where('id', $shopId)->update([
                'user_id' => $sellerId,
                'shop_name' => 'T-MARKET Официальный',
            ]);
        } else {
            $shopData = [
                'user_id' => $sellerId,
                'shop_name' => 'T-MARKET Официальный',
            ];
            if (Schema::hasColumn('user_shop', 'processing_days')) {
                $shopData['processing_days'] = 2;
            }
            if (Schema::hasColumn('user_shop', 'delivery_days')) {
                $shopData['delivery_days'] = 7;
            }
            if (Schema::hasColumn('user_shop', 'updated_at')) {
                $shopData['updated_at'] = time();
            }
            $shopId = (int) DB::table('user_shop')->insertGetId($shopData);
        }

        if (Schema::hasTable('products')) {
            DB::table('products')->update(['shop_id' => $shopId]);
        }
        if (Schema::hasTable('seller_notifications')) {
            DB::table('seller_notifications')->update([
                'seller_user_id' => $sellerId,
                'shop_id' => $shopId,
            ]);
        }

        DB::table('user_shop')->where('id', '<>', $shopId)->delete();
    }

    public function down(): void
    {
        // Consolidation of shops and seller accounts is an intentional one-way data migration.
    }
};
