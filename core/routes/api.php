<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
//Route::post('/',function(\Illuminate\Http\Request $request){
//    $cities=$request->cities;
//    $data=[];
//    $item=[];
//    foreach ($cities as $city){
//        $item[]=['name'=>$city];
//    }
//    \App\City::insert($item);
//    return $item;
//});

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'

], function ($router) {

    Route::post('login', 'AuthController@login');
    Route::post('logout', 'AuthController@logout');
    Route::post('refresh', 'AuthController@refresh');
    Route::post('me', 'AuthController@me');
});

Route::prefix('categories')
    ->middleware('JWT')
    ->group(function (){
    Route::get('/','Admin\CategoryController@index');
    Route::post('/{category?}','Admin\CategoryController@store');
    Route::put('/{category}','Admin\CategoryController@update');
    Route::get('/{category}/children','Admin\CategoryController@children');
    Route::delete('/{category}','Admin\CategoryController@destroy');
    Route::get('/{category}','Admin\CategoryController@get');
});
