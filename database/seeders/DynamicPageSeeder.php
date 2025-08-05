<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DynamicPageSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('dynamic_pages')->insert([
            [
                'id'           => 1,
                'page_title'   => 'Privacy Policy',
                'page_slug'    => 'privacy-policy',
                'page_content' => '<p>Your HTML content here...</p>',
                'status'       => 'active',
                'created_at'   => Carbon::parse('2024-08-03 03:11:50'),
                'updated_at'   => Carbon::parse('2024-08-03 03:11:50'),
                'deleted_at'   => null,
            ],
            [
                'id'           => 2,
                'page_title'   => 'Privacy & Terms',
                'page_slug'    => 'privacy-terms',
                'page_content' => '<p>t is along established</p>',
                'status'       => 'active',
                'created_at'   => Carbon::parse('2024-08-03 03:12:27'),
                'updated_at'   => Carbon::parse('2024-08-03 03:12:27'),
                'deleted_at'   => null,
            ],
        ]);
    }
}
