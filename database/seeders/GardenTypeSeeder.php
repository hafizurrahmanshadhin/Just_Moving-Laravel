<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GardenTypeSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('garden_types')->insert([
            [
                'id'         => 1,
                'name'       => 'Garden',
                'status'     => 'active',
                'created_at' => Carbon::parse('2024-10-15 08:38:32'),
                'updated_at' => Carbon::parse('2024-10-15 08:38:32'),
                'deleted_at' => null,
            ],
            [
                'id'         => 2,
                'name'       => 'Terrace',
                'status'     => 'active',
                'created_at' => Carbon::parse('2024-10-15 08:38:32'),
                'updated_at' => Carbon::parse('2024-10-15 08:38:32'),
                'deleted_at' => null,
            ],
            [
                'id'         => 3,
                'name'       => 'Roof Terrace',
                'status'     => 'active',
                'created_at' => Carbon::parse('2024-10-15 08:38:35'),
                'updated_at' => Carbon::parse('2024-10-15 04:25:48'),
                'deleted_at' => null,
            ],
        ]);
    }
}
