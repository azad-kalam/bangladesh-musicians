<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class UpazilaSeeder extends Seeder
{
    public function run(): void
    {
        $json = File::get(database_path('json_data/bangladesh-upazilas.json'));

        $data = json_decode($json, true);

        DB::table('upazilas')->truncate();

        foreach ($data as $upazila) { // ✅ এখানে fix
            DB::table('upazilas')->insert([
                'id' => $upazila['id'],
                'district_id' => $upazila['district_id'],
                'name' => $upazila['name'],
                'bn_name' => $upazila['bn_name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}