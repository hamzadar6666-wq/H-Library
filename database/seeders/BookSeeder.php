<?php

namespace Database\Seeders;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books=[
            'ISBN'=>'1112223334445',
            'title'=>'test book',
            'price'=>'10',
            'mortgage'=>'0',
            'category_id'=>Category::first()->id,
        ];
        Book::create($books);
        Book::factory(100)->create();
    }
}
