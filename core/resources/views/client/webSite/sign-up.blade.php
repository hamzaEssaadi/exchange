@extends('client.webSite.layout')
@section('styles')
<link href="{{asset('template/css/pages/signUp.css')}}" rel="stylesheet">
@endsection
@section('content')
 <div class="content">
     <div class="container">
         <div class="register-form">
             <div class="card title">
                 <h1 >Créer votre compte gratuitment sur Mo3amalat.com</h1>
                 <br>
                 <p>Et commencez à publier vos annonces gratuitement</p>
             </div>
             <div class="card body">
                 <div class="fb-btn" onclick="registerWithFacebook()" >
                     <i class="fab fa-facebook fa-2x"></i>
                     <b>Continuer avec Facebook</b>
                 </div>
                 <h4>Ou</h4>
                 <form action="{{route('client.register')}}" method="post">
                     @csrf
                     <div class="form-group">
                         <label for="name">Nom: *</label>
                         <input type="text" value="{{old('name')}}" placeholder="Votre nom" name="name" id="name" class="form-input @error('name') form-input-error @enderror">
                         @error('name')
                         <span class="error">{{$message}}</span>
                         @enderror
                     </div>
                     <div class="form-group">
                         <label for="tel">Téléphone: *</label>
                         <input type="number" value="{{old('tel')}}" name="tel" id="tel" placeholder="Ex :0624242424" class="form-input @error('tel') form-input-error @enderror">
                         @error('tel')
                         <span class="error">{{$message}}</span>
                         @enderror
                     </div>
                     <div class="form-group">
                         <label for="city">Ville: *</label>
                          <select class="form-input @error('city') form-input-error @enderror" name="city" id="city">
                              <option>Choisir une ville</option>
                              @foreach($cities as $city)
                              <option value="{{$city->id}}" @if(old('city')==$city->id) selected @endif>{{$city->name}}</option>
                              @endforeach
                          </select>
                         @error('city')
                         <span class="error">{{$message}}</span>
                         @enderror
                     </div>
                     <div class="form-group">
                         <label for="address">Adresse: </label>
                         <textarea class="form-input" id="address" name="address" placeholder="Saisir votre adresse">{{old('address')}}</textarea>
                     </div>
                     <div class="form-group">
                         <label for="email-register-page">Email: *</label>
                         <input type="email" value="{{old('email')}}" name="email" placeholder="nom@mail.com" id="email-register-page" class="form-input @error('email') form-input-error @enderror ">
                         @error('email')
                         <span class="error">{{$message}}</span>
                         @enderror
                     </div>
                     <div class="form-group">
                         <label for="email_confirmation">Confirmez votre e-mail: *</label>
                         <input type="text"  name="email_confirmation" placeholder="Confirmez votre e-mail" id="email_confirmation" class="form-input">
                     </div>
                     <div class="form-group">
                         <label for="password-register-page">Mot de pass: *</label>
                         <input type="password"  name="password" placeholder="Saisir un mot de pass" id="password-register-page" class="form-input @error('password') form-input-error @enderror ">
                         @error('password')
                         <span class="error">{{$message}}</span>
                         @enderror
                     </div>
                     <div class="form-group">
                         <label for="password_confirmation">Confirmez le mot pass: *</label>
                         <input type="password"  name="password_confirmation" placeholder="Confirmez le mot pass" id="password_confirmation" class="form-input">
                     </div>
                     <div class="form-group">
                        <button class="btn-green" id="btn-create" type="submit">Créez votre compte !</button>
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
@stop
@section('scripts')
    <script>
        var route='{{route('client.register.facebook')}}';
    </script>
<script src="{{asset('template/js/sign-up.js')}}"></script>
@stop