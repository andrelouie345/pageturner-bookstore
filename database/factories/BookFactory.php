<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    protected static ?array $categoryIds = null;

    protected static int $isbnSequence = 0;

    protected static array $publishers = [
        'Penguin Random House',
        'HarperCollins',
        'Simon & Schuster',
        'Macmillan Publishers',
        'Hachette Livre',
        'Scholastic',
        'Bloomsbury',
        'Oxford University Press',
        'Penguin Books',
        'Wiley',
        'Pearson',
        'Houghton Mifflin Harcourt',
        'Kobo',
        'Scribner',
        'Tor Books',
    ];

    public function definition(): array
    {
        $faker = $this->faker();
        $format = $faker->randomElement(['Hardcover', 'Paperback', 'Kindle', 'Audiobook', 'Large Print']);

        return [
            'category_id' => $this->getRandomCategoryId(),
            'title' => $faker->sentence($faker->numberBetween(2, 6)),
            'author' => $faker->name(),
            'publisher' => $faker->randomElement(self::$publishers),
            'format' => $format,
            'isbn' => $this->generateValidIsbn13($faker),
            'price' => $this->calculatePriceForFormat($format, $faker),
            'stock_quantity' => $faker->numberBetween(0, 1200),
            'is_active' => $faker->boolean(85),
            'published_at' => $faker->dateTimeBetween('-20 years', 'now'),
            'description' => $faker->paragraphs(3, true),
            'cover_image' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function bestseller(): static
    {
        return $this->state(function (array $attributes) {
            $faker = $this->faker();

            return [
                'stock_quantity' => $faker->numberBetween(500, 1200),
                'is_active' => true,
                'price' => $faker->randomFloat(2, 19.99, 49.99),
            ];
        });
    }

    protected function getRandomCategoryId(): int
    {
        if (self::$categoryIds === null) {
            self::$categoryIds = Category::pluck('id')->all();
        }

        return $this->faker()->randomElement(self::$categoryIds);
    }

    protected function calculatePriceForFormat(string $format, \Faker\Generator $faker): float
    {
        return match ($format) {
            'Hardcover' => $faker->randomFloat(2, 18.99, 34.99),
            'Paperback' => $faker->randomFloat(2, 9.99, 19.99),
            'Kindle' => $faker->randomFloat(2, 4.99, 14.99),
            'Audiobook' => $faker->randomFloat(2, 12.99, 29.99),
            'Large Print' => $faker->randomFloat(2, 14.99, 29.99),
            default => $faker->randomFloat(2, 9.99, 29.99),
        };
    }

    protected function generateValidIsbn13(\Faker\Generator $faker): string
    {
        if (self::$isbnSequence === 0) {
            self::$isbnSequence = $faker->numberBetween(100000000, 999999999 - 1000000);
        }

        $digits = '978' . str_pad((string) self::$isbnSequence++, 9, '0', STR_PAD_LEFT);

        if (self::$isbnSequence > 999999999) {
            self::$isbnSequence = 100000000;
        }

        $checksum = $this->calculateIsbnChecksum($digits);

        return $digits . $checksum;
    }

    protected function faker(): \Faker\Generator
    {
        return \Faker\Factory::create();
    }

    protected function calculateIsbnChecksum(string $digits): int
    {
        $sum = 0;

        foreach (str_split($digits) as $position => $digit) {
            $weight = ($position % 2 === 0) ? 1 : 3;
            $sum += $digit * $weight;
        }

        return (10 - ($sum % 10)) % 10;
    }
}
