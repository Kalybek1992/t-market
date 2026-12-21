<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const EXTRA_VIDEO_PRODUCT_ID = 2;
    private const EXTRA_VIDEO_URL = '/videos/products/product-2-2.mp4';

    public function up(): void
    {
        if (!Schema::hasTable('product_videos')) {
            return;
        }

        if (!Schema::hasColumn('product_videos', 'id')) {
            DB::statement('ALTER TABLE product_videos DROP PRIMARY KEY, ADD COLUMN id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST, ADD INDEX product_videos_product_id_index (product_id)');
        }

        if (DB::table('products')->where('id', self::EXTRA_VIDEO_PRODUCT_ID)->exists()) {
            $exists = DB::table('product_videos')
                ->where('product_id', self::EXTRA_VIDEO_PRODUCT_ID)
                ->where('video_url', self::EXTRA_VIDEO_URL)
                ->exists();
            if (!$exists) {
                DB::table('product_videos')->insert([
                    'product_id' => self::EXTRA_VIDEO_PRODUCT_ID,
                    'video_url' => self::EXTRA_VIDEO_URL,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('product_videos')) {
            return;
        }

        DB::table('product_videos')
            ->where('product_id', self::EXTRA_VIDEO_PRODUCT_ID)
            ->where('video_url', self::EXTRA_VIDEO_URL)
            ->delete();

        if (Schema::hasColumn('product_videos', 'id')) {
            try {
                DB::statement('ALTER TABLE product_videos DROP PRIMARY KEY, DROP COLUMN id, ADD PRIMARY KEY (product_id)');
            } catch (\Throwable $e) {
            }
        }
    }
};
