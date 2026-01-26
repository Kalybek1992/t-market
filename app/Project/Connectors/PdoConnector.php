<?php

namespace App\Project\Connectors;

use App\Base\Connectors\AbstractPdoConnector;

final class PdoConnector extends AbstractPdoConnector
{
    /**
     * @var object|null
     */
    public static ?object $connector = null;
}

