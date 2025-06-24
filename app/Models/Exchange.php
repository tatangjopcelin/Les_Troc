<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exchange extends Model
{
    /** @use HasFactory<\Database\Factories\ExchangeFactory> */
    use HasFactory;
    protected $fillable = [
        'user1_id',
        'user2_id',
        'status', 
    ];

    public function user1() {
        return $this->belongsTo(User::class, 'user1_id');
    }
    
    public function user2() {
        return $this->belongsTo(User::class, 'user2_id');
    }
    
    public function messages() {
        return $this->hasMany(Message::class);
    }
    
    public function points() {
        return $this->hasMany(Point::class);
    }
}
