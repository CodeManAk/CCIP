<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PartiesTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        for ($caseId = 1; $caseId <= 20; $caseId++) {
for( $i = 1; $i <= 3; $i++) {
            // Petitioner
            DB::table('parties')->insert([
                'case_id'     => $caseId,
                'party_name'  => $faker->firstName(),
                'party_type'  => 'petitioner',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ]);

            // Respondent
            DB::table('parties')->insert([
                'case_id'     => $caseId,
                'party_name'  => $faker->firstName(),
                'party_type'  => 'respondent',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ]);
        }
        }
    }
}
