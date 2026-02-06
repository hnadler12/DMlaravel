<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Les champs que l'on peut remplir via Article::create()
    protected $fillable = [
        'title',
        'content',
        'user_id'
    ];
}
