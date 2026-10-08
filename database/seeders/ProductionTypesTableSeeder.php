<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $production_types = [
            [
                'code' => 'PLANT',
                'name' => 'Plant',
                'description' => 'Plant description',
                'created_by' => 1
            ],
            [
                'code' => 'KITCHEN',
                'name' => 'Kitchen',
                'description' => 'Kitchen description',
                'created_by' => 1
            ],
        ];

        foreach ($production_types as $production_type) {
            DB::table('production_types')->insert($production_type);
        }
    }
}
