<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesHeadersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles_headers = [
            //Super Admin
            [   
                'role_id' => '1',
                'header_id' => '1',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'header_id' => '2',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'header_id' => '3',
                'created_by' => 1
            ], 
            [   
                'role_id' => '1',
                'header_id' => '4',
                'created_by' => 1
            ],
            [   
                'role_id' => '1',
                'header_id' => '5',
                'created_by' => 1
            ],
        ];

        foreach ($roles_headers as $roles_header) {
            DB::table('roles_headers')->insert($roles_header);
        }
    }
}
