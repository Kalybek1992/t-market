<?php
namespace App\Project\Models;

use App\Base\Model\ModelPdo;


class UserFriends extends ModelPdo
{
    /**
     * @var string|null
     */
    public static ?string $static_table = 'user_friends';
}

