<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RegionDistrictSeeder::class,
            BuyerUserSeeder::class,
            SellerDemoSeeder::class,
            MarketplaceSeeder::class,
            CatalogExpansionSeeder::class,
            ReviewCommentSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}
