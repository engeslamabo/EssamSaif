<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOption extends Model
{

    use HasFactory;
    use Translatable;
    protected $fillable=["product_id",'image'];
    protected $with=['translations'];
    protected $translatedAttributes=["title","value"];
     public function products(){
          return $this->belongsTo(Product::class,"product_id");
     }
}
