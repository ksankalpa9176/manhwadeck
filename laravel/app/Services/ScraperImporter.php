<?php

namespace App\Services;

use App\Models\Manhwa;
use App\Models\ScrapeLog;
use App\Models\Site;
use Illuminate\Support\Facades\DB;

class ScraperImporter
{
    public function __construct(private ManhwaResolver $resolver) {}

    /**
     * Import one site's JSON file:
     *   1. Updates its site-specific table (from `sites.table_name`)
     *   2. Upserts into the unified manhwa_catalog
     */
    public function import(string $jsonPath, Site $site, ?ScrapeLog $log = null): array
    {
        if (!file_exists($jsonPath)) {
            return ['error' => "missing file: $jsonPath"];
        }

        $rows = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($rows)) return ['error' => 'invalid JSON'];

        $table = $site->table_name;
        $inserted = $updated = $skipped = $chapterChanges = 0;
        $now = now()->timestamp;

        DB::transaction(function () use ($rows, $table, $site, $now, $log, &$inserted, &$updated, &$skipped, &$chapterChanges) {
            foreach ($rows as $r) {
                if (empty($r['slug']) || empty($r['title']) || empty($r['published_at'])) continue;

                // 1) Site-specific table (raw data)
                $existing = DB::table($table)->where('slug', $r['slug'])->first();

                $data = [
                    'series_key'       => $r['series_key'] ?? null,
                    'title'            => $r['title'],
                    'series_url'       => $r['series_url'] ?? '',
                    'latest_chapter'   => isset($r['latest_chapter']) ? (float) $r['latest_chapter'] : null,
                    'published_at'     => (int) $r['published_at'],
                    'cover_url_source' => $r['cover_url'] ?? null,
                    'scraped_at'       => $now,
                ];

                if (!$existing) {
                    DB::table($table)->insert(['slug' => $r['slug']] + $data);
                    $inserted++;
                } elseif ((int) $r['published_at'] > (int) $existing->published_at) {
                    DB::table($table)->where('slug', $r['slug'])->update($data);
                    $updated++;
                } elseif (!empty($r['cover_url']) && $r['cover_url'] !== $existing->cover_url_source) {
                    DB::table($table)->where('slug', $r['slug'])->update([
                        'cover_url_source' => $r['cover_url'],
                        'scraped_at'       => $now,
                    ]);
                    $updated++;
                } else {
                    $skipped++;
                }

                // 2) Unified catalog
                $created = $this->upsertCatalog($r, $site, $now, $log);
                if ($created) $inserted++; // rough — also counts toward catalog insert
            }
        });

        return [
            'table'           => $table,
            'inserted'        => $inserted,
            'updated'         => $updated,
            'skipped'         => $skipped,
            'chapter_changes' => $chapterChanges,
        ];
    }

    private function upsertCatalog(array $r, Site $site, int $now, ?ScrapeLog $log = null): bool
    {
        $seriesKey = $r['series_key'] ?? null;
        $slug      = $r['slug'];

        $existing = null;
        if ($seriesKey) $existing = Manhwa::where('series_key', $seriesKey)->first();
        if (!$existing) $existing = Manhwa::where('slug', $slug)->first();

        $payload = [
            'title'              => $r['title'],
            'series_url'         => $r['series_url'] ?? '',
            'latest_chapter'     => isset($r['latest_chapter']) ? (float) $r['latest_chapter'] : null,
            'published_at'       => (int) $r['published_at'],
            'cover_url_source'   => $r['cover_url'] ?? null,
            'site_id'            => $site->id,
            'scraper_tracked'    => true,
            'scraped_at'         => $now,
            'last_scrape_log_id' => $log?->id,
        ];

        if ($existing) {
            if ($existing->published_at === null || (int) $r['published_at'] > (int) $existing->published_at) {
                $existing->update($payload + ['source' => 'scraped']);
            } else {
                $existing->update([
                    'scraper_tracked'    => true,
                    'scraped_at'         => $now,
                    'last_scrape_log_id' => $log?->id,
                ]);
            }
            return false;
        }

        if (!$seriesKey) $seriesKey = $this->resolver->seriesKey($r['series_url'] ?? $slug);

        $finalSlug = $slug;
        $i = 2;
        while (Manhwa::where('slug', $finalSlug)->exists()) {
            $finalSlug = $slug . '-' . $i;
            $i++;
        }

        Manhwa::create($payload + [
            'series_key' => $seriesKey,
            'slug'       => $finalSlug,
            'source'     => 'scraped',
        ]);

        return true;
    }
}