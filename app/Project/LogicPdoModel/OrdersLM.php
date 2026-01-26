<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\CartItems;
use App\Project\Models\Orders;

/**
 * @DESC Validates email unique in users table
 */
class OrdersLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */

    public static function setProductOrder(array $data)
    {
        $build = Orders::newQueryBuilder()
            ->insert($data);

      return PdoConnector::execute($build);
    }


    public static function getOrdersBasket($basket_id, $user_id, $time)
    {
        $build = Orders::newQueryBuilder()
            ->select([
                'orders.id as order_id',
                'ct.product_id as product_id',
                'ct.quantity as quantity',
                'ct.product_attributes as product_attributes'
            ])
            ->leftJoin('cart_items ct')
            ->on([
                'ct.basket_id = basket_id'
            ])
            ->where([
                'basket_id =' . "'" . $basket_id . "'",
                'user_id =' . "'" . $user_id . "'",
                'created_at =' . "'" . $time . "'",
            ]);

        return PdoConnector::execute($build);
    }

    public static function getProductsOrder($user_id)
    {
        $user_orders = Orders::newQueryBuilder()
            ->select([
                'orders.created_at as order_date',
                'orders.status as order_status',
                'orders.quantity as quantity',
                'p.id as product_id',
                'p.name as product_name',
                'p.price as product_price',
            ])
            ->leftJoin('products p')
            ->on([
                'p.id = product_id',
            ])
            ->where([
                'user_id =' . $user_id,
            ])
            ->orderBy('order_date', 'desc')
            ->limit(30);


        return PdoConnector::execute($user_orders) ??  [];
    }


}
