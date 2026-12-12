<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();
        $name = "{$firstName} {$lastName}";
        $baseUsername = Str::of("{$firstName}_{$lastName}")->lower()->slug('_');

        return [
            'name' => $name,
            'username' => $baseUsername . '_' . fake()->unique()->numberBetween(100, 9999),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now()->utc(),
            'password' => static::$password ??= Hash::make('1234'),
            'phone' => fake()->optional(0.7)->e164PhoneNumber(),
            'bio' => fake()->optional(0.65)->sentence(rand(6, 14)),
            'last_seen_at' => fake()->optional(0.85)->dateTimeBetween('-14 days', 'now'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function deleted(): static
    {
        return $this->state(fn(array $attributes) => [
            'deleted_at' => now()->utc()->subDays(rand(1, 30)),
        ]);
    }
}
