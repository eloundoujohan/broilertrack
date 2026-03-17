<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    protected $fillable = [
        'lot_id',
        'vaccin_id',
        'date_vaccination',
        'dose',
        'unite', // ajouté
    ];

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }

    public function vaccin()
    {
        return $this->belongsTo(Vaccin::class);
    }
}