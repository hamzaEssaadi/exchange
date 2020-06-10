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
            <p> Pas encore inscrit? <a href=""><b>S'inscrire gratuitement.</b></a></p>
        </div>

        <div class="fb-btn" href="">
            <i class="fab fa-facebook fa-2x"></i>
            <b>Continuer avec Facebook</b>
        </div>
        <h1></h1>
        <span class="close">&times;</span>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js" integrity="sha384-qlmct0AOBiA2VPZkMY3+2WqkHtIQ9lSdAsAn5RUJD/3vA5MKDgSGcdmIv4ycVxyn" crossorigin="anonymous"></script>
<script>
    function login(e) {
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

</script>

