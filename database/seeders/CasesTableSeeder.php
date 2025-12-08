<?php

namespace Database\Seeders;

use Carbon\Traits\Timestamp;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CasesTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        for ($i = 1; $i <= 20; $i++) {
            $date=$faker->date('Y-m-d');
            $year= date('Y', strtotime($date));
            DB::table('cases')->insert([
                'case_number' => 'CASE'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'title' => 'Case Title '.$i,
                'case_type_id' => rand(1, 10),
                'court_id' => rand(1, 20),   
                'year' => $year,
                'filing_date' => $date,
                'status' => $faker->randomElement(['pending', 'disposed']),
                'isPublic' => $faker->randomElement(['on', 'off']),
                'description' => $faker->sentence(10),
                'created_at' => $date,
                'updated_at' => now(),
            ]);

        }
    }
}
