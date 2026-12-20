<?php

namespace App\Console\Commands;

use App\Models\Site;
use App\Services\ScraperRunner;
use Illuminate\Console\Command;

class RunScrape extends Command
{
    protected $signature   = 'scrape:site {site} {--trigger=cli}';
    protected $description = 'Run Python scraper for one site and import JSON';

    public function handle(ScraperRunner $runner): int
    {
        $site = Site::where('name', $this->argument('site'))->first();

        if (!$site) {
            $this->error("Site '{$this->argument('site')}' not found in sites table.");
            return self::FAILURE;
        }

        $this->info("Scraping {$site->name}...");
        $log = $runner->run($site, $this->option('trigger'));

        $this->line(json_encode([
            'status'          => $log->status,
            'inserted'        => $log->inserted,
            'updated'         => $log->updated,
            'skipped'         => $log->skipped,
            'chapter_changes' => $log->chapter_changes,
            'duration_ms'     => $log->duration_ms,
            'error'           => $log->error,
        ], JSON_PRETTY_PRINT));

        return $log->status === 'ok' ? self::SUCCESS : self::FAILURE;
    }
}