<?php

namespace Database\Seeders;

use App\Models\Chat;
use App\Models\Message;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MessageEngagementSeeder extends Seeder
{
    public const REACTIONS = ['👍', '❤️', '😂', '😮', '😢', '🔥'];

    public function run(): void
    {
        $chats = Chat::query()
            ->with(['members' => fn($q) => $q->wherePivotNull('deleted_at')])
            ->get();

        $reactionRows = [];
        $deletionRows = [];
        $now = now()->utc();

        foreach ($chats as $chat) {
            $memberIds = $chat->members->pluck('id')->all();
            if (empty($memberIds)) {
                continue;
            }

            $messages = Message::query()
                ->where('chat_id', $chat->id)
                ->pluck('id')
                ->all();

            foreach ($messages as $messageId) {
                // Add 0 to 4 unique user reactions per message
                $reactorCount = rand(0, min(4, count($memberIds)));
                foreach (fake()->randomElements($memberIds, $reactorCount) as $userId) {
                    $reactionRows[] = [
                        'message_id' => $messageId,
                        'user_id' => $userId,
                        'reaction' => fake()->randomElement(self::REACTIONS),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                // Occasionally delete a message for a single user ("delete for me")
                if (fake()->boolean(6)) {
                    $deleterId = fake()->randomElement($memberIds);
                    $deletionRows[] = [
                        'message_id' => $messageId,
                        'user_id' => $deleterId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        if (! empty($reactionRows)) {
            DB::table('message_reactions')->upsert(
                $reactionRows,
                ['message_id', 'user_id'],
                ['reaction', 'updated_at']
            );
        }

        if (! empty($deletionRows)) {
            DB::table('message_user_deletions')->upsert(
                $deletionRows,
                ['message_id', 'user_id'],
                ['updated_at']
            );
        }
    }
}
