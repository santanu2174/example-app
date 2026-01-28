<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

    //Helper method for role checking
    public function isAdmin(){
        return $this->role === 'admin';
    }

    public function isUser(){
        return $this->role === 'user';
    }

    public function isInstructor(){
        return $this->role === 'instructor';
    }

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

    /**
     * Get the user's profile photo URL.
     */
    public function getPhotoUrlAttribute()
    {
        if (empty($this->photo)) {
            return asset('frontened/images/small-avatar-1.jpg');
        }

        if (str_starts_with($this->photo, 'http')) {
            return $this->photo;
        }

        return asset('upload/user_images/' . $this->photo);
    }
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
