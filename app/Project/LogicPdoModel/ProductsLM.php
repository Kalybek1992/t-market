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
            ->against
            (['name'],
                $search
            )
            ->limit($limit)
            ->offset($offset);

        //Log:
        //info('Webhook:', [$build->build()]);

        $products = PdoConnector::execute($build);

        if (empty($products)) {
            return self::getSearchProductsLike($search, 0, $limit);
        }

        return $products;
    }

    private static function getSearchProductsLike($search, $offset = 0, $limit = 8): array
    {
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $search) . '%';

        return DB::table('products')
            ->leftJoin('product_ratings as pr', 'pr.product_id', '=', 'products.id')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'products.id')
            ->select(['products.*', 'pi.image_urls as image_urls', 'pr.rating as rating'])
            ->where(function ($query) use ($like) {
                $query->where('products.name', 'like', $like)
                    ->orWhere('products.description', 'like', $like);
            })
            ->orderBy('products.sort_order')
            ->limit($limit)
            ->offset($offset)
            ->get()
            ->all();
    }

    public static function getSearchProductsType($search, $type, $offset = 0, $limit = 8)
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
            ->against
            (['name', 'description'],
                $search,
                ['products.type_id' => $type]
            )
            ->limit($limit);

        if ($offset) {
            $build->offset($offset);
        }

        return PdoConnector::execute($build);
    }

    public static function getSearchProductsOffset($search, $offset = 0, $limit = 8)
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
            ->against
            (['name', 'description'],
                $search
            )
            ->orderBy('products.sort_order')
            ->limit($limit);

        if ($offset) {
            $build->offset($offset);
        }

        $products = PdoConnector::execute($build);

        if (empty($products)) {
            return self::getSearchProductsLike($search, $offset, $limit);
        }

        return $products;
    }

    public static function getSearchProductsTypeOffset($search, $type, $offset = 0, $limit = 8)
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
            ->against
            (['name', 'description'],
                $search,
                ['products.type_id' => $type]
            )
            ->limit($limit);

        if ($offset) {
            $build->offset($offset);
        }

        Log:
        info('build:', [$build->build()]);

        return PdoConnector::execute($build);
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

    public static function getCollectionProducts(array $categorySlugs = [], array $subcategorySlugs = [], array $typeSlugs = []): array
    {
        $query = DB::table('products as p')
            ->leftJoin('product_ratings as pr', 'pr.product_id', '=', 'p.id')
            ->leftJoin('product_images as pi', 'pi.product_id', '=', 'p.id')
            ->leftJoin('product_categories as c', 'c.id', '=', 'p.type_id')
            ->leftJoin('subcategories as s', 's.id', '=', 'p.subcategories')
            ->leftJoin('product_types as pt', 'pt.id', '=', 'p.types')
            ->select(['p.*', 'pi.image_urls as image_urls', 'pr.rating as rating'])
            ->distinct();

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

        return $query->orderByDesc('p.sort_order')->limit(80)->get()->all();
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

    public static function getProductsTypeCatalog($type_id, $subcategory, $type, $offset = 0, $limit = 8)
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
            ]);

        if ($type && $subcategory) {
            $build->where([
                'type_id = ?' => $type_id,
                'subcategories = ?' => $subcategory,
                'types = ?' => $type,
            ]);
        }elseif ($subcategory) {
            $build->where([
                'type_id = ?' => $type_id,
                'subcategories = ?' => $subcategory,
            ]);
        }elseif ($type){
            $build->where([
                'type_id = ?' => $type_id,
                'types = ?' => $type,
            ]);
        }
        else {
            $build->where([
                'type_id = ?' => $type_id
            ]);
        }

        $build
            ->groupBy('products.sort_order')
            ->orderBy('products.sort_order')
            ->limit($limit)
            ->offset($offset);

        return PdoConnector::execute($build);
    }

    public static function getProductId($product_id)
    {
        $build = Products::newQueryBuilder()
            ->select([
                '*',
                'pi.image_urls as image_urls',
                'pv.video_url as video_url',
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
            ->leftJoin('product_videos pv')
            ->on([
                'pv.product_id = id'
            ])
            ->leftJoin('product_attributes pa')
            ->on([
                'pa.product_id = id'
            ])
            ->where([
                'id = ?' => $product_id,
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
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
