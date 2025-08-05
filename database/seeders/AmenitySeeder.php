<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AmenitySeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('amenities')->insert([
            [
                'id'          => 1,
                'property_id' => 1,
                'slug'        => 'cctv',
                'amenity'     => 'CCTV',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 2,
                'property_id' => 1,
                'slug'        => 'closed-garage-parking',
                'amenity'     => 'Closed Garage Parking',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 3,
                'property_id' => 1,
                'slug'        => 'fitness-club',
                'amenity'     => 'Fitness Club',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 4,
                'property_id' => 1,
                'slug'        => 'balcony-or-terrace',
                'amenity'     => 'Balcony or Terrace',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 5,
                'property_id' => 1,
                'slug'        => 'close-to-city-center',
                'amenity'     => 'Close to City Center',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 6,
                'property_id' => 1,
                'slug'        => 'near-school',
                'amenity'     => 'Near School',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 7,
                'property_id' => 2,
                'slug'        => 'cctv-1',
                'amenity'     => 'CCTV',
                'status'      => 'active',
                'created_at'  => '2024-08-17 02:20:08',
                'updated_at'  => '2024-08-17 02:21:35',
                'deleted_at'  => '2024-08-17 02:21:35',
            ],
            [
                'id'          => 8,
                'property_id' => 2,
                'slug'        => 'closed-garage-parking-1',
                'amenity'     => 'Closed Garage Parking',
                'status'      => 'active',
                'created_at'  => '2024-08-17 02:20:08',
                'updated_at'  => '2024-08-17 02:21:35',
                'deleted_at'  => '2024-08-17 02:21:35',
            ],
            [
                'id'          => 9,
                'property_id' => 2,
                'slug'        => 'fitness-club-1',
                'amenity'     => 'Fitness Club',
                'status'      => 'active',
                'created_at'  => '2024-08-17 02:21:35',
                'updated_at'  => '2024-08-17 02:21:35',
                'deleted_at'  => null,
            ],
            [
                'id'          => 10,
                'property_id' => 2,
                'slug'        => 'balcony-or-terrace-1',
                'amenity'     => 'Balcony or Terrace',
                'status'      => 'active',
                'created_at'  => '2024-08-17 02:21:35',
                'updated_at'  => '2024-08-17 02:21:35',
                'deleted_at'  => null,
            ],
            [
                'id'          => 11,
                'property_id' => 2,
                'slug'        => 'close-to-city-Center-1',
                'amenity'     => 'Close to City Center',
                'status'      => 'active',
                'created_at'  => '2024-08-17 02:21:35',
                'updated_at'  => '2024-08-17 02:21:35',
                'deleted_at'  => null,
            ],
            [
                'id'          => 12,
                'property_id' => 2,
                'slug'        => 'near-school-1',
                'amenity'     => 'Near School',
                'status'      => 'active',
                'created_at'  => '2024-08-17 02:21:35',
                'updated_at'  => '2024-08-17 02:21:35',
                'deleted_at'  => null,
            ],
        ]);
    }
}
