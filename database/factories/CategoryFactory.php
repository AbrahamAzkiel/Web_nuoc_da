<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/** Sinh danh mục giả lập cho kiểm thử. */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->name();

        return [
            'name' => $name,
            'slug' => str($name)->slug(),
        ];
    }
}
