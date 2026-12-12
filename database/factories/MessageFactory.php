<?php

namespace Database\Factories;

use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        $chat = Chat::query()->inRandomOrder()->first() ?? Chat::factory()->create();
        $senderId = $chat->members()->inRandomOrder()->value('users.id')
            ?? User::query()->inRandomOrder()->value('id')
            ?? User::factory();

        // $type = fake()->randomElement([
        //     'normal',
        //     'normal',
        //     'normal',
        //     'normal',
        //     'normal',
        //     'audio',
        //     'video',
        // ]);
        // $content = match ($type) {
        //     'audio' => 'Voice message (' . rand(4, 95) . 's) - https://cdn.example.test/audio/' . fake()->uuid() . '.ogg',
        //     'video' => 'Video clip (' . rand(5, 180) . 's) - https://cdn.example.test/video/' . fake()->uuid() . '.mp4',
        //     default => fake()->text(rand(25, 300)),
        // };

        $type = 'normal';
        $content = fake()->text(rand(25, 300));

        $createdAt = fake()->dateTimeBetween('-21 days', 'now');

        return [
            'chat_id' => $chat->id,
            'sender_id' => $senderId,
            'content' => $content,
            'type' => $type,
            'reply_to_id' => null,
            'forwarded_from_message_id' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}
