<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Court;
use App\Models\Judge;

class CourtJudgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courts = Court::all();
        $judges = Judge::all();

        foreach ($courts as $court) {
            // assign 2 random judges
            $court->judges()->attach(
                $judges->random(2)->pluck('id')->toArray()
            );
            
        }
    }
}
