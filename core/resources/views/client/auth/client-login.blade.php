@extends('client.webSite.layout')


@section('content')
    <style>
        .page-modal-content .input-control{
            padding: .6rem;
            padding-left: 0.5rem;
            width: 100%;
            margin-top: .5rem;
            border: .5px solid lightgray;
            border-radius: 5px;
        }


        .clear{
            clear: both;
        }


        .page-modal-content{
            margin: auto;
            margin-top: 3rem;
            width: 400px;
            background-color: #49525e0f;
            position: relative;
            border-top-right-radius: 15px;
            border-top-left-radius: 15px;
            box-shadow: 5px 5px 5px 5px #eeeeee;
        }
        .page-modal-content::before{
            content: "";
            width: 100%;
            height: 10px;
            background-image: linear-gradient(to right ,#1844FC,#07BB9C);
            position: absolute;
            border-top-right-radius: 15px;
            border-top-left-radius: 15px;

        }


        .page-modal-content h1{
            text-align: center;
            font-weight: 400;
            padding: 2rem 0 0 0;
            text-transform: capitalize;

        }
        .page-modal-content .title h3{
            font-weight:300 ;
            text-align: center;
            padding: .6rem;
            background-color: #eeeeee;
            text-transform: capitalize;

        }
        .page-modal-content .title{
            border-bottom: 5px solid #1844FC;
        }
        .page-modal-content .devider{
            width: 100%;
            height: 3px;
            background-color: lightgray;
        }

        .page-modal-content form{
            margin-top: 1rem;
            font-family: Arial, Helvetica, sans-serif;
        }
        .page-modal-content form .input-group label{
            display: block;
        }

        .page-modal-content form .input-group {
            width: 100%;
            margin: auto;
            padding-bottom: .6rem;
            padding-left: 2rem;
            padding-right: 2rem;
        }

        .page-modal-content form .input-group input[type=email]{
            background: url('{{asset('template/img/icons/Icon\ zocial-email.svg')}}') no-repeat scroll 15px;
            padding-left: 50px;
            background-size: 24px;
        }
        .page-modal-content form .input-group input[type=password]{
            background: url('{{asset('template/img/icons/Icon\ awesome-lock.svg')}}') no-repeat scroll 15px;
            padding-left: 50px;
            background-size: 18px;
        }

        .page-modal-content form #forgot-password{
            float: right;
            color:gray;
        }

        .page-modal-content form .input-group:last-child{
            margin-top: 2.7rem;
        }
        .page-modal-content form .input-group:last-child #page-connect-btn{
            border: none;
            background-color:#07BB9C ;
            padding: .5rem;
            width: 100%;
            color: white;
            font-weight: 400;
            cursor: pointer;
            height: 40px;
            border-radius: 5px;
        }

        .page-modal-content .register{
            margin-top: .8rem;
        }

        .page-modal-content .register a{
            margin: auto;
            color: #1844FC;
        }
        .page-modal-content .register p{
            text-align: center;
        }

        .page-modal-content .fb-btn{

            width: 84%;
            margin: auto;
            padding: .5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #1877F2;
            color: white;
            font-weight: 400;
            border: none;
            position: relative;
            font-size: 12px;
            text-align: center;
            margin-bottom: 4rem;
            margin-top: .8rem;
            border-radius: 5px;
            cursor: pointer;

        }

        .page-modal-content .fb-btn i{
            margin-right: 5px;
        }

        @media screen and (max-width: 760px) {
            .page-modal-content{
               width: 90%;
            }
            .page-modal-content .fb-btn{
                width: 80%;
            }
        }
    </style>
<div class="container">
    <div class="page-modal-content">
        <h1>Connexion</h1>
        <div class="title">
            <h3>mon compte</h3>
        </div>
        <form id="page-login-form" method="POST" action="{{ route('client.login.submit') }}">
            @csrf
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email"  class="input-control {{ $errors->has('email') ? ' has-error' : '' }}" id="page-email" name="email" placeholder="example@domain.com">
                @error('email')
                <span class="error">{{$message}}</span>
                @enderror
            </div>
            <div class="input-group">
                <label for="">Mot de passe</label>
                <input type="password"  name="password" id="page-password" class="input-control {{ $errors->has('email') ? ' has-error' : '' }}" placeholder="*******">
                @error('password')
                <span class="error">{{$message}}</span>
                @enderror
                <a id="forgot-password" href=""><i>mote pass oublié?</i></a>
                <div class="clear"></div>
            </div>
            <div class="input-group">
                <button id="page-connect-btn" type="submit"><b>Se connecter</b></button>
            </div>
        </form>
        <div class="register">
            <p> Pas encore inscrit? <a href="{{route('clients.register')}}"><b>S'inscrire gratuitement.</b></a></p>
        </div>

        <div class="fb-btn" href="" onclick="loginWithFacebook()">
            <i class="fab fa-facebook fa-2x"></i>
            <b>Continuer avec Facebook</b>
        </div>
        <h1></h1>
    </div>
</div>

@endsection


