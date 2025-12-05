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
        $this->call([
            AdminSeeder::class,
            CaseTypeSeeder::class,
            court::class,
            judge::class,
            CasesTableSeeder::class,
            PartiesTableSeeder::class,
            HearingsTableSeeder::class,
            CaseJudgePivotSeeder::class,
        ]);

    }
}
