<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')
            || !Schema::hasColumn('orders', 'seller_status')
            || !Schema::hasColumn('orders', 'status')) {
            return;
        }

        $orders = DB::table('orders')
            ->where('seller_status', 5)
            ->where('status', 3)
            ->get(['id', 'user_id', 'seller_status_updated_at', 'created_at']);

        foreach ($orders as $order) {
            DB::table('orders')->where('id', (int) $order->id)->update(['status' => 5]);

            if (Schema::hasTable('order_status_history')
                && !DB::table('order_status_history')->where('order_id', (int) $order->id)->where('status', 5)->exists()) {
                DB::table('order_status_history')->insert([
                    'order_id' => (int) $order->id,
                    'user_id' => (int) $order->user_id,
                    'status' => 5,
                    'changed_at' => (int) ($order->seller_status_updated_at ?: $order->created_at ?: time()),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('orders')
            || !Schema::hasColumn('orders', 'seller_status')
            || !Schema::hasColumn('orders', 'status')) {
            return;
        }

        DB::table('orders')->where('seller_status', 5)->where('status', 5)->update(['status' => 3]);
        if (Schema::hasTable('order_status_history')) {
            DB::table('order_status_history')->where('status', 5)->whereIn(
                'order_id',
                DB::table('orders')->where('seller_status', 5)->select('id')
            )->delete();
        }
    }
};
