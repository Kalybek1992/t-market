<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Создаёт таблицу реальных отзывов, переносит существующие демо-отзывы
     * (чтобы сохранить комментарии и голоса) и переводит комментарии/голоса
     * на привязку к review_id.
     */
    public function up(): void
    {
        if (!Schema::hasTable('product_reviews')) {
            Schema::create('product_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('product_id');
                $table->unsignedInteger('user_id')->nullable();
                $table->unsignedInteger('order_id')->nullable();
                $table->string('author_name', 100);
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('text');
                $table->unsignedInteger('base_likes')->default(0);
                $table->unsignedInteger('base_dislikes')->default(0);
                $table->boolean('is_demo')->default(false);
                $table->unsignedSmallInteger('legacy_review_index')->nullable();
                $table->unsignedBigInteger('created_at')->nullable();
                $table->unsignedBigInteger('updated_at')->nullable();

                $table->index('product_id', 'pr_product_id_idx');
                $table->index('user_id', 'pr_user_id_idx');
                $table->unique(['product_id', 'user_id'], 'pr_product_user_unique');
            });
        }

        if (Schema::hasTable('product_review_comments') && !Schema::hasColumn('product_review_comments', 'review_id')) {
            Schema::table('product_review_comments', function (Blueprint $table) {
                $table->unsignedBigInteger('review_id')->nullable()->after('review_index');
                $table->index('review_id', 'prc_review_id_idx');
            });
        }

        if (Schema::hasTable('product_review_votes') && !Schema::hasColumn('product_review_votes', 'review_id')) {
            Schema::table('product_review_votes', function (Blueprint $table) {
                $table->unsignedBigInteger('review_id')->nullable()->after('review_index');
                $table->index('review_id', 'prv_review_id_idx');
            });

            try {
                Schema::table('product_review_votes', function (Blueprint $table) {
                    $table->dropUnique('prv_product_review_user_unique');
                });
            } catch (\Throwable $e) {
                // Индекс мог быть уже изменён.
            }

            Schema::table('product_review_votes', function (Blueprint $table) {
                $table->unique(['review_id', 'user_id'], 'prv_review_user_unique');
            });
        }

        if (!Schema::hasTable('products')) {
            return;
        }

        $existingDemo = (int) DB::table('product_reviews')->where('is_demo', 1)->count();
        if ($existingDemo > 0) {
            return;
        }

        $authors = [
            'Айбек Т.', 'Алина К.', 'Нурсултан А.', 'Гульнара С.',
            'Эрмек Ж.', 'Мария В.', 'Данияр О.', 'Асель М.',
            'Тимур Б.', 'Жанара К.', 'Руслан И.', 'Назгуль Э.',
        ];

        $texts = [
            'Товар пришёл вовремя, упаковка целая. Качество полностью соответствует описанию.',
            'Заказал в Бишкеке — доставили быстро, всё проверил. Покупкой доволен.',
            'Хорошее соотношение цены и качества. Магазин отвечал быстро, спасибо за помощь.',
            'Пользуюсь уже неделю, впечатления только положительные. Рекомендую к покупке.',
            'Пришло немного позже, чем ожидал, но само качество хорошее, претензий нет.',
            'Все характеристики совпадают с карточкой товара. Заказ пришёл быстро — удобно.',
            'Отличный вариант за свои деньги. Упаковали аккуратно, ничего не повредилось.',
            'Брал в подарок, получатель остался доволен. Спасибо менеджеру за оперативный ответ.',
            'Внешний вид и качество порадовали, буду заказывать здесь ещё.',
            'Доставка заняла пару дней, менеджер предупредил заранее. Товар как на фото.',
        ];

        $counts = [3, 4, 2, 1];
        $now = time();
        $hasComments = Schema::hasTable('product_review_comments') && Schema::hasColumn('product_review_comments', 'review_id');
        $hasVotes = Schema::hasTable('product_review_votes') && Schema::hasColumn('product_review_votes', 'review_id');

        DB::table('products')->orderBy('id')->select(['id'])->chunkById(100, function ($products) use ($authors, $texts, $counts, $now, $hasComments, $hasVotes) {
            foreach ($products as $product) {
                $productId = (int) $product->id;
                $count = $counts[($productId - 1) % count($counts)];

                for ($i = 0; $i < $count; $i++) {
                    $author = $authors[($productId * 3 + $i * 5) % count($authors)];
                    $text = $texts[($productId * 2 + $i * 3) % count($texts)];
                    $rating = (($productId + $i) % 5 === 0) ? 4 : 5;
                    $daysAgo = 1 + $i * 4 + (($productId + $i) % 3);
                    $createdAt = $now - $daysAgo * 86400;
                    $likes = 18 + (($productId * 7 + $i * 11) % 140);
                    $dislikes = ($productId + $i * 3) % 9;

                    $reviewId = DB::table('product_reviews')->insertGetId([
                        'product_id' => $productId,
                        'user_id' => null,
                        'order_id' => null,
                        'author_name' => $author,
                        'rating' => $rating,
                        'text' => $text,
                        'base_likes' => $likes,
                        'base_dislikes' => $dislikes,
                        'is_demo' => 1,
                        'legacy_review_index' => $i,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);

                    if ($hasComments) {
                        DB::table('product_review_comments')
                            ->where('product_id', $productId)
                            ->where('review_index', $i)
                            ->update(['review_id' => $reviewId]);
                    }

                    if ($hasVotes) {
                        DB::table('product_review_votes')
                            ->where('product_id', $productId)
                            ->where('review_index', $i)
                            ->update(['review_id' => $reviewId]);
                    }
                }
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('product_review_votes') && Schema::hasColumn('product_review_votes', 'review_id')) {
            try {
                Schema::table('product_review_votes', function (Blueprint $table) {
                    $table->dropUnique('prv_review_user_unique');
                });
            } catch (\Throwable $e) {
            }
            Schema::table('product_review_votes', function (Blueprint $table) {
                $table->dropIndex('prv_review_id_idx');
                $table->dropColumn('review_id');
                $table->unique(['product_id', 'review_index', 'user_id'], 'prv_product_review_user_unique');
            });
        }

        if (Schema::hasTable('product_review_comments') && Schema::hasColumn('product_review_comments', 'review_id')) {
            Schema::table('product_review_comments', function (Blueprint $table) {
                $table->dropIndex('prc_review_id_idx');
                $table->dropColumn('review_id');
            });
        }

        Schema::dropIfExists('product_reviews');
    }
};
