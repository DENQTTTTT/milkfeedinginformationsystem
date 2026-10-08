<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RefregionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $refregions = [ 
            [ 
                'psgcCode' => '010000000', 
                'regDesc' => 'Ilocos Region (Region I)', 
                'regCode' => '01', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '020000000', 
                'regDesc' => 'Cagayan Valley (Region II)', 
                'regCode' => '02', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '030000000', 
                'regDesc' => 'Central Luzon (Region III)', 
                'regCode' => '03', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '040000000', 
                'regDesc' => 'CALABARZON (Region IV-A)', 
                'regCode' => '04', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '170000000', 
                'regDesc' => 'MIMAROPA (Region IV-B)', 
                'regCode' => '17', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '050000000', 
                'regDesc' => 'Bicol (Region V)', 
                'regCode' => '05', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '060000000', 
                'regDesc' => 'Western Visayas (Region VI)', 
                'regCode' => '06', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '070000000', 
                'regDesc' => 'Central Visayas (Region VII)', 
                'regCode' => '07', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '080000000', 
                'regDesc' => 'Eastern Visayas (Region VIII)', 
                'regCode' => '08', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '090000000', 
                'regDesc' => 'Zamboanga Peninsula (Region IX)', 
                'regCode' => '09', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '100000000', 
                'regDesc' => 'Northern Mindanao (Region X)', 
                'regCode' => '10', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '110000000', 
                'regDesc' => 'Davao Region (Region XI)', 
                'regCode' => '11', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '120000000', 
                'regDesc' => 'SOCCSKSARGEN (Region XII)', 
                'regCode' => '12', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '130000000', 
                'regDesc' => 'National Capital Region (NCR)', 
                'regCode' => '13', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '140000000', 
                'regDesc' => 'Cordillera Administrative Region (CAR)', 
                'regCode' => '14', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '150000000', 
                'regDesc' => 'Bangsamoro Autonomous Region of Muslim Mindanao (BARMM)', 
                'regCode' => '15', 
                'created_by' => 1 
            ],
            [ 
                'psgcCode' => '160000000', 
                'regDesc' => 'CARAGA (Region XIII)', 
                'regCode' => '16', 
                'created_by' => 1 
            ],
        ];

        foreach ($refregions as $refregion) {
            DB::table('refregion')->insert($refregion);
        }
    }
}
