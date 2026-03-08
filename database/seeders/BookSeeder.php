<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            return;
        }

        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '978-0-7432-7356-5',
                'price' => 12.99,
                'stock_quantity' => 15,
                'description' => 'A classic American novel set in the Jazz Age, exploring themes of wealth, love, and the American Dream.',
                'category_name' => 'Fiction'
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '978-0-06-112008-4',
                'price' => 14.99,
                'stock_quantity' => 20,
                'description' => 'A gripping tale of racial injustice and childhood innocence in the American South.',
                'category_name' => 'Fiction'
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '978-0-452-28423-4',
                'price' => 13.99,
                'stock_quantity' => 8,
                'description' => 'A dystopian social science fiction novel and cautionary tale about the dangers of totalitarianism.',
                'category_name' => 'Science Fiction'
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '978-0-14-143951-8',
                'price' => 11.99,
                'stock_quantity' => 12,
                'description' => 'A romantic novel of manners that critiques the British landed gentry at the end of the 18th century.',
                'category_name' => 'Romance'
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'isbn' => '978-0-316-76948-0',
                'price' => 13.99,
                'stock_quantity' => 5,
                'description' => 'The story of teenage rebellion and angst, narrated by the iconic Holden Caulfield.',
                'category_name' => 'Fiction'
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'isbn' => '978-0-06-231609-7',
                'price' => 18.99,
                'stock_quantity' => 25,
                'description' => 'A brief history of humankind, exploring how Homo sapiens came to dominate the world.',
                'category_name' => 'Non-Fiction'
            ],
            [
                'title' => 'The Da Vinci Code',
                'author' => 'Dan Brown',
                'isbn' => '978-0-385-50420-5',
                'price' => 15.99,
                'stock_quantity' => 3,
                'description' => 'A mystery thriller novel that follows a symbologist investigating a murder in the Louvre Museum.',
                'category_name' => 'Mystery'
            ],
            [
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'isbn' => '978-1-4516-4853-9',
                'price' => 16.99,
                'stock_quantity' => 10,
                'description' => 'The authorized biography of Apple co-founder Steve Jobs, based on extensive interviews.',
                'category_name' => 'Biography'
            ]
        ];

        foreach ($books as $bookData) {
            $category = $categories->where('name', $bookData['category_name'])->first();
            if ($category) {
                Book::create([
                    'category_id' => $category->id,
                    'title' => $bookData['title'],
                    'author' => $bookData['author'],
                    'isbn' => $bookData['isbn'],
                    'price' => $bookData['price'],
                    'stock_quantity' => $bookData['stock_quantity'],
                    'description' => $bookData['description'],
                ]);
            }
        }
    }
}
