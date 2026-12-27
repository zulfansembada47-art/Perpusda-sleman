<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserProfile>
 */
class UserProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bio'=>fake()->sentence(10),
            'country'=>fake()->randomElement(['Indonesia','Malaysia', 'Singapura']),
            'birth_date' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'user_id'=>User::query()->inRandomOrder()->value('id')??User::factory(),
        ];
    }
}
