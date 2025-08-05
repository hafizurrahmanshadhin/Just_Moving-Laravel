<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PropertyDocumentSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('property_documents')->insert([
            [
                'id'          => 1,
                'property_id' => 1,
                'document'    => 'backend/images/files/file.png',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 2,
                'property_id' => 1,
                'document'    => 'backend/images/files/file.png',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
            [
                'id'          => 3,
                'property_id' => 2,
                'document'    => 'backend/images/files/file.png',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => '2024-08-17 02:21:35',
            ],
            [
                'id'          => 4,
                'property_id' => 2,
                'document'    => 'backend/images/files/file.png',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => '2024-08-17 02:21:35',
            ],
            [
                'id'          => 5,
                'property_id' => 2,
                'document'    => 'backend/images/files/file.png',
                'status'      => 'active',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
                'deleted_at'  => null,
            ],
        ]);
    }
}
