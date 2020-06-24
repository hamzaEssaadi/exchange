<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/lab', function () {
    return view('lab');
    return view('client.webSite.layout');
    return view('welcome');
});

Route::get('admin', function () {
    return view('app');
});
Route::get('admin/{any}', function () {
    return view('app');
});
Route::get('admin/{any}/{any1}', function () {
    return view('app');
});
Route::get('admin/{any}/{any1}/{any2}', function () {
    return view('app');
});
Route::get('admin/{any}/{any1}/{any2}/{any3}', function () {
    return view('app');
});

Route::prefix('/admin')->group(function () {
//    Auth::routes(['register'=>false]);
    Auth::routes(['verify' => true]);
});

Route::get('/home', 'HomeController@index')->name('home')->
middleware('client.emails.verified');

//******************************************************************************************************************************************************************************
//Index
Route::get('/','IndexController@index');

//create Advert
Route::get('/create-advert','AdvertController@create')->name('advert.create');
Route::get('/categories','AdvertController@categories');
Route::get('/cities','AdvertController@cities');
Route::prefix('/ad')->group(function(){
    Route::post('/step1','AdvertController@step1');
    Route::post('/step2','AdvertController@step2');
    Route::post('/step3','AdvertController@step3');
    Route::post('/step4','AdvertController@step4');
    Route::post('/upload-temporary','AdvertController@uploadImageToTempFolder');
    Route::delete('/delete-photo','AdvertController@deletePhotoFromTempFolder');
});




