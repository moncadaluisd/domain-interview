<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Domain>
 */
class DomainFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $domain = fake()->unique()->domainName() . '.' . fake()->randomElement(['com', 'net', 'org', 'io', 'co', 'dev', 'app']);

        return [
            'domain' => $domain,
            'user_id' => \App\Models\User::factory(),
        ];
    }

    /**
     * Set a specific user for the domain.
     */
    public function forUser(int $userId): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $userId,
        ]);
    }
}
