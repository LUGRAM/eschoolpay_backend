<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'prenom',
        'phone',
        'email',
        'adresse',
        'photo_url',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    // Relation parent -> enfants
    public function eleves()
    {
        return $this->hasMany(Eleve::class);
    }

    // Sécuriser accès Filament
    public function canAccessFilament(): bool
    {
        return $this->hasRole(['ecole','admin', 'super_admin']);
    }

    public function parentProfile()
    {
        return $this->hasOne(ParentProfile::class);
    }

    public function ecoleProfile()
    {
        return $this->hasOne(Ecole::class);
    }
}