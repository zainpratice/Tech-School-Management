<?php
namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountriesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('countries')->delete();

        $countries = [
            ['name' => 'Nigeria', 'code' => 'NGA'],
            ['name' => 'Pakistan', 'code' => 'PAK'],
            ['name' => 'India', 'code' => 'IND'],
            ['name' => 'United States', 'code' => 'USA'],
            ['name' => 'United Kingdom', 'code' => 'GBR'],
            ['name' => 'Canada', 'code' => 'CAN'],
            ['name' => 'Australia', 'code' => 'AUS'],
            ['name' => 'Germany', 'code' => 'DEU'],
            ['name' => 'France', 'code' => 'FRA'],
            ['name' => 'China', 'code' => 'CHN'],
            ['name' => 'Japan', 'code' => 'JPN'],
            ['name' => 'South Korea', 'code' => 'KOR'],
            ['name' => 'Brazil', 'code' => 'BRA'],
            ['name' => 'Mexico', 'code' => 'MEX'],
            ['name' => 'South Africa', 'code' => 'ZAF'],
            ['name' => 'Egypt', 'code' => 'EGY'],
            ['name' => 'Kenya', 'code' => 'KEN'],
            ['name' => 'Ghana', 'code' => 'GHA'],
            ['name' => 'Uganda', 'code' => 'UGA'],
            ['name' => 'Tanzania', 'code' => 'TZA'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
} 