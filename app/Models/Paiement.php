<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'eleve_id',
        'montant',
        'date_paiement',
        'mode_paiement',
        'reference',
    ];

    protected $casts = [
        'date_paiement' => 'date',
        'montant' => 'decimal:2',
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

        public function eleves()
    {
        return $this->hasMany(Eleve::class, 'parent_id');
    }

}
