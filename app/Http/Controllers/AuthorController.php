<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $author = Author::all();
        return [
            'success' => true,
            'message' => "all authors ",
            'data' => $author
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    //! public function create()    because api is just interface
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAuthorRequest $request)
    {
        
       $author =  Author::create($request->all());//todo why all() ? to get all data from request object 
        return [
            'success' => true,
            'message' => "author added successfully ",
            'data' => $author
        ]; 
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author)
    {
        return [
            'success' => true,
            'message' => "one author ",
            'data' => $author
        ];
    }

    /**
     * Show the form for editing the specified resource.
     */
    //! public function edit(Author $author) because api is just interface
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAuthorRequest $request, Author $author)
    {
        $author->update($request->all());//here we took all data from request and updated the author by mass assignment
        return [
            'success' => true,
            'message' => "author updated successfully ",
            'data' => $author
        ];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        $author->delete();
        return [
            'success' => true,
            'message' => "author deleted successfully ",
            'data' => null
        ];
    }
}
