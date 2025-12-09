<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    /** @use HasFactory<\Database\Factories\AuthorFactory> */
    use HasFactory;
    protected $fillable = ['name'];//for mass assignment
    //and it is an array of attributes that are mass assignable for security purpose
    public $timestamps =false;
    function books(){
        return $this->belongsToMany(Book::class);
    }
}
