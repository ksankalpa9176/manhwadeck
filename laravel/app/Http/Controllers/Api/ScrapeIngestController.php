<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Manhwa;
use App\Models\ScrapeLog;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ScrapeIngestController extends Controller
{
    public function ingest(Request $request)
    {
        $requestStart = (float) $request->server('REQUEST_TIME_FLOAT', microtime(true));

        $payload = $request->validate([
            'site'             => ['required', 'string', 'max:100'],
            'trigger'          => ['nullable', 'string', 'max:50'],
            'duration_seconds' => ['nullable', 'numeric'],
            'status'           => ['nullable', 'in:ok,error'],
            'error'            => ['nullable', 'string'],
            'output_tail'      => ['nullable', 'string'],
            'items'            => ['nullable', 'array'],
            'items.*.title'          => ['required_with:items', 'string', 'max:255'],
            'items.*.slug'           => ['nullable', 'string', 'max:255'],
            'items.*.series_url'     => ['nullable', 'string', 'max:2048'],
            'items.*.cover_url'      => ['nullable', 'string', 'max:2048'],
            'items.*.latest_chapter' => ['nullable', 'numeric', 'min:0'],
            'items.*.source'         => ['nullable', 'string', 'max:100'],
            'items.*.published_at'   => ['nullable', 'integer'],
        ]);

        $startedAt = now()->timestamp;
        $siteName  = $payload['site'];
        $siteRow   = Site::where('name', $siteName)->first();

        // ── Error report from Python scraper ──
        if (($payload['status'] ?? 'ok') === 'error' || !empty($payload['error'])) {
            ScrapeLog::create([
                'site_id'         => $siteRow?->id,
                'site'            => $siteName,
                'table_name'      => $siteRow?->table_name,
                'trigger'         => $payload['trigger'] ?? 'cli',
                'user_id'         => null,
                'status'          => 'error',
                'inserted'        => 0,
                'updated'         => 0,
                'skipped'         => 0,
                'chapter_changes' => 0,
                'duration_ms'     => (int) round(((float) ($payload['duration_seconds'] ?? 0)) * 1000),
                'error'           => $payload['error'] ?? 'Unknown scraper error',
                'output_tail'     => $payload['output_tail'] ?? null,
                'started_at'      => $startedAt,
                'finished_at'     => now()->timestamp,
            ]);

            return response()->json(['ok' => true, 'logged_error' => true]);
        }

        // ── Normal ingest ──
        $items = $payload['items'] ?? [];
        $inserted = 0;
        $updated  = 0;
        $skipped  = 0;
        $chapterChanges = 0;

        DB::transaction(function () use ($items, $siteName, $siteRow, &$inserted, &$updated, &$skipped, &$chapterChanges) {
            foreach ($items as $item) {
                $title = trim($item['title']);
                $slug  = !empty($item['slug'])
                    ? Str::slug($item['slug'])
                    : Str::slug($title);

                $manhwa = Manhwa::where('series_key', $slug)
                    ->orWhere('slug', $slug)
                    ->orWhere('title', $title)
                    ->first();

                $publishedTs = $item['published_at'] ?? now()->timestamp;
                if ($publishedTs instanceof Carbon) {
                    $publishedTs = $publishedTs->timestamp;
                } elseif (is_string($publishedTs)) {
                    $publishedTs = strtotime($publishedTs) ?: now()->timestamp;
                }

                if (!$manhwa) {
                    Manhwa::create([
                        'series_key'        => $slug,
                        'slug'              => $slug,
                        'title'             => $title,
                        'series_url'        => $item['series_url'] ?? null,
                        'cover_url_source'  => $item['cover_url'] ?? null,
                        'latest_chapter'    => $item['latest_chapter'] ?? 0,
                        'published_at'      => $publishedTs,
                        'source'            => $siteName,
                        'site_id'           => $siteRow?->id,
                        'scraper_tracked'   => true,
                        'scraped_at'        => now()->timestamp,
                    ]);
                    $inserted++;
                } else {
                    $changed = false;

                    $newChapter = $item['latest_chapter'] ?? null;
                    $oldChapter = $manhwa->latest_chapter;

                    if ($newChapter !== null && (float) $newChapter > (float) ($oldChapter ?? 0)) {
                        $manhwa->latest_chapter = $newChapter;
                        $chapterChanges++;
                        $changed = true;
                    }

                    if (!empty($item['cover_url']) && $manhwa->cover_url_source !== $item['cover_url']) {
                        $manhwa->cover_url_source = $item['cover_url'];
                        $changed = true;
                    }

                    if (!empty($item['series_url']) && $manhwa->series_url !== $item['series_url']) {
                        $manhwa->series_url = $item['series_url'];
                        $changed = true;
                    }

                    if ($manhwa->source !== $siteName) {
                        $manhwa->source = $siteName;
                        $changed = true;
                    }
                    if ($siteRow && $manhwa->site_id !== $siteRow->id) {
                        $manhwa->site_id = $siteRow->id;
                        $changed = true;
                    }

                    if ($changed) {
                        $manhwa->published_at = $publishedTs;
                        $manhwa->scraped_at   = now()->timestamp;
                        $manhwa->save();
                        $updated++;
                    } else {
                        $skipped++;
                    }
                }
            }
        });

        $finishedAt = now()->timestamp;

        if (isset($payload['duration_seconds']) && (float) $payload['duration_seconds'] > 0) {
            $durationMs = (int) round((float) $payload['duration_seconds'] * 1000);
        } else {
            $elapsedMs  = (int) round((microtime(true) - $requestStart) * 1000);
            $durationMs = max(100, $elapsedMs);
        }

        ScrapeLog::create([
            'site_id'         => $siteRow?->id,
            'site'            => $siteName,
            'table_name'      => $siteRow?->table_name,
            'trigger'         => $payload['trigger'] ?? 'api',
            'user_id'         => null,
            'status'          => 'ok',
            'inserted'        => $inserted,
            'updated'         => $updated,
            'skipped'         => $skipped,
            'chapter_changes' => $chapterChanges,
            'duration_ms'     => $durationMs,
            'error'           => null,
            'output_tail'     => $payload['output_tail'] ?? null,
            'started_at'      => $startedAt,
            'finished_at'     => $finishedAt,
        ]);

        return response()->json([
            'ok'              => true,
            'inserted'        => $inserted,
            'updated'         => $updated,
            'skipped'         => $skipped,
            'chapter_changes' => $chapterChanges,
        ]);
    }
}