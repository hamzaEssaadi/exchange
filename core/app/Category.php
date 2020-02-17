<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table='categories';
    function categories(){
        return $this->hasMany(Category::class);
    }

    function category(){
        return $this->belongsTo(Category::class);
    }

    function adverts(){
        return $this->hasMany(Advert::class);
    }
}
