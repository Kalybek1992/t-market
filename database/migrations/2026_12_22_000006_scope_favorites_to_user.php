<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('favorites')) {
            return;
        }

        // Remove duplicate favorites per account/product, keeping the newest row.
        DB::statement(
            'DELETE f1 FROM favorites f1 '
            . 'INNER JOIN favorites f2 '
            . 'ON f1.user_id = f2.user_id AND f1.product_id = f2.product_id AND f1.id < f2.id '
            . 'WHERE f1.user_id IS NOT NULL'
        );

        // Authorized favorites no longer use sha1(User-Agent); keep a stable per-user key.
        DB::table('favorites')
            ->whereNotNull('user_id')
            ->update(['fingerprint' => DB::raw("CONCAT('user:', user_id)")]);
    }

    public function down(): void
    {
        // Legacy per-browser fingerprints of authorized users cannot be restored reliably.
    }
};
