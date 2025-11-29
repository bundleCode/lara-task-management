<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
        [
            "name" => "Work",
            "slug" => "work",
            "description" => "Tasks related to professional work, business, and office-related activities.",
        ],
        [
            "name" => "Personal",
            "slug" => "personal",
            "description" => "Tasks that are part of personal life, including errands, health, and home chores.",
        ],
        [
            "name" => "Health & Fitness",
            "slug" => "health-fitness",
            "description" => "Tasks related to physical and mental health, fitness routines, and wellness activities.",
        ],
        [
            "name" => "Education",
            "slug" => "education",
            "description" => "Tasks related to studying, learning, courses, certifications, and personal development.",
        ],
        [
            "name" => "Shopping",
            "slug" => "shopping",
            "description" => "Tasks related to shopping, including groceries, clothing, and general shopping for home items.",
        ],
    ];

    foreach ($categories as $category) {
            Category::create($category);
        }

    }
}
