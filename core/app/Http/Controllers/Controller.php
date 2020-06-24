<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    function uploadFile($file,$path,$temp=false){
        $ext=$file->getClientOriginalExtension();
        $name=Str::random(10).'.'.$ext;
        $path=$temp?public_path('template/uploads/temp'):$path;
        $file->move($path,$name);
        return asset('template/uploads/temp/'.$name);
    }

    function deleteFile($name,$path=null,$temp=false){
        $path=$temp?public_path('template/uploads/temp').'/'.$name:$path;
        if(File::exists($path)){
            File::delete($path);
        }
    }

    function publicTempPath(){
        return public_path('template/uploads/temp');
    }
}
