<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            [
                'code' => 'administrator',
                'name' => 'Administrator',
                'description' => 'Administrator Role',
                'created_by' => 1
            ],
            [
                'code' => 'area-manager',
                'name' => 'Area Manager',
                'description' => 'Area Manager Role',
                'created_by' => 1
            ],
            [
                'code' => 'supplier',
                'name' => 'Supplier',
                'description' => 'Supplier Role',
                'created_by' => 1
            ]
        ];
        foreach ($roles as $role) {
            DB::table('roles')->insert($role);
        }
    }
}
