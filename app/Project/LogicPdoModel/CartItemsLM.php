<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\CartItems;

/**
 * @DESC Validates email unique in users table
 */
class CartItemsLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */

    public static function setProductCart(array $data)
    {
        $build =CartItems::newQueryBuilder()
            ->insert($data);

      return PdoConnector::execute($build);
    }

    public static function getProductId($basket_id, $product_id)
    {
        $build = CartItems::newQueryBuilder()
            ->select([
                '*',
            ])
            ->where([
                'basket_id =' . "'" . $basket_id . "'",
                'product_id =' . "'" . $product_id . "'",
            ])
            ->limit(1);

        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function updateProductId($basket_id, $product_id, $data)
    {
        $build = CartItems::newQueryBuilder()
            ->update($data)
            ->where([
                'basket_id =' . "'" . $basket_id . "'",
                'product_id =' . "'" . $product_id . "'",
            ])
            ->limit(1);

        return PdoConnector::execute($build);
    }

    public static function removeBasketProduct($product_id, $basket_id)
    {
        $build = CartItems::newQueryBuilder()
            ->delete()
            ->where([
                'basket_id =' . $basket_id,
                'product_id =' . $product_id,
            ])
            ->limit(1);


        return PdoConnector::execute($build);
    }

    public static function clearBasket($basket_id)
    {
        $build = CartItems::newQueryBuilder()
            ->delete()
            ->where([
                'basket_id =' . (int) $basket_id,
            ]);

        return PdoConnector::execute($build);
    }

    public static function getProductSum($basket_id)
    {
        $build = CartItems::newQueryBuilder()
            ->select([
                '*',
                'SUM(cart_items.quantity) as quantity',
                'SUM(p.price) as sum_price',
            ])
            ->leftJoin('products p')
            ->on([
                'p.id = product_id'
            ])
            ->where([
                'basket_id =' . "'" . $basket_id . "'",
            ]);

        return PdoConnector::execute($build)[0] ?? [];
    }


    public static function getProducts($basket_id)
    {
        $build = CartItems::newQueryBuilder()
            ->select([
                '*',
                'p.price as price',
            ])
            ->leftJoin('products p')
            ->on([
                'p.id = product_id'
            ])
            ->where([
                'basket_id =' . "'" . $basket_id . "'",
            ]);

        return PdoConnector::execute($build) ?? [];
    }

}
