<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .m-b-md {
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body>
        <div class="flex-center position-ref full-height">
            @if (Route::has('login'))
                <div class="top-right links">
                    @auth('client')
                        <a href="{{ url('/home') }}">Home</a>
                        <form method="post" action="{{route('client.logout')}}">
                            @csrf
                            <button type="submit">logout</button>
                        </form>
                    @else
                        <a href="{{ route('client.login') }}">Login </a>

                        @if (Route::has('client.register'))
                            <a href="{{ route('client.register') }}">Register</a>
                        @endif
                    @endauth
                </div>
            @endif

            <div class="content">
                <div class="title m-b-md">
                    Laravel
                </div>

                <div class="links">
                    <a href="https://laravel.com/docs">Docs</a>
                    <a href="https://laracasts.com">Laracasts</a>
                    <a href="https://laravel-news.com">News</a>
                    <a href="https://blog.laravel.com">Blog</a>
                    <a href="https://nova.laravel.com">Nova</a>
                    <a href="https://forge.laravel.com">Forge</a>
                    <a href="https://github.com/laravel/laravel">GitHub</a>
                </div>
            </div>
        </div>
        <form action="{{url('/')}}" method="post" style="width: 50%;margin: auto;display: none" >
            @csrf
            <select id="select-ville" name="ville[]" multiple>
                <option value=''>Toutes les villes</option>
                <option value="552" >Agadir</option>
                <option value="553" >Al hoceima</option>
                <option value="554" >Aoussered</option>
                <option value="555" >Assilah</option>
                <option value="609" >Autre ville</option>
                <option value="556" >Azrou</option>
                <option value="808" >Ben ahmed</option>
                <option value="557" >Beni mellal</option>
                <option value="558" >Benslimane</option>
                <option value="559" >Berkane</option>
                <option value="560" >Berrechid</option>
                <option value="561" >Boujdour</option>
                <option value="562" >Bouskoura</option>
                <option value="792" >Bouznika</option>
                <option value="563" >Casablanca</option>
                <option value="564" >Chafchaouen</option>
                <option value="565" >Dakhla</option>
                <option value="827" >El hajeb</option>
                <option value="566" >El jadida</option>
                <option value="793" >Errachidia</option>
                <option value="567" >Essaouira</option>
                <option value="568" >Essmara</option>
                <option value="569" >Fès</option>
                <option value="802" >Fkih ben salah</option>
                <option value="570" >Guelmim</option>
                <option value="801" >Guercif</option>
                <option value="571" >Ifrane</option>
                <option value="573" >Kénitra</option>
                <option value="572" >Kabila</option>
                <option value="574" >Khenifra</option>
                <option value="575" >Khmissat</option>
                <option value="576" >Khouribga</option>
                <option value="577" >Ksar el kebir</option>
                <option value="578" >Laayoune</option>
                <option value="579" >Larache</option>
                <option value="580" >Marrakech</option>
                <option value="581" >Martil</option>
                <option value="582" >Meknès</option>
                <option value="583" >Melilia</option>
                <option value="584" >Midelt</option>
                <option value="585" >Mohammedia</option>
                <option value="586" >Nador</option>
                <option value="794" >Oualidia</option>
                <option value="587" >Ouarzazate</option>
                <option value="588" >Ouazzane</option>
                <option value="589" >Oujda</option>
                <option value="590" >Rabat</option>
                <option value="591" >Safi</option>
                <option value="795" >Saidia</option>
                <option value="592" >Salé</option>
                <option value="593" >Sebta</option>
                <option value="594" >Sefrou</option>
                <option value="595" >Settat</option>
                <option value="806" >Sidi bennour</option>
                <option value="596" >Sidi ifni</option>
                <option value="597" >Sidi kacem</option>
                <option value="598" >Sidi rahal</option>
                <option value="807" >Sidi slimane</option>
                <option value="599" >Tamensourte</option>
                <option value="600" >Tamesna</option>
                <option value="601" >Tanger</option>
                <option value="602" >Tantan</option>
                <option value="603" >Tarfaya</option>
                <option value="800" >Taroudant</option>
                <option value="604" >Taza</option>
                <option value="605" >Temara</option>
                <option value="606" >Tetouan</option>
                <option value="607" >Tifelt</option>
                <option value="798" >Tinghir</option>
                <option value="608" >Tiznit</option>
                <option value="799" >Tout le maroc</option>
            </select>
            <input type="submit" value="ok" />
        </form>
        <script
                src="https://code.jquery.com/jquery-3.4.1.js"
                integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
                crossorigin="anonymous"></script>
        <script>
            var cities=[];
            $(document).ready(function () {
                $('#select-ville>option',).each(function (i) {
                   var ville=this.text;
                   cities.unshift(ville);
                });
                $.post('/api',{'cities':cities},function(data,status){
                    console.log(data);
                })
            });

        </script>

        <script>


            function statusChangeCallback(response) {  // Called with the results from FB.getLoginStatus().
                console.log('statusChangeCallback');
                console.log(response);                   // The current login status of the person.
                if (response.status === 'connected') {   // Logged into your webpage and Facebook.
                    testAPI();
                } else {                                 // Not logged into your webpage or we are unable to tell.
                    document.getElementById('status').innerHTML = 'Please log ' +
                        'into this webpage.';
                }
            }


            function checkLoginState() {               // Called when a person is finished with the Login Button.
                FB.getLoginStatus(function(response) {   // See the onlogin handler
                    statusChangeCallback(response);
                });
            }


            window.fbAsyncInit = function() {
                FB.init({
                    appId      : '2510020932661572',
                    cookie     : true,                     // Enable cookies to allow the server to access the session.
                    xfbml      : true,                     // Parse social plugins on this webpage.
                    version    : 'v7.0'           // Use this Graph API version for this call.
                });


                FB.getLoginStatus(function(response) {   // Called after the JS SDK has been initialized.
                    statusChangeCallback(response);        // Returns the login status.
                });
            };


            (function(d, s, id) {                      // Load the SDK asynchronously
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s); js.id = id;
                js.src = "https://connect.facebook.net/en_US/sdk.js";
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));


            function testAPI() {                      // Testing Graph API after login.  See statusChangeCallback() for when this call is made.
                console.log('Welcome!  Fetching your information.... ');
                FB.api('/me', function(response) {
                    console.log('Successful login for: ' + response.name);
                    document.getElementById('status').innerHTML =
                        'Thanks for logging in, ' + response.name + '!';
                    console.log('ici',response.email)
                });
            }

        </script>
        <fb:login-button scope="public_profile,email" onlogin="checkLoginState();">
        </fb:login-button>


        <div id="status">
        </div>
    </body>
</html>
