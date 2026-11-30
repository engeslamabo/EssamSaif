<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;

class Industry extends Model implements TranslatableContract
{
    use Translatable;

    protected $fillable = ['icon', 'image', 'sort_order'];
    protected $with = ['translations'];
    public $translatedAttributes = ['title', 'summary', 'description'];
}