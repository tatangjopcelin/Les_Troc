<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    /** @use HasFactory<\Database\Factories\CompetenceFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'user_id',
    ];

    public function users() {
        return $this->belongsToMany(User::class, 'user_competence')
                    ->withPivot('type')
                    ->withTimestamps();
    }
    public function creator()
{
    return $this->belongsTo(User::class, 'user_id');
}

    public function availabilities()
{ 
    return $this->belongsToMany(Availability::class, 'availability_competence')->withTimestamps();
}

    
}
