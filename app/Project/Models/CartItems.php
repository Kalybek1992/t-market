<?php
namespace App\Project\Models;

use App\Base\Model\ModelPdo;


class CartItems extends ModelPdo
{
    /**
     * @var string|null
     */
    public static ?string $static_table = 'cart_items';
}


