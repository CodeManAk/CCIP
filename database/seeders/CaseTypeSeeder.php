<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CaseTypeSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('case_types')->insert([
            ['type_name' => 'Civil Case', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'Criminal Case', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'Family Case', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'Property Case', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'Labor Case', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'Tax Case', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'Consumer Court Case', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'High Court Appeal', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'Supreme Court Appeal', 'created_at' => $now, 'updated_at' => $now],
            ['type_name' => 'Cyber Crime Case', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
