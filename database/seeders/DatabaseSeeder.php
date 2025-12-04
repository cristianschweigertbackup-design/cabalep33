<?php

namespace Database\Seeders;

use Database\Seeders\NewsSeeder;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\DonationPackageSeeder;
use Database\Seeders\StoreSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            NewsSeeder::class,
            AdminUserSeeder::class,
            DonationPackageSeeder::class,
            StoreSeeder::class,
        ]);
    }
}
