<?php

namespace App\Project\LogicPdoModel;

use App\Project\Connectors\PdoConnector;
use App\Project\Models\Favorites;
use App\Project\Models\Products;

class FavoritesLM
{
    public static function toggle(int $userId, int $productId): array
    {
        if ($userId <= 0) {
            return [
                'favorited' => false,
                'count' => 0,
            ];
        }

        $build = Favorites::newQueryBuilder()
            ->select(['id'])
            ->where([
                'user_id = ?' => $userId,
                'product_id = ?' => $productId,
            ]);
        $existingRows = PdoConnector::execute($build) ?: [];

        if ($existingRows) {
            foreach ($existingRows as $existing) {
                $delete = Favorites::newQueryBuilder()
                    ->delete()
                    ->where(['id = ?' => $existing->id])
                    ->limit(1);
                PdoConnector::execute($delete);
            }
            $favorited = false;
        } else {
            Favorites::insert([
                'user_id' => $userId,
                'fingerprint' => 'user:' . $userId,
                'product_id' => $productId,
                'created_at' => time(),
            ]);
            $favorited = true;
        }

        return [
            'favorited' => $favorited,
            'count' => self::count($userId),
        ];
    }

    public static function count(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        $build = Favorites::newQueryBuilder()
            ->select(['COUNT(favorites.id) as count'])
            ->where([
                'user_id = ?' => $userId,
            ]);

        $result = PdoConnector::execute($build)[0] ?? null;

        return (int) ($result->count ?? 0);
    }

    public static function getProductIds(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $build = Favorites::newQueryBuilder()
            ->select(['product_id'])
            ->where([
                'user_id = ?' => $userId,
            ]);

        $rows = PdoConnector::execute($build) ?: [];

        return array_values(array_unique(array_map(static fn ($row) => (int) $row->product_id, $rows)));
    }

    public static function getFavorites(int $userId, int $limit = 100, int $offset = 0): array
    {
        if ($userId <= 0) {
            return [];
        }

        $build = Products::newQueryBuilder()
            ->select([
                'products.*',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
                'pa.attributes as attributes',
                'f.id as favorite_id',
            ])
            ->innerJoin('favorites f')
            ->on([
                'f.product_id = products.id',
                'f.user_id = ?' => $userId,
            ])
            ->leftJoin('product_ratings pr')
            ->on([
                'pr.product_id = products.id',
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = products.id',
            ])
            ->leftJoin('product_attributes pa')
            ->on([
                'pa.product_id = products.id',
            ])
            ->where([
                'products.status = ?' => 1,
                'products.deleted_at = ?' => 0,
            ])
            ->orderBy('f.id', 'DESC')
            ->limit($limit);

        if ($offset > 0) {
            $build->offset($offset);
        }

        return PdoConnector::execute($build) ?: [];
    }
}
