<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    public function downloads()
{
    return $this->hasMany(\App\Models\Download::class);
}

public function appRequests()
{
    return $this->hasMany(\App\Models\AppRequest::class);
}

public function reviews()
{
    return $this->hasMany(\App\Models\Review::class);
}

public function isAdmin(): bool
{
    return $this->role === 'admin';
}
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
public function ownsApplication(\App\Models\Application $application): bool
{
    return true;
}
}   

