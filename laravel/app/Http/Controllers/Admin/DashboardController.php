<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manhwa;
use App\Models\ScrapeLog;
use App\Models\Site;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSeries  = Manhwa::count();
        $scrapedCount = Manhwa::where('scraper_tracked', true)->count();
        $manualCount  = Manhwa::where('source', 'manual')->count();
        $brokenCovers = Manhwa::whereNull('cover_url_source')
                              ->orWhere('cover_url_source', '')->count();
        $unsafeCount  = Manhwa::where('is_safe', false)->count();

        $lastScrape   = ScrapeLog::orderByDesc('id')->first();
        $recentLogs   = ScrapeLog::orderByDesc('id')->limit(10)->get();
        $sites        = Site::orderBy('name')->get();

        $siteStats = $sites->map(function ($site) {
            $last = ScrapeLog::where('site_id', $site->id)
                ->where('status', 'ok')
                ->orderByDesc('id')
                ->first();
            return [
                'site'            => $site,
                'series_count'    => Manhwa::where('site_id', $site->id)->count(),
                'last_scraped_at' => $last ? $last->finished_at : null,
            ];
        });

        $latestCatalog = Manhwa::orderByDesc('scraped_at')->limit(20)->get();

        return view('admin.dashboard', compact(
            'totalSeries', 'scrapedCount', 'manualCount',
            'brokenCovers', 'unsafeCount', 'lastScrape', 'recentLogs',
            'sites', 'siteStats', 'latestCatalog'
        ));
    }

    public function logs()
    {
        $logs = ScrapeLog::orderByDesc('id')->paginate(50);
        return view('admin.logs', compact('logs'));
    }

    public function catalog(Request $request)
    {
        $filter = $request->query('filter', 'all');   // all | safe | unsafe
        $q      = trim((string) $request->query('q', ''));
        $site   = $request->query('site', 'all');     // all | site_id | 'manual'
        $scrape = $request->query('scrape', 'all');   // all | scrape_log_id | 'no-cycle'

        $query = Manhwa::query()->with(['site', 'lastScrapeLog']);

        if ($filter === 'safe') {
            $query->where('is_safe', true);
        } elseif ($filter === 'unsafe') {
            $query->where('is_safe', false);
        }

        if ($site === 'manual') {
            $query->where('source', 'manual');
        } elseif ($site !== 'all' && is_numeric($site)) {
            $query->where('site_id', (int) $site);
        }

        if ($scrape === 'no-cycle') {
            $query->whereNull('last_scrape_log_id');
        } elseif ($scrape !== 'all' && is_numeric($scrape)) {
            $query->where('last_scrape_log_id', (int) $scrape);
        }

        if ($q !== '') {
            $query->where('title', 'like', '%' . $q . '%');
        }

        $manhwas = $query->orderByDesc('scraped_at')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        // Dropdown 1: Sites + manual counts
        $sites = Site::orderBy('name')->get();
        $siteCounts = $sites->mapWithKeys(function ($s) {
            return [$s->id => Manhwa::where('site_id', $s->id)->count()];
        });
        $manualCount = Manhwa::where('source', 'manual')->count();

        // Dropdown 2: Scrape cycles (#id) with counts
        $scrapeRuns = ScrapeLog::orderByDesc('id')->limit(50)->get()->map(function ($log) {
            $log->items_count = Manhwa::where('last_scrape_log_id', $log->id)->count();
            return $log;
        });
        $noCycleCount = Manhwa::whereNull('last_scrape_log_id')->count();

        $allCount    = Manhwa::count();
        $safeCount   = Manhwa::where('is_safe', true)->count();
        $unsafeCount = Manhwa::where('is_safe', false)->count();

        return view('admin.catalog', compact(
            'manhwas', 'filter', 'q', 'site', 'scrape',
            'sites', 'siteCounts', 'manualCount',
            'scrapeRuns', 'noCycleCount',
            'allCount', 'safeCount', 'unsafeCount'
        ));
    }

    public function toggleSafe(Manhwa $manhwa)
    {
        $manhwa->update(['is_safe' => ! $manhwa->is_safe]);
        return back()->with('ok', $manhwa->title . ' marked as ' . ($manhwa->is_safe ? 'Safe' : 'Adult / Unsafe'));
    }
}