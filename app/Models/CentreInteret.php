<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentreInteret extends Model
{
    use HasFactory;

    protected $fillable = [
        'cv_id',
        'nom',
    ];

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }
}
