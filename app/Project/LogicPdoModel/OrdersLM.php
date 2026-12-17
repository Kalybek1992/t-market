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

    public static function getProductsOrder($user_id, int $limit = 30)
    {
        $user_orders = Orders::newQueryBuilder()
            ->select([
                'orders.id as order_id',
                'orders.created_at as order_date',
                'orders.status as order_status',
                'orders.quantity as quantity',
                'orders.total_amount as total_amount',
                'orders.delivery_fee as delivery_fee',
                'orders.product_attributes as product_attributes',
                'p.id as product_id',
                'p.name as product_name',
                'p.price as product_price',
                'p.slug as product_slug',
                'pi.image_urls as product_image',
            ])
            ->leftJoin('products p')
            ->on([
                'p.id = product_id',
            ])
            ->leftJoin('product_images pi')
            ->on([
                'pi.product_id = p.id',
            ])
            ->where([
                'user_id =' . $user_id,
            ])
            ->orderBy('orders.created_at', 'desc')
            ->limit($limit);


        return PdoConnector::execute($user_orders) ??  [];
    }


}
