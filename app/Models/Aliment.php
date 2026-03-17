<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aliment extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'quantite', 'prix_unitaire'];

    // Relation avec Consommation
    public function consommations()
    {
        return $this->hasMany(Consommation::class);
    }
}