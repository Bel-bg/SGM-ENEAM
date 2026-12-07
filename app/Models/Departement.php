<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $table = 'filieres';

    public function filieres()
    {
        return $this->hasMany(Filiere::class, 'id');
    }
}
