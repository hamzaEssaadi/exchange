<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdvertController extends Controller
{
    function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|min:3',
            'description' => 'required|min:8',
            'amount_start' => 'lt:amount_end',
            'category_id'=>'required|exist:categories,id',
            'address'=>'required',
        ]);
    }
}
