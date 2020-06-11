<?php

namespace App\Http\Controllers\Auth;

use App\Client;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class ClientLoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
      $this->middleware('guest:client', ['except' => ['logout']]);
    }

    public function showLoginForm()
    {
      return view('client.auth.client-login');
    }

    protected function guard()
    {
        return Auth::guard('client');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);

    }

    public function logout()
    {
        Auth::guard('client')->logout();
        return redirect('/');
    }

    /**
     * Redirect the user to the GitHub authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider($network)
    {
        return Socialite::driver($network)->redirect();
    }

    /**
     * Obtain the user information from GitHub.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback($network)
    {
        $user = Socialite::driver($network)->user();
        $findUser=Client::where('email',$user->getEmail())->first();
        if($findUser){
            auth('client')->login($findUser);
            return redirect(route('home'));
        }
        $client=new Client();
        $client->email=$user->getEmail();
        $client->name=$user->getName();
        $client->password=bcrypt(123456);
        $client->markEmailAsVerified();
        $client->save();
        auth('client')->login($client);
        return redirect(route('home'));
    }

    public function loginModal(Request $request){
        $this->validateLogin($request);
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return response()->json('hasTooManyLoginAttempts',406);
        }
        if ($this->attemptLogin($request)) {
            return response()->json('logged-successfully',200);
        }
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    public function loginWithFacebook(Request $request){
        $this->validate($request,['email'=>'required|email','name'=>'required']);
        $client=Client::where('email',$request->email)->first();
        if(!$client){
            $client=new Client();
            $client->email=$request->email;
            $client->name=$request->name;
            $client->password=Str::random(10);
            $client->from_facebook=true;
            $client->markEmailAsVerified();
            $client->save();
        }
        auth('client')->login($client);
        return response()->json('connected',200);

    }
}
