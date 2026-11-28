<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use Translatable;
    use HasFactory;
    protected $fillable=['image'];
    protected $with=['translations'];
    protected $translatedAttributes=["title","description"];
    public function images(){
        return $this->hasMany(ProjectImage::class,"project_id");
    }
    public function keywords(){
        return $this->hasMany(ProjectTage::class,"project_id");
    }
}
