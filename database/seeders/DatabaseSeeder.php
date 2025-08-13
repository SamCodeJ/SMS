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
            RoleSeeder::class,
            UserSeeder::class,
            GradingSystemSeeder::class,
            GradeSeeder::class,  // Add comprehensive grade seeder
            ReportSystemSeeder::class,
            TestSeeder::class,
        ]);
    }
}
