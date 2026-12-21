<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const VIDEOS = [
        1 => '/videos/products/product-1.mp4',
        2 => '/videos/products/product-2.mp4',
        3 => '/videos/products/product-3.mp4',
        4 => '/videos/products/product-4.mp4',
        81 => '/videos/products/product-81.mp4',
        175 => '/videos/products/product-175.mp4',
        178 => '/videos/products/product-178.mp4',
        465 => '/videos/products/product-465.mp4',
    ];

    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasTable('product_videos')) {
            return;
        }

        foreach (self::VIDEOS as $productId => $videoUrl) {
            if (!DB::table('products')->where('id', $productId)->exists()) {
                continue;
            }

            DB::table('product_videos')->updateOrInsert(
                ['product_id' => $productId],
                ['video_url' => $videoUrl]
            );
        }
    }

    public function down(): void
    {
        if (!DB::getSchemaBuilder()->hasTable('product_videos')) {
            return;
        }

        foreach (array_keys(self::VIDEOS) as $productId) {
            DB::table('product_videos')
                ->where('product_id', $productId)
                ->where('video_url', 'like', '/videos/products/%')
                ->delete();
        }
    }
};
