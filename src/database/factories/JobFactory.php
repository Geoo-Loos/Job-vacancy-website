<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'employer_id' => Employer::factory(),
            'company' => fake()->company(),
            'logo' => 'logos/default.png',
            'logoBg' => '#ffffff',
            'location' => fake()->city(),
            'level' => fake()->randomElement(['Junior', 'Pleno', 'Senior']),
            'salary' => '$50,000 USD',
            'postedAt' => now(),
            'applicants' => 0,
            'steps' => 1,
            'tags' => ['Laravel', 'PHP'],
            'description' => fake()->paragraph(),
            'benefits' => ['Remote work', 'Health insurance'],
            'repost_count' => 0,
        ];
    }
}
