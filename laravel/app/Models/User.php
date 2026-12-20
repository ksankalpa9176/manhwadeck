<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'is_admin'];
    protected $hidden   = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
        ];
    }

    public function isAdmin(): bool { return (bool) $this->is_admin; }

    public function trackedManhwas()
    {
        return $this->belongsToMany(Manhwa::class, 'user_tracking', 'user_id', 'manhwa_id')
            ->withPivot(['last_read_chapter', 'last_seen_published_at', 'is_favorite'])
            ->withTimestamps();
    }

    public function tracking()
    {
        return $this->hasMany(UserTracking::class);
    }

    /** Number of tracked series with unseen chapters */
    public function unseenChapterCount(): int
    {
        return UserTracking::query()
            ->join('manhwa_catalog', 'manhwa_catalog.id', '=', 'user_tracking.manhwa_id')
            ->where('user_tracking.user_id', $this->id)
            ->where('manhwa_catalog.published_at', '>', DB::raw('COALESCE(user_tracking.last_seen_published_at, 0)'))
            ->count();
    }
}