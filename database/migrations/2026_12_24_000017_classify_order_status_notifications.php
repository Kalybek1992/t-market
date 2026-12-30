<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_notifications')) {
            return;
        }

        DB::table('user_notifications')
            ->where('type', 'order')
            ->whereIn('title', [
                'Подтверждён продавцом',
                'Собирается',
                'Передан в доставку',
                'В пункте выдачи',
                'Получен покупателем',
                'Отменён',
                'Заказ в обработке',
                'Заказ обработан продавцом',
                'Заказ оплачен',
                'Заказ в пути',
            ])
            ->update(['type' => 'order_status']);
    }

    public function down(): void
    {
        if (!Schema::hasTable('user_notifications')) {
            return;
        }

        DB::table('user_notifications')
            ->where('type', 'order_status')
            ->update(['type' => 'order']);
    }
};
