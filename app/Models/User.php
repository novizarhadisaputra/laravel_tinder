<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Photo;
use App\Models\Swipe;
use App\Models\UserMatch;
use App\Models\Message;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_paused',
        'show_on_tinder',
        'super_likes_remaining',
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
            'is_paused' => 'boolean',
            'show_on_tinder' => 'boolean',
            'super_likes_remaining' => 'integer',
        ];
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function swipesFrom()
    {
        return $this->hasMany(Swipe::class, 'from_user_id');
    }

    public function swipesTo()
    {
        return $this->hasMany(Swipe::class, 'to_user_id');
    }

    public function matches()
    {
        return $this->hasMany(UserMatch::class, 'user_a_id')->orWhere('user_b_id', $this->id);
    }

    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'from_user_id');
    }

    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'to_user_id');
    }
}
