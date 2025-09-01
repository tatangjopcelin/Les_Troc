<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    //

    protected $fillable = [
        'user_id',
        'date',
        'start_time',
        'end_time',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

    public function competences()
{ 
    return $this->belongsToMany(Competence::class, 'availability_competence')->withTimestamps();
}

}
