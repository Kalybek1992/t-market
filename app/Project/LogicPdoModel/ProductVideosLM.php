<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\Baskets;
use App\Project\Models\BuyerUsers;
use App\Project\Models\CartItems;
use App\Project\Models\ProductAttributes;
use App\Project\Models\ProductImages;
use App\Project\Models\ProductVideos;

/**
 * @DESC Validates email unique in users table
 */
class ProductVideosLM
{

    public static function setProductVideo($data)
    {
        $build = ProductVideos::newQueryBuilder()
            ->insert($data);

        return PdoConnector::execute($build) ?? [];
    }

}
