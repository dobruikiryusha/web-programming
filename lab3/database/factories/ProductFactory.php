<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public const MODELS = [
        'crossover' => 'Terra X', 'sedan' => 'Aurora S',
        'hatchback' => 'Volt E', 'wagon' => 'Aurora Touring',
    ];

    public function definition(): array
    {
        $f = $this->faker;
        $title = $f->randomElement(self::MODELS).' '.$f->bothify('??##');
        $attrs = [
            'Рік' => $f->randomElement([2017, 2019, 2021, 2023]),
            'Пробіг' => $f->randomElement(['18 000 км', '47 000 км', '82 000 км']),
            'Пальне' => $f->randomElement(['Бензин', 'Дизель', 'Гібрид']),
        ];

        return [
            'category_id' => Category::factory(),
            'slug' => Str::slug($title), 'title' => $title,
            'operation' => Product::OPERATIONS[0],
            'price' => $f->numberBetween(180000, 1450000), 'currency' => '₴',
            'short_description' => implode(' · ', $attrs),
            'description' => 'Автомобіль з клімат-контролем, камерою заднього огляду та комплектом зимових шин.',
            'image' => 'images/catalog-atlas.png',
            'contact_name' => $f->name(), 'contact_phone' => $f->numerify('+380 00 ### ## ##'),
            'contact_email' => $f->safeEmail(),
            'status' => 'Активне', 'attributes' => $attrs,
            'published_at' => $f->dateTimeBetween('2026-09-01', '2026-11-30', 'UTC')->format('Y-m-d'),
        ];
    }
}
