<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\ProductAttributes;
use App\Project\Models\ProductRatings;

/**
 * @DESC Validates email unique in users table
 */
class ProductAttributesLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */

    public static function setNewAttributes($data)
    {
        $build = ProductAttributes::newQueryBuilder()
            ->insert($data);

        return PdoConnector::execute($build);
    }


}
