<?php


namespace App\Project\LogicPdoModel;

use App\Http\Middleware\test;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\CartItems;
use App\Project\Models\Products;
use Illuminate\Support\Facades\DB;

/**
 * @DESC Validates email unique in users table
 */
class BasketsLM
{
    public const USER_KEY_PREFIX = 'user:';

    public static function userKey(int $userId): string
    {
        return self::USER_KEY_PREFIX . $userId;
    }

    /**
     * Находит корзину пользователя; если её ещё нет, забирает legacy-корзину
     * текущего браузера (sha1 User-Agent), чтобы сохранить существующие товары.
     */
    public static function findUserBasket(int $userId, ?string $legacyFingerprint = null): ?object
    {
        if ($userId <= 0) {
            return null;
        }

        $key = self::userKey($userId);
        $basket = self::getBasketId($key);
        if ($basket) {
            return $basket;
        }

        if ($legacyFingerprint) {
            $legacy = self::getBasketId($legacyFingerprint);
            if ($legacy) {
                try {
                    DB::table('baskets')
                        ->where('id', $legacy->id)
                        ->update([
                            'basket_id' => $key,
                            'updated_at' => time(),
                        ]);
                    $legacy->basket_id = $key;
                    return $legacy;
                } catch (\Throwable $e) {
                }
            }
        }

        return null;
    }

    public static function getOrCreateUserBasket(int $userId, ?string $legacyFingerprint = null): ?object
    {
        $basket = self::findUserBasket($userId, $legacyFingerprint);
        if ($basket) {
            return $basket;
        }

        if ($userId <= 0) {
            return null;
        }

        $key = self::userKey($userId);
        self::setNowBasket([
            'basket_id' => $key,
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        return self::getBasketId($key);
    }
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */


    public static function getSumProduct($basket_id)
    {
        $build = Baskets::newQueryBuilder()
            ->select([
                'SUM(ci.quantity) as quantity',
            ])
            ->leftJoin('cart_items ci')
            ->on([
                'ci.basket_id = id'
            ])
            ->where([
                'basket_id = ?' => $basket_id,
            ]);

        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function getBasketId($basket_id)
    {
        $build = Baskets::newQueryBuilder()
            ->select([
                '*',
            ])
            ->where([
                'basket_id = ?' => $basket_id,
            ])
            ->limit(1);

        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function setNowBasket(array $data)
    {
        $build = Baskets::newQueryBuilder()
            ->insert($data);

        return PdoConnector::execute($build);
    }

    public static function getBasketProducts($basket_id, $offset = 0, ?int $limit = null)
    {
        $build = Baskets::newQueryBuilder()
            ->select([
                'p.id as id',
                'p.name as name',
                'p.description as description',
                'p.description_ky as description_ky',
                'p.price as price',
                'p.sale_price as sale_price',
                'p.sale_starts_at as sale_starts_at',
                'p.sale_ends_at as sale_ends_at',
                'p.quantity as stock_quantity',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
                'ci.quantity as quantity',
                'ci.product_attributes as product_attributes',
                'pa.attributes as attributes',
            ])
            ->leftJoin('cart_items ci')
            ->on([
                'ci.basket_id = id'
            ])
            ->innerJoin('products p')
            ->on([
                'p.id = ci.product_id'
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = p.id'
            ])
            ->leftJoin('product_ratings pr')
            ->on([
                'pr.product_id = p.id'
            ])
            ->leftJoin('product_attributes pa')
            ->on([
                'pa.product_id = p.id'
            ])
            ->where([
                'basket_id = ?' => $basket_id,
            ])
            ->orderBy('ci.created_at', 'DESC');

        if ($limit !== null && $limit > 0) {
            $build->limit($limit);
        }

        if ($offset) {
            $build->offset($offset);
        }

        $products = PdoConnector::execute($build);

        if (!$products) {
            return [];
        }

        foreach ($products as $product) {
            if ($product->product_attributes) {

                $product_attributes = json_decode($product->product_attributes, true);
                $attributes = json_decode($product->attributes, true);

                foreach ($product_attributes as $key => $value) {
                    if (isset($attributes[$key])) {
                        $attributes[$key] = $value;
                    }
                }

                $product->attributes = json_encode($attributes, JSON_UNESCAPED_UNICODE);

            }
        }

        return $products;
    }



    public static function removeBasketProduct($basket_id, $product_id)
    {
        $build = Baskets::newQueryBuilder()
            ->select([
                'p.id as id',
                'p.name as name',
                'p.description as description',
                'p.description_ky as description_ky',
                'p.price as price',
                'p.sale_price as sale_price',
                'p.sale_starts_at as sale_starts_at',
                'p.sale_ends_at as sale_ends_at',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
                'ci.quantity as quantity',
            ])
            ->leftJoin('cart_items ci')
            ->on([
                'ci.basket_id = id',
                'ci.product_id = ?' => $product_id,
            ])
            ->where([
                'basket_id = ?' => $basket_id,
            ]);


        return PdoConnector::execute($build);
    }

}
