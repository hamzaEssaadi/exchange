
function registerWithFacebook() {
    FB.getLoginStatus(function (response) {
        //Check the current status of the user
        if(response.status==='connected'){
            FB.api('/me?fields=id,name,email', function(res) {
                this.performSignUpFacebook(res.email,res.name);

            })
        }
        else{
            FB.login(function (response) {
                FB.api('/me?fields=id,name,email', function(res) {
                    this.performSignUpFacebook(res.email,res.name);
                })
            });
        }
    });
}

function performSignUpFacebook(email,name) {
    $.ajax({
        method:'post',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        dataType:'json',
        url: route,
        data:{
            'email':email,
            'name':name
        },
        cache: false,
        success: function(result){
            window.location.href='/';
        },
        error: function(error) {
            console.log('error',error)
        }
    });
}