<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AgenciesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $agencies = [
            [ 
                'code' => 'dswd', 
                'name' => 'Department of Social Welfare and Development',
                'created_by' => 1 
            ],
            [ 
                'code' => 'deped', 
                'name' => 'Department of Education',
                'created_by' => 1 
            ],
        ];
        foreach ($agencies as $agency) {
            DB::table('agencies')->insert($agency);
        }
    }
}
