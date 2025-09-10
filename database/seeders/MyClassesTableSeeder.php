<?php
namespace Database\Seeders;

use App\Models\ClassType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MyClassesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('my_classes')->delete();
        $ct = ClassType::pluck('id')->all();

        $data = [
            // Nursery Classes
            ['name' => 'Nursery 1', 'class_type_id' => $ct[2]],
            ['name' => 'Nursery 2', 'class_type_id' => $ct[2]],
            ['name' => 'Nursery 3', 'class_type_id' => $ct[2]],
            
            // Primary Classes (Grade 1-5)
            ['name' => 'Grade 1', 'class_type_id' => $ct[3]],
            ['name' => 'Grade 2', 'class_type_id' => $ct[3]],
            ['name' => 'Grade 3', 'class_type_id' => $ct[3]],
            ['name' => 'Grade 4', 'class_type_id' => $ct[3]],
            ['name' => 'Grade 5', 'class_type_id' => $ct[3]],
            
            // Middle School Classes (Grade 6-8)
            ['name' => 'Grade 6', 'class_type_id' => $ct[4]],
            ['name' => 'Grade 7', 'class_type_id' => $ct[4]],
            ['name' => 'Grade 8', 'class_type_id' => $ct[4]],
            
            // High School Classes (Grade 9-12)
            ['name' => 'Grade 9', 'class_type_id' => $ct[5]],
            ['name' => 'Grade 10', 'class_type_id' => $ct[5]],
            ['name' => 'Grade 11', 'class_type_id' => $ct[5]],
            ['name' => 'Grade 12', 'class_type_id' => $ct[5]],
            
            // Keep old naming for backward compatibility
            ['name' => 'Primary 1', 'class_type_id' => $ct[3]],
            ['name' => 'Primary 2', 'class_type_id' => $ct[3]],
            ['name' => 'JSS 2', 'class_type_id' => $ct[4]],
            ['name' => 'JSS 3', 'class_type_id' => $ct[4]],
            ['name' => 'SSS 1', 'class_type_id' => $ct[5]],
            ['name' => 'SSS 2', 'class_type_id' => $ct[5]],
            ['name' => 'SSS 3', 'class_type_id' => $ct[5]],
            ];

        DB::table('my_classes')->insert($data);

    }
}
