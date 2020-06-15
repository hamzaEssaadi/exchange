<?php

use Illuminate\Support\Facades\Route;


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
Route::get('/register', 'Auth\ClientRegisterController@showRegistrationForm')->name('clients.register');
Route::post('/register', 'Auth\ClientRegisterController@register')->name('client.register');
Route::post('/register-facebook', 'Auth\ClientRegisterController@registerWithFacebook')->name('client.register.facebook');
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