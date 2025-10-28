<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

   
    public function clubs()
    {
        return $this->hasMany(Club::class);
    }

    public function inscriptionsClubs()
    {
        return $this->hasMany(InscriptionClub::class);
    }

    public function inscriptionsEvenements()
    {
        return $this->hasMany(InscriptionEvenement::class);
    }
}
