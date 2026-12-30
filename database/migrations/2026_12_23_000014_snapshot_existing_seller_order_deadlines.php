<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders') || !Schema::hasTable('products') || !Schema::hasTable('user_shop')) {
            return;
        }

        DB::table('orders as o')
            ->join('products as p', 'p.id', '=', 'o.product_id')
            ->leftJoin('user_shop as s', 's.id', '=', 'p.shop_id')
            ->where(function ($query) {
                $query->whereNull('o.seller_promised_ship_at')
                    ->orWhereNull('o.seller_promised_delivery_at');
            })
            ->update([
                'o.seller_promised_ship_at' => DB::raw('COALESCE(o.seller_promised_ship_at, COALESCE(o.created_at, UNIX_TIMESTAMP()) + (COALESCE(p.processing_days, s.processing_days, 2) * 86400))'),
                'o.seller_promised_delivery_at' => DB::raw('COALESCE(o.seller_promised_delivery_at, COALESCE(o.created_at, UNIX_TIMESTAMP()) + ((COALESCE(p.processing_days, s.processing_days, 2) + COALESCE(s.delivery_days, 7)) * 86400))'),
            ]);
    }

    public function down(): void
    {
        // The snapshot is historical data. Rolling this migration back would erase
        // valid deadlines, so keep the values already written.
    }
};
