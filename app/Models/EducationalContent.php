<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationalContent extends Model
{
    protected $fillable = ['title', 'body', 'category', 'is_published', 'created_by'];
    protected $casts = ['is_published' => 'boolean'];
}