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
        // Call all your specific seeders here
        $this->call([
            CustomerSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
