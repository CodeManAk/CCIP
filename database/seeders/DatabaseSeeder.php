<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run AdminSeeder
        $this->call(AdminSeeder::class);

        // You can run other seeders here
        $this->call(CaseTypeSeeder::class);


    }
}
