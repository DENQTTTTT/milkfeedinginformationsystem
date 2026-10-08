<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AreasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $areas = [ 
            [ 'code' => 'NL', 'name' => 'Northern Luzon', 'description' => 'Northern Luzon description', 'created_by' => 1 ],
            [ 'code' => 'SL', 'name' => 'Southern Luzon', 'description' => 'Southern Luzon description', 'created_by' => 1 ],
            [ 'code' => 'EV', 'name' => 'Eastern Visayas', 'description' => 'Eastern Visayas description', 'created_by' => 1 ],
            [ 'code' => 'CV', 'name' => 'Central Visayas', 'description' => 'Central Visayas description', 'created_by' => 1 ],
            [ 'code' => 'WV', 'name' => 'Western Visayas', 'description' => 'Western Visayas description', 'created_by' => 1 ],
            [ 'code' => 'NM', 'name' => 'Northern Mindanao', 'description' => 'Northern Mindanao description', 'created_by' => 1 ],
            [ 'code' => 'SM', 'name' => 'Southern Mindanao', 'description' => 'Southern Mindanao description', 'created_by' => 1 ],
            [ 'code' => 'NCR','name' => 'National Capital Region', 'description' => 'National Capital Region description', 'created_by' => 1 ],
        ];
        foreach ($areas as $area) {
            DB::table('areas')->insert($area);
        }
    }
}
