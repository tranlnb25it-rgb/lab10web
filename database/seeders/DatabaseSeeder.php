<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // php artisan db:seed  -> chay tat ca seeder
    public function run(): void
    {
        $this->call([
            AdminTableSeeder::class,
            ItemsTableSeeder::class,
        ]);
    }
}
