<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudyTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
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
}