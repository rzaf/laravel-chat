<?php

namespace Database\Seeders;

use App\Models\Chat;
use App\Models\ChatUserSetting;
use Illuminate\Database\Seeder;

class ChatUserSettingSeeder extends Seeder
{
    public function run(): void
    {
        $chats = Chat::query()
            ->with(['members' => fn($q) => $q->wherePivotNull('deleted_at')])
            ->get();

        $rows = [];
        $now = now()->utc();

        foreach ($chats as $chat) {
            foreach ($chat->members as $member) {
                $isMuted = fake()->boolean(20);
                $hasTempMute = $isMuted && fake()->boolean(50);

                $rows[] = [
                    'user_id' => $member->id,
                    'chat_id' => $chat->id,
                    'is_pinned' => fake()->boolean(15),
                    'is_muted' => $isMuted,
                    'is_archived' => fake()->boolean(12),
                    'draft' => fake()->boolean(15) ? fake()->sentence(6) : null,
                    'last_read_at' => fake()->boolean(80)
                        ? $now->copy()->subMinutes(rand(5, 10080))
                        : null,
                    'muted_until' => $hasTempMute
                        ? $now->copy()->addHours(rand(1, 72))
                        : null,
                    'cleared_at' => fake()->boolean(10)
                        ? $now->copy()->subDays(rand(1, 10))
                        : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (! empty($rows)) {
            ChatUserSetting::query()->upsert(
                $rows,
                ['user_id', 'chat_id'],
                [
                    'is_pinned',
                    'is_muted',
                    'is_archived',
                    'draft',
                    'last_read_at',
                    'muted_until',
                    'cleared_at',
                    'updated_at',
                ]
            );
        }
    }
}
