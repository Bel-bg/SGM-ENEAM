<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Memoire extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'auteur',
        'annee',
        'filiere',
        'fichier',
        'texte',
    ];

    public function estExploitable(): bool
    {
        return filled($this->texte);
    }
}
