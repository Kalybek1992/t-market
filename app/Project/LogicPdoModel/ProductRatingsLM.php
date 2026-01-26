<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\ProductRatings;

/**
 * @DESC Validates email unique in users table
 */
class ProductRatingsLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */

    public static function setNewRatings($data)
    {
        $build = ProductRatings::newQueryBuilder()
            ->insert($data);

        return PdoConnector::execute($build);
    }


}
