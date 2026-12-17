<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_review_comments')) {
            Schema::create('product_review_comments', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('product_id')->index();
                $table->unsignedSmallInteger('review_index')->default(0);
                $table->unsignedInteger('parent_id')->nullable()->index();
                $table->string('author_name', 80);
                $table->text('text');
                $table->unsignedBigInteger('created_at')->nullable()->index();

                $table->index(['product_id', 'review_index'], 'prc_product_review_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_review_comments');
    }
};
