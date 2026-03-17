<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mortalite extends Model
{
    use HasFactory;

    // Remplacer "date" par "date_deces"
    protected $fillable = [
        'lot_id',
        'nombre',
        'date_deces'
    ];

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }
}