<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function competences() {
        return $this->belongsToMany(Competence::class, 'user_competence')
                    ->withPivot('type')
                    ->withTimestamps();
    }
    
    public function exchanges1() {
        return $this->hasMany(Exchange::class, 'user1_id');
    }
    
    public function exchanges2() {
        return $this->hasMany(Exchange::class, 'user2_id');
    }
    
    public function messages() {
        return $this->hasMany(Message::class);
    }
    
    public function points() {
        return $this->hasMany(Point::class);
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'badge_user')->withTimestamps();
    }

    public function exchanges()
    {
        return $this->exchanges1->merge($this->exchanges2);
    }

        public function availabilities()
    {
        return $this->hasMany(Availability::class);
    }
    
        public function cvs()
    {
        return $this->hasMany(CV::class);
    }

        public function competencesCreees()
    {
        return $this->hasMany(Competence::class, 'user_id');
    }

    public function opportunities()
    {
        return $this->hasMany(Opportunity::class);
    }

<<<<<<< HEAD
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

     public function housings()
    {
        return $this->hasMany(Housing::class);
    }


=======
>>>>>>> 9910cd15bd00d4c0ee48152493c2d982ab08468f


    
}
