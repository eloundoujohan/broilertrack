<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_lot',
        'nombre_poulets_vendus',
        'date_vente',
        'poids_reel',
        'prix_unitaire',
        'prix_total',
        'prix_conseille',
    ];

    public function lot()
    {
        return $this->belongsTo(Lot::class, 'id_lot');
    }
}