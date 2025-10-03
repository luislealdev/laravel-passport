<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    /** @use HasFactory<\Database\Factories\MovieFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'director',
        'year',
        'genre',
        'rating',
        'duration',
        'poster_url',
    ];

    protected $casts = [
        'year' => 'integer',
        'rating' => 'decimal:1',
        'duration' => 'integer',
    ];
}
