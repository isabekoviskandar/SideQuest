<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name_uz' => $name,
            'name_ru' => $name,
            'name_en' => $name,
            'slug' => Str::slug($name),
            'status' => 'active',
            'cover_image' => null,
        ];
    }
}
