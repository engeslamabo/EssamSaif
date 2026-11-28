<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequetJob extends Model
{
    use HasFactory;
    protected $fillable=["name","job_id","file_id"];
     public function jobs(){
          return $this->belongsTo(Job::class,"job_id");
     }
}
