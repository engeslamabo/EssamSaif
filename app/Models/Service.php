<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    use Translatable;
    protected $fillable=['parent_id','image'];
    protected $with=['translations'];
    protected $translatedAttributes=["name","description"];
     public function parents(){
          return $this->belongsTo(Service::class,"parent_id");

}
 public function keywords(){
          return $this->hasMany(ServiseTag::class,"service_id");
 }
}
