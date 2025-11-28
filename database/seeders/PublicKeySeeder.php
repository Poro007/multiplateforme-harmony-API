<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicKeySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('public_keys')->insert([
            ['public_key' => 'dumbasskey', 'user_id' => 3],
            ['public_key' => 'dumberkey', 'user_id' => 1],
        ]);
    }
}
