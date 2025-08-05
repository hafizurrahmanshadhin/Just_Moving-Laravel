<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScheduleSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('schedules')->insert([
            [
                'id'            => 1,
                'user_id'       => 4,
                'recipient_id'  => 3,
                'property_id'   => 1,
                'schedule_date' => '2024-09-10',
                'schedule_time' => '10:00:00',
                'short_details' => 'Client meeting to discuss the property.',
                'created_at'    => Carbon::create('2024', '09', '03', '22', '39', '15'),
                'updated_at'    => Carbon::create('2024', '09', '03', '22', '39', '15'),
                'deleted_at'    => null,
            ],
            [
                'id'            => 2,
                'user_id'       => 4,
                'recipient_id'  => 5,
                'property_id'   => 1,
                'schedule_date' => '2024-09-10',
                'schedule_time' => '11:00:00',
                'short_details' => 'Client meeting to discuss the property.',
                'created_at'    => Carbon::create('2024', '09', '03', '22', '47', '24'),
                'updated_at'    => Carbon::create('2024', '09', '04', '04', '59', '04'),
                'deleted_at'    => null,
            ],
            [
                'id'            => 3,
                'user_id'       => 4,
                'recipient_id'  => 7,
                'property_id'   => 1,
                'schedule_date' => '2024-09-11',
                'schedule_time' => '11:00:00',
                'short_details' => 'Client meeting to discuss the property.',
                'created_at'    => Carbon::create('2024', '09', '03', '23', '10', '45'),
                'updated_at'    => Carbon::create('2024', '09', '03', '23', '10', '45'),
                'deleted_at'    => null,
            ],
        ]);
    }
}
