<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersRolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users_roles = [
            [
                'user_id' => 1,
                'role_id' => 1,
                'created_by' => 1
            ],
        ];

        foreach ($users_roles as $users_role) {
            DB::table('users_roles')->insert($users_role);
        }
    }
}
