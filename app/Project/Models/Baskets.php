<?php
namespace App\Project\Models;

use App\Base\Model\ModelPdo;


class Baskets extends ModelPdo
{
    public static $products = null;


    public static $bascet = null;
    /**
     * @var string|null
     */
    public static ?string $static_table = 'baskets';
}

