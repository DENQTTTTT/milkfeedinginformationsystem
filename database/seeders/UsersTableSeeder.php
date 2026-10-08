<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'area_id' => 8,
            'name' => 'Administrator',
            'email' => 'email-administrator@nda.da.gov.ph',
            'username' => 'administrator',
            'password' => Hash::make('administrator'),
            'code' => 'GODCODE1',
            'email_verified_at' => now(),
            'is_email' => 1,
            'type' => 1,
            'file_path' => rand(1,20).'.png',
            'created_at' => now(),
            'created_by' => 1
        ]);
    }
}
