<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_status_history')) {
            Schema::create('order_status_history', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('order_id')->index();
                $table->unsignedInteger('user_id')->index();
                $table->tinyInteger('status')->default(0);
                $table->unsignedBigInteger('changed_at')->default(0);
            });
        }

        // Заполняем историю для существующих заказов: фиксируем текущий статус на дату оформления.
        $rows = DB::table('orders')
            ->select(['id', 'user_id', 'status', 'created_at'])
            ->orderBy('id')
            ->get();

        foreach ($rows as $row) {
            $exists = DB::table('order_status_history')
                ->where('order_id', (int) $row->id)
                ->exists();
            if ($exists) {
                continue;
            }

            DB::table('order_status_history')->insert([
                'order_id' => (int) $row->id,
                'user_id' => (int) $row->user_id,
                'status' => (int) ($row->status ?? 0),
                'changed_at' => (int) ($row->created_at ?? time()),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_history');
    }
};
