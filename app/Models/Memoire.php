<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Memoire extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'filiere_id',
        'annee_academique_id',
        'encadreur_id',
        'encadreur_nom',
        'titre',
        'mots_cles',
        'resume',
        'fichier_pdf',
        'statut',
        'taux_plagiat',
        'commentaire_rejet',
        'certifie_original',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function encadreur()
    {
        return $this->belongsTo(User::class, 'encadreur_id');
    }
}
