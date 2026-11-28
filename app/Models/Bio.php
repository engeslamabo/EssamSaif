<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bio extends Model
{

    use HasFactory;
    use Translatable;
    protected $fillable=['youtube','image',"image_vision","image_mission","image_goal","bio_image"];
    protected $with=['translations'];
    protected $translatedAttributes=["title","description","title_about","about","vision","mission","goal"];


}
