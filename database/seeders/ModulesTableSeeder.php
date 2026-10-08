<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ModulesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $modules = [
            //Header 1 Registration
            [   
                'header_id' => '1',
                'code' => 'entities',
                'name' => 'Entities',
                'description' => 'Entities Description',
                'slug' => 'entities',
                'icon' => 'icon-bank',
                'order' => '1',
                'created_by' => 1
            ],

            //Header 2 Systems
            [   
                'header_id' => '2',
                'code' => 'programs',
                'name' => 'Programs',
                'description' => 'Programs Description',
                'slug' => 'programs',
                'icon' => 'icon-bank',
                'order' => '2',
                'created_by' => 1
            ],
            [   
                'header_id' => '2',
                'code' => 'systems-reports',
                'name' => 'Systems Reports',
                'description' => 'Systems Reports Description',
                'slug' => 'systems-reports',
                'icon' => 'icon-single-copy-04',
                'order' => '3',
                'created_by' => 1
            ],

            //Header 3 Memberships
            [   
                'header_id' => '3',
                'code' => 'users',
                'name' => 'Users',
                'description' => 'Users Description',
                'slug' => 'users',
                'icon' => 'icon-single-02',
                'order' => '4',
                'created_by' => 1
            ],
            
            //Header 4 Settings
            [   
                'header_id' => '4',
                'code' => 'administrations',
                'name' => 'Administrations',
                'description' => 'administrations Description',
                'slug' => 'administrations',
                'icon' => 'icon-settings-gear-63',
                'order' => '5',
                'created_by' => 1
            ],

            //Header 5 Developers
            [   
                'header_id' => '5',
                'code' => 'menus',
                'name' => 'Menus',
                'description' => 'Menus Description',
                'slug' => 'menus',
                'icon' => 'icon-paper',
                'order' => '6',
                'created_by' => 1
            ],
            [   
                'header_id' => '5',
                'code' => 'audit-logs',
                'name' => 'Audit Logs',
                'description' => 'Audit Logs Description',
                'slug' => 'audit-logs',
                'icon' => 'icon-settings',
                'order' => '7', //7
                'created_by' => 1
            ]
        ];

        foreach ($modules as $module) {
            DB::table('modules')->insert($module);
        }
    }
}
