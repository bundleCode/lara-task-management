<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->word(); //'personal', 'work', 'school'
        return [
           'name' => ucfirst($name), //'Work'
           'slug' => Str::slug($name), // 'work'
           'description' => fake()->sentence()
        ];
    }
}
