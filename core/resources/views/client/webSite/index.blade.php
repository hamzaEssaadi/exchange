@extends('client.webSite.layout')
@section('search-bar')
    @include('client.webSite.partials.search-bar')
@endsection
@section('styles')
<style>
    #top-categories .container .categories .category-item.games{
        padding-top: 1.5rem;
    }
</style>
@endsection
@section('content')
    <!-- Mobile tags -->
    <div class="mobile-devider">
        <div class="line"></div>
        <span>Ou</span>
        <div class="line"></div>
    </div>
    <div class="mobile-container">
        <a href="{{route('advert.create')}}" class="add-post-main-page-mobile">déposer une annonce</a>
    </div>


    <section id="top-categories">
        <div class="container">
            <h1>Échangez Maintenant Gratuitment</h1>
            <h3>Explorez Les Nouvelles Sections</h3>
            <div class="categories">
                <div class="category-item informatics">
                    <img src="{{asset('template/img/categories/smartphone.svg')}}" alt="">
                    <h3><a href="" class="category-link">informatiques</a></h3>
                    <a href="" class="btn btn-transparent">Voire</a>
                </div>
                <div class="category-item house">
                    <img src="{{asset('template/img/categories/Icon awesome-warehouse.svg')}}" alt="">
                    <h3><a href="" class="category-link">MAISON ET JARDIN</a> </h3>
                    <a href="" class="btn btn-transparent">Voire</a>
                </div>
                <div class="category-item cars">
                    <img src="{{asset('template/img/categories/Icon awesome-car.svg')}}" alt="">
                    <h3><a href="" class="category-link">VEHICULES</a></h3>
                    <a href="" class="btn btn-transparent">Voire</a>
                </div>
                <div class="category-item games">
                    <img src="{{asset('template/img/categories/miu.svg')}}" alt="">
                    <h3><a href="" class="category-link">JEUX</a></h3>
                    <a href="" class="btn btn-transparent">Voire</a>
                </div>

            </div>
        </div>
    </section>

    <section id="video">
        <div class="container">
            <div class="text">
                <h3>Trouvez vos échanges</h3>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eaque laborum quia minima nihil itaque
                    consequuntur rem eligendi iure, commodi ea!</p>
                <a id="post-add-btn" href="{{route('advert.create')}}"> <i class="fas fa-plus-square"></i> Déposer une annonce</a>
            </div>
            <div class="video">
                <iframe width="420" height="315" src="https://www.youtube.com/embed/tgbNymZ7vqY">
                </iframe>
            </div>
        </div>
    </section>

    <section id="statistics">
        <div class="container">
            <div class="left">
                <img src="{{asset('template/img/statistics/p72.svg')}}" alt="">
                <p>Des objets et annonces sont échangés en moins de 3 jours</p>
            </div>
            <img src="{{asset('template/img/Line 8.svg')}}" alt="">
            <div class="right">
                <img src="{{asset('template/img/statistics/p92.svg')}}" alt="">
                <p>De nos utilisateurs sont satisfaits</p>
            </div>
        </div>
    </section>

    <section id="examples">
        <div class="container">
            <div class="line1">
                <div class="top">
                    <div class="line"></div>
                    <a id="informatics" class="btn btn-rounded btn-green" href="">informatiques</a>
                </div>
                <p>Tout ce dont vous avez besoin est sur le marché des changes. Voici quelques exemples:</p>
                <div class="content">
                    <div class="thumbnail"></div>
                    <div class="thumbnail"></div>
                    <div class="thumbnail"></div>
                </div>
            </div>

            <div class="line2">
                <div class="top">
                    <div class="line"></div>
                    <a id="jardin" class="btn btn-rounded btn-purple" href="">MAISON ET JARDIN</a>
                </div>
                <p>Tout ce dont vous avez besoin est sur le marché des changes. Voici quelques exemples:</p>
                <div class="content">
                    <div class="thumbnail"></div>
                    <div class="thumbnail"></div>
                    <div class="thumbnail"></div>
                </div>
            </div>


        </div>
    </section>

    <section id="explore">
        <img src="{{asset('template/img/categories_image.svg')}}" alt="">
        <h2>Explorez <br>Les Nouvelles Sections</h2>
    </section>

    <section id="examples-2">
        <div class="container">
            <div class="line1">
                <div class="top">
                    <div class="line"></div>
                    <a id="cars" class="btn btn-rounded btn-yellow" href="">VEHICULES</a>
                </div>
                <p>Tout ce dont vous avez besoin est sur le marché des changes. Voici quelques exemples:</p>
                <div class="content">
                    <div class="thumbnail"></div>
                    <div class="thumbnail"></div>
                    <div class="thumbnail"></div>
                </div>
            </div>

            <div class="line2">
                <div class="top">
                    <div class="line"></div>
                    <a id="games" class="btn btn-rounded btn-blue" href="">MAISON ET JARDIN</a>
                </div>
                <p>Tout ce dont vous avez besoin est sur le marché des changes. Voici quelques exemples:</p>
                <div class="content">
                    <div class="thumbnail"></div>
                    <div class="thumbnail"></div>
                    <div class="thumbnail"></div>
                </div>
            </div>


        </div>
    </section>
@endsection