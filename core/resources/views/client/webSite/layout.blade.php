<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.13.0/css/all.css"
          integrity="sha384-Bfad6CLCknfcloXFOyFnlgtENryhrpZCe29RTifKEixXQZ38WheV+i/6YWSzkz3V" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="{{asset('template/css/style.css')}}">
    <link rel="stylesheet" media="screen and (max-width:760px)" href="{{asset('template/css/mobile.css')}}">
    <link rel="stylesheet" href="{{asset('template/css/modal.css')}}">
    @yield('styles')
    <title>Mo3amalat</title>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"
            integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
</head>
<body>
<header>
    <div class="container">
        <div class="top-header">
            <a href="/">
            <img class="logo" src="{{asset('template/img/logo-large.png')}}" alt="">
            </a>
            <div class="nav">
                @guest('client')
                    <a id="connect-btn" href="javascript: void(0)"><span>Se connecter </span><i
                                class="fas fa-user-alt"></i> </a>
                @endguest

                {{--                IF user is connected--}}
                @auth('client')
                    <a id="user-btn" href="javascript:void(0)"><span>{{ucfirst(auth('client')->user()->name)}}</span><i
                                class="fas fa-caret-down"></i>
                        <ul>
                            <li><i class="fas fa-list-alt"></i> Mes annonces</li>
                            <li><i class="fas fa-cog"></i> Réglage</li>
                            <li onclick="logout()"><i class="fas fa-sign-out-alt"></i>Se déconnecter
                                <form id="form-logout" method="post" action="{{route('client.logout')}}"
                                      style="display: none">
                                    @csrf
                                </form>
                            </li>
                        </ul>

                    </a>
                    <i class="fas fa-bell fa-lg alert">
                        <div>2</div>
                    </i>
                @endauth
                {{--                End user connected--}}
                <img id="hamberger-menu" src="{{asset('template/img/icons/Icon feather-menu.svg')}}" alt="">
                <a id="post-add-btn" href="{{route('advert.create')}}"> <i class="fas fa-plus-square"></i><span>Déposer une
                            annonce</span></a>
            </div>
            <!-- Side Menu ********************************************************* -->
        @include('client.webSite.partials.side-menu')

        <!-- End Side menu *********************************************************** -->

        </div>
    </div>
    @yield('search-bar')
</header>

@yield('content')

<div class="container" style="margin-top: 4rem">
    <div class="devider"></div>
</div>

<footer>
    <div class="container">
        <div class="sitemap">
            <h3 class="title">Sitemap</h3>
            <ul>
                <li>help</li>
                <li>rules</li>
                <li>safety</li>
                <li>conditions</li>
            </ul>
        </div>
        <div class="ads">
            <h3 class="title" style="visibility: hidden;">annonces</h3>
            <ul>
                <li>Promouvoir l'annonce</li>
                <li>Conseils pour vendre</li>
                <li>Commerces et entreprises</li>
                <li>Immédiatement pour les entreprises</li>
            </ul>
        </div>
        <div class="follow">
            <h3>Social media</h3>
            <ul>
                <li><i class="fab fa-facebook-square"></i> Facebook</li>
                <li><i class="fab fa-instagram-square"></i> Instagram</li>
                <li><i class="fab fa-youtube-square"></i> YouTube</li>
            </ul>
        </div>
        <div class="contact">
            <h3>contact</h3>
            <ul>
                <li>safewaterca</li>
                <li>hamza.essaadi2014@gmail.Com</li>
                <li>+212 6-23-45-68-01</li>
            </ul>
        </div>
    </div>
    <p>&copy; 2020 By Hamza Essaâdi</p>
</footer>
@include('client.webSite.partials.connect-modal')
{{--Useful variables--}}
<script>
    var logout_url = '{{route('client.logout')}}';
    var csrf = '{{csrf_token()}}';
    var url='{{url('/')}}';
    var isLogged='{{auth('client')->check()}}'==='1'?true:false;

</script>
<script src="{{asset('template/js/main.js')}}"></script>
<script src="{{asset('template/js/modal.js')}}"></script>
@yield('scripts')
</body>