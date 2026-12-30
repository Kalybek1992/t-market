<?php


namespace App\Project\LogicPdoModel;

use App\Project\Connectors\PdoConnector;
use App\Project\Models\BuyerUsers;
use App\Project\Models\Products;
use Illuminate\Support\Facades\DB;

/**
 * @DESC Validates email unique in users table
 */
class ProductsLM
{
    public static function setNewProduct($data)
    {

        $build = Products::newQueryBuilder()
            ->insert($data);


        return PdoConnector::execute($build);
    }

    public static function updateRandSortProducts()
    {
        $build = Products::newQueryBuilder()
            ->update(['sort_order = (SELECT new_sort_order FROM (SELECT id, ROW_NUMBER() OVER (ORDER BY RAND()) AS new_sort_order FROM products) AS sorted_products WHERE sorted_products.id = products.id)']);

        return PdoConnector::execute($build);
    }

    public static function getPopularProducts(int $limit = 6): array
    {
        return DB::table('products')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'products.id')
            ->leftJoin('product_ratings as pr', 'pr.product_id', '=', 'products.id')
            ->select(['products.*', 'pi.image_urls as image_urls', 'pr.rating as rating'])
            ->where('products.status', 1)
            ->where('products.deleted_at', 0)
            ->orderByDesc('pr.rating')
            ->orderBy('products.id')
            ->limit($limit)
            ->get()
            ->all();
    }

    public static function getOffsetProducts($offset = 0, $limit = 30)
    {
        $build = Products::newQueryBuilder()
            ->select([
                '*',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
            ])
            ->leftJoin('product_ratings pr')
            ->on([
                'pr.product_id = id'
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = id'
            ])
            ->where([
                'status = ?' => 1,
                'deleted_at = ?' => 0,
            ])
            ->groupBy('products.sort_order')
            ->orderBy('products.sort_order')
            ->limit($limit);

        if ($offset) {
            $build->offset($offset);
        }


        return PdoConnector::execute($build);
    }

    public static function getSearchProducts($search, $offset = 0, $limit = 5)
    {
        return self::getSearchProductsLike($search, $offset, $limit);
    }

    private static function getSearchProductsLike($search, $offset = 0, $limit = 8, $type = null): array
    {
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim((string) $search)) . '%';

        $query = DB::table('products')
            ->where('products.status', 1)
            ->where('products.deleted_at', 0)
            ->leftJoin('product_ratings as pr', 'pr.product_id', '=', 'products.id')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'products.id')
            ->leftJoin('product_types as pt', 'pt.id', '=', 'products.types')
            ->leftJoin('subcategories as s', 's.id', '=', 'products.subcategories')
            ->leftJoin('product_categories as pc', 'pc.id', '=', 'products.type_id')
            ->select(['products.*', 'pi.image_urls as image_urls', 'pr.rating as rating'])
            ->where(function ($query) use ($like) {
                $query->where('products.name', 'like', $like)
                    ->orWhere('products.description', 'like', $like)
                    ->orWhere('products.description_ky', 'like', $like)
                    ->orWhere('pt.name', 'like', $like)
                    ->orWhere('pt.name_ky', 'like', $like)
                    ->orWhere('s.name', 'like', $like)
                    ->orWhere('s.name_ky', 'like', $like)
                    ->orWhere('pc.name', 'like', $like)
                    ->orWhere('pc.name_ky', 'like', $like)
                    ->orWhere('pc.name_ru', 'like', $like);
            });
        if ($type !== null) {
            $query->where('products.types', (int) $type);
        }
        return $query
            ->orderBy('products.sort_order')
            ->limit($limit)
            ->offset($offset)
            ->get()
            ->all();
    }

    public static function getSearchProductsType($search, $type, $offset = 0, $limit = 8)
    {
        return self::getSearchProductsLike($search, $offset, $limit, $type);
    }

    public static function getSearchProductsOffset($search, $offset = 0, $limit = 8)
    {
        return self::getSearchProductsLike($search, $offset, $limit);
    }

    public static function getSearchProductsTypeOffset($search, $type, $offset = 0, $limit = 8)
    {
        return self::getSearchProductsLike($search, $offset, $limit, $type);
    }

    public static function getOffsetProductType($product_id, $type_id, $offset = 0, $limit = 8)
    {
        $build = Products::newQueryBuilder()
            ->select([
                '*',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
            ])
            ->leftJoin('product_ratings pr')
            ->on([
                'pr.product_id = id'
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = id'
            ])
            ->where([
                'id != ?' => $product_id,
                'type_id = ?' => $type_id,
                'status = ?' => 1,
                'deleted_at = ?' => 0,
            ])
            ->groupBy('products.sort_order')
            ->orderBy('products.sort_order')
            ->limit($limit)
            ->offset($offset);

        if ($offset) {
            $build->offset($offset);
        }

        return PdoConnector::execute($build);
    }

    public static function getProductTime($name, $time)
    {
        $build = Products::newQueryBuilder()
            ->select([
                '*'
            ])
            ->where([
                'created_at = ?' => $time
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

    private static function collectionProductsQuery(array $categorySlugs = [], array $subcategorySlugs = [], array $typeSlugs = [])
    {
        $query = DB::table('products as p')
            ->where('p.status', 1)
            ->where('p.deleted_at', 0)
            ->leftJoin('product_categories as c', 'c.id', '=', 'p.type_id')
            ->leftJoin('subcategories as s', 's.id', '=', 'p.subcategories')
            ->leftJoin('product_types as pt', 'pt.id', '=', 'p.types');

        $query->where(function ($subQuery) use ($categorySlugs, $subcategorySlugs, $typeSlugs) {
            if (!empty($categorySlugs)) {
                $subQuery->orWhereIn('c.slug', $categorySlugs);
            }
            if (!empty($subcategorySlugs)) {
                $subQuery->orWhereIn('s.slug', $subcategorySlugs);
            }
            if (!empty($typeSlugs)) {
                $subQuery->orWhereIn('pt.slug', $typeSlugs);
            }
        });

        return $query;
    }

    public static function getCollectionProducts(array $categorySlugs = [], array $subcategorySlugs = [], array $typeSlugs = [], int $offset = 0, int $limit = 80): array
    {
        $query = self::collectionProductsQuery($categorySlugs, $subcategorySlugs, $typeSlugs)
            ->leftJoin('product_ratings as pr', 'pr.product_id', '=', 'p.id')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
            ->select(['p.*', 'pi.image_urls as image_urls', 'pr.rating as rating'])
            ->distinct()
            ->orderByDesc('p.sort_order')
            ->orderByDesc('p.id');

        if ($offset > 0) {
            $query->offset($offset);
        }
        if ($limit > 0) {
            $query->limit($limit);
        }

        return $query->get()->all();
    }

    public static function countCollectionProducts(array $categorySlugs = [], array $subcategorySlugs = [], array $typeSlugs = []): int
    {
        return (int) self::collectionProductsQuery($categorySlugs, $subcategorySlugs, $typeSlugs)
            ->distinct()
            ->count('p.id');
    }

    public static function getProductsByShop(int $shopId, int $limit = 100): array
    {
        $build = Products::newQueryBuilder()
            ->select([
                'products.*',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
            ])
            ->leftJoin('product_ratings pr')
            ->on([
                'pr.product_id = id',
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = id',
            ])
            ->where([
                'products.shop_id = ?' => $shopId,
                'products.status = ?' => 1,
                'products.deleted_at = ?' => 0,
            ])
            ->orderBy('products.sort_order', 'DESC')
            ->limit($limit);

        return PdoConnector::execute($build) ?: [];
    }

    public static function getProductsIdMax()
    {
        $build = Products::newQueryBuilder()
            ->select([
                'MAX(products.id) as id'
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function getProductsTypeCatalog($type_id, $subcategory, $type, $offset = 0, $limit = 8, array $options = [])
    {
        $categoryId = (int) $type_id;
        $subcategoryId = (int) $subcategory;
        $typeId = (int) $type;

        $query = DB::table('products as p')
            ->where('p.status', 1)
            ->where('p.deleted_at', 0)
            ->leftJoin('product_ratings as pr', 'pr.product_id', '=', 'p.id')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
            ->select([
                'p.*',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
            ]);

        if ($typeId && $subcategoryId) {
            $query->where('p.type_id', $categoryId)
                ->where('p.subcategories', $subcategoryId)
                ->where('p.types', $typeId);
        } elseif ($subcategoryId) {
            $query->where('p.type_id', $categoryId)
                ->where('p.subcategories', $subcategoryId);
        } elseif ($typeId) {
            $query->where('p.type_id', $categoryId)
                ->where('p.types', $typeId);
        } else {
            $query->where('p.type_id', $categoryId);
        }

        $minPrice = $options['min_price'] ?? null;
        $maxPrice = $options['max_price'] ?? null;
        $effectivePrice = 'CASE WHEN p.sale_price IS NOT NULL AND p.sale_price > 0 AND p.sale_price < p.price AND (p.sale_starts_at IS NULL OR p.sale_starts_at <= UNIX_TIMESTAMP()) AND (p.sale_ends_at IS NULL OR p.sale_ends_at >= UNIX_TIMESTAMP()) THEN p.sale_price ELSE p.price END';
        if ($minPrice !== null && $minPrice !== '' && is_numeric($minPrice)) {
            $query->whereRaw($effectivePrice . ' >= ?', [(float) $minPrice]);
        }
        if ($maxPrice !== null && $maxPrice !== '' && is_numeric($maxPrice)) {
            $query->whereRaw($effectivePrice . ' <= ?', [(float) $maxPrice]);
        }

        $sort = (string) ($options['sort'] ?? 'default');
        $seed = (string) ($options['seed'] ?? 'tm-catalog');

        if ($sort === 'price_asc') {
            $query->orderByRaw($effectivePrice . ' ASC')->orderBy('p.id', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderByRaw($effectivePrice . ' DESC')->orderBy('p.id', 'asc');
        } elseif ($sort === 'new') {
            $query->orderByDesc('p.created_at')->orderByDesc('p.id');
        } elseif ($sort === 'popular') {
            $sales = DB::table('orders')
                ->selectRaw('product_id, SUM(quantity) as sold_qty')
                ->groupBy('product_id');

            $query->leftJoinSub($sales, 'sales', function ($join) {
                $join->on('sales.product_id', '=', 'p.id');
            })
                ->orderByRaw('COALESCE(sales.sold_qty, 0) DESC')
                ->orderByDesc('p.created_at')
                ->orderByDesc('p.id');
        } elseif ($sort === 'random') {
            $query->orderByRaw('MD5(CONCAT(?, p.id))', [$seed]);
        } else {
            $query->orderBy('p.sort_order', 'asc')->orderBy('p.id', 'asc');
        }

        $query->limit($limit);
        if ($offset > 0) {
            $query->offset($offset);
        }

        return $query->get()->all();
    }

    public static function getProductId($product_id)
    {
        $build = Products::newQueryBuilder()
            ->select([
                '*',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
                'pa.attributes as attributes',
            ])
            ->leftJoin('product_ratings pr')
            ->on([
                'pr.product_id = id'
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = id'
            ])
            ->leftJoin('product_attributes pa')
            ->on([
                'pa.product_id = id'
            ])
            ->where([
                'id = ?' => $product_id,
                'status = ?' => 1,
                'deleted_at = ?' => 0,
            ])
            ->limit(1);


        $product = PdoConnector::execute($build)[0] ?? [];
        if ($product) {
            $videoUrls = [];
            try {
                $videoUrls = DB::table('product_videos')
                    ->where('product_id', $product_id)
                    ->orderBy('id')
                    ->pluck('video_url')
                    ->map(static fn ($url) => trim((string) $url))
                    ->filter(static fn ($url) => $url !== '')
                    ->values()
                    ->all();
            } catch (\Throwable $e) {
                $fallback = trim((string) ($product->video_url ?? ''));
                if ($fallback !== '') {
                    $videoUrls = [$fallback];
                }
            }
            $product->video_urls = $videoUrls;
            $product->video_url = $videoUrls[0] ?? '';

            $deliveryMinDays = 2;
            $deliveryMaxDays = 7;
            try {
                $deliveryPeriod = DB::table('product_delivery_periods')
                    ->where('product_id', $product_id)
                    ->first(['min_days', 'max_days']);
                if ($deliveryPeriod) {
                    $deliveryMinDays = (int) ($deliveryPeriod->min_days ?? $deliveryMinDays);
                    $deliveryMaxDays = (int) ($deliveryPeriod->max_days ?? $deliveryMaxDays);
                }
            } catch (\Throwable $e) {
            }
            if ($deliveryMinDays < 1) {
                $deliveryMinDays = 2;
            }
            if ($deliveryMaxDays < $deliveryMinDays) {
                $deliveryMaxDays = $deliveryMinDays;
            }
            $product->delivery_min_days = $deliveryMinDays;
            $product->delivery_max_days = $deliveryMaxDays;
        }

        return $product;
    }

    public static function getProductBasketsId($product_id, $basket_id)
    {
        $build = Products::newQueryBuilder()
            ->select([
                '*',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
                'ci.id as cart_items',
                'pa.attributes as attributes',
            ])
            ->leftJoin('product_ratings pr')
            ->on([
                'pr.product_id = id'
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = id'
            ])
            ->leftJoin('baskets b')
            ->on([
                'b.basket_id = ?' => $basket_id
            ])
            ->leftJoin('product_attributes pa')
            ->on([
                'pa.product_id = id'
            ])
            ->leftJoin('cart_items ci')
            ->on([
                'ci.basket_id = b.id',
                'ci.product_id = id'
            ])
            ->where([
                'id = ?' => $product_id,
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function getProductRating($products)
    {
        if (!$products) {
            return $products;
        }

        foreach ($products as $product) {
            $stars = [
                1.0 => '⭐☆☆☆☆',
                2.0 => '⭐⭐☆☆☆',
                3.0 => '⭐⭐⭐☆☆',
                4.0 => '⭐⭐⭐⭐☆',
                5.0 => '⭐⭐⭐⭐⭐'
            ][round($product->rating)];

            $product->rating = $stars;
        }

        return $products;
    }

}
