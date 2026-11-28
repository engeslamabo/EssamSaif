<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    use Translatable;
    protected $fillable=['image'];
    protected $with=['translations'];
    protected $translatedAttributes=["title","description"];

    public function keywords(){
        return $this->hasMany(BlogTage::class,"blog_id");
    }
    public function comments(){
        return $this->hasMany(BlogComment::class,"blog_id");

    }
}
