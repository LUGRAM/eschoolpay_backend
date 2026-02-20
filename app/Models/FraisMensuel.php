<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FraisMensuel extends Model
{
    use HasFactory;

    protected $fillable = [
        'annee_scolaire_id',
        'mois',
        'montant',
    ];

    protected $casts = [
        'montant' => 'float',
    ];

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }
}
