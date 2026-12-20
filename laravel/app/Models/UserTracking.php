<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTracking extends Model
{
    protected $table    = 'user_tracking';
    protected $fillable = [
        'user_id', 'manhwa_id',
        'last_read_chapter', 'last_seen_published_at', 'last_viewed_at',
        'is_favorite', 'notes',
    ];

    protected $casts = [
        'is_favorite'            => 'boolean',
        'last_read_chapter'      => 'float',
        'last_seen_published_at' => 'integer',
        'last_viewed_at'         => 'integer',
    ];

    public function manhwa() { return $this->belongsTo(Manhwa::class, 'manhwa_id'); }
    public function user()   { return $this->belongsTo(User::class); }

    public function getHasUnseenChapterAttribute(): bool
    {
        if (!$this->manhwa) return false;
        return (int) ($this->manhwa->published_at ?? 0) > (int) ($this->last_seen_published_at ?? 0);
    }

    public function getChaptersBehindAttribute(): int
    {
        if (!$this->manhwa || $this->manhwa->latest_chapter === null) return 0;
        return max(0, (int) floor((float) $this->manhwa->latest_chapter - (float) ($this->last_read_chapter ?? 0)));
    }

        /** Percent of the latest chapter the user has read (0–100) */
    public function getProgressPercentAttribute(): int
    {
        if (!$this->manhwa || !$this->manhwa->latest_chapter || $this->manhwa->latest_chapter <= 0) {
            return 0;
        }
        $latest = (float) $this->manhwa->latest_chapter;
        $read   = (float) ($this->last_read_chapter ?? 0);
        return (int) max(0, min(100, round(($read / $latest) * 100)));
    }   
}