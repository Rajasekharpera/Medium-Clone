<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Post;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'username', 'image', 'bio', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed'];

    // User posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Users who follow me
    public function followers()
    {
        return $this->belongsToMany(User::class, 'followers', 'user_id', 'follower_id')
                    ->withTimestamps();
    }

    // Users I am following
    public function following()
    {
        return $this->belongsToMany(User::class, 'followers', 'follower_id', 'user_id')
                    ->withTimestamps();
    }

    // Profile image URL
    public function imageUrl(): string
    {
        return $this->image ? Storage::url($this->image) : asset('default-avatar.png');
    }

    // Check if this user is followed by another user
    public function isFollowedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->followers()->where('follower_id', $user->id)->exists();
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($user) {
            if (!$user->username) {
                $user->username = Str::slug($user->name);
                $original = $user->username;
                $count = 1;
                while (static::where('username', $user->username)->exists()) {
                    $user->username = $original . '-' . $count;
                    $count++;
                }
            }
        });
    }
}
