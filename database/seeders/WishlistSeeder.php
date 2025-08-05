<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WishlistSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('wishlists')->insert([
            [
                'id'          => 1,
                'user_id'     => 3,
                'property_id' => 2,
                'created_at'  => Carbon::create('2024', '08', '20', '21', '57', '35'),
                'updated_at'  => Carbon::create('2024', '08', '20', '21', '57', '35'),
            ],
            [
                'id'          => 2,
                'user_id'     => 3,
                'property_id' => 1,
                'created_at'  => Carbon::create('2024', '08', '20', '21', '57', '55'),
                'updated_at'  => Carbon::create('2024', '08', '20', '21', '57', '55'),
            ],
        ]);
    }
}
