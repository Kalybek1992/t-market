<?php

namespace App\Project\Models;

use App\Base\Model\ModelPdo;

class Favorites extends ModelPdo
{
    public static ?string $static_table = 'favorites';
}
