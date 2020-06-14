<style>
    .body .header{
        width: 100%;
    }
    .body .header img{
        display: block;
        margin: auto;
    }
</style>

<div class="body">
    <div class="header">
    <img src="{{asset('template/img/logo-large.png')}}" alt="">
    </div>
    <div class="content" style="padding: .5rem 2rem">
        <h1>Bonjour !</h1>
        <h4 style="font-weight: 300">{{$text}}</h4>
        <a href="{{$action}}">Vérifier l'adresse e-mail</a>
    </div>

</div>