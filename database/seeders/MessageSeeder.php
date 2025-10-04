<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('messages')->insert([
            ['salon_id' => 1,
                'user_id' => 1,
                'dm_id' => null,
                'contenu' => "Hello, this is a test message.",
                'date' => now()],
                ]);
    }
}
