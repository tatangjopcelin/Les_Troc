<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;

    protected $fillable = [
        'cv_id',
        'diplome',
        'etablissement',
        'lieu',
        'debut',
        'fin',
        'description',
    ];

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }
}
