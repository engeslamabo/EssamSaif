<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable=["image"];
    use HasFactory;
    use Translatable;
    protected $translatedAttributes=["title","description"];

}
