<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->string('placement', 20)->default('main')->index();
                $table->string('code', 100);
                $table->unique(['placement', 'code'], 'banners_placement_code_unique');
                $table->string('template', 50)->nullable();
                $table->string('theme', 30)->default('light');
                $table->string('label', 255)->nullable();
                $table->string('kicker', 255)->nullable();
                $table->string('title', 255);
                $table->string('accent', 255)->nullable();
                $table->text('subtitle')->nullable();
                $table->string('cta_text', 120)->nullable();
                $table->string('cta_url', 500)->nullable();
                $table->string('icon', 50)->nullable();
                $table->unsignedSmallInteger('span')->default(2);
                $table->string('image_desktop', 500)->nullable();
                $table->string('image_mobile', 500)->nullable();
                $table->string('image_alt', 255)->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->unsignedInteger('sort_order')->default(0);
                $table->unsignedBigInteger('starts_at')->nullable();
                $table->unsignedBigInteger('ends_at')->nullable();
                $table->timestamps();
            });
        }

        if ((int) DB::table('banners')->count() > 0) {
            return;
        }

        $now = now();
        $templateMap = [
            'main' => 'main',
            'cargo' => 'cargo',
            'order' => 'order',
            'support' => 'pickup',
        ];
        $imageDefaults = [
            'cargo' => [
                'desktop' => '/image/banners/cargo-desktop.jpg',
                'mobile' => '/image/banners/cargo-mobile.jpg',
                'alt' => 'Коробки с товарами у фургона — карго-доставка товаров из Китая в Кыргызстан до пункта выдачи',
            ],
            'support' => [
                'desktop' => '/image/banners/pickup-desktop.jpg',
                'mobile' => '/image/banners/pickup-mobile.jpg',
                'alt' => 'Покупатель получает заказ — забота о заказе и поддержка T-MARKET',
            ],
        ];

        $rows = [];
        foreach ((array) config('banners.slides', []) as $index => $slide) {
            $code = trim((string) ($slide['id'] ?? ('main-' . ($index + 1))));
            $template = $templateMap[$code] ?? 'generic';
            $images = $imageDefaults[$code] ?? [];
            $rows[] = [
                'placement' => 'main',
                'code' => $code,
                'template' => $template,
                'theme' => (string) ($slide['theme'] ?? 'light'),
                'label' => $slide['label'] ?? null,
                'kicker' => $slide['kicker'] ?? null,
                'title' => (string) ($slide['title'] ?? 'Баннер T-MARKET'),
                'accent' => $slide['accent'] ?? null,
                'subtitle' => $slide['subtitle'] ?? null,
                'cta_text' => $slide['cta'] ?? null,
                'cta_url' => $slide['url'] ?? '/catalog',
                'icon' => null,
                'span' => 2,
                'image_desktop' => $images['desktop'] ?? null,
                'image_mobile' => $images['mobile'] ?? null,
                'image_alt' => $images['alt'] ?? null,
                'is_active' => true,
                'sort_order' => $index + 1,
                'starts_at' => null,
                'ends_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach ((array) config('inline_banners', []) as $index => $banner) {
            $code = trim((string) ($banner['id'] ?? ('inline-' . ($index + 1))));
            $rows[] = [
                'placement' => 'inline',
                'code' => $code,
                'template' => null,
                'theme' => (string) ($banner['theme'] ?? 'light'),
                'label' => null,
                'kicker' => $banner['kicker'] ?? null,
                'title' => (string) ($banner['title'] ?? 'Предложение T-MARKET'),
                'accent' => $banner['accent'] ?? null,
                'subtitle' => $banner['subtitle'] ?? null,
                'cta_text' => $banner['cta'] ?? 'Подробнее',
                'cta_url' => $banner['url'] ?? '/catalog',
                'icon' => $banner['icon'] ?? 'package',
                'span' => max(2, min(3, (int) ($banner['span'] ?? 2))),
                'image_desktop' => null,
                'image_mobile' => null,
                'image_alt' => null,
                'is_active' => true,
                'sort_order' => $index + 1,
                'starts_at' => null,
                'ends_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            DB::table('banners')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
