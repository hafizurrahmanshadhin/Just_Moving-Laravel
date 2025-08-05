<?php

namespace Database\Seeders;

use App\Models\PropertyType;
use Illuminate\Database\Seeder;

class PropertyTypeSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $propertyTypes = [
            [
                'name'   => 'House',
                'status' => 'active',
            ],
            [
                'name'   => 'Apartment',
                'status' => 'active',
            ],
            [
                'name'   => 'Residential',
                'status' => 'active',
            ],
            [
                'name'   => 'Commercial',
                'status' => 'active',
            ],
        ];

        foreach ($propertyTypes as $type) {
            PropertyType::create($type);
        }
    }
}
