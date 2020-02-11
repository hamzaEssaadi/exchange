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

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/',function (){return view('app');});
Route::get('/{any}',function (){return view('app');});
Route::get('/{any}/{any1}',function (){return view('app');});
Route::get('/{any}/{any1}/{any2}',function (){return view('app');});
Route::get('/{any}/{any1}/{any2}/{any3}',function (){return view('app');});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
