<?php


namespace App\Project\LogicPdoModel;
use App\Project\Connectors\PdoConnector;
use App\Project\Services\Translator;
use App\Project\Models\BuyerUsers;

/**
 * @DESC Validates email unique in users table
 */
class BuyerUsersLM
{
    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '996') && strlen($digits) >= 12) {
            $digits = substr($digits, -9);
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }

    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */
    public static function getDuplicateUsers($phone)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->select([
                'buyer_users.id as id',
                'buyer_users.phone as phone',
            ])
            ->where([
                'phone = ?' => $phone
            ])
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
                'token = ?' => $token,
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
                'r.name_ky as regions_name_ky',
                'd.id as districts_id',
                'd.name as districts_name',
                'd.name_ky as districts_name_ky',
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
                'token = ?' => $token,
            ])
            ->limit(1);


        $row = PdoConnector::execute($build)[0] ?? [];
        return self::localizeUserRow($row);
    }

    public static function getUsersIdData($users_id)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->select([
                '*',
                'r.id as regions_id',
                'r.name as regions_name',
                'r.name_ky as regions_name_ky',
                'd.id as districts_id',
                'd.name as districts_name',
                'd.name_ky as districts_name_ky',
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
                'id = ?' => $users_id,
            ])
            ->limit(1);


        $row = PdoConnector::execute($build)[0] ?? [];
        return self::localizeUserRow($row);
    }

    private static function localizeUserRow($row)
    {
        if (!is_object($row) || !Translator::isKyrgyz()) {
            return $row;
        }
        $regionKy = trim((string) ($row->regions_name_ky ?? ''));
        if ($regionKy !== '') {
            $row->regions_name = $regionKy;
        }
        $districtKy = trim((string) ($row->districts_name_ky ?? ''));
        if ($districtKy !== '') {
            $row->districts_name = $districtKy;
        }
        return $row;
    }

    public static function getUsersLogin($phone, $password)
    {
        $user = \Illuminate\Support\Facades\DB::table('buyer_users')
            ->where('phone', (string) $phone)
            ->first();

        if (!$user || !is_string($user->password ?? null) || $user->password === '') {
            return null;
        }

        $stored = (string) $user->password;
        $info = password_get_info($stored);
        $isHashed = ($info['algoName'] ?? 'unknown') !== 'unknown';

        if ($isHashed) {
            if (!password_verify((string) $password, $stored)) {
                return null;
            }

            if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                \Illuminate\Support\Facades\DB::table('buyer_users')
                    ->where('id', $user->id)
                    ->update(['password' => password_hash((string) $password, PASSWORD_DEFAULT)]);
            }
        } else {
            // Старый открытый пароль: проверяем и сразу перехешируем.
            if (!hash_equals($stored, (string) $password)) {
                return null;
            }

            \Illuminate\Support\Facades\DB::table('buyer_users')
                ->where('id', $user->id)
                ->update(['password' => password_hash((string) $password, PASSWORD_DEFAULT)]);
        }

        unset($user->password);

        return $user;
    }


    public static function updateUsersData($user_id, $data)
    {
        $build = BuyerUsers::newQueryBuilder()
            ->update($data)
            ->where([
                'id = ?' => $user_id
            ])
            ->limit(1);


        return PdoConnector::execute($build)[0] ?? [];
    }

}
