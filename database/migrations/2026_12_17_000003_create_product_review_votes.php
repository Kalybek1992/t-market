<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_review_votes')) {
            Schema::create('product_review_votes', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('product_id');
                $table->unsignedSmallInteger('review_index')->default(0);
                $table->unsignedInteger('user_id');
                $table->tinyInteger('vote');
                $table->unsignedBigInteger('created_at')->nullable();
                $table->unsignedBigInteger('updated_at')->nullable();

                $table->unique(['product_id', 'review_index', 'user_id'], 'prv_product_review_user_unique');
                $table->index(['product_id', 'review_index'], 'prv_product_review_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_review_votes');
    }
};
