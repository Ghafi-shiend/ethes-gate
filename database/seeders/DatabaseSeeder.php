<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seeder utama ETHES GATE.
     */
    public function run(): void
    {
        $this->call([
            DemoAccountIdentitySeeder::class,
            AdminSeeder::class,
        ]);
    }
}