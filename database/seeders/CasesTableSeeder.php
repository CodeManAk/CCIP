<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CasesTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        for ($i = 1; $i <= 20; $i++) {

            DB::table('cases')->insert([
                'api_token'   => null,
                'case_number' => 'CASE' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'title'       => 'Case Title ' . $i,
                'case_type_id'=> rand(1, 10),  // assuming 5 types exist
                'year'        => 2025,
                'filing_date' => $faker->date('Y-m-d'),
                'status'      => $faker->randomElement(['pending', 'disposed']),
                'isPublic'    => 1,
                'description' => $faker->sentence(10),
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ]);
        }
    }
}
