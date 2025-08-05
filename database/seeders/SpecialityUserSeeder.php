<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecialityUserSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('speciality_users')->insert([
            [
                'id'            => 1,
                'user_id'       => 4,
                'speciality_id' => 1,
                'created_at'    => Carbon::create('2024', '08', '17', '04', '50', '20'),
                'updated_at'    => Carbon::create('2024', '08', '17', '04', '50', '20'),
                'deleted_at'    => null,
            ],
            [
                'id'            => 2,
                'user_id'       => 4,
                'speciality_id' => 2,
                'created_at'    => Carbon::create('2024', '08', '17', '04', '50', '20'),
                'updated_at'    => Carbon::create('2024', '08', '17', '04', '50', '20'),
                'deleted_at'    => null,
            ],
            [
                'id'            => 3,
                'user_id'       => 4,
                'speciality_id' => 3,
                'created_at'    => Carbon::create('2024', '08', '17', '04', '50', '20'),
                'updated_at'    => Carbon::create('2024', '08', '17', '04', '50', '20'),
                'deleted_at'    => null,
            ],
            [
                'id'            => 4,
                'user_id'       => 6,
                'speciality_id' => 4,
                'created_at'    => Carbon::create('2024', '08', '19', '06', '32', '02'),
                'updated_at'    => Carbon::create('2024', '08', '19', '06', '32', '02'),
                'deleted_at'    => null,
            ],
            [
                'id'            => 5,
                'user_id'       => 6,
                'speciality_id' => 5,
                'created_at'    => Carbon::create('2024', '08', '19', '06', '32', '02'),
                'updated_at'    => Carbon::create('2024', '08', '19', '06', '32', '02'),
                'deleted_at'    => null,
            ],
        ]);
    }
}
