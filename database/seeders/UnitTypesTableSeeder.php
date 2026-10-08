<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UnitTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $unit_types = [
            [
                'code' => 'L',
                'name' => 'Liters',
                'description' => 'Liters description',
                'created_by' => 1
            ],
            [
                'code' => 'ml',
                'name' => 'Milliliter',
                'description' => 'Milliliter description',
                'created_by' => 1
            ],
            [
                'code' => 'hr',
                'name' => 'Hour',
                'description' => 'Hour description',
                'created_by' => 1
            ],
        ];

        foreach ($unit_types as $unit_type) {
            DB::table('unit_types')->insert($unit_type);
        }
    }
}
