<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([UsersTableSeeder::class]);
        $this->call([HeadersTableSeeder::class]);
        $this->call([ModulesTableSeeder::class]);
        $this->call([SubModulesTableSeeder::class]);
        $this->call([RolesTableSeeder::class]);
        $this->call([RolesHeadersTableSeeder::class]);
        $this->call([RolesModulesTableSeeder::class]);
        $this->call([RolesSubModulesTableSeeder::class]);
        $this->call([UsersRolesTableSeeder::class]);
        $this->call([RefregionTableSeeder::class]);
        $this->call([RefprovinceTableSeeder::class]);
        $this->call([RefcitymunTableSeeder::class]);
        //$this->call([RefbrgyTableSeeder::class]);
        $this->call([AreasRegionsTableSeeder::class]);
        $this->call([AreasTableSeeder::class]);
        $this->call([AgenciesTableSeeder::class]);
        $this->call([ClassificationsTableSeeder::class]);
        $this->call([ProductionTypesTableSeeder::class]);
        $this->call([PasteurizerTypesTableSeeder::class]);
        $this->call([UnitTypesTableSeeder::class]);
        $this->call([DeliveryVehiclesTableSeeder::class]);
    }
}
