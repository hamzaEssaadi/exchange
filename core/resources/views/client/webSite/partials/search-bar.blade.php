<style>
    .main-category{
        font-weight: bold;
        color: #0f253c;
        font-size: 18px;
        margin-left: 4rem;
    }
</style>
<div class="container">
    <div class="search-bar">
        <form action="">
            <div class="group-input">
                <label for="">Que cherchez-vous ?</label>
                <input type="text" id="search-text" placeholder="Portable, ordinateur, voiture..">
            </div>
            <div class="group-input">
                <label for="">Dans quelle catégorie?</label>
                <select id="category-text">
                    <option value="0">Toutes les catégories</option>
                     @foreach($categories as $category)
                        <option class="main-category" value="{{$category->id}}">{{strtoupper($category->label)}}</option>
                        @foreach($category->categories as $subCategory)
                            <option value="{{$subCategory->id}}">{{$subCategory->label}}</option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div class="group-input">
                <label for="">Où est-ce?</label>
                <input placeholder="Tour le Maroc" type="text" id="where-text">
            </div>
            <button type="submit" class="btn"><i class="fas fa-search"></i> <span>Trouver</span></button>
        </form>
    </div>
</div>