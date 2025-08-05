<?php

namespace Database\Seeders;

use App\Models\Agency;
use Hash;
use Illuminate\Database\Seeder;

class AgencySeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $agencies = [
            [
                'name'      => 'Agency',
                'user_name' => 'agency',
                'email'     => 'agency@agency.com',
                'password'  => Hash::make('12345678'),
                'avatar'    => 'backend/images/faces/4.jpg',
                'role'      => 'agency',
                'status'    => 'active',
            ],
        ];

        foreach ($agencies as $agency) {
            Agency::create($agency);
        }
    }
}
