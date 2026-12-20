<?php

namespace App\Services;

use App\Models\Manhwa;
use Illuminate\Support\Str;

class ManhwaResolver
{
    /**
     * Find or create a catalog row from user input (prevents duplicates).
     */
    public function resolveOrCreate(array $input, ?int $userId = null): array
    {
        $seriesUrl = trim($input['series_url'] ?? '');
        $slug      = trim($input['slug'] ?? '');
        $title     = trim($input['title'] ?? '');

        if (!$seriesUrl && !$title) {
            throw new \InvalidArgumentException('series_url or title required');
        }

        // 1. Match by series_key (derived from URL)
        if ($seriesUrl) {
            $key = $this->seriesKey($seriesUrl);
            $existing = Manhwa::where('series_key', $key)->first();
            if ($existing) return ['manhwa' => $existing, 'created' => false];
        }

        // 2. Match by slug
        if ($slug) {
            $existing = Manhwa::where('slug', $slug)->first();
            if ($existing) return ['manhwa' => $existing, 'created' => false];
        }

        // 3. Match by title (case-insensitive)
        if ($title) {
            $existing = Manhwa::whereRaw('LOWER(title) = ?', [mb_strtolower($title)])->first();
            if ($existing) return ['manhwa' => $existing, 'created' => false];
        }

        // 4. Not found — create
        $slug = $slug ?: Str::slug($title);
        $seriesKey = $seriesUrl
            ? $this->seriesKey($seriesUrl)
            : hash('sha256', 'manual:' . mb_strtolower($title));

        $finalSlug = $slug;
        $i = 2;
        while (Manhwa::where('slug', $finalSlug)->exists()) {
            $finalSlug = $slug . '-' . $i;
            $i++;
        }

        $manhwa = Manhwa::create([
            'series_key'       => $seriesKey,
            'slug'             => $finalSlug,
            'title'            => $title ?: $slug,
            'series_url'       => $seriesUrl ?: '',
            'latest_chapter'   => null,
            'published_at'     => null,
            'cover_url_source' => $input['cover_url'] ?? null,
            'source'           => 'manual',
            'site_id'          => null,
            'added_by_user_id' => $userId,
            'scraper_tracked'  => false,
            'manual_added_at'  => now()->timestamp,
        ]);

        return ['manhwa' => $manhwa, 'created' => true];
    }

    /**
     * Same algorithm as Python's BaseSite.parse_page → canonical_url() + sha256[:32].
     */
    public function seriesKey(string $url): string
    {
        $p = parse_url($url);
        if (!$p) return substr(hash('sha256', $url), 0, 32);

        $host = strtolower($p['host'] ?? '');
        $path = rtrim($p['path'] ?? '', '/');
        $canonical = strtolower(($p['scheme'] ?? 'https') . '://' . $host . $path);

        return substr(hash('sha256', $canonical), 0, 32);
    }
}