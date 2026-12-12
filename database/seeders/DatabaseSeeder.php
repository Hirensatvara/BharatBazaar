<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with authentic Indian store, vendor & product data.
     */
    public function run(): void
    {
        $this->call(IndianStoreDatabaseSeeder::class);
    }
}
