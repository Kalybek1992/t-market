<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SellerDemoSeeder extends Seeder
{
    public function run(): void
    {
        $phone = '700000015';
        $user = DB::table('buyer_users')->where('phone', $phone)->first();
        $userData = [
            'name' => 'T-MARKET Продавец',
            'password' => Hash::make('TMarketSeller26!'),
            'account_type' => 'seller',
            'region_id' => 8,
            'district_id' => 42,
            'address' => 'г. Бишкек',
        ];
        if (Schema::hasColumn('buyer_users', 'support_operator')) {
            $userData['support_operator'] = true;
        }

        if ($user) {
            DB::table('buyer_users')->where('id', $user->id)->update($userData);
            $userId = (int) $user->id;
        } else {
            $userId = (int) DB::table('buyer_users')->insertGetId($userData + [
                'phone' => $phone,
                'token' => bin2hex(random_bytes(16)),
                'created_at' => time(),
            ]);
        }

        if (trim((string) DB::table('buyer_users')->where('id', $userId)->value('token')) === '') {
            DB::table('buyer_users')->where('id', $userId)->update([
                'token' => bin2hex(random_bytes(16)),
            ]);
        }

        $otherUserUpdate = ['account_type' => 'buyer'];
        if (Schema::hasColumn('buyer_users', 'support_operator')) {
            $otherUserUpdate['support_operator'] = false;
        }
        DB::table('buyer_users')->where('id', '<>', $userId)->update($otherUserUpdate);

        $ownedShop = DB::table('user_shop')->where('user_id', $userId)->first();
        $officialShop = DB::table('user_shop')
            ->where('shop_name', 'T-MARKET Официальный')
            ->orderBy('id')
            ->first();
        $shop = $ownedShop ?: $officialShop;

        if ($shop) {
            $shopId = (int) $shop->id;
            DB::table('user_shop')->where('id', $shopId)->update([
                'user_id' => $userId,
                'shop_name' => 'T-MARKET Официальный',
            ]);
        } else {
            $shopData = [
                'user_id' => $userId,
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
                'seller_user_id' => $userId,
                'shop_id' => $shopId,
            ]);
        }

        DB::table('user_shop')->where('id', '<>', $shopId)->delete();
    }
}
