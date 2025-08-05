<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PropertyOfferSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('property_offers')->insert([
            [
                'id'           => 1,
                'user_id'      => 3,
                'property_id'  => 1,
                'about_me'     => 'I am still very interested in this property.',
                'conditions'   => 'I would like to close the deal within 45 days.',
                'offer_amount' => 160000.00,
                'status'       => 'active',
                'created_at'   => '2024-08-19 04:06:17',
                'updated_at'   => '2024-08-19 04:06:29',
                'deleted_at'   => null,
            ],
            [
                'id'           => 2,
                'user_id'      => 7,
                'property_id'  => 1,
                'about_me'     => 'I am interested...',
                'conditions'   => 'I would like to close the deal within 10 days...',
                'offer_amount' => 120000.00,
                'status'       => 'active',
                'created_at'   => Carbon::create('2024', '08', '20', '21', '08', '39'),
                'updated_at'   => Carbon::create('2024', '08', '20', '21', '08', '39'),
                'deleted_at'   => null,
            ],
            [
                'id'           => 3,
                'user_id'      => 3,
                'property_id'  => 2,
                'about_me'     => 'I am very interested ...',
                'conditions'   => 'I would like to close the deal within 20 days...',
                'offer_amount' => 170000.00,
                'status'       => 'active',
                'created_at'   => Carbon::create('2024', '08', '20', '21', '14', '35'),
                'updated_at'   => Carbon::create('2024', '08', '20', '21', '14', '35'),
                'deleted_at'   => null,
            ],
        ]);

        //! Reset the AUTO_INCREMENT value to 4
        DB::statement('ALTER TABLE property_offers AUTO_INCREMENT = 4;');
    }
}
