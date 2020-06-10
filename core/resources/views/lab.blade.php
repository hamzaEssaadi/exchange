<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        #fb-btn{
            color: red;
            height: 200px;
        }
    </style>
</head>
<body>

<script>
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
        console.log('statusChangeCallback');
        console.log(response);                   // The current login status of the person.
        if (response.status === 'connected') {   // Logged into your webpage and Facebook.
            console.log('ici',response);
        } else {                                 // Not logged into your webpage or we are unable to tell.
            alert('not connected')
            document.getElementById('status').innerHTML = 'Please log ' +
                'into this webpage.';
        }
    }

    function checkLoginState() {               // Called when a person is finished with the Login Button.
        FB.getLoginStatus(function(response) {   // See the onlogin handler
            FB.api('/me?fields=id,name,email', function(res) {
                console.log('ici',res)
            })
        });
    }
    function logout(){
        FB.logout(function(response) {
           alert('ok')
        });
    }

    function login() {
        alert('ok')
       FB.login(function (response) {
           FB.api('/me?fields=id,name,email', function(res) {
               console.log('logged',res)
               alert('fire')
           })
       })
    }


</script>

<button onclick="logout()">out</button>
<button onclick="login()">in</button>
<fb:login-button id="fb-btn" scope="public_profile,email" onlogin="checkLoginState();">
</fb:login-button>


</body>
</html>