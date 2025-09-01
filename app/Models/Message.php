<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    /** @use HasFactory<\Database\Factories\MessageFactory> */
    use HasFactory;
    protected $fillable = [
        'exchange_id',
        'user_id',
        'content',
        'file_path',
    ];
    

    public function exchange() {
        return $this->belongsTo(Exchange::class);
    }
    
    public function user() {
        return $this->belongsTo(User::class);
    }    
}
