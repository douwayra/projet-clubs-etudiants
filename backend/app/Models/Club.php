<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'domaine',
        'logo',
        'reseaux',
        'user_id',
    ];

    public function responsable()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }

    public function inscriptions()
    {
        return $this->hasMany(InscriptionClub::class);
    }
}
