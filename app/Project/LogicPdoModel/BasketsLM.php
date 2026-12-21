<?php


namespace App\Project\LogicPdoModel;

use App\Http\Middleware\test;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\CartItems;
use App\Project\Models\Products;

/**
 * @DESC Validates email unique in users table
 */
class BasketsLM
{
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

    public static function getBasketProducts($basket_id, $offset = 0, $limit = 8)
    {
        $build = Baskets::newQueryBuilder()
            ->select([
                'p.id as id',
                'p.name as name',
                'p.description as description',
                'p.price as price',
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
            ->orderBy('ci.created_at', 'DESC')
            ->limit($limit);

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
                'p.price as price',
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
