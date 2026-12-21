<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\UserShop;

/**
 * @DESC Validates email unique in users table
 */
class UserShopLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */
    public static function getUserShop($user_id)
    {
        $user_orders = UserShop::newQueryBuilder()
            ->select(['*'])
            ->where([
                'user_id = ?' => $user_id,
            ])
            ->limit(1);


        return PdoConnector::execute($user_orders)[0] ??  [];
    }


}
