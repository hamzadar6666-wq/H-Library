<?php
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('test',function(){//each route 1-url 2-action {method or anonymous fun}
    return "this is action";
});

Route::get('categories' , [CategoryController::class , 'index']);
Route::post('categories' , [CategoryController::class , 'store']);//post to create new category
Route::put('categories/{id1}' , [CategoryController::class , 'update']);//put to update category
Route::delete('categories/{id}' , [CategoryController::class , 'destroy']);
Route::get('categories/{id}' , [CategoryController::class , 'show']);//to get one category by id

//new way to write routes using resource
Route::apiResource('books' ,BookController::class)->except(['create','edit']);//except to ignore these two routes); & we have also only 
//apiResource to create only api routes without create and edit views routes
//the command in terminal is : php artisan make:controller BookController --api --model=Book but not used here because we modified the controller
//we can also use resource instead of apiResource to create all routes including create and edit views routes

Route::get('books-search' ,[BookController::class ,'search']);
Route::get('books-search-by-category' ,[BookController::class ,'getBookByCategory']);


Route::apiResource('authors', AuthorController::class)->except(['create','edit']);