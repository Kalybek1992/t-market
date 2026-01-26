<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Models\BuyerUsers;

/**
 * @DESC Validates email unique in users table
 */
class BuyerUsersLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */
    public static function getDuplicateUsers($phone)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->select([
                'buyer_users.email as email',
                'buyer_users.phone as phone',
            ])
            ->where([
                //'email =' . "'" . $email . "'",
                'phone =' . "'" . $phone . "'"
            ], 'OR')
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function setNuwUsers($data)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->insert($data);

        return PdoConnector::execute($build);
    }

    public static function getUsersToken($token)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->select([
                'buyer_users.token as token',
            ])
            ->where([
                'token =' . "'" . $token . "'",
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function getUsersTokenData($token)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->select([
                '*',
                'r.id as regions_id',
                'r.name as regions_name',
                'd.id as districts_id',
                'd.name as districts_name',
                'd.prise_delivery as prise_delivery',
            ])
            ->leftJoin('regions r')
            ->on([
                'r.id = region_id'
            ])
            ->leftJoin('districts d')
            ->on([
                'd.id = district_id'
            ])
            ->where([
                'token =' . "'" . $token . "'",
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function getUsersIdData($users_id)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->select([
                '*',
                'r.id as regions_id',
                'r.name as regions_name',
                'd.id as districts_id',
                'd.name as districts_name',
                'd.prise_delivery as prise_delivery',
            ])
            ->leftJoin('regions r')
            ->on([
                'r.id = region_id'
            ])
            ->leftJoin('districts d')
            ->on([
                'd.id = district_id'
            ])
            ->where([
                'id =' . "'" . $users_id . "'",
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

    public static function getUsersLogin($phone, $password)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->select(['*'])
            ->where([
                'phone =' . "'" . $phone . "'",
                'password =' . "'" . $password . "'",
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }


    public static function updateUsersData($user_id, $data)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->update($data)
            ->where([
                'id =' . "'" . $user_id . "'"
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

}
