<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AreasRegionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $areas_regions = [ 
            //Northern Luzon
            [ 
                'area_id' => '1', 
                'regCode' => '01',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '1', 
                'regCode' => '02',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '1', 
                'regCode' => '03',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '1', 
                'regCode' => '14',
                'created_by' => 1 
            ],
            //Southern Luzon
            [ 
                'area_id' => '2', 
                'regCode' => '04',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '2', 
                'regCode' => '17',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '2', 
                'regCode' => '05',
                'created_by' => 1 
            ],
            //Eastern Visayas
            [ 
                'area_id' => '3', 
                'regCode' => '08',
                'created_by' => 1 
            ],
            //Central Visayas
            [ 
                'area_id' => '4', 
                'regCode' => '07',
                'created_by' => 1 
            ],
            //Western Visayas
            [ 
                'area_id' => '5', 
                'regCode' => '06',
                'created_by' => 1 
            ],
            //Northern Mindanao
            [ 
                'area_id' => '6', 
                'regCode' => '09',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '6', 
                'regCode' => '10',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '7', 
                'regCode' => '11',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '6', 
                'regCode' => '16',
                'created_by' => 1 
            ],
            //Southern Mindanao
            [ 
                'area_id' => '7', 
                'regCode' => '15',
                'created_by' => 1 
            ],
            [ 
                'area_id' => '7', 
                'regCode' => '12',
                'created_by' => 1 
            ],
            //National Capital Region
            [ 
                'area_id' => '8', 
                'regCode' => '13',
                'created_by' => 1 
            ],
        ];
        foreach ($areas_regions as $areas_region) {
            DB::table('areas_regions')->insert($areas_region);
        }
    }
}
