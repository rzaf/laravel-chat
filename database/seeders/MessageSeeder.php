<?php

namespace Database\Seeders;

use App\Models\Chat;
use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public const MIN_MESSAGES_PER_CHAT = 4;
    public const MAX_MESSAGES_PER_CHAT = 20;

    public function run(): void
    {
        $chats = Chat::query()
            ->with(['members' => fn($q) => $q->wherePivotNull('deleted_at')])
            ->get();

        foreach ($chats as $chat) {
            $activeMembers = $chat->members;
            if ($activeMembers->isEmpty()) {
                continue;
            }

            $privilegedMemberIds = $activeMembers
                ->filter(fn($u) => in_array($u->pivot->role, ['owner', 'admin'], true))
                ->pluck('id')
                ->all();

            $senderPool = ($chat->type === 'channel' && $chat->is_readonly && ! empty($privilegedMemberIds))
                ? $privilegedMemberIds
                : $activeMembers->pluck('id')->all();

            $count = rand(self::MIN_MESSAGES_PER_CHAT, self::MAX_MESSAGES_PER_CHAT);
            $createdMessages = [];

            for ($i = 0; $i < $count; $i++) {
                $msg = Message::factory()->create([
                    'chat_id' => $chat->id,
                    'sender_id' => fake()->randomElement($senderPool),
                ]);

                // Add replies to earlier messages in the same chat
                if (! empty($createdMessages) && fake()->boolean(25)) {
                    $target = fake()->randomElement($createdMessages);
                    $msg->update(['reply_to_id' => $target->id]);
                }

                // Occasionally mark a message as forwarded
                if (! empty($createdMessages) && fake()->boolean(10)) {
                    $source = fake()->randomElement($createdMessages);
                    $msg->update(['forwarded_from_message_id' => $source->id]);
                }

                // Soft-delete ~8% of messages to test deleted-message states
                if (fake()->boolean(8)) {
                    $msg->delete();
                }

                $createdMessages[] = $msg;
            }
        }
    }
}
