<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    use Translatable;
    protected $guarded = [];
    protected $with=['translations'];
    protected $translatedAttributes=["title","description"];
     public function images(){
         return $this->hasMany(ProductImage::class,"product_id");
     }
    public function keywords(){
        return $this->hasMany(ProductTag::class,"product_id");
    }
     public function category(){
         return $this->belongsTo(Service::class,"category_id");
     }
      public function options(){
          return $this->hasMany(ProductOption::class,"product_id");
      }
	public function items(){
          return $this->hasMany(ProductItem::class,"product_id");
      }
}
