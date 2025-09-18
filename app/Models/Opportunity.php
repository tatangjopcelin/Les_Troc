<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'location',
        'start_date',
        'end_date',
        'type',
        'external_link',
        'contact_info',
    ];

    // Relation avec User (auteur de l’opportunité)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
