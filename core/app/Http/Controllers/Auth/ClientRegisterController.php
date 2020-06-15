<?php

namespace App\Http\Controllers\Auth;

use App\City;
use App\Client;
use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class ClientRegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:client');
    }

    public function showRegistrationForm()
    {
        $cities=City::orderBy('name')->get();
        return view('client.webSite.sign-up',compact('cities'));
        return view('client.auth.register');
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($client = $this->create($request->all())));

        $this->guard()->login($client);

        return $this->registered($request, $client)
            ?: redirect($this->redirectPath());
    }

    protected function guard()
    {
        return Auth::guard('client');
    }


    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:clients|confirmed',
            'password' => 'required|min:6|confirmed',
            'tel'=>'required|min:10|max:10|regex:/^[0-9]+$/',
            'city'=>'required|exists:cities,id'
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return Client
     */
    protected function create(array $data)
    {
        $client=new Client();
        $client->name=$data['name'];
        $client->email=$data['email'];
        $client->password=Hash::make($data['password']);
        $client->city=$data['city'];
        $client->address=$data['address'];
        $client->tel=$data['tel'];
        $client->save();
        return $client;
    }

    protected function registered(Request $request, $user)
    {

    }

    protected function registerWithFacebook(Request $request){
        $this->validate($request,[
            'name'=>'required',
            'email'=>'required|email'
        ]);
        $client=Client::where('email',$request->email)->first();
        if(!$client){
            $client=new Client();
            $client->password=bcrypt(123456);
            $client->name=$request->name;
            $client->email=$request->email;
            $client->from_facebook=true;
            $client->save();
            event(new Registered($client));
        }
        $this->guard()->login($client);
        return response()->json('registered',200);
    }
}
