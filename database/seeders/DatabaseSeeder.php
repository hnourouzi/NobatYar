<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with required initial data.
     */
    public function run(): void
    {
        $this->call(SettingsSeeder::class);
    }
}
