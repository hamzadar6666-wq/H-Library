<?php
/*
this is made in mass assignment way using $fillable in Book model
mass assignment is a way to create a new record in database by passing an array of key value pairs
and it is more efficient than setting each attribute individually and then saving the model 

and UpdateBookRequest
*/
//!the command in terminal is : php artisan make:model Book -rfsR search about it  
namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        return [
            'success' => true,
            'message' => "all books ",
            'data' => $books
        ];
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {

        $book = Book::create($request->all()); //todo why all() ? to get all data from request object 
        if($request->hasFile('cover')){
            $file =$request->file('cover');
            $filename ="$book->ISBN." . $file->extension();// todo why we use extension() ? to get the file extension like jpg png and it is a method of file helper class
            Storage::putFileAs('book-images' , $file ,$filename ,"public");
        $book->cover =$filename;
        $book->save();
        }
        
        return [
            'success' => true,
            'message' => "book added successfully ",
            'data' => $book
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return [
            'success' => true,
            'message' => "one added",
            'data' => $book
        ];
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, Book $book) // $book here is the book to be updated it came from route model binding
    {

        $book->update($request->all()); //here we took all data from request and updated the book by mass assignment
        if($request->hasFile('cover')){
            if($book->cover)// to avoid error if no cover previously cover = null
               //! Storage::disk('public')->delete("book-images/$book->cover");
               Storage::delete("book-images/$book->cover");
            $file =$request->file('cover');
            $filename ="$book->ISBN." . $file->extension();
            Storage::putFileAs('book-images' , $file ,$filename ,"public");//putFileAs is related to filesystem facade
        $book->cover =$filename;
        $book->save();
        }
        return [
            'success' => true,
            'message' => "book updated successfully ",
            'data' => $book
        ];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        Storage::delete("book-images/$book->cover");
        $book->delete();
        return [
            'success' => true,
            'message' => "book deleted successfully ",
            'data' => null
        ];
    }
    public function search(Request $request)
    {
        $title = $request->title;
        $books = Book::where('title', 'like', "%$title%")->get(); //1- field 2-operator 3-value wanted
        //!     return $books :( ; because it cannot be converted to json unlike string or arr
        return [
            'success' => true,
            'message' => "book contains $title ",
            'data' => $books
        ];
    }

    function getBookByCategory(Request $request)
    {
        $category_id = $request->category_id;
        $books = Book::where('category_id', $category_id)->get(); //default operator is =
        return $books;
    }
}
