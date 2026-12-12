<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserContacts;
use Illuminate\Database\Seeder;

class UserContactSeeder extends Seeder
{
    public const MIN_CONTACTS = 3;
    public const MAX_CONTACTS = 8;

    public function run(): void
    {
        $userIds = User::query()->pluck('id')->all();
        $testUserId = User::query()->where('email', 'test@gmail.com')->value('id');
        $rows = [];
        $seenPairs = [];
        $now = now()->utc();

        foreach ($userIds as $ownerId) {
            $count = $ownerId === $testUserId
                ? 12
                : rand(self::MIN_CONTACTS, self::MAX_CONTACTS);

            $candidates = fake()->randomElements($userIds, min($count + 2, count($userIds)));

            $added = 0;
            foreach ($candidates as $targetId) {
                if ($ownerId === $targetId) {
                    continue;
                }

                $pairKey = "{$ownerId}-{$targetId}";
                if (isset($seenPairs[$pairKey])) {
                    continue;
                }

                $seenPairs[$pairKey] = true;
                $rows[] = [
                    'name' => fake()->boolean(45) ? fake()->firstName() : null,
                    'owner' => $ownerId,
                    'user_id' => $targetId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $added++;
                if ($added >= $count) {
                    break;
                }
            }
        }

        if (! empty($rows)) {
            UserContacts::query()->upsert(
                $rows,
                ['owner', 'user_id'],
                ['name', 'updated_at']
            );
        }
    }
}
