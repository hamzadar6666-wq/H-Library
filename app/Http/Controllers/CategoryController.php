<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
class CategoryController extends Controller
{
    function index(){
        $categories =Category::all();//Get all categories from database ,add is a method in eloquent
      return [
            'success'=>true,
            'message'=>"category All successfully",
            'data'=>$categories];
    }
    function store(Request $request){//Request is a class that handles http request and request is an object of it
        $request->validate([
            'name'=>'required |max:50|unique:categories'//!these rules are satisfying the rules in db and we did this to avoid big error like going to the db then find out that its error 
        ]);
        $category =new Category();
        $category->name =$request->name;
        $category->save();//saves to database,save is a method in eloquent
        return [
            'success'=>true,
            'message'=>"category added successfully"];
    }
    function update(Request $request ,$id){
        //* except : pk of excepted record
        $request->validate([
            'name'=>"required |max:50|unique:categories ,name ,$id"
        ]);
        $category =Category::find($id);//find category by id ,find is a method in eloquent
        $category->name=$request->name;
        $category->save();
         return [
            'success'=>true,
            'message'=>"category updated successfully",
            'data'=>$category];//sending updated data back                                     
    }
    function destroy($id){
       $category =Category::find($id);
       if($category->books->count()){//thank to the relationship we defined in category model we can access books as property {hasMany}
        return [
            'success'=>true,
            'message'=>"cant deleted successfully category has book"]; 
       }
       $category->delete();
       return [
            'success'=>true,
            'message'=>"category deleted successfully"];

    }
}
