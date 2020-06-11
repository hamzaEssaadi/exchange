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


Route::get('/login', 'Auth\ClientLoginController@showLoginForm')->name('client.login');
Route::post('/login-modal', 'Auth\ClientLoginController@loginModal')->name('client.login.submit.modal');
Route::post('/login-modal-facebook', 'Auth\ClientLoginController@loginWithFacebook')->name('client.login.submit.modal-facebook');
Route::post('/login', 'Auth\ClientLoginController@login')->name('client.login.submit');
Route::post('/logout', 'Auth\ClientLoginController@logout')->name('client.logout');

// Password reset routes
Route::post('/password/email', 'Auth\ClientForgotPasswordController@sendResetLinkEmail')->name('client.password.email');
Route::get('/password/reset', 'Auth\ClientForgotPasswordController@showLinkRequestForm')->name('client.password.request');
Route::post('/password/reset', 'Auth\ClientResetPasswordController@reset');
Route::get('/password/reset/{token}', 'Auth\ClientResetPasswordController@showResetForm')->name('client.password.reset');
// Register client
Route::get('/register', 'Auth\ClientRegisterController@showRegistrationForm');
Route::post('/register', 'Auth\ClientRegisterController@register')->name('client.register');
// Email verify
Route::get('email/resend', 'Auth\ClientVerificationController@resend')->name('client.verification.resend');
Route::get('email/verify', 'Auth\ClientVerificationController@show')->name('client.verification.notice');
Route::get('email/verify/{id}', 'Auth\ClientVerificationController@verify')->name('client.verification.verify');
// facebook login
Route::get('login/socialite/{network}', 'Auth\ClientLoginController@redirectToProvider');
Route::get('login/socialite/{network}/callback', 'Auth\ClientLoginController@handleProviderCallback');
// facebook login
//    Route::get('login/facebook', 'Auth\ClientLoginController@redirectToProvider');
//    Route::get('login/facebook/callback', 'Auth\ClientLoginController@handleProviderCallback');

//Route::get('/verify-email',function(){
//    return view('client.auth.email-verify');
//})->middleware('auth:client')->name('client.email.verification');

//Index
Route::get('/','IndexController@index');


