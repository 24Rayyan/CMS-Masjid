<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
    \App\Models\User::create([
        'name' => 'Admin Masjid',
        'email' => 'admin@masjid.com',
        'password' => bcrypt('admin123'), // Jangan lupa di-bcrypt
    ]);
}
}
