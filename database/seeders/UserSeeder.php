<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Eddi',
                'password' => '1234',
                'light_mode' => true,
                'is_admin' => true,
                'language' => 'fr',
            ],
            [
                'name' => 'Admin',
                'password' => 'admin',
                'light_mode' => true,
                'is_admin' => true,
                'language' => 'fr',
            ],
            [
                'name' => 'User',
                'password' => 'user',
                'light_mode' => true,
                'is_admin' => false,
                'language' => 'fr',
            ],
            [
                'name' => 'Dark User',
                'password' => 'darkuser',
                'light_mode' => false,
                'is_admin' => false,
                'language' => 'fr',
            ],
            [
                'name' => 'English User',
                'password' => 'englishuser',
                'light_mode' => true,
                'is_admin' => false,
                'language' => 'en',
            ],
            [
                'name' => 'dumdum',
                'password' => 'dumdum',
                'light_mode' => true,
                'is_admin' => false,
                'language' => 'es',
            ]
        ]);
    }
}
