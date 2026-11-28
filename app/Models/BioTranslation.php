<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BioTranslation extends Model
{
    use HasFactory;
     protected $fillable=["title","description","title_about","about","vision","mission","goal"];
}
