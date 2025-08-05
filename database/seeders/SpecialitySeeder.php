<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecialitySeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('specialities')->insert([
            [
                'id'           => 1,
                'specialities' => 'Andergrove Residential Sales',
                'status'       => 'active',
                'created_at'   => '2024-08-12 01:06:52',
                'updated_at'   => '2024-08-12 01:06:52',
                'deleted_at'   => null,
            ],
            [
                'id'           => 2,
                'specialities' => 'Building Customer Relationships',
                'status'       => 'active',
                'created_at'   => '2024-08-12 02:06:52',
                'updated_at'   => '2024-08-12 02:06:52',
                'deleted_at'   => null,
            ],
            [
                'id'           => 3,
                'specialities' => 'Residential Properties',
                'status'       => 'active',
                'created_at'   => '2024-08-12 03:06:52',
                'updated_at'   => '2024-08-12 03:06:52',
                'deleted_at'   => null,
            ],
            [
                'id'           => 4,
                'specialities' => 'Beaconsfield Residential Sales',
                'status'       => 'active',
                'created_at'   => '2024-08-12 04:06:52',
                'updated_at'   => '2024-08-12 04:06:52',
                'deleted_at'   => null,
            ],
            [
                'id'           => 5,
                'specialities' => 'Subdivisions',
                'status'       => 'active',
                'created_at'   => '2024-08-12 05:06:52',
                'updated_at'   => '2024-08-12 05:06:52',
                'deleted_at'   => null,
            ],
            [
                'id'           => 6,
                'specialities' => 'Rural Properties',
                'status'       => 'active',
                'created_at'   => '2024-08-12 06:06:52',
                'updated_at'   => '2024-08-12 06:06:52',
                'deleted_at'   => null,
            ],
            [
                'id'           => 7,
                'specialities' => 'Rural View Residential Sales',
                'status'       => 'active',
                'created_at'   => '2024-08-12 07:06:52',
                'updated_at'   => '2024-08-12 07:06:52',
                'deleted_at'   => null,
            ],
        ]);
    }
}
