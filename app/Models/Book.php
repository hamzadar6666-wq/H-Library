<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;
    protected $primaryKey = "ISBN";//setting primary key to ISBN instead of id
    public $incrementing = false;//since ISBN is string not integer 
    protected $fillable = ['ISBN','title' ,'price','mortgage', 'authorship_date','category_id'];//for mass assignment
    //and it is an array of attributes that are mass assignable for security purpose
    function category(){
        return $this->belongsTo(Category::class);//? who is $this : $this is instance of book
        //!belongsTo is just a discreption of the relationship
    }
    function authors(){
        return $this->belongsToMany(Author::class);
    }
}
