<?php

namespace App\Models;

use App\Models\SettingsTags;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{

    use HasFactory;
use Translatable;
    protected $with=['translations'];
    protected $translatedAttributes=["name","short_description","about",'request_title',"request_news","contact_text"];
    protected $guarded = [];
    public function keywords()
    {
        return $this->hasMany(SettingsTags::class,'setting_id');
    }
}
