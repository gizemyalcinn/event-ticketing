<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
        ]);

        // Invented users, events and orders: for development and the live demo only.
        if (app()->environment('local') || config('app.demo_mode')) {
            $this->call(DemoSeeder::class);
        }
    }
}
