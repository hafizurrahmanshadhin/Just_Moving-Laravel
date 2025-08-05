<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgentInformationSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('agent_information')->insert([
            [
                'id'                  => 1,
                'user_id'             => 4,
                'agency_id'           => 1,
                'badge_number'        => '123',
                'years_of_experience' => 5,
                'office_address'      => 'Rampura, Bonosree',
                'post_code'           => '1207',
                'bio'                 => 'I am a real estate agent.',
                'status'              => 'active',
                'created_at'          => '2024-08-05 07:18:40',
                'updated_at'          => '2024-08-05 07:18:40',
                'deleted_at'          => null,
            ],
            [
                'id'                  => 2,
                'user_id'             => 6,
                'agency_id'           => 1,
                'badge_number'        => '321',
                'years_of_experience' => 2,
                'office_address'      => 'Rampura, Dhaka',
                'post_code'           => '1207',
                'bio'                 => 'This is Khadimul information.',
                'status'              => 'active',
                'created_at'          => '2024-08-19 06:29:47',
                'updated_at'          => '2024-08-19 06:29:47',
                'deleted_at'          => null,
            ],
        ]);
    }
}
