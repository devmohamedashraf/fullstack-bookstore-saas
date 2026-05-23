<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Book::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(rand(2, 4));

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'author' => $this->faker->name(),
            'description' => $this->faker->paragraphs(3, true),
            'price' => $this->faker->randomElement([9.99, 14.99, 19.99, 24.99, 29.99, 39.99, 49.99]),
            'cover_image_path' => null,
            'private_file_path' => 'books/private/sample.pdf',
        ];
    }
}
