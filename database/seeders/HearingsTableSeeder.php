<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HearingsTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        for ($caseId = 1; $caseId <= 20; $caseId++) {

            for ($h = 1; $h <= 5; $h++) {

                DB::table('hearings')->insert([
                    'case_id'      => $caseId,
                    'is_next'      => $h === 5 ? 1 : 0, // last hearing is the next one
                    'hearing_date' => Carbon::now()->addDays(rand(5, 60)),
                    'notes'        => $faker->sentence(200),
                    'created_at'   => Carbon::now(),
                    'updated_at'   => Carbon::now(),
                ]);
            }
        }
    }
}
