<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    use Translatable;
    use HasFactory;
    protected $fillable=['image',"year"];
    protected $with=['translations'];
    protected $translatedAttributes=["title","description"];
}
