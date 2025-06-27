<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'user_id'];

    // Les utilisateurs membres du groupe
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // Le créateur du groupe
    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Les messages envoyés dans ce groupe
    public function messages()
    {
        return $this->hasMany(GroupMessage::class);
    }
}
