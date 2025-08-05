<?php

namespace Database\Seeders;

use Database\Seeders\AgencySeeder;
use Database\Seeders\AgentInformationSeeder;
use Database\Seeders\AmenitySeeder;
use Database\Seeders\DynamicPageSeeder;
use Database\Seeders\GardenTypeSeeder;
use Database\Seeders\PhotoGallerySeeder;
use Database\Seeders\PropertyDocumentSeeder;
use Database\Seeders\PropertyOfferSeeder;
use Database\Seeders\PropertySeeder;
use Database\Seeders\PropertyTypeSeeder;
use Database\Seeders\ScheduleSeeder;
use Database\Seeders\SpecialitySeeder;
use Database\Seeders\SpecialityUserSeeder;
use Database\Seeders\SystemSettingsSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\ValuationSeeder;
use Database\Seeders\WishlistSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    /**
     * Seed the application's database.
     */
    public function run(): void {
        $this->call([
            DynamicPageSeeder::class,
            PropertyTypeSeeder::class,
            GardenTypeSeeder::class,
            SpecialitySeeder::class,
            AgencySeeder::class,
            UserSeeder::class,
            AgentInformationSeeder::class,
            SpecialityUserSeeder::class,
            // PropertySeeder::class,
            // AmenitySeeder::class,
            // PropertyDocumentSeeder::class,
            // PhotoGallerySeeder::class,
            // PropertyOfferSeeder::class,
            ValuationSeeder::class,
            // WishlistSeeder::class,
            // ScheduleSeeder::class,
            SystemSettingsSeeder::class,
        ]);
    }
}
