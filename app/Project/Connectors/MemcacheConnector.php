<?php

namespace App\Project\Connectors;

use App\Base\Connectors\AbstractMemcacheConnector;

final class MemcacheConnector extends AbstractMemcacheConnector
{
    /**
     * @var object|null
     */
    public static ?object $connector = null;
}

