<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@bookstore.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        // Normal User
        User::create([
            'name' => 'Normal User',
            'email' => 'user@bookstore.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'user',
        ]);

        // Categories
        $fiction = \App\Models\Category::create([
            'name' => 'Fiction',
            'slug' => 'fiction',
            'description' => 'Fictional books',
        ]);

        $science = \App\Models\Category::create([
            'name' => 'Science',
            'slug' => 'science',
            'description' => 'Science and Technology',
        ]);

        // Books
        \App\Models\Book::create([
            'category_id' => $fiction->id,
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'description' => 'A novel set in the Jazz Age.',
            'price' => 150000,
            'stock' => 50,
        ]);

        \App\Models\Book::create([
            'category_id' => $science->id,
            'title' => 'A Brief History of Time',
            'author' => 'Stephen Hawking',
            'description' => 'Cosmology for the masses.',
            'price' => 250000,
            'stock' => 30,
        ]);

        \App\Models\Book::create([
            'category_id' => $fiction->id,
            'title' => '1984',
            'author' => 'George Orwell',
            'description' => 'Dystopian social science fiction.',
            'price' => 120000,
            'stock' => 45,
        ]);
    }
}
