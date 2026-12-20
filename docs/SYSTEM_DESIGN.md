# System Design

How ManhwaDeck's pieces fit together. For setup and usage see the [README](../README.md). Table and column details are in [DATABASE.md](DATABASE.md), UI details in [UI_DESIGN.md](UI_DESIGN.md).

## Components

| Component | Location | Job |
|---|---|---|
| Scraper core | `scraper/core/` | `BaseSite`, `Card`, `SmartFetcher` (fetches with pauses) |
| Site adapter | `scraper/sites/arenascan` | Turns the source site into `Card` objects |
| Runner | `scraper/runner.py` | Runs the adapter, dedupes by slug, writes `output/arenascan.json` |
| Sender | `scraper/send_to_laravel.py` | Normalizes fields, builds `output_tail`, sets `duration_seconds`, POSTs JSON |
| Workflow | `.github/workflows/scrape.yml` | Cron that runs `python -m scraper.main` |
| Middleware | `VerifyScrapeSecret` | Checks `X-Scrape-Secret` against `SCRAPE_SECRET` with `hash_equals` |
| Ingest controller | `ScrapeIngestController@ingest` | Upserts `manhwa_catalog`, writes `scrape_logs` |
| Feed controller | `FeedController@index` | Public feed at `/` |

## Diagrams

All files are in [`docs/diagrams/`](diagrams/).

- [architecture.mmd](diagrams/architecture.mmd): components and how they connect.
- [sequence-diagram.mmd](diagrams/sequence-diagram.mmd): one full scrape run, including the crash path.
- [data-flow.mmd](diagrams/data-flow.mmd): how scraped data reaches the feed, reading list and admin pages.
- [api-request-flow.mmd](diagrams/api-request-flow.mmd): what happens to one POST.
- [deployment-diagram.mmd](diagrams/deployment-diagram.mmd): Cloudflare, Render, Neon, GitHub Actions.
- [er-diagram.mmd](diagrams/er-diagram.mmd): the five tables.

## Ingestion Steps

1. GitHub Actions runs `python -m scraper.main`.
2. `runner.py` uses `SmartFetcher` and the `sites/arenascan` adapter, dedupes by slug, and writes `output/arenascan.json`.
3. `send_to_laravel.py` normalizes fields, builds `output_tail`, sets `duration_seconds` and POSTs to `https://spectacular-hope-production-55bd9589.up.railway.app` with `X-Scrape-Secret`.
4. `VerifyScrapeSecret` runs `hash_equals(env('SCRAPE_SECRET'), header)`.
5. `ScrapeIngestController` runs a `DB::transaction`:
   - Matches each item by `series_key`, `slug`, then `title`.
   - Creates new rows, or updates `latest_chapter`, `cover_url_source`, `series_url`, `source` and `site_id`.
   - Counts `inserted`, `updated`, `skipped` and `chapter_changes`.
6. It writes a `scrape_logs` row (`status` ok, `duration_ms`, `output_tail`, `trigger`).
7. Admin Dashboard and Scrape Logs read from `scrape_logs`, so they update after each run.

## Failure Handling

- If Python crashes, `send_error_to_laravel()` POSTs `status: "error"` with the traceback in `error` and `output_tail`.
- The row appears in Admin → Scrape Logs → view.
- Bad or missing secret: the middleware rejects the request with 401 before the controller runs.

## Idempotency

Sending the same data twice creates no duplicates. A second identical POST returned:

```json
{"ok":true,"inserted":0,"updated":0,"skipped":200,"chapter_changes":0}
```

Rows that match and have nothing new are counted as `skipped`.

## Design Decisions

- **Stateless API (`POST /api/scrape/ingest`)**
  Why: the scraper runs on a fresh GitHub Actions runner with no login session, so every request carries what it needs.
- **Secret header with `hash_equals`**
  Why: it is a machine-to-machine call, so one shared secret is enough. `hash_equals` compares in constant time, so response timing does not reveal how much of a guess was right.
- **Monorepo (`laravel/`, `scraper/`, workflow, `docs/`)**
  Why: a payload change touches the scraper and the controller together, and one commit can cover both.
- **Render vs Vercel vs VPS**
  Why Render: its free web service can run Laravel from a Dockerfile. Vercel has no native PHP runtime. A VPS works but means I manage the server myself. Trade-off: free Render services sleep when idle, so the first request after a pause is slow.
- **Neon (PostgreSQL) in production, SQLite locally**
  Why: Neon has a free cloud tier, and SQLite needs no setup on my machine. Eloquent hides the difference.
- **`output_tail` on `scrape_logs`**
  Why: the last lines of scraper output are stored with the run, so I can see what happened without opening the GitHub Actions log.
- **Error reporting to Laravel**
  Why: a crash would otherwise only show in GitHub Actions. Posting `status: "error"` puts it in the Admin page I already check.

## Current Limits

- One adapter exists: `sites/arenascan`.
- Manual Add Series is disabled until the v2 staging table exists.
- Hosting is a free-tier plan, so cold starts are expected.