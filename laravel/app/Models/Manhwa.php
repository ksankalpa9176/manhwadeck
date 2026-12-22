<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manhwa extends Model
{
    protected $table    = 'manhwa_catalog';
    protected $fillable = [
        'series_key', 'slug', 'title', 'series_url',
        'latest_chapter', 'published_at', 'cover_url_source',
        'source', 'site_id', 'added_by_user_id', 'scraper_tracked',
        'scraped_at', 'manual_added_at',
        'is_safe', 'last_scrape_log_id',
    ];

    protected $casts = [
        'latest_chapter'     => 'float',
        'published_at'       => 'integer',
        'scraped_at'         => 'integer',
        'manual_added_at'    => 'integer',
        'scraper_tracked'    => 'boolean',
        'is_safe'            => 'boolean',
        'last_scrape_log_id' => 'integer',
    ];

    public function site() { return $this->belongsTo(Site::class); }

    public function lastScrapeLog()
    {
        return $this->belongsTo(ScrapeLog::class, 'last_scrape_log_id');
    }

    public function scopeSafe($query)
    {
        return $query->where('is_safe', true);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_url_source;
    }

    public function getAgoAttribute(): string
    {
        if (!$this->published_at) return 'unknown';
        return \Carbon\Carbon::createFromTimestamp($this->published_at, 'UTC')->diffForHumans();
    }
}