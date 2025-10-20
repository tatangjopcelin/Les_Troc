<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    protected $fillable = ['user_id', 'template_id', 'type', 'content'];

    public function template()
    {
        return $this->belongsTo(LetterTemplate::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
