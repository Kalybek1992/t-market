<?php
namespace App\Project\Models;

use App\Base\Model\ModelPdo;


class Products extends ModelPdo
{
    public static $product = null;

    /**
     * @var string|null
     */
    public static ?string $static_table = 'products';

}

