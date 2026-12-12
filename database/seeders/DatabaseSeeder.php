<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            UserContactSeeder::class,
            ChatSeeder::class,
            MessageSeeder::class,
            ChatUserSettingSeeder::class,
            MessageEngagementSeeder::class,
        ]);
    }
}
