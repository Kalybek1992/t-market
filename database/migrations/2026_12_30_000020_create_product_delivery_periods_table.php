<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_delivery_periods')) {
            Schema::create('product_delivery_periods', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('product_id')->unique();
                $table->unsignedTinyInteger('min_days')->default(2);
                $table->unsignedTinyInteger('max_days')->default(7);
                $table->timestamps();
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            });
        }

        if (Schema::hasTable('products')) {
            $now = now();
            DB::table('products')
                ->select(['id'])
                ->orderBy('id')
                ->chunkById(500, function ($products) use ($now) {
                    $rows = [];
                    foreach ($products as $product) {
                        $rows[] = [
                            'product_id' => (int) $product->id,
                            'min_days' => 2,
                            'max_days' => 7,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                    if ($rows !== []) {
                        DB::table('product_delivery_periods')->insertOrIgnore($rows);
                    }
                });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_delivery_periods');
    }
};
