<?php

namespace Database\Seeders;

use App\Models\Chat;
use App\Models\User;
use App\Models\UserContacts;
use Illuminate\Database\Seeder;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::query()->pluck('id')->all();
        $testUserId = User::query()->where('email', 'test@gmail.com')->value('id');
        $contacts = UserContacts::query()->get(['owner', 'user_id']);
        $pairedDirects = [];

        // 1. Direct chats for contacts (deduplicated regardless of owner/user_id order)
        foreach ($contacts as $contact) {
            $a = min($contact->owner, $contact->user_id);
            $b = max($contact->owner, $contact->user_id);
            $pairKey = "{$a}_{$b}";

            if (isset($pairedDirects[$pairKey])) {
                continue;
            }
            $pairedDirects[$pairKey] = true;

            $chat = Chat::factory()->create([
                'type' => 'direct',
                'is_private' => true,
                'is_readonly' => false,
                'creator' => $contact->owner,
            ]);

            $this->attachMembers($chat, [$contact->owner, $contact->user_id], $contact->owner);
        }

        // 2. Group chats (private & public, including groups involving test user)
        for ($i = 0; $i < 12; $i++) {
            $isPrivate = $i % 3 !== 0;
            $creatorId = $i < 4 && $testUserId
                ? $testUserId
                : fake()->randomElement($userIds);

            $chat = Chat::factory()->group($isPrivate)->create([
                'creator' => $creatorId,
            ]);

            $members = $this->pickMemberIds($userIds, rand(4, 12), $creatorId, $i < 6 ? $testUserId : null);
            $this->attachMembers($chat, $members, $creatorId, includeFormerMember: true);
        }

        // 3. Channels (readonly announcements & interactive channels, public & private)
        for ($i = 0; $i < 6; $i++) {
            $isPrivate = $i % 2 === 1;
            $isReadonly = $i % 3 !== 2;
            $creatorId = $i === 0 && $testUserId
                ? $testUserId
                : fake()->randomElement($userIds);

            $chat = Chat::factory()->channel($isPrivate, $isReadonly)->create([
                'creator' => $creatorId,
            ]);

            $members = $this->pickMemberIds($userIds, rand(6, 18), $creatorId, $testUserId);
            $this->attachMembers($chat, $members, $creatorId, includeFormerMember: false);
        }

        // 4. Soft-deleted chat for testing trash/restore/archive edge cases
        $deletedChat = Chat::factory()->group(true)->create([
            'name' => 'Archived Old Squad',
            'creator' => $testUserId ?? $userIds[0],
            'deleted_at' => now()->utc()->subDays(5),
        ]);
        $this->attachMembers(
            $deletedChat,
            array_filter([$testUserId ?? $userIds[0], $userIds[1] ?? $userIds[0]]),
            $testUserId ?? $userIds[0]
        );
    }

    private function pickMemberIds(array $userIds, int $count, int $creatorId, ?int $mustIncludeId): array
    {
        $selected = fake()->randomElements($userIds, min($count, count($userIds)));
        $selected[] = $creatorId;

        if ($mustIncludeId) {
            $selected[] = $mustIncludeId;
        }

        return array_values(array_unique($selected));
    }

    private function attachMembers(Chat $chat, array $memberIds, int $ownerId, bool $includeFormerMember = false): void
    {
        $now = now()->utc();
        $pivotData = [];
        $adminAssigned = false;

        foreach ($memberIds as $index => $userId) {
            if ($userId === $ownerId) {
                $role = 'owner';
            } elseif (! $adminAssigned && count($memberIds) > 2 && $index === 1) {
                $role = 'admin';
                $adminAssigned = true;
            } else {
                $role = 'normal';
            }

            $isFormer = $includeFormerMember && $role === 'normal' && $index === count($memberIds) - 1;

            $pivotData[$userId] = [
                'role' => $role,
                'deleted_at' => $isFormer ? $now->copy()->subDays(2) : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $chat->members()->sync($pivotData);
    }
}
