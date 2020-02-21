<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdvertItem extends Model
{
    function Advert(){
        return $this->belongsTo(Advert::class);
    }
}
