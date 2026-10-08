<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SubModulesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sub_modules = [
            //Module 1 Registration
            [   
                'module_id' => '1',
                'code' => 'agencies',
                'name' => 'Agencies',
                'description' => 'Government Agencies Description',
                'slug' => 'agencies',
                'icon' => 'icon-simple-add',
                'order' => '1', //1
                'created_by' => 1
            ],
            [   
                'module_id' => '1',
                'code' => 'suppliers',
                'name' => 'Suppliers',
                'description' => 'Suppliers Description',
                'slug' => 'suppliers',
                'icon' => 'icon-simple-add',
                'order' => '2', //2
                'created_by' => 1
            ],
            //Module 2 Systems
            [
                'module_id' => '2',
                'code' => 'milk-feedings',
                'name' => 'Milk Feedings',
                'description' => 'Milk Feedings Description',
                'slug' => 'milk-feedings',
                'icon' => 'icon-simple-add',
                'order' => '3',
                'created_by' => 1
            ],
            [
                'module_id' => '3',
                'code' => 'systems-reports',
                'name' => 'Systems Reports',
                'description' => 'Systems Reports Description',
                'slug' => 'systems-reports',
                'icon' => 'icon-simple-add',
                'order' => '4',
                'created_by' => 1
            ],

            //Module 3 Memberships
            [   
                'module_id' => '4',
                'code' => 'accounts',
                'name' => 'Accounts',
                'description' => 'Accounts Description',
                'slug' => 'accounts',
                'icon' => 'icon-simple-add',
                'order' => '5',
                'created_by' => 1
            ],
            [   
                'module_id' => '4',
                'code' => 'roles',
                'name' => 'Roles',
                'description' => 'Roles Description',
                'slug' => 'roles',
                'icon' => 'icon-simple-add',
                'order' => '6',
                'created_by' => 1
            ],

            //Header 4 Settings
            [   
                'module_id' => '5',
                'code' => 'classifications',
                'name' => 'Classifications',
                'description' => 'Classifications Description',
                'slug' => 'classifications',
                'icon' => 'icon-simple-add',
                'order' => '7',
                'created_by' => 1
            ],
            [   
                'module_id' => '5',
                'code' => 'production_types',
                'name' => 'Production Types',
                'description' => 'Production Types Description',
                'slug' => 'production-types',
                'icon' => 'icon-simple-add',
                'order' => '8',
                'created_by' => 1
            ],
            [   
                'module_id' => '5',
                'code' => 'pasteurizer-types',
                'name' => 'Pasteurizer Types',
                'description' => 'Pasteurizer Types Description',
                'slug' => 'pasteurizer-types',
                'icon' => 'icon-simple-add',
                'order' => '9',
                'created_by' => 1
            ],
            [   
                'module_id' => '5',
                'code' => 'unit-types',
                'name' => 'Unit Types',
                'description' => 'Unit Types Description',
                'slug' => 'unit-types',
                'icon' => 'icon-simple-add',
                'order' => '10',
                'created_by' => 1
            ],
            [   
                'module_id' => '5',
                'code' => 'delivery-vehicles',
                'name' => 'Delivery Vehicles',
                'description' => 'Delivery Vehicles Description',
                'slug' => 'delivery-vehicles',
                'icon' => 'icon-simple-add',
                'order' => '11',
                'created_by' => 1
            ],
            //Module 5 Developers
           
            //Module 6 Menus
            [   
                'module_id' => '6',
                'code' => 'headers',
                'name' => 'Headers',
                'description' => 'Headers Description',
                'slug' => 'headers',
                'icon' => 'icon-simple-add',
                'order' => '12',
                'created_by' => 1
            ],
            [   
                'module_id' => '6',
                'code' => 'modules',
                'name' => 'Modules',
                'description' => 'Modules Description',
                'slug' => 'modules',
                'icon' => 'icon-simple-add',
                'order' => '13',
                'created_by' => 1
            ],
            [   
                'module_id' => '6',
                'code' => 'sub-modules',
                'name' => 'Sub Modules',
                'description' => 'Sub Modules Description',
                'slug' => 'sub-modules',
                'icon' => 'icon-simple-add',
                'order' => '14',
                'created_by' => 1
            ],

            //Module 7 Audit Logs
            [   
                'module_id' => '7',
                'code' => 'system-histories',
                'name' => 'System Histories',
                'description' => 'System Histories Description',
                'slug' => 'system-histories',
                'icon' => 'icon-simple-add',
                'order' => '15',
                'created_by' => 1
            ]
        ];

        foreach ($sub_modules as $sub_module) {
            DB::table('sub_modules')->insert($sub_module);
        }
    }
}
