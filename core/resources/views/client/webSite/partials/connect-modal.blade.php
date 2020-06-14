<div class="modal" id="connect-modal">
    <div class="modal-content">
        <h1>Connexion</h1>
        <div class="title">
            <h3>mon compte</h3>
        </div>
        <form id="login-form" method="POST" action="{{ route('client.login.submit.modal') }}">
            @csrf
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" required class="input-control" id="email" name="email" placeholder="example@domain.com">
                <span class="error-text" id="email-error"></span>
            </div>
            <div class="input-group">
                <label for="">Mot de passe</label>
                <input type="password" required name="password" id="password" class="input-control" placeholder="*******">
                <span class="error-text" id="password-error"></span>
                <a id="forgot-password" href=""><i>mote pass oublié?</i></a>
                <div class="clear"></div>
            </div>
            <div class="input-group">
                <button id="connect-btn" type="button" onclick="login()"><b>Se connecter</b></button>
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
        <span class="close">&times;</span>
    </div>
</div>
<script>
    function login() {
        var form=$('#login-form');
        var actionURL = form.attr("action");
        var email=$('#email').val();
        var password=$('#password').val();
        $.ajax({
            method:'post',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType:'json',
            url: actionURL,
            data:{
              'email':email,
              'password':password,
            },
            cache: false,
            success: function(result){
                window.location.href=removeChar(window.location.href,'#');
            },
            error: function(error) {
                var emailError=$('#email-error');
                var passwordError=$('#password-error');
                var errors = error.responseJSON.errors;
                if (typeof errors.email != 'undefined')
                    emailError.html(errors.email);
                else
                    emailError.html('');
                if (typeof errors.password != 'undefined')
                    passwordError.html(errors.password);
                else
                    passwordError.html('');
            }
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

    function statusChangeCallback(response) {  // Called with the results from FB.getLoginStatus().
                                                // The current login status of the person.
        if (response.status === 'connected') {   // Logged into your webpage and Facebook.
        } else {                                 // Not logged into your webpage or we are unable to tell.

        }
    }

    // function checkLoginState() {               // Called when a person is finished with the Login Button.
    //     FB.getLoginStatus(function(response) {   // See the onlogin handler
    //         FB.api('/me?fields=id,name,email', function(res) {
    //             console.log('ici',res)
    //         })
    //     });
    // }
    function logoutFromFacebook(){
        FB.logout();
    }

    function loginWithFacebook() {
        FB.getLoginStatus(function (response) {
            //Check the current status of the user
            if(response.status==='connected'){
                FB.api('/me?fields=id,name,email', function(res) {
                    this.performLoginFacebook(res.email,res.name);

                })
            }
            else{
                FB.login(function (response) {
                    FB.api('/me?fields=id,name,email', function(res) {
                        this.performLoginFacebook(res.email,res.name);
                    })
                });
            }
        });
    }

    function performLoginFacebook(email,name) {
        $.ajax({
            method:'post',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType:'json',
            url: '{{route('client.login.submit.modal-facebook')}}',
            data:{
                'email':email,
                'name':name
            },
            cache: false,
            success: function(result){
                window.location.href=removeChar(window.location.href,'#');
            },
            error: function(error) {
            }
        });
    }

</script>

