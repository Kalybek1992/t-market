<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
        });

        Schema::create('districts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('region_id')->index();
            $table->string('name');
            $table->decimal('prise_delivery', 10, 2)->default(0);
            $table->tinyInteger('status')->default(1);
        });

        Schema::create('buyer_users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('token', 64)->unique();
            $table->string('password');
            $table->unsignedInteger('region_id')->nullable()->index();
            $table->unsignedInteger('district_id')->nullable()->index();
            $table->string('address')->nullable();
            $table->string('phone', 32)->unique();
            $table->unsignedBigInteger('created_at')->nullable();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('name_ru');
            $table->string('svg')->nullable();
            $table->tinyInteger('status')->default(1);
        });

        Schema::create('subcategories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id')->index();
            $table->string('name');
        });

        Schema::create('product_types', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('subcategory_id')->index();
            $table->string('name');
        });

        Schema::create('user_shop', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->index();
            $table->string('shop_name');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('quantity')->default(0);
            $table->unsignedInteger('shop_id')->nullable()->index();
            $table->unsignedInteger('type_id')->nullable()->index();
            $table->unsignedInteger('subcategories')->nullable()->index();
            $table->unsignedInteger('types')->nullable()->index();
            $table->integer('sort_order')->default(0);
            $table->unsignedBigInteger('created_at')->nullable();
        });

        DB::statement('ALTER TABLE products ADD FULLTEXT products_name_fulltext (name)');
        DB::statement('ALTER TABLE products ADD FULLTEXT products_name_description_fulltext (name, description)');

        Schema::create('product_ratings', function (Blueprint $table) {
            $table->unsignedInteger('product_id')->primary();
            $table->decimal('rating', 3, 2)->default(0);
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->unsignedInteger('product_id')->primary();
            $table->longText('image_urls')->nullable();
        });

        Schema::create('product_videos', function (Blueprint $table) {
            $table->unsignedInteger('product_id')->primary();
            $table->string('video_url', 500)->nullable();
        });

        Schema::create('product_attributes', function (Blueprint $table) {
            $table->unsignedInteger('product_id')->primary();
            $table->longText('attributes')->nullable();
        });

        Schema::create('baskets', function (Blueprint $table) {
            $table->increments('id');
            $table->string('basket_id', 64)->unique();
            $table->unsignedBigInteger('created_at')->nullable();
            $table->unsignedBigInteger('updated_at')->nullable();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('basket_id')->index();
            $table->unsignedInteger('product_id')->index();
            $table->integer('quantity')->default(1);
            $table->longText('product_attributes')->nullable();
            $table->unsignedBigInteger('created_at')->nullable();

            $table->unique(['basket_id', 'product_id']);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->index();
            $table->unsignedInteger('product_id')->index();
            $table->integer('quantity')->default(1);
            $table->tinyInteger('status')->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->longText('product_attributes')->nullable();
            $table->unsignedBigInteger('created_at')->nullable()->index();
        });

        Schema::create('cart_items_order', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('orders_id')->index();
            $table->unsignedInteger('basket_id')->nullable();
            $table->unsignedInteger('product_id')->index();
            $table->integer('quantity')->default(1);
            $table->longText('product_attributes')->nullable();
            $table->unsignedBigInteger('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items_order');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('baskets');
        Schema::dropIfExists('product_attributes');
        Schema::dropIfExists('product_videos');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_ratings');
        Schema::dropIfExists('products');
        Schema::dropIfExists('user_shop');
        Schema::dropIfExists('product_types');
        Schema::dropIfExists('subcategories');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('buyer_users');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('regions');
    }
};
