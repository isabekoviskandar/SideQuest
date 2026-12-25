<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'name',
    'telegram_username',
    'email',
    'password',
    'telegram_id',
    'phone',
    'status',
    'plan',
    'role',
    'photo',
    'cover_image',
    'last_seen_at',
    'banned_at',
    'banned_reason',
    'deleted_at',
    'locale',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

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

    public function quests(): HasMany
    {
        return $this->hasMany(Quest::class);
    }

    public function questMembers(): BelongsToMany
    {
        return $this->belongsToMany(Quest::class)
            ->using(UserQuest::class)
            ->withPivot('status', 'joined_at')
            ->withTimestamps();
    }
}
