<?php

namespace App\Services;

use App\Models\ScrapeLog;
use App\Models\Site;
use Illuminate\Support\Facades\Process;

class ScraperRunner
{
    public function __construct(private ScraperImporter $importer) {}

    public function run(Site $site, string $trigger = 'manual', ?int $userId = null): ScrapeLog
    {
        $startedAt = now()->timestamp;

        $dir    = config('scraper.dir');
        $python = config('scraper.python');
        $output = str_replace(':site', $site->name, config('scraper.output_template'));

        $log = new ScrapeLog([
            'site_id'     => $site->id,
            'site'        => $site->name,
            'table_name'  => $site->table_name,
            'trigger'     => $trigger,
            'user_id'     => $userId,
            'status'      => 'error',
            'started_at'  => $startedAt,
            'finished_at' => $startedAt,
        ]);

        // Save early so we have a real $log->id to tag imported Manhwa rows
        // with last_scrape_log_id (scrape cycle #number).
        $log->save();

        if (!is_dir($dir)) {
            $log->error = "Scraper dir not found: $dir";
            $log->finished_at = now()->timestamp;
            $log->duration_ms = ($log->finished_at - $startedAt) * 1000;
            $log->save();
            return $log;
        }

        // Windows-safe: cd into the project and run `python -m scraper.main --site <name>`
        $cmd = "cd /d \"$dir\" && \"$python\" -m scraper.main --site {$site->name}";

        $result = Process::timeout(300)->run($cmd);

        $stdout = $result->output();
        $stderr = $result->errorOutput();
        $log->output_tail = substr($stdout . "\n" . $stderr, -4000) ?: null;

        if (!$result->successful()) {
            $log->error = trim($stderr ?: $stdout) ?: 'Unknown scraper failure';
            $log->finished_at = now()->timestamp;
            $log->duration_ms = ($log->finished_at - $startedAt) * 1000;
            $log->save();
            return $log;
        }

        // Pass the saved log so the importer can tag rows with last_scrape_log_id.
        $import = $this->importer->import($output, $site, $log);

        if (isset($import['error'])) {
            $log->error = $import['error'];
            $log->finished_at = now()->timestamp;
            $log->duration_ms = ($log->finished_at - $startedAt) * 1000;
            $log->save();
            return $log;
        }

        $log->status          = 'ok';
        $log->inserted        = $import['inserted'] ?? 0;
        $log->updated         = $import['updated'] ?? 0;
        $log->skipped         = $import['skipped'] ?? 0;
        $log->chapter_changes = $import['chapter_changes'] ?? 0;
        $log->finished_at     = now()->timestamp;
        $log->duration_ms     = ($log->finished_at - $startedAt) * 1000;
        $log->save();

        return $log;
    }
}