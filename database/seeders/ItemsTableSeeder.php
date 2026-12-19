<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Bai 7. Seeder: tao 10 ban ghi mau cho bang news
// Chay: php artisan db:seed --class=ItemsTableSeeder
class ItemsTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('vi_VN');
        $limit = 10;

        for ($i = 0; $i < $limit; $i++) {
            DB::table('news')->insert([
                'title' => $faker->sentence(6),
                'email' => $faker->unique()->email,
                'description' => $faker->text(200),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
