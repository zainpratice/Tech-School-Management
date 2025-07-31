<?php
namespace Database\Seeders;

use App\Models\Lga;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LgasTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('lgas')->delete();

        // Get states by country
        $nigeria = \App\Models\Country::where('code', 'NGA')->first();
        $pakistan = \App\Models\Country::where('code', 'PAK')->first();
        $india = \App\Models\Country::where('code', 'IND')->first();
        $usa = \App\Models\Country::where('code', 'USA')->first();

        if ($nigeria) {
            $nigerianStates = State::where('country_id', $nigeria->id)->get();
            
            // Nigerian cities for each state
            $nigerianCities = [
                'Lagos' => ['Lagos', 'Ikeja', 'Victoria Island', 'Lekki', 'Surulere', 'Oshodi', 'Alimosho', 'Ikorodu'],
                'Kano' => ['Kano', 'Fagge', 'Dala', 'Gwale', 'Tarauni', 'Ungogo', 'Dawakin Tofa', 'Rimin Gado'],
                'Kaduna' => ['Kaduna', 'Zaria', 'Kafanchan', 'Kachia', 'Kagarko', 'Soba', 'Giwa', 'Ikara'],
                'Rivers' => ['Port Harcourt', 'Okrika', 'Bonny', 'Degema', 'Eleme', 'Emuoha', 'Etche', 'Gokana'],
                'Ondo' => ['Akure', 'Ondo', 'Owo', 'Okitipupa', 'Ile-Oluji', 'Idanre', 'Ifedore', 'Ese Odo'],
                'Oyo' => ['Ibadan', 'Oyo', 'Ogbomosho', 'Iseyin', 'Saki', 'Igboho', 'Eruwa', 'Lanlate'],
                'Enugu' => ['Enugu', 'Nsukka', 'Awgu', 'Udi', 'Ezeagu', 'Oji River', 'Nkanu East', 'Nkanu West'],
                'Anambra' => ['Awka', 'Onitsha', 'Nnewi', 'Aguata', 'Anambra East', 'Anambra West', 'Anaocha', 'Ayamelum'],
                'Delta' => ['Asaba', 'Warri', 'Sapele', 'Ughelli', 'Agbor', 'Oleh', 'Burutu', 'Bomadi'],
                'Cross River' => ['Calabar', 'Ugep', 'Ikom', 'Ogoja', 'Obudu', 'Bekwarra', 'Biase', 'Akamkpa'],
                'Plateau' => ['Jos', 'Pankshin', 'Shendam', 'Langtang', 'Mangu', 'Bokkos', 'Barkin Ladi', 'Riyom'],
                'Sokoto' => ['Sokoto', 'Tambuwal', 'Goronyo', 'Wurno', 'Binji', 'Bodinga', 'Illela', 'Gudu'],
                'Katsina' => ['Katsina', 'Daura', 'Funtua', 'Malumfashi', 'Kankara', 'Mani', 'Mashi', 'Dandume'],
                'Bauchi' => ['Bauchi', 'Azare', 'Misau', 'Dass', 'Toro', 'Ningi', 'Gamawa', 'Darazo'],
                'Borno' => ['Maiduguri', 'Bama', 'Gwoza', 'Dikwa', 'Konduga', 'Mafa', 'Mobbar', 'Abadam'],
                'Adamawa' => ['Yola', 'Mubi', 'Ganye', 'Numan', 'Hong', 'Gombi', 'Song', 'Shelleng'],
                'Kebbi' => ['Birnin Kebbi', 'Argungu', 'Yauri', 'Zuru', 'Bunza', 'Gwandu', 'Jega', 'Kalgo'],
                'Zamfara' => ['Gusau', 'Kaura Namoda', 'Maradun', 'Talata Mafara', 'Bungudu', 'Gummi', 'Maru', 'Shinkafi'],
                'Yobe' => ['Damaturu', 'Potiskum', 'Gashua', 'Nguru', 'Geidam', 'Buni Yadi', 'Machina', 'Yusufari'],
                'Taraba' => ['Jalingo', 'Wukari', 'Takum', 'Bali', 'Gassol', 'Ibi', 'Lau', 'Sardauna'],
                'Niger' => ['Minna', 'Bida', 'Suleja', 'Kontagora', 'Lapai', 'Agaie', 'Rijau', 'Wushishi'],
                'Kwara' => ['Ilorin', 'Offa', 'Omu-Aran', 'Jebba', 'Lafiagi', 'Pategi', 'Kaiama', 'Igbaja'],
                'Kogi' => ['Lokoja', 'Okene', 'Idah', 'Kabba', 'Ankpa', 'Dekina', 'Ajaokuta', 'Adavi'],
                'Nasarawa' => ['Lafia', 'Keffi', 'Akwanga', 'Karu', 'Doma', 'Wamba', 'Nasarawa', 'Obi'],
                'Gombe' => ['Gombe', 'Dukku', 'Funakaye', 'Balanga', 'Billiri', 'Kaltungo', 'Shongom', 'Yamaltu/Deba'],
                'FCT' => ['Abuja', 'Gwagwalada', 'Kuje', 'Kwali', 'Abaji', 'Municipal Area Council']
            ];

            foreach ($nigerianStates as $state) {
                if (isset($nigerianCities[$state->name])) {
                    foreach ($nigerianCities[$state->name] as $city) {
                        Lga::create(['state_id' => $state->id, 'name' => $city]);
                    }
                }
            }
        }

        if ($pakistan) {
            $pakistaniStates = State::where('country_id', $pakistan->id)->get();
            
            // Pakistani cities for each province
            $pakistaniCities = [
                'Punjab' => ['Lahore', 'Faisalabad', 'Rawalpindi', 'Multan', 'Gujranwala', 'Sialkot', 'Bahawalpur', 'Sargodha'],
                'Sindh' => ['Karachi', 'Hyderabad', 'Sukkur', 'Larkana', 'Nawabshah', 'Mirpur Khas', 'Jacobabad', 'Shikarpur'],
                'Khyber Pakhtunkhwa' => ['Peshawar', 'Mardan', 'Abbottabad', 'Swat', 'Nowshera', 'Charsadda', 'Mansehra', 'Kohat'],
                'Balochistan' => ['Quetta', 'Turbat', 'Khuzdar', 'Chaman', 'Gwadar', 'Dera Bugti', 'Sibi', 'Loralai'],
                'Islamabad Capital Territory' => ['Islamabad', 'Rawalpindi', 'Murree', 'Taxila', 'Kahuta', 'Kallar Syedan', 'Kotli Sattian', 'Gujar Khan'],
                'Gilgit-Baltistan' => ['Gilgit', 'Skardu', 'Hunza', 'Nagar', 'Astore', 'Diamer', 'Ghanche', 'Shigar'],
                'Azad Kashmir' => ['Muzaffarabad', 'Mirpur', 'Kotli', 'Bhimber', 'Bagh', 'Hattian Bala', 'Neelum', 'Haveli']
            ];

            foreach ($pakistaniStates as $state) {
                if (isset($pakistaniCities[$state->name])) {
                    foreach ($pakistaniCities[$state->name] as $city) {
                        Lga::create(['state_id' => $state->id, 'name' => $city]);
                    }
                }
            }
        }

        if ($india) {
            $indianStates = State::where('country_id', $india->id)->get();
            
            // Indian cities for each state
            $indianCities = [
                'Maharashtra' => ['Mumbai', 'Pune', 'Nagpur', 'Thane', 'Nashik', 'Aurangabad', 'Solapur', 'Kolhapur'],
                'Delhi' => ['New Delhi', 'Old Delhi', 'Dwarka', 'Rohini', 'Pitampura', 'Janakpuri', 'Vikaspuri', 'Uttam Nagar'],
                'Karnataka' => ['Bangalore', 'Mysore', 'Hubli', 'Mangalore', 'Belgaum', 'Gulbarga', 'Davanagere', 'Bellary'],
                'Tamil Nadu' => ['Chennai', 'Coimbatore', 'Madurai', 'Salem', 'Tiruchirappalli', 'Vellore', 'Erode', 'Thoothukkudi'],
                'Gujarat' => ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar', 'Jamnagar', 'Anand', 'Bharuch'],
                'Uttar Pradesh' => ['Lucknow', 'Kanpur', 'Agra', 'Varanasi', 'Prayagraj', 'Ghaziabad', 'Noida', 'Meerut'],
                'West Bengal' => ['Kolkata', 'Howrah', 'Durgapur', 'Asansol', 'Siliguri', 'Bardhaman', 'Malda', 'Baharampur'],
                'Telangana' => ['Hyderabad', 'Warangal', 'Karimnagar', 'Nizamabad', 'Khammam', 'Adilabad', 'Nalgonda', 'Medak'],
                'Andhra Pradesh' => ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool', 'Rajahmundry', 'Tirupati', 'Kakinada'],
                'Kerala' => ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Thrissur', 'Kollam', 'Alappuzha', 'Palakkad', 'Kannur']
            ];

            foreach ($indianStates as $state) {
                if (isset($indianCities[$state->name])) {
                    foreach ($indianCities[$state->name] as $city) {
                        Lga::create(['state_id' => $state->id, 'name' => $city]);
                    }
                }
            }
        }

        if ($usa) {
            $usStates = State::where('country_id', $usa->id)->get();
            
            // US cities for each state
            $usCities = [
                'California' => ['Los Angeles', 'San Francisco', 'San Diego', 'Sacramento', 'San Jose', 'Fresno', 'Oakland', 'Long Beach'],
                'New York' => ['New York City', 'Buffalo', 'Rochester', 'Yonkers', 'Syracuse', 'Albany', 'New Rochelle', 'Mount Vernon'],
                'Texas' => ['Houston', 'Dallas', 'Austin', 'San Antonio', 'Fort Worth', 'El Paso', 'Arlington', 'Corpus Christi'],
                'Florida' => ['Miami', 'Orlando', 'Tampa', 'Jacksonville', 'Fort Lauderdale', 'Tallahassee', 'Gainesville', 'Pensacola'],
                'Illinois' => ['Chicago', 'Springfield', 'Peoria', 'Rockford', 'Naperville', 'Aurora', 'Decatur', 'Bloomington'],
                'Pennsylvania' => ['Philadelphia', 'Pittsburgh', 'Allentown', 'Erie', 'Reading', 'Scranton', 'Bethlehem', 'Lancaster'],
                'Ohio' => ['Columbus', 'Cleveland', 'Cincinnati', 'Toledo', 'Akron', 'Dayton', 'Parma', 'Canton'],
                'Michigan' => ['Detroit', 'Grand Rapids', 'Warren', 'Sterling Heights', 'Lansing', 'Ann Arbor', 'Flint', 'Dearborn'],
                'Georgia' => ['Atlanta', 'Savannah', 'Athens', 'Macon', 'Columbus', 'Augusta', 'Albany', 'Valdosta'],
                'North Carolina' => ['Charlotte', 'Raleigh', 'Greensboro', 'Durham', 'Winston-Salem', 'Fayetteville', 'Cary', 'Wilmington']
            ];

            foreach ($usStates as $state) {
                if (isset($usCities[$state->name])) {
                    foreach ($usCities[$state->name] as $city) {
                        Lga::create(['state_id' => $state->id, 'name' => $city]);
                    }
                }
            }
        }
    }
}
