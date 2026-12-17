<?php

namespace App\Base\Connectors\Base;

use RuntimeException;
use App\Base\Core\Connector;

abstract class BaseLogicConnector extends Connector
{
    /**
     * @var string|null
     */
    public static ?string $config_name = null;
    /**
     * Sets connection variables.
     *
     * @return void
     */
    public static function initializeData(): void
    {
        static::setConnectorName();
        static::setConnectionVariables();
    }

    /**
     * Sets the connection variables from the environment.
     *
     * @return void
     */
    protected static function setConnectionVariables(): void
    {
        foreach (static::$vars as $var) {
            $env_var_name = strtoupper(static::$connector_name . '_' . strtoupper($var));


            $path = 'App\\Base\\Constants\\Settings\\' . ucfirst(static::$config_name);
            $env_var_value = $path::{$env_var_name};

            $env_map = [
                'PDO_TYPE' => 'DB_CONNECTION',
                'PDO_HOST' => 'DB_HOST',
                'PDO_PORT' => 'DB_PORT',
                'PDO_NAME' => 'DB_DATABASE',
                'PDO_USER' => 'DB_USERNAME',
                'PDO_PASSWORD' => 'DB_PASSWORD',
                'PDO_SOCK' => 'DB_SOCKET',
            ];

            if (isset($env_map[$env_var_name])) {
                $override = function_exists('env')
                    ? env($env_map[$env_var_name])
                    : getenv($env_map[$env_var_name]);

                if ($override !== null && $override !== false) {
                    $env_var_value = $override;
                }
            }

            if ($env_var_value === false) {
                throw new RuntimeException("Environment variable $env_var_name not found.");
            }

            static::$$var = $env_var_value;
        }
    }
}
