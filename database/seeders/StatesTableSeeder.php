<?php
namespace Database\Seeders;

use App\Models\State;
use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('states')->delete();

        // Get country IDs
        $nigeria = Country::where('code', 'NGA')->first();
        $pakistan = Country::where('code', 'PAK')->first();
        $india = Country::where('code', 'IND')->first();
        $usa = Country::where('code', 'USA')->first();
        $uk = Country::where('code', 'GBR')->first();

        // Nigerian States
        $nigerianStates = [
            'Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 'Benue', 'Borno', 
            'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 'Enugu', 'FCT', 'Gombe', 'Imo', 
            'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara', 'Lagos', 'Nasarawa', 
            'Niger', 'Ogun', 'Ondo', 'Osun', 'Oyo', 'Plateau', 'Rivers', 'Sokoto', 'Taraba', 
            'Yobe', 'Zamfara'
        ];

        // Pakistani Provinces/Territories
        $pakistaniStates = [
            'Punjab', 'Sindh', 'Khyber Pakhtunkhwa', 'Balochistan', 'Islamabad Capital Territory',
            'Gilgit-Baltistan', 'Azad Kashmir'
        ];

        // Indian States (major ones)
        $indianStates = [
            'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 
            'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 
            'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 
            'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 
            'Uttar Pradesh', 'Uttarakhand', 'West Bengal'
        ];

        // US States (major ones)
        $usStates = [
            'Alabama', 'Alaska', 'Arizona', 'Arkansas', 'California', 'Colorado', 'Connecticut',
            'Delaware', 'Florida', 'Georgia', 'Hawaii', 'Idaho', 'Illinois', 'Indiana', 'Iowa',
            'Kansas', 'Kentucky', 'Louisiana', 'Maine', 'Maryland', 'Massachusetts', 'Michigan',
            'Minnesota', 'Mississippi', 'Missouri', 'Montana', 'Nebraska', 'Nevada', 'New Hampshire',
            'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'North Dakota', 'Ohio',
            'Oklahoma', 'Oregon', 'Pennsylvania', 'Rhode Island', 'South Carolina', 'South Dakota',
            'Tennessee', 'Texas', 'Utah', 'Vermont', 'Virginia', 'Washington', 'West Virginia',
            'Wisconsin', 'Wyoming'
        ];

        // UK Countries/Regions
        $ukStates = [
            'England', 'Scotland', 'Wales', 'Northern Ireland'
        ];

        // Create states for each country
        if ($nigeria) {
            foreach ($nigerianStates as $state) {
                State::create(['name' => $state, 'country_id' => $nigeria->id]);
            }
        }

        if ($pakistan) {
            foreach ($pakistaniStates as $state) {
                State::create(['name' => $state, 'country_id' => $pakistan->id]);
            }
        }

        if ($india) {
            foreach ($indianStates as $state) {
                State::create(['name' => $state, 'country_id' => $india->id]);
            }
        }

        if ($usa) {
            foreach ($usStates as $state) {
                State::create(['name' => $state, 'country_id' => $usa->id]);
            }
        }

        if ($uk) {
            foreach ($ukStates as $state) {
                State::create(['name' => $state, 'country_id' => $uk->id]);
            }
        }
    }
}
