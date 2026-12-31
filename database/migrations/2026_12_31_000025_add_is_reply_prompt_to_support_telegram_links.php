<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('support_telegram_links')
            && !Schema::hasColumn('support_telegram_links', 'is_reply_prompt')) {
            Schema::table('support_telegram_links', function (Blueprint $table) {
                $table->boolean('is_reply_prompt')->default(false)->after('support_message_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('support_telegram_links')
            && Schema::hasColumn('support_telegram_links', 'is_reply_prompt')) {
            Schema::table('support_telegram_links', function (Blueprint $table) {
                $table->dropColumn('is_reply_prompt');
            });
        }
    }
};
