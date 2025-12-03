<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\CourtController;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class court extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar',
            'Jamnagar', 'Junagadh', 'Anand', 'Mehsana', 'Gandhinagar',
            'Navsari', 'Bharuch', 'Patan', 'Porbandar', 'Amreli',
            'Banaskantha', 'Kutch', 'Dahod', 'Valsad', 'Morbi',
        ];
        foreach ($cities as $city) {
            (new CourtController)->store(new Request([
                'name' => $city.' District Court',
                'type' => strtoupper(([
                    'Civil Court',
                    'Criminal Court',
                    'Family Court',
                    'Labour Court',
                    'Commercial Court',
                    'Bankruptcy Court',
                    'Tribunal',
                    'Juvenile Court',
                    'Tax Court',
                    'Environmental Court',
                ])[rand(0, 9)]),
                'location' => $city.', Gujarat',
            ]));
        }
    }
}
