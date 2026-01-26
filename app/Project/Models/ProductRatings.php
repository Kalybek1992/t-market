<?php
namespace App\Project\Models;

use App\Base\Model\ModelPdo;


class ProductRatings extends ModelPdo
{
    /**
     * @var string|null
     */
    public static ?string $static_table = 'product_ratings';
}

