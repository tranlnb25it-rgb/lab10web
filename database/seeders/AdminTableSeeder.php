<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Chen tai khoan quan tri mau vao bang tbl_admin (Bai tap 3)
// Email: admin@gmail.com - Mat khau: 123456 (luu dang md5)
class AdminTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_admin')->insert([
            'admin_email' => 'admin@gmail.com',
            'admin_password' => md5('123456'),
            'admin_name' => 'Bảo Trân',
            'admin_phone' => '0123456789',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
