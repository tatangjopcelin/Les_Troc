<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'price',
        'images',
        'category',
        'status',
        
    ];

    // Relation : un article appartient à un user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
