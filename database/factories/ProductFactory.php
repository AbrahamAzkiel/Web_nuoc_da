<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/** Sinh sản phẩm giả lập cho kiểm thử và dữ liệu phát triển. */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->name();

        return [
            'sku' => $this->faker->unique()->regexify('[A-Z]{3}_\d{3}'),
            'name' => $name,
            'slug' => (string) Str::of($name)->slug(),
            'description' => $this->faker->text(),
            'quantity' => $this->faker->randomDigit(),
            'price' => $this->faker->randomFloat(2),
            'sale_price' => $this->faker->randomFloat(2),
            'active' => $this->faker->boolean(),
        ];
    }
}
