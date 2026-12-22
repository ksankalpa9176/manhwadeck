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

        // Per-site scraped count + latest scrape time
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

        // Recent catalog entries (last 20 scraped)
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
        $filter = $request->query('filter', 'all'); // all | safe | unsafe
        $q      = trim((string) $request->query('q', ''));

        $query = Manhwa::query();

        if ($filter === 'safe') {
            $query->where('is_safe', true);
        } elseif ($filter === 'unsafe') {
            $query->where('is_safe', false);
        }

        if ($q !== '') {
            $query->where('title', 'like', '%' . $q . '%');
        }

        $manhwas = $query->orderByDesc('scraped_at')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.catalog', compact('manhwas', 'filter', 'q'));
    }

    public function toggleSafe(Manhwa $manhwa)
    {
        $manhwa->update(['is_safe' => ! $manhwa->is_safe]);
        return back()->with('ok', $manhwa->title . ' marked as ' . ($manhwa->is_safe ? 'Safe' : 'Adult / Unsafe'));
    }
}