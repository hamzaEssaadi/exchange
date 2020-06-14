<div class="overlay-menu">
</div>
<div class="side-menu">
    <img src="{{asset('template/img/logo-large.png')}}" alt="">
    <div class="container">
        @php
           $logged=false;
        @endphp
        @auth('client')
            @php
            $logged=true;
            $user=auth()->guard('client')->user();
            $name=ucfirst(explode(' ',$user->name)[0]);
            @endphp
        @endauth
        <h1>Bonjour, {{$logged?$name:''}}</h1>
        <!-- when user is offline  -->
        @guest('client')
        <h4>
            Pour une expérience optimisée, veuillez vous connecter.
        </h4>
        <a class="connect-side-menu btn" id="side-menu-connect-btn" href="javascript: void(0)">
            <span class="fas fa-user-circle"></span>
            <span> SE CONNECTER</span>
        </a>
        @endguest
        <!-- *********************************** -->
        @auth('client')
        <!-- else  -->
            <ul class="user-menu">
            <li><i class="fas fa-list-alt"></i> <a href=""> Mes annonces</a> </li>
            <li><i class="fas fa-cog"></i> <a href=""> Réglage</a> </li>
            <li><i class="fas fa-sign-out-alt"></i><a onclick="logout()" href="javascript:return void(0)"> Se déconnecter</a> </li>
        </ul>
        @endauth
        <!-- ***************************************** -->

        <div class="categories-side-menu">
            <div class="category-side-menu-items informatics"><a href="#">informatiques</a></div>
            <div class="category-side-menu-items maison"><a href="#">maison</a></div>
            <div class="category-side-menu-items cars"><a href="#">VEHICULES</a></div>
            <div class="category-side-menu-items games"><a href="#">IMMOBILIER</a></div>
        </div>
        <a href="#" class="post-btn">
            <i class="fas fa-plus-square"></i>
            déposer une annonce
        </a>
        <ul>
            <li><a href="">aide</a></li>
            <li><a href="">a propose</a></li>
            <li><a href="">condition d'utilisation</a></li>
            <li><a href="">contactez-nous</a></li>
        </ul>

    </div>

</div>