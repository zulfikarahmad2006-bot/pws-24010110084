<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Province;
class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Province::firstOrCreate(['code' => 'NTB'], ['name' => 'Nusa Tenggara Barat']);
        Province::firstOrCreate(['code' => 'NTT'], ['name' => 'Nusa Tenggara Timur']);
        Province::firstOrCreate(['code' => 'BABEL'], ['name' => 'Kep. Bangka Belitung']);
    }
}