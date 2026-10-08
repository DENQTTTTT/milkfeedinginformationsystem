<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DeliveryVehiclesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $delivery_vehicles = [
            [
                'code' => 'TRCK',
                'name' => 'Truck',
                'description' => 'Truck description',
                'created_by' => 1
            ],
            [
                'code' => 'OTSRCD',
                'name' => 'Outsourced',
                'description' => 'Outsourced description',
                'created_by' => 1
            ]
        ];

        foreach ($delivery_vehicles as $delivery_vehicle) {
            DB::table('delivery_vehicles')->insert($delivery_vehicle);
        }
    }
}
