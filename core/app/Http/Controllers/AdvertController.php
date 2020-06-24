<?php

namespace App\Http\Controllers;

use App\Category;
use App\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdvertController extends Controller
{
    function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|min:3',
            'description' => 'required|min:8',
            'amount_start' => 'lt:amount_end',
            'category_id' => 'required|exist:categories,id',
            'address' => 'required',
        ]);
    }

    function create()
    {
        return view('client.webSite.create-ad');
    }

    function categories()
    {
        $categories = Category::select('id', 'label', 'category_id')->get();
        return response()->json($categories, 200);
    }

    function cities()
    {
        $cities = City::select('name', 'id')->orderBy('name')->get();
        return response()->json($cities, 200);
    }

    function step1(Request $request)
    {
        $this->validate($request, [
            'city' => 'required|exists:cities,id',
            'category' => 'required|exists:categories,id'
        ]);
        return response()->json('validated', 200);
    }

    function step2(Request $request)
    {
        $this->validate($request, [
            'min' => 'required|numeric',
            'max' => 'required|numeric|gte:min',
            'description' => 'required',
            'title' => 'required'
        ]);
        return response()->json('validated', 200);
    }

    function step3(Request $request)
    {
        $photos = $request->photos;
        if (count($photos) > 6)
            return response()->json('bad request', 405);
        $path = $this->publicTempPath();
        foreach ($photos as $photo) {
            if (!File::exists($path . '/' . $photo['name']))
                return response()->json('bad request', 405);
        }
        return response()->json('validated', 200);
    }

    function step4(Request $request){
    }


    function uploadImageToTempFolder(Request $request)
    {
        $this->validate($request, [
            'imageData' => 'required|image|max:2048'
        ]);
        $imageData = $request->file('imageData');
        $path = $this->uploadFile($imageData, null, true);
        return response()->json($path, 200);
    }

    function deletePhotoFromTempFolder(Request $request)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);
        $this->deleteFile($request->name, $path = null, true);
        return response()->json($request->name, 200);
    }
}
