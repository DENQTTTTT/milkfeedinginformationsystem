<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PasteurizerTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pasteurizer_types = [
            [
                'code' => 'PHE',
                'name' => 'Plate Heat Exchanger',
                'description' => 'Plant description',
                'created_by' => 1
            ],
            [
                'code' => 'BOILER',
                'name' => 'Boiler',
                'description' => 'Boiler description',
                'created_by' => 1
            ],
            [
                'code' => 'VATP',
                'name' => 'Vat Pasteurization',
                'description' => 'Vat Pasteurization description',
                'created_by' => 1
            ],
        ];

        foreach ($pasteurizer_types as $pasteurizer_type) {
            DB::table('pasteurizer_types')->insert($pasteurizer_type);
        }
    }
}
