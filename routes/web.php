<?php
use App\Models\Category;
use App\Models\Book;
use App\Models\Author;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/******************  test route   ********************************/
/******************  1-m   ********************************/
/*      use as proprty          */
//todo return collection 
Route::get('1-m-child' ,function(){
    $category=Category::first();
    return $category->books;//return all books related to this category as collection thanks to hasMany
});


Route::get('1-m-parent' ,function(){
    $book=Book::find('1112223334445');
    return $book->category;//return the category related to this book as instance thanks to belongsTo
});


//use as method that return instance of elquant
//todo return query builder 
Route::get('1-m-update/{category}' ,function(Category $category){
    $category->books()->update(['price'=>0]);//!search books vs books()
    return "recs updated";
});//update books of specific category to have price =0


Route::get('1-m-select/{category}' ,function(Category $category){//{category} because we are using route model binding
    //!search books vs books()
    return $category->books()->Where('price' ,'>',50)->get();
});//select books of specific category with price > 50


Route::get('1-m-delete/{category}' ,function(Category $category){//it knows the id because we have para $category {type hint }
    $books=$category->books()->delete();//delete childs
    $category->delete();//delete parent
    return Category::all();//return all to show that category was removed
});


Route::get('1-m-create' ,function(){
    $category= Category::create(['name'=>'new category']);
    $category->books()->create([
            'ISBN'=>'1112223334446',
            'title'=>'test book2',
            'price'=>'10',
            'mortgage'=>'0',
            //! 'category_id'=>Category::first()->id, we dont need this because eloquent will handle it for us
    ]);
    return [
        'categories' => Category::all(),
        'books' => Book::all()
    ];
});


/* ================ env ,config =================*///!search diffrence betwen env , config and from their files you can change lang , app name , debug mode ...
Route::get('env',function(){
});

Route::get('config',function(){
    return config('app.name');

});

//todo env is used to set values that may change between deployments , like database credentials , app debug mode ...
//todo config is used to access those values in a structured way throughout the application
//todo env is changing betwen projects but config is changing betwen different values in the same project like app name ,locale ...

/*  =========== m-m ==============    */ //!http protocol make nno relathion betwen requists
Route::get('m-m-1' ,function(){
    $book =Book::find('1112223334445');
    return $book->authors;//thanks to belongsToMany relation it will return all authors related to this book as collection
});


Route::get('m-m-2' ,function(){
    $author =Author::find(2);
    return $author->books;//thanks to belongsToMany relation it will return all books related to this author as collection
});


Route::get('book-attach' ,function(){
    $book =Book::find('1112223334445');
    $book->authors()->attach([1,2]);//attach authors with id 1 ,2 to this book
    return redirect('m-m-1');
    //? redirect is completly different request !!
});


Route::get('book-detach' , function(){
    $book=Book::find('1112223334445');
    $book->authors()->detach([1]);//detach author with id 1 from this book
    return redirect('m-m-1');
});
/* ===============storage================ */
Route::get('storage-path', function () {
    // return storage_path();
    return storage_path('app\\private');
});
Route::get('public-path', function () {
    return public_path();
});
