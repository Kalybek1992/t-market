<?php
namespace App\Project\Models;

use App\Base\Model\ModelPdo;


class BuyerUsers extends ModelPdo
{

    public static $user = null;

    /**
     * @var string|null
     */
    public static ?string $static_table = 'buyer_users';
}


