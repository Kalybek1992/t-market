<?php
namespace App\Project\Models;

use App\Base\Model\ModelPdo;


class UsersPhoto extends ModelPdo
{
    /**
     * @var string|null
     */
    public static ?string $static_table = 'users_photo';
}

