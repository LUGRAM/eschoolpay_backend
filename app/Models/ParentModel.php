<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    protected $table = 'parents';

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'profession',
        'adresse',
    ];

    public function eleves()
    {
        return $this->hasMany(Eleve::class, 'parent_id');
    }
}

