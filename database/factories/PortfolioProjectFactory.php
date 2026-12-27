<?php

namespace Database\Factories;

use App\Models\PortfolioProject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PortfolioProject>
 */
class PortfolioProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'category' => fake()->randomElement(config('portfolio.categories', ['Web Development'])),
            'industry' => fake()->word(),
            'summary' => fake()->sentence(),
            'challenge' => fake()->paragraph(),
            'solution' => fake()->paragraph(),
            'process' => fake()->paragraph(),
            'technologies' => fake()->words(3, true),
            'results' => null,
            'image_path' => null,
            'gallery_images' => [],
            'live_url' => null,
            'project_status' => null,
            'is_published' => false,
            'is_featured' => false,
            'display_order' => 0,
            'published_at' => null,
        ];
    }
}
