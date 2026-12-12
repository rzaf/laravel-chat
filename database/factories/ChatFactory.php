<?php

namespace Database\Factories;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Chat>
 */
class ChatFactory extends Factory
{
    protected $model = Chat::class;

    public function definition(): array
    {
        $creatorId = User::query()->inRandomOrder()->value('id') ?? User::factory();

        return [
            'name' => null,
            'slug' => null,
            'type' => 'direct',
            'is_private' => true,
            'is_readonly' => false,
            'description' => null,
            'invite_code' => null,
            'creator' => $creatorId,
        ];
    }

    public function group(bool $isPrivate = true): static
    {
        return $this->state(function () use ($isPrivate) {
            $title = fake()->words(rand(2, 4), true);

            return [
                'name' => Str::title($title),
                // 'slug' => $isPrivate ? null : Str::slug($title) . '-' . Str::lower(Str::random(5)),
                'slug' => Str::slug($title) . '-' . Str::lower(Str::random(5)),
                'type' => 'group',
                'is_private' => $isPrivate,
                'is_readonly' => false,
                'description' => fake()->optional(0.8)->sentence(10),
                'invite_code' => Str::upper(Str::random(10)),
            ];
        });
    }

    public function channel(bool $isPrivate = false, bool $isReadonly = true): static
    {
        return $this->state(function () use ($isPrivate, $isReadonly) {
            $title = fake()->words(rand(2, 3), true);

            return [
                'name' => Str::title($title),
                // 'slug' => $isPrivate ? null : Str::slug($title) . '-' . Str::lower(Str::random(5)),
                'slug' => Str::slug($title) . '-' . Str::lower(Str::random(5)),
                'type' => 'channel',
                'is_private' => $isPrivate,
                'is_readonly' => $isReadonly,
                'description' => fake()->sentence(12),
                'invite_code' => Str::upper(Str::random(12)),
            ];
        });
    }
}
