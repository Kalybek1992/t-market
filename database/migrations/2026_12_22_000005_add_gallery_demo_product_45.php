<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PRODUCT_ID = 45;
    private const VIDEO_URL = '/videos/products/product-45.mp4';
    private const NEW_IMAGES = [
        '/image/products/product-45-01.jpg',
        '/image/products/product-45-02.jpg',
        '/image/products/product-45-03.jpg',
        '/image/products/product-45-04.jpg',
        '/image/products/product-45-05.jpg',
        '/image/products/product-45-06.jpg',
        '/image/products/product-45-07.jpg',
        '/image/products/product-45-08.jpg',
        '/image/products/product-45-09.jpg',
        '/image/products/product-45-10.jpg',
    ];
    private const OLD_IMAGES = [
        '/image/products/product-45.jpg',
        '/image/products/product-59.jpg',
        '/image/products/product-97.jpg',
        '/image/products/product-48.jpg',
    ];

    public function up(): void
    {
        if (!DB::table('products')->where('id', self::PRODUCT_ID)->exists()) {
            return;
        }

        if (Schema::hasTable('product_images')) {
            DB::table('product_images')->updateOrInsert(
                ['product_id' => self::PRODUCT_ID],
                ['image_urls' => json_encode(self::NEW_IMAGES, JSON_UNESCAPED_SLASHES)]
            );
        }

        if (Schema::hasTable('product_videos')) {
            DB::table('product_videos')->updateOrInsert(
                ['product_id' => self::PRODUCT_ID],
                ['video_url' => self::VIDEO_URL]
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('product_images')) {
            DB::table('product_images')
                ->where('product_id', self::PRODUCT_ID)
                ->update(['image_urls' => json_encode(self::OLD_IMAGES, JSON_UNESCAPED_SLASHES)]);
        }

        if (Schema::hasTable('product_videos')) {
            DB::table('product_videos')
                ->where('product_id', self::PRODUCT_ID)
                ->where('video_url', self::VIDEO_URL)
                ->delete();
        }
    }
};
