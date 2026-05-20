<?php
namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            MassBookSeeder::class,
        ]);

        // Create or update admin user
        User::updateOrCreate([
            'email' => 'andre.l.dulay@pageturner.com',
        ], [
            'name' => 'Andre Louie Dulay',
            'role' => 'admin',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create customer users
        $customers = User::factory(5)->create(['role' => 'customer']);

        // Create some reviews
        $books = Book::all();
        if ($books->isNotEmpty() && $customers->isNotEmpty()) {
            $customers->each(function ($customer) use ($books) {
                $books->random(rand(1, 3))->each(function ($book) use ($customer) {
                    Review::factory()->create([
                        'user_id' => $customer->id,
                        'book_id' => $book->id,
                    ]);
                });
            });
        }
    }
}
