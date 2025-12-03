<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\JudgeController;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;

class judge extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstNames = ['Rahul', 'Ankit', 'Priya', 'Sneha', 'Jay', 'Harsh', 'Nisha', 'Pooja', 'Kiran', 'Dhruv'];
        $lastNames  = ['Shah', 'Patel', 'Trivedi', 'Mehta', 'Joshi', 'Raval', 'Bhatt', 'Desai', 'Vyas', 'Pandya'];
        $designations = ['District Judge', 'Sessions Judge', 'Civil Judge', 'Senior Civil Judge', 'Additional District Judge', 'Magistrate', 'Chief Judge', 'Ad-hoc Judge'];

        for ($i = 1; $i <= 40; $i++) {
            $appointedAt = date('Y-m-d', mt_rand(strtotime('1990-01-01'), strtotime('2018-12-31')));
            $retiredAt = (rand(0, 1) === 1)
                ? date('Y-m-d', mt_rand(strtotime($appointedAt . ' + 5 years'), strtotime($appointedAt . ' + 40 years')))
                : null;

            (new JudgeController())->store(new Request([
                'court_id' => rand(1, 20),
                'name' => $firstNames[array_rand($firstNames)] . " " . $lastNames[array_rand($lastNames)],
                'code' => "JDG-" . rand(1000, 9999),
                'experience_years' => (string) rand(3, 25),
                'designation' => $designations[array_rand($designations)],
                'appointed_at' => $appointedAt,
                'retired_at' => $retiredAt
            ]));
        }
    }
}
