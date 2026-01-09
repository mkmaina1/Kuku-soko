<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AgentSeeder::class,
            OrderSeeder::class,
            // FarmerSeeder::class,
            // VeterinarySeeder::class,
            // ClientSeeder::class,
        ]);
    }
}
