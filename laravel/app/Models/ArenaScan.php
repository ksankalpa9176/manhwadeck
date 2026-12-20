<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArenaScan extends Model
{
    protected $table      = 'arenascan';
    protected $primaryKey = 'slug';
    public    $incrementing = false;
    protected $keyType    = 'string';
    public    $timestamps = false;

    protected $fillable = [
        'slug', 'series_key', 'title', 'series_url',
        'latest_chapter', 'published_at', 'cover_url_source', 'scraped_at',
    ];

    protected $casts = [
        'latest_chapter' => 'float',
        'published_at'   => 'integer',
        'scraped_at'     => 'integer',
    ];
}