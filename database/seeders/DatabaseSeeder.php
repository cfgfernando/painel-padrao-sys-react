<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminRoleSeeder::class,
            PermissionSeeder::class,
            MenuSeeder::class,
            SystemSettingsSeeder::class,
            PortalSettingsSeeder::class,
        ]);
    }
}
