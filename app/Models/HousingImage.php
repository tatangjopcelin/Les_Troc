<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HousingImage extends Model
{
    use HasFactory;

    protected $fillable = ['housing_id', 'path'];

    public function housing()
    {
        return $this->belongsTo(Housing::class);
    }
}
