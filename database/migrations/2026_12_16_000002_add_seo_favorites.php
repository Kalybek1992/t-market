<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'slug')) {
                $table->string('slug')->nullable()->index()->after('name');
            }
        });

        Schema::table('product_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('product_categories', 'slug')) {
                $table->string('slug')->nullable()->index()->after('name_ru');
            }
        });

        Schema::table('subcategories', function (Blueprint $table) {
            if (!Schema::hasColumn('subcategories', 'slug')) {
                $table->string('slug')->nullable()->index()->after('name');
            }
        });

        Schema::table('product_types', function (Blueprint $table) {
            if (!Schema::hasColumn('product_types', 'slug')) {
                $table->string('slug')->nullable()->index()->after('name');
            }
        });

        if (!Schema::hasTable('favorites')) {
            Schema::create('favorites', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('user_id')->nullable()->index();
                $table->string('fingerprint', 64)->index();
                $table->unsignedInteger('product_id')->index();
                $table->unsignedBigInteger('created_at')->nullable();
                $table->unique(['fingerprint', 'product_id']);
            });
        }

        $this->backfillSlugs();
    }

    private function backfillSlugs(): void
    {
        $usedCategorySlugs = [];
        foreach (DB::table('product_categories')->get() as $category) {
            $base = $category->svg ? pathinfo($category->svg, PATHINFO_FILENAME) : null;
            $slug = Str::slug($base ?: ($category->name_ru ?: $category->name));
            if ($slug === '') {
                $slug = 'category-' . $category->id;
            }
            if (in_array($slug, $usedCategorySlugs, true)) {
                $slug .= '-' . $category->id;
            }
            $usedCategorySlugs[] = $slug;
            DB::table('product_categories')->where('id', $category->id)->update(['slug' => $slug]);
        }

        foreach (DB::table('subcategories')->get() as $subcategory) {
            $slug = Str::slug($subcategory->name) ?: 'subcategory-' . $subcategory->id;
            DB::table('subcategories')->where('id', $subcategory->id)->update(['slug' => $slug]);
        }

        foreach (DB::table('product_types')->get() as $type) {
            $slug = Str::slug($type->name) ?: 'type-' . $type->id;
            DB::table('product_types')->where('id', $type->id)->update(['slug' => $slug]);
        }

        $usedProductSlugs = [];
        foreach (DB::table('products')->get() as $product) {
            $slug = Str::slug($product->name);
            if ($slug === '') {
                $slug = 'product-' . $product->id;
            }
            if (in_array($slug, $usedProductSlugs, true)) {
                $slug .= '-' . $product->id;
            }
            $usedProductSlugs[] = $slug;
            DB::table('products')->where('id', $product->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');

        Schema::table('product_types', function (Blueprint $table) {
            if (Schema::hasColumn('product_types', 'slug')) {
                $table->dropColumn('slug');
            }
        });
        Schema::table('subcategories', function (Blueprint $table) {
            if (Schema::hasColumn('subcategories', 'slug')) {
                $table->dropColumn('slug');
            }
        });
        Schema::table('product_categories', function (Blueprint $table) {
            if (Schema::hasColumn('product_categories', 'slug')) {
                $table->dropColumn('slug');
            }
        });
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'slug')) {
                $table->dropColumn('slug');
            }
        });
    }
};
