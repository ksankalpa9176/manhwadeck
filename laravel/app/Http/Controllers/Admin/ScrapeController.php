<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Services\ScraperRunner;
use Illuminate\Http\Request;

class ScrapeController extends Controller
{
    public function run(Request $request, Site $site, ScraperRunner $runner)
    {
        // Allow up to 5 minutes for Python + Playwright fallback
        @set_time_limit(300);
        @ini_set('max_execution_time', '300');

        $lock = storage_path('scrape.lock');
        if (file_exists($lock) && (time() - filemtime($lock)) < 600) {
            return redirect()->route('admin.dashboard')
                ->with('scrape_error', 'A scrape is already running. Try again in a few minutes.');
        }
        file_put_contents($lock, now()->toDateTimeString());

        try {
            $log = $runner->run($site, 'manual', auth()->id());

            if ($log->status === 'ok') {
                return redirect()->route('admin.dashboard')
                    ->with('scrape_ok', sprintf(
                        '[%s] OK — +%d new, ~%d upd, %d skip, %d chg (%s)',
                        $site->name,
                        $log->inserted,
                        $log->updated,
                        $log->skipped,
                        $log->chapter_changes,
                        $log->duration
                    ));
            }

            return redirect()->route('admin.dashboard')
                ->with('scrape_error', "[{$site->name}] Scraper failed: " . ($log->error ?? 'unknown'));

        } finally {
            if (file_exists($lock)) @unlink($lock);
        }
    }
}