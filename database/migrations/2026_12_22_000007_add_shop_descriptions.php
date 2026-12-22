<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const DESCRIPTIONS = [
        1 => 'Официальный магазин T-MARKET: электроника, товары для дома, одежда, детские товары, спорт, авто и всё для повседневных покупок.',
        2 => 'Магазин техники и электроники: смартфоны, планшеты, ноутбуки, аудио, гаджеты и аксессуары для работы и учёбы.',
        3 => 'Товары для дома и уюта: мебель, текстиль, посуда, декор и всё, что помогает обустроить комфортное пространство.',
        4 => 'Цифровая и бытовая техника: компьютеры, периферия, телевизоры, умные устройства и современная электроника.',
        5 => 'Товары на каждый день для всей семьи: одежда, товары для дома, красоты, спорта и повседневных покупок.',
        6 => 'Электроника и гаджеты: смартфоны, умные часы, аудиотехника, аксессуары и устройства для современного образа жизни.',
        7 => 'Детские товары: игрушки, конструкторы, товары для малышей, детский текстиль и всё для развития и творчества.',
        8 => 'Красота и здоровье: косметика, средства ухода, парфюмерия и аксессуары для ежедневного ухода за собой.',
        9 => 'Товары для автомобиля: автоаксессуары, инструменты, автохимия и всё для ухода за машиной и комфортных поездок.',
        10 => 'Зоотовары для домашних питомцев: корма, аксессуары, игрушки, средства ухода и всё для заботы о животных.',
        11 => 'Спорт и активный отдых: тренажёры и инвентарь, спортивная одежда и обувь, товары для тренировок и путешествий.',
        12 => 'Товары для дома, сада и дачи: растения, кашпо, садовый инвентарь, декор и сезонные товары для уютного участка.',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('user_shop')) {
            return;
        }

        if (!Schema::hasColumn('user_shop', 'description')) {
            Schema::table('user_shop', function (Blueprint $table) {
                $table->text('description')->nullable()->after('shop_name');
            });
        }

        foreach (self::DESCRIPTIONS as $shopId => $description) {
            if (DB::table('user_shop')->where('id', $shopId)->exists()) {
                DB::table('user_shop')->where('id', $shopId)->update([
                    'description' => $description,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('user_shop') && Schema::hasColumn('user_shop', 'description')) {
            Schema::table('user_shop', function (Blueprint $table) {
                $table->dropColumn('description');
            });
        }
    }
};
