<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\CartItems;
use App\Project\Models\CartItemsOrder;

/**
 * @DESC Validates email unique in users table
 */
class CartItemsOrdersLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */

    public static function setProductCart(array $data)
    {
        $build = CartItemsOrder::newQueryBuilder()
            ->insert($data);

      return PdoConnector::execute($build);
    }


    public static function getBasketProducts($orders_id, $offset = 0, $limit = 8)
    {
        $build = CartItemsOrder::newQueryBuilder()
            ->select([
                'cart_items_order.quantity as quantity',
                'cart_items_order.product_attributes as product_attributes',
                'p.id as id',
                'p.name as name',
                'p.description as description',
                'p.description_ky as description_ky',
                'p.price as price',
                'pi.image_urls as image_urls',
                'pr.rating as rating',
                'pa.attributes as attributes',
            ])
            ->leftJoin('products p')
            ->on([
                'p.id = product_id'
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
                'orders_id = ?' => $orders_id,
            ])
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



}
