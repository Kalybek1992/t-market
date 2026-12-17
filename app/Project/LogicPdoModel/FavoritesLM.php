<?php

namespace App\Project\LogicPdoModel;

use App\Project\Connectors\PdoConnector;
use App\Project\Models\Favorites;
use App\Project\Models\Products;

class FavoritesLM
{
    public static function toggle(string $fingerprint, int $productId, ?int $userId = null): array
    {
        $build = Favorites::newQueryBuilder()
            ->select(['id'])
            ->where([
                'fingerprint =' . "'" . $fingerprint . "'",
                'product_id =' . $productId,
            ])
            ->limit(1);

        $existing = PdoConnector::execute($build)[0] ?? null;

        if ($existing) {
            $delete = Favorites::newQueryBuilder()
                ->delete()
                ->where(['id =' . $existing->id])
                ->limit(1);
            PdoConnector::execute($delete);
            $favorited = false;
        } else {
            Favorites::insert([
                'user_id' => $userId,
                'fingerprint' => $fingerprint,
                'product_id' => $productId,
                'created_at' => time(),
            ]);
            $favorited = true;
        }

        return [
            'favorited' => $favorited,
            'count' => self::count($fingerprint),
        ];
    }

    public static function count(string $fingerprint): int
    {
        $build = Favorites::newQueryBuilder()
            ->select(['COUNT(favorites.id) as count'])
            ->where([
                'fingerprint =' . "'" . $fingerprint . "'",
            ]);

        $result = PdoConnector::execute($build)[0] ?? null;

        return (int) ($result->count ?? 0);
    }

    public static function getProductIds(string $fingerprint): array
    {
        $build = Favorites::newQueryBuilder()
            ->select(['product_id'])
            ->where([
                'fingerprint =' . "'" . $fingerprint . "'",
            ]);

        $rows = PdoConnector::execute($build) ?: [];

        return array_map(static fn ($row) => (int) $row->product_id, $rows);
    }

    public static function getFavorites(string $fingerprint, int $limit = 100): array
    {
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
                'f.product_id = id',
                'f.fingerprint =' . "'" . $fingerprint . "'",
            ])
            ->leftJoin('product_ratings pr')
            ->on([
                'pr.product_id = id',
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = id',
            ])
            ->leftJoin('product_attributes pa')
            ->on([
                'pa.product_id = id',
            ])
            ->orderBy('f.id', 'DESC')
            ->limit($limit);

        return PdoConnector::execute($build) ?: [];
    }
}
