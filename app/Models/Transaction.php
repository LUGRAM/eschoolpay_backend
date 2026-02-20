<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'paiement_id',
        'numero_transaction',
        'operateur',
        'statut',
    ];

    public function paiement()
    {
        return $this->belongsTo(Paiement::class);
    }
}
