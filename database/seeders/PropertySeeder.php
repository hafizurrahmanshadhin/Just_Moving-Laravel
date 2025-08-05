<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PropertySeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('properties')->insert([
            [
                'id'                    => 1,
                'user_id'               => 4,
                'agency_id'             => null,
                'property_type_id'      => 2,
                'garden_type_id'        => 1,
                'property_name'         => 'Luxury Apartment',
                'property_number'       => 'A123',
                'property_location'     => 'Mohammadpur, Dhaka',
                'price'                 => 147570.00,
                'bedroom'               => 4,
                'bathroom'              => 2,
                'car_space'             => '52 feet',
                'property_size'         => 1500,
                'construction_status'   => 'completed',
                'sale_method'           => 'Buy Property',
                'keywords'              => 'luxury, modern, spacious',
                'overview'              => 'A spacious luxury apartment in the heart of downtown.',
                'is_wild_card_property' => 1,
                'is_sold'               => 0,
                'is_scheduled'          => 1,
                'bids_count'            => 2,
                'garden_size'           => 1200,
                'status'                => 'active',
                'created_at'            => Carbon::now(),
                'updated_at'            => Carbon::now(),
                'deleted_at'            => null,
            ],
            [
                'id'                    => 2,
                'user_id'               => 4,
                'agency_id'             => null,
                'property_type_id'      => 1,
                'garden_type_id'        => 2,
                'property_name'         => 'updated property',
                'property_number'       => 'U12',
                'property_location'     => 'Dhaka, Bangladesh',
                'price'                 => 172570.99,
                'bedroom'               => 4,
                'bathroom'              => 2,
                'car_space'             => 'No',
                'property_size'         => 587,
                'construction_status'   => 'Pending',
                'sale_method'           => 'For Sale',
                'keywords'              => 'first, property, dhaka, bangladesh',
                'overview'              => 'A nice updated property.',
                'is_wild_card_property' => 0,
                'is_sold'               => 1,
                'is_scheduled'          => 1,
                'bids_count'            => 1,
                'garden_size'           => 1600,
                'status'                => 'active',
                'created_at'            => Carbon::now(),
                'updated_at'            => Carbon::now(),
                'deleted_at'            => null,
            ],
        ]);
    }
}
