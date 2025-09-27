<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    // Champs autorisés pour l'insertion en masse
    protected $fillable = [
        'title',
        'content',
    ];
}
