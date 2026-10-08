<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HeadersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $headers = [
            [
                'code' => 'registration',
                'name' => 'Registration',
                'description' => 'Registration Description',
                'slug' => 'registration',
                'order' => '1',
                'created_by' => 1
            ],
            [
                'code' => 'systems',
                'name' => 'Systems',
                'description' => 'Systems Description',
                'slug' => 'systems',
                'order' => '2',
                'created_by' => 1
            ],
            [
                'code' => 'memberships',
                'name' => 'Memberships',
                'description' => 'Memberships Description',
                'slug' => 'memberships',
                'order' => '3',
                'created_by' => 1
            ],
            [
                'code' => 'settings',
                'name' => 'Settings',
                'description' => 'Settings Description',
                'slug' => 'settings',
                'order' => '4',
                'created_by' => 1
            ],
            [
                'code' => 'developers',
                'name' => 'Developers',
                'description' => 'Developers Description',
                'slug' => 'developers',
                'order' => '5',
                'created_by' => 1
            ]
        ];

        foreach ($headers as $header) {
            DB::table('headers')->insert($header);
        }
    }
}
