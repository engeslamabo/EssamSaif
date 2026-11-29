<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HasFactory, Translatable;

    protected $fillable = ['category_slug', 'is_illustrative', 'image'];
    protected $with = ['translations'];

    protected $translatedAttributes = [
        'title',
        'domain_name',
        'sector',
        'summary',
        'scope_items',
        'challenge',
        'approach',
        'solution',
        'implementation',
        'results',
        'takeaways',
    ];

    // تحويل مجالات العمل المخزنة كأسطر إلى مصفوفة جاهزة للعرض في الواجهة الأمامية
    public function getScopeListAttribute()
    {
        if (empty($this->scope_items)) {
            return [];
        }
        return array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->scope_items)));
    }
}