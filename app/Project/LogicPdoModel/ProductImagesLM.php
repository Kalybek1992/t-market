<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\ProductImages;

/**
 * @DESC Validates email unique in users table
 */
class ProductImagesLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */

    public static function setNewimages($data)
    {
        $build = ProductImages::newQueryBuilder()
            ->insert($data);


        return PdoConnector::execute($build);
    }


}
