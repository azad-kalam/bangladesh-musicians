<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // optional function
        update_static_option('site_script_version', '1.2.6');

        $this->call([
            DistrictSeeder::class,
            UpazilaSeeder::class,
        ]);
    }
}