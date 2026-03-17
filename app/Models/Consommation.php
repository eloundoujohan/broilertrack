<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consommation extends Model
{
    use HasFactory;

    // Ajouter prix_aliment ici pour que ça soit enregistré
    protected $fillable = [
        'lot_id',
        'aliment_id',
        'quantite',
        'prix_unitaire',
        'date',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }

    public function aliment()
    {
        return $this->belongsTo(Aliment::class);
    }
}