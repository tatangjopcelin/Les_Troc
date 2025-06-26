<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name', 'creator_id'];

    public function users() {
        return $this->belongsToMany(User::class);
    }

    public function creator() {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function messages() {
        return $this->hasMany(GroupMessage::class);
    }
}

