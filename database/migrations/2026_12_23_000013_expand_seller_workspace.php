<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user_shop')) {
            Schema::table('user_shop', function (Blueprint $table) {
                if (!Schema::hasColumn('user_shop', 'shop_phone')) {
                    $table->string('shop_phone', 32)->nullable();
                }
                if (!Schema::hasColumn('user_shop', 'telegram_chat_id')) {
                    $table->string('telegram_chat_id', 64)->nullable();
                }
                if (!Schema::hasColumn('user_shop', 'processing_days')) {
                    $table->unsignedTinyInteger('processing_days')->default(2);
                }
                if (!Schema::hasColumn('user_shop', 'delivery_days')) {
                    $table->unsignedTinyInteger('delivery_days')->default(7);
                }
                if (!Schema::hasColumn('user_shop', 'updated_at')) {
                    $table->unsignedBigInteger('updated_at')->nullable();
                }
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'processing_days')) {
                    $table->unsignedTinyInteger('processing_days')->nullable();
                }
                if (!Schema::hasColumn('products', 'sale_price')) {
                    $table->decimal('sale_price', 12, 2)->nullable();
                }
                if (!Schema::hasColumn('products', 'sale_starts_at')) {
                    $table->unsignedBigInteger('sale_starts_at')->nullable();
                }
                if (!Schema::hasColumn('products', 'sale_ends_at')) {
                    $table->unsignedBigInteger('sale_ends_at')->nullable();
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'seller_status')) {
                    $table->unsignedTinyInteger('seller_status')->default(0);
                }
                if (!Schema::hasColumn('orders', 'seller_promised_ship_at')) {
                    $table->unsignedBigInteger('seller_promised_ship_at')->nullable();
                }
                if (!Schema::hasColumn('orders', 'seller_promised_delivery_at')) {
                    $table->unsignedBigInteger('seller_promised_delivery_at')->nullable();
                }
                if (!Schema::hasColumn('orders', 'seller_status_updated_at')) {
                    $table->unsignedBigInteger('seller_status_updated_at')->nullable();
                }
            });

            DB::table('orders')->where('status', 1)->where('seller_status', 0)->update(['seller_status' => 2]);
            DB::table('orders')->where('status', 2)->where('seller_status', 0)->update(['seller_status' => 3]);
            DB::table('orders')->where('status', 3)->where('seller_status', 0)->update(['seller_status' => 4]);
            DB::table('orders')->where('status', 4)->where('seller_status', 0)->update(['seller_status' => 6]);
        }

        if (!Schema::hasTable('seller_notifications')) {
            Schema::create('seller_notifications', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('seller_user_id')->index();
                $table->unsignedInteger('shop_id')->index();
                $table->unsignedInteger('order_id')->nullable()->index();
                $table->string('type', 32)->default('order');
                $table->string('title', 180);
                $table->text('body');
                $table->tinyInteger('is_read')->default(0);
                $table->unsignedBigInteger('created_at')->nullable();
                $table->unsignedBigInteger('read_at')->nullable();
                $table->index(['seller_user_id', 'is_read', 'created_at'], 'sn_seller_read_created_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_notifications');

        foreach (['orders' => ['seller_status', 'seller_promised_ship_at', 'seller_promised_delivery_at', 'seller_status_updated_at'],
                  'products' => ['processing_days', 'sale_price', 'sale_starts_at', 'sale_ends_at'],
                  'user_shop' => ['shop_phone', 'telegram_chat_id', 'processing_days', 'delivery_days', 'updated_at']] as $tableName => $columns) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            foreach ($columns as $columnName) {
                if (Schema::hasColumn($tableName, $columnName)) {
                    Schema::table($tableName, fn (Blueprint $table) => $table->dropColumn($columnName));
                }
            }
        }
    }
};
