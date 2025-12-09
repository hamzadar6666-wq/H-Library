<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps =false;//laravel consider each table to has created at ,updated at and if it is not there -> error so we did this
    protected $fillable = ['name'];
    function books(){
        return $this->hasMany(Book::class);//didnt have to send fk ,local key because we are nameing in a valid way
    //? who is $this : $this is instance of category
    //! has many is just a discreption of the relationship 
    }


}
