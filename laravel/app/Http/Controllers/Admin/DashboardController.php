<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manhwa;
use App\Models\ScrapeLog;
use App\Models\Site;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSeries  = Manhwa::count();
        $scrapedCount = Manhwa::where('scraper_tracked', true)->count();
        $manualCount  = Manhwa::where('source', 'manual')->count();
        $brokenCovers = Manhwa::whereNull('cover_url_source')
                              ->orWhere('cover_url_source', '')->count();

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
                'site'           => $site,
                'series_count'   => Manhwa::where('site_id', $site->id)->count(),
                'last_scraped_at'=> $last ? $last->finished_at : null,
            ];
        });

        // Recent catalog entries (last 20 scraped)
        $latestCatalog = Manhwa::orderByDesc('scraped_at')->limit(20)->get();

        return view('admin.dashboard', compact(
            'totalSeries', 'scrapedCount', 'manualCount',
            'brokenCovers', 'lastScrape', 'recentLogs',
            'sites', 'siteStats', 'latestCatalog'
        ));
    }

    public function logs()
    {
        $logs = ScrapeLog::orderByDesc('id')->paginate(50);
        return view('admin.logs', compact('logs'));
    }
}