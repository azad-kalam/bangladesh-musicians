<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $json = File::get(database_path('json_data/bangladesh-districts.json'));
        $data = json_decode($json);

        foreach ($data as $item) {
            DB::table('districts')->insert([
                'id' => $item->id,
                'district_name' => $item->district_name,
                'bn_name' => $item->bn_name
            ]);
        }
    }
}