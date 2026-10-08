<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesSubModulesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles_sub_modules = [
            //SuperAdmin
            [   
                'role_id' => '1',
                'sub_module_id' => '1',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'sub_module_id' => '2',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'sub_module_id' => '3',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'sub_module_id' => '4',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'sub_module_id' => '5',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'sub_module_id' => '6',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'sub_module_id' => '7',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'sub_module_id' => '8',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'sub_module_id' => '9',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'sub_module_id' => '10',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'sub_module_id' => '11',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'sub_module_id' => '12',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'sub_module_id' => '13',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'sub_module_id' => '14',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'sub_module_id' => '15',
                'permissions' => '1,1,1,1',
                'created_by' => 1
            ],
        ];

        foreach ($roles_sub_modules as $roles_sub_module) {
            DB::table('roles_sub_modules')->insert($roles_sub_module);
        }
    }
}
