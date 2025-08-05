<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhotoGallerySeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('photo_galleries')->insert([
            [
                'id'          => 1,
                'user_id'     => 4,
                'property_id' => 1,
                'image'       => 'backend/images/photos/blog-sug5.jpg',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 2,
                'user_id'     => 4,
                'property_id' => 1,
                'image'       => 'backend/images/photos/blog-sug5.jpg',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 3,
                'user_id'     => 4,
                'property_id' => 2,
                'image'       => 'backend/images/photos/blog-sug5.jpg',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => Carbon::now(),
            ],
            [
                'id'          => 4,
                'user_id'     => 4,
                'property_id' => 2,
                'image'       => 'backend/images/photos/blog-sug5.jpg',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => Carbon::now(),
            ],
            [
                'id'          => 5,
                'user_id'     => 4,
                'property_id' => 2,
                'image'       => 'backend/images/photos/blog-sug5.jpg',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
        ]);
    }
}
