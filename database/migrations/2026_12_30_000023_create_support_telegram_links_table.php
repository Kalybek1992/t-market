<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('support_telegram_links')) {
            return;
        }

        Schema::create('support_telegram_links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('conversation_id')->index();
            $table->unsignedBigInteger('support_message_id')->nullable()->index();
            $table->string('telegram_chat_id', 64);
            $table->unsignedBigInteger('telegram_message_id');
            $table->timestamps();

            $table->unique(['telegram_chat_id', 'telegram_message_id'], 'stl_chat_message_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_telegram_links');
    }
};
