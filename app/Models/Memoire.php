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
        'auteur',
        'annee',
        'filiere',
        'mots_cles',
        'resume',
        'fichier_pdf',
        'fichier',
        'texte',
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

    public function favoris()
    {
        return $this->hasMany(Favori::class);
    }

    public function estFavoriPour(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($this->relationLoaded('favoris')) {
            return $this->favoris->contains('user_id', $user->id);
        }

        return $this->favoris()->where('user_id', $user->id)->exists();
    }

    public function estExploitable(): bool
    {
        return filled($this->texte);
    }

    public function estArchiveImportee(): bool
    {
        return $this->etudiant_id === null;
    }

    public function nomAuteur(): string
    {
        if (filled($this->auteur)) {
            return (string) $this->auteur;
        }

        $etudiant = $this->etudiant;
        if ($etudiant) {
            $nomComplet = trim(
                ($etudiant->prenom ?? $etudiant->user->prenom ?? '').' '.
                ($etudiant->nom ?? $etudiant->name ?? $etudiant->user->name ?? '')
            );

            if ($nomComplet !== '') {
                return $nomComplet;
            }
        }

        return 'Étudiant ENEAM';
    }

    public function nomFiliere(): string
    {
        $relationFiliere = $this->relationLoaded('filiere')
            ? $this->getRelation('filiere')
            : ($this->filiere_id ? $this->filiere()->first() : null);

        if ($relationFiliere && filled($relationFiliere->nom)) {
            return (string) $relationFiliere->nom;
        }

        $attributFiliere = $this->getRawOriginal('filiere') ?? ($this->attributes['filiere'] ?? null);
        if (filled($attributFiliere)) {
            return (string) $attributFiliere;
        }

        return 'Filière ENEAM';
    }

    public function libelleAnnee(): ?string
    {
        if (filled($this->annee)) {
            return (string) $this->annee;
        }

        $anneeAcademique = $this->relationLoaded('anneeAcademique')
            ? $this->getRelation('anneeAcademique')
            : ($this->annee_academique_id ? $this->anneeAcademique()->first() : null);

        $libelle = $anneeAcademique?->libelle
            ?? $anneeAcademique?->annee
            ?? $anneeAcademique?->nom
            ?? null;

        return filled($libelle) ? (string) $libelle : null;
    }

    public function nomEncadreur(): ?string
    {
        if ($this->encadreur_id) {
            $encadreur = $this->relationLoaded('encadreur')
                ? $this->getRelation('encadreur')
                : $this->encadreur()->first();

            if ($encadreur) {
                $nom = trim(($encadreur->prenom ?? '').' '.($encadreur->name ?? ''));
                if ($nom !== '') {
                    return $nom;
                }
            }
        }

        return filled($this->encadreur_nom) ? (string) $this->encadreur_nom : null;
    }

    public function scopePublies($query)
    {
        return $query->where('statut', 'archive');
    }
}
