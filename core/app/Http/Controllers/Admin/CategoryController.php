<?php

namespace App\Http\Controllers\Admin;

use App\Category;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    function index(){
        $categories=Category::where('category_id',null)->get();
        return response()->json(CategoryResource::collection($categories),200);
    }

    function store(Request $request,Category $category=null){

        $this->validate($request,[
            'label'=>'required|unique:categories,label',
        ]);
        $newCategory=new Category();
        $newCategory->label=$request->label;
        $newCategory->class_icon=$request->class_icon;
        if($category){
            $newCategory->category()->associate($category);
        }
        $newCategory->save();
        return response()->json(new CategoryResource($newCategory),200);
    }

    function update(Request $request,Category $category){
        $this->validate($request,[
            'label'=>'required|unique:categories,label,'.$category->id,
        ]);
        $category->label=$request->label;
        $category->class_icon=$request->class_icon;
        $category->save();
        return response()->json(new CategoryResource($category),200);
    }

    function children(Category $category){
        return response()->json(CategoryResource::collection($category->categories),200);
    }

    function destroy(Category $category){
        if($category->adverts()->count()>0 || $category->categories()->count()>0)
            return null ;
        $category->delete();
        return response()->json('deleted',200);
    }

    function get(Category $category){
        return response()->json(new CategoryResource($category),200);
    }
}
