<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_notifications')) {
            Schema::create('user_notifications', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('user_id');
                $table->string('type', 24)->default('system');
                $table->string('title', 180);
                $table->text('body');
                $table->string('action_label', 80)->nullable();
                $table->string('action_url', 255)->nullable();
                $table->string('image_url', 255)->nullable();
                $table->tinyInteger('is_read')->default(0);
                $table->unsignedBigInteger('created_at')->nullable();
                $table->unsignedBigInteger('read_at')->nullable();

                $table->index(['user_id', 'is_read'], 'un_user_read_idx');
                $table->index(['user_id', 'created_at'], 'un_user_created_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
