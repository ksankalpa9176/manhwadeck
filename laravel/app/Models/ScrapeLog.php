<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScrapeLog extends Model
{
    protected $table    = 'scrape_logs';
    public    $timestamps = false;

    protected $fillable = [
        'site_id', 'site', 'table_name', 'trigger', 'user_id', 'status',
        'inserted', 'updated', 'skipped', 'chapter_changes',
        'duration_ms', 'error', 'output_tail',
        'started_at', 'finished_at',
    ];

    protected $casts = [
        'started_at'      => 'integer',
        'finished_at'     => 'integer',
        'duration_ms'     => 'integer',
        'inserted'        => 'integer',
        'updated'         => 'integer',
        'skipped'         => 'integer',
        'chapter_changes' => 'integer',
    ];

    public function site() { return $this->belongsTo(Site::class); }
    public function user() { return $this->belongsTo(User::class); }

    public function getDurationAttribute(): string
    {
        return $this->duration_ms ? number_format($this->duration_ms / 1000, 2) . ' s' : '—';
    }

    public function getStartedAgoAttribute(): string
    {
        return \Carbon\Carbon::createFromTimestamp($this->started_at, 'UTC')->diffForHumans();
    }
}