<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cv extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titre',
        'profil',
        'langues',
        'permis_conduire',
        'adresse',
        'telephone',
        'date_naissance',
        'etat_civil',
    ];
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function formations()
    {
        return $this->hasMany(Formation::class);
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    public function centresInteret()
    {
        return $this->hasMany(CentreInteret::class);
    }
}
