<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingsSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('system_settings')->insert([
            'id'             => 1,
            'title'          => 'Just Moving',
            'email'          => null,
            'system_name'    => 'Davidmoorelooks',
            'copyright_text' => 'copy@Davidmoorelooks',
            'logo'           => null,
            'favicon'        => null,
            'description'    => null,
            'created_at'     => Carbon::parse('2024-08-20 23:41:49'),
            'updated_at'     => Carbon::parse('2024-08-21 03:10:37'),
            'deleted_at'     => null,
        ]);
    }
}
