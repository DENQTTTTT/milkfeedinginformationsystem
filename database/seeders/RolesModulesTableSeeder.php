<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesModulesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles_modules = [
            //Super Admin
            [   
                'role_id' => '1',
                'module_id' => '1',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'module_id' => '2',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'module_id' => '3',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'module_id' => '4',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'module_id' => '5',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'module_id' => '6',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'module_id' => '7',
                'created_by' => 1
            ], 
        ];

        foreach ($roles_modules as $roles_module) {
            DB::table('roles_modules')->insert($roles_module);
        }
    }
}
