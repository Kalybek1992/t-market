<?php


namespace App\Project\LogicPdoModel;
/**
 * @DESC Validates email unique in users table
 */
class UserLM
{
    /**
     * @param string $email
     * @return array|null
     * @throws \Exception
     */
    public static function getEmailOrToken(string $email): ?array
    {
        $i = 0;

        while ($i < 5) {
            $array = [
                'email' => false,
                'token' => GeneratorLM::genToken(),
            ];

            $query_builder = Users::newQueryBuilder()
                ->select(['token'])
                ->where([
                    'email = "' . $email . '"', //' . "\"" . $email . "\""
                    'BINARY token = "' . $array['token'] . '"'
                ], 'OR')
                ->limit(1);

            $token = PdoConnector::execute($query_builder)[0]->token ?? null;

            if (!$token) {
                return $array;
            } else if ($array['token'] != $token) {
                $array['email'] = true;

                return $array;
            } else if ($i++ < 5) {
                $array['token'] = GeneratorLM::genToken();
            }
        }

        return null;
    }


}
