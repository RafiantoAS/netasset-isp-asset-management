<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

class DemoDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $originalConnection = DB::getDefaultConnection();

        config(['database.default' => 'mysql_demo']);
        DB::setDefaultConnection('mysql_demo');

        try {
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            $this->call([
                RolePermissionSeeder::class,
                UserSeeder::class,
                ProviderSeeder::class,
            ]);

            app()[PermissionRegistrar::class]->forgetCachedPermissions();
        } finally {
            config(['database.default' => $originalConnection]);
            DB::setDefaultConnection($originalConnection);
        }
    }
}
