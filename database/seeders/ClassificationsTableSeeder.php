<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClassificationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $classifications = [
            [
                'code' => 'cooperative',
                'name' => 'Cooperative',
                'description' => 'Cooperative description',
                'created_by' => 1
            ],
            [
                'code' => 'private',
                'name' => 'Private',
                'description' => 'Private description',
                'created_by' => 1
            ],
            [
                'code' => 'LGU',
                'name' => 'LGU',
                'description' => 'LGU description',
                'created_by' => 1
            ],
            [
                'code' => 'NGA',
                'name' => 'NGA',
                'description' => 'NGA description',
                'created_by' => 1
            ],
            [
                'code' => 'SUC',
                'name' => 'SUC',
                'description' => 'SUC description',
                'created_by' => 1
            ]
        ];

        foreach ($classifications as $classification) {
            DB::table('classifications')->insert($classification);
        }
    }
}
