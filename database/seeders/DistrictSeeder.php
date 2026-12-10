<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '19.01' => [
                ['code' => '19.01.01', 'name' => 'Sungailiat'],
                ['code' => '19.01.02', 'name' => 'Belinyu'],
            ],
            '19.02' => [
                ['code' => '19.02.01', 'name' => 'Tanjungpandan'],
                ['code' => '19.02.02', 'name' => 'Badau'],
            ],
            '19.04' => [
                ['code' => '19.04.01', 'name' => 'Koba'],
                ['code' => '19.04.02', 'name' => 'Pangkalan Baru'],
            ],
            '19.71' => [
                ['code' => '19.71.01', 'name' => 'Bukit Intan'],
                ['code' => '19.71.02', 'name' => 'Pangkal Balam'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as $item) {
                District::create($item + ['city_id' => $city->id]);
            }
        }
    }
}