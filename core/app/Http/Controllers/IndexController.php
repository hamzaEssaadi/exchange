<?php

namespace App\Http\Controllers;

use App\Category;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    function index(){
        $categories=Category::whereNull('category_id')->get();
        return view('client.webSite.index',compact('categories'));
    }
}
