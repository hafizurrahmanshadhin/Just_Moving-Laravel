<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ValuationSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('valuations')->insert([
            [
                'id'           => 1,
                'user_id'      => 3,
                'name'         => 'user',
                'email'        => 'user@user.com',
                'phone_number' => '01911223344',
                'post_code'    => '1207',
                'price_from'   => 100.00,
                'price_to'     => 1000.00,
                'description'  => 'This is a demo description...',
                'date'         => '2024-08-17 00:00:00',
                'status'       => 'active',
                'created_at'   => Carbon::parse('2024-08-16 23:11:40'),
                'updated_at'   => Carbon::parse('2024-08-16 23:14:45'),
                'deleted_at'   => null,
            ],
        ]);

        //! Reset the AUTO_INCREMENT value
        DB::statement('ALTER TABLE valuations AUTO_INCREMENT = 2;');
    }
}
