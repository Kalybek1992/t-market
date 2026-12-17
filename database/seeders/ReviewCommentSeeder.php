<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewCommentSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('product_review_comments')->exists()) {
            return;
        }

        $productIds = DB::table('products')->orderBy('id')->pluck('id');
        if ($productIds->isEmpty()) {
            return;
        }

        $authors = [
            'Айгуль Т.', 'Нурлан А.', 'Асель К.', 'Эрмек Б.', 'Жанара С.',
            'Тимур М.', 'Алина В.', 'Бакыт Ж.', 'Гульнара О.', 'Данияр Н.',
            'Аида Р.', 'Мирбек Э.',
        ];

        $rootTexts = [
            'Спасибо за подробный отзыв! Тоже присматриваюсь к этому товару.',
            'Подтверждаю, заказ пришёл в хорошем состоянии, всё понравилось.',
            'Полезный отзыв, спасибо! Многое для себя отметил.',
            'У меня был похожий опыт — заказывал здесь, всё прошло отлично.',
            'Спасибо, что поделились! Теперь точно определился с выбором.',
            'Хороший выбор, тоже доволен покупкой.',
            'Присоединяюсь к отзыву, качество действительно радует.',
            'Быстро всё оформили и доставили, рекомендую.',
            'Спасибо за честный отзыв, было интересно почитать.',
            'Тоже заказывал для себя — впечатления только положительные.',
        ];

        $replyTexts = [
            'Да, упаковка была целой, всё пришло без повреждений.',
            'Спасибо! Рад, что отзыв оказался полезным.',
            'Согласен, тоже остался доволен заказом.',
            'У меня получилось оформить всё за пару минут, менеджер быстро ответил.',
            'Спасибо за вопрос — да, товар полностью соответствует описанию.',
            'Тоже рекомендую, покупка себя оправдала.',
        ];

        $now = time();

        foreach ($productIds as $productId) {
            $productId = (int) $productId;
            $reviews = product_reviews($productId);

            foreach ($reviews as $reviewIndex => $review) {
                $count = max(1, (int) ($review['comments'] ?? 1));
                $reviewTs = strtotime((string) ($review['date'] ?? '')) ?: ($now - 86400);
                $rootIds = [];

                for ($j = 0; $j < $count; $j++) {
                    $isReply = ($j === $count - 1 && $count >= 3 && !empty($rootIds));
                    $author = $authors[($productId * 5 + $reviewIndex * 3 + $j * 2) % count($authors)];
                    $textSource = $isReply ? $replyTexts : $rootTexts;
                    $text = $textSource[($productId * 3 + $reviewIndex * 5 + $j * 2) % count($textSource)];

                    $createdAt = min(
                        $now - 1800,
                        $reviewTs + (($j + 1) * 6 + ($productId % 5)) * 3600
                    );

                    $parentId = $isReply ? $rootIds[0] : null;
                    $id = DB::table('product_review_comments')->insertGetId([
                        'product_id' => $productId,
                        'review_index' => (int) $reviewIndex,
                        'parent_id' => $parentId,
                        'author_name' => $author,
                        'text' => $text,
                        'created_at' => $createdAt,
                    ]);

                    if (!$isReply) {
                        $rootIds[] = $id;
                    }
                }
            }
        }
    }
}
