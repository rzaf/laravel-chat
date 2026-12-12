<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public const USERS_COUNT = 50;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'username' => 'test',
            'email' => 'test@gmail.com',
            'password' => '1234',
            'phone' => '+46700000001',
            'bio' => 'Primary QA account for testing DMs, groups, channels, and settings.',
            'last_seen_at' => now()->utc(),
        ]);

        User::factory()->unverified()->create([
            'name' => 'Unverified User',
            'username' => 'unverified_user',
            'email' => 'unverified@example.test',
        ]);

        User::factory()->deleted()->create([
            'name' => 'Deleted Account',
            'username' => 'deleted_user',
            'email' => 'deleted@example.test',
        ]);

        User::factory(self::USERS_COUNT)->create();
    }
}
