<?php
namespace App\Project\Models;

use App\Base\Model\ModelPdo;


class UserShop extends ModelPdo
{

    public static $user_shop = null;

    /**
     * @var string|null
     */
    public static ?string $static_table = 'user_shop';
}


