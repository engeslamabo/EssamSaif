<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactoryTranslation extends Model
{
    use HasFactory;
    protected $fillable=["about_factory",'creativity'];
}
