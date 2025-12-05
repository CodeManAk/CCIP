<?php

namespace Database\Seeders;

use App\Models\Cases;
use Illuminate\Database\Seeder;
use App\Models\CourtCase;
use App\Models\Judge;
use App\Models\CaseJudge;   // <-- CORRECT MODEL
use Carbon\Carbon;

class CaseJudgePivotSeeder extends Seeder
{
    public function run(): void
    {
        $cases  = Cases::all();
        $judges = Judge::all();

        foreach ($cases as $case) {

            // Judges from same court
            $caseJudges = $judges->where('court_id', $case->court_id);

            if ($caseJudges->count() == 0) {
                continue;
            }

            // Pick 1–3 judges
            $assigned = $caseJudges->random(rand(1, min(3, $caseJudges->count())));

            foreach ($assigned as $judge) {
                CaseJudge::create([
                    'case_id'  => $case->id,
                    'court_id' => $case->court_id,
                    'judge_id' => $judge->id,
                ]);
            }
        }
    }
}
