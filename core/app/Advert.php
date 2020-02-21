<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Advert extends Model
{
    function proposals(){
        return $this->hasMany(AdvertItem::class);
    }

}
