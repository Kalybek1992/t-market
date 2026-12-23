<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'status')) {
                $table->tinyInteger('status')->default(1)->after('quantity');
            }
            if (!Schema::hasColumn('products', 'deleted_at')) {
                $table->unsignedBigInteger('deleted_at')->default(0)->after('status');
            }
        });

        try {
            $indexes = collect(Schema::getIndexes('products'))->pluck('name')->all();
            if (!in_array('products_status_deleted_at_index', $indexes, true)) {
                Schema::table('products', function (Blueprint $table) {
                    $table->index(['status', 'deleted_at'], 'products_status_deleted_at_index');
                });
            }
        } catch (\Throwable $e) {
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        try {
            Schema::table('products', function (Blueprint $table) {
                $table->dropIndex('products_status_deleted_at_index');
            });
        } catch (\Throwable $e) {
        }

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'deleted_at')) {
                $table->dropColumn('deleted_at');
            }
            if (Schema::hasColumn('products', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
