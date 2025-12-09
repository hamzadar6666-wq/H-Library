<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories =[
            ['name' =>'sport',],
            ['name' =>'food',],
            ['name' =>'music',],
            ['name' =>'runnig',]
        ];
        Category::insert($categories);
    }
}
//? seeder is used to insert dummy data into database for testing purpose 
//? we can create seeder using php artisan make:seeder CategorySeeder
//? after creating seeder we have to run it using php artisan db:seed --class=CategorySeeder
//? we can also call seeder from DatabaseSeeder.php file
//? when we run the project in new environment we type php artisan migrate:fresh --seed
//? it will migrate the database and run all seeders
//todo  create  vs insert
//todo create method is used to create a single record in the database {cheak fillable ,guarded ,return model object ,timestamps is automatically handled}
//todo insert method is used to insert multiple records in the database at once{faster than create ,doesn't cheak fillable ,guarded ,doesn't return model object but return true or false ,timestamps is not automatically handled}