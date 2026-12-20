# ManhwaDeck

Track manhwa series, log the last chapter you read, and see new chapters as soon as the scraper finds them.

![PHP](https://img.shields.io/badge/PHP-8.6-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11%2F12-FF2D20?logo=laravel&logoColor=white)
![Python](https://img.shields.io/badge/Python-3.11%2B-3776AB?logo=python&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Neon-4169E1?logo=postgresql&logoColor=white)
![GitHub Actions](https://img.shields.io/badge/GitHub%20Actions-cron-2088FF?logo=githubactions&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)


🔗 **Live Demo:** [spectacular-hope-production-55bd9589.up.railway.app](https://spectacular-hope-production-55bd9589.up.railway.app)


## Overview

- ManhwaDeck is a manhwa tracker. Users add series to a reading list, log their progress, and get a bell badge when a tracked series has new chapters.
- A Python scraper runs on a GitHub Actions cron and posts its results to a protected Laravel REST API. Admins check every run in the dashboard and the scrape logs.
- I built it as a 1st-year Software Engineering student at OUSL. The Laravel app, the scraper and the workflow live in one monorepo.

## Features

### User
- **Feed:** 3D glass hero deck, a Most Tracked ranking, and a Latest Updates grid with equal-height cards and pill pagination.
- **Hero deck (Option C):** true new arrivals (`latest_chapter < 10`) come first, then the latest updates fill it up to 6 cards.
- **Auth:** Laravel Breeze login, register and logout, plus a dark glass Profile page.
- **My Reading List** (`/my-tracking`): All / New chapters / Favorites tabs, search, a progress bar (`Ch. read/latest`, `X left` or a checkmark), Open / Read / Untrack buttons, a favorite star, and clear all new.
- **Bell icon:** badge from `unseenChapterCount()`, linking to `tracking.index?filter=new`.
- **Visit toast:** shown when a logged-in user has unseen chapters.

### Admin
- **Dashboard:** stats cards, an SVG donut chart (scraped vs manual vs missing covers), bars for the latest scrape run (inserted / updated / skipped), a Sites table, Recent runs, and Latest catalog entries.
- **Scrape Logs:** table with an expandable view showing site, trigger, result, duration, `error` and `output_tail`.
- **Sites:** enable or disable scraper sites.
- Manual Add Series is disabled for now (planned for v2, see [Roadmap](#roadmap--v2)).

### Scraper & API
- Idempotent ingestion: re-sending the same data creates no duplicates.
- Constant-time secret check with `hash_equals`.
- Modular multi-site scraper: `BaseSite`, `Card`, `SmartFetcher`.
- Python crashes are posted to the API and show up in Admin → Scrape Logs.

## Architecture

```mermaid
flowchart LR
    subgraph GH["GitHub Actions - scrape.yml"]
        CRON["cron"] --> MAIN["python -m scraper.main"]
        MAIN --> RUNNER["runner.py"]
        RUNNER --> FETCH["SmartFetcher"]
        FETCH --> ADAPTER["sites/arenascan"]
        ADAPTER --> JSON["output/arenascan.json"]
        JSON --> SEND["send_to_laravel.py"]
    end
    SEND -- "POST /api/scrape/ingest + X-Scrape-Secret" --> MW["VerifyScrapeSecret"]
    subgraph LV["Laravel app"]
        MW --> CTRL["ScrapeIngestController@ingest"]
        CTRL --> TX["DB::transaction"]
        TX --> CAT[("manhwa_catalog")]
        CTRL --> LOGS[("scrape_logs")]
        FEED["FeedController@index"] --> CAT
        TRK["tracking.* routes"] --> UT[("user_tracking")]
        ADM["admin.* routes"] --> LOGS
        ADM --> SITES[("sites")]
    end
```

Full write-up: [docs/SYSTEM_DESIGN.md](docs/SYSTEM_DESIGN.md). Other diagrams are in [docs/diagrams/](docs/diagrams/).

## Database Schema

```mermaid
erDiagram
    users ||--o{ user_tracking : "user_id"
    manhwa_catalog ||--o{ user_tracking : "manhwa_id"
    sites ||--o{ manhwa_catalog : "site_id"
    users |o--o{ manhwa_catalog : "added_by_user_id"
    sites ||--o{ scrape_logs : "site_id"
    users |o--o{ scrape_logs : "user_id"

    users {
        bigint id PK
        string name
        string email
        string password
        boolean is_admin
        timestamp email_verified_at
    }
    sites {
        bigint id PK
        string name
        string table_name
        string base_url
        string python_module
        boolean enabled
        timestamp last_scraped_at
    }
    manhwa_catalog {
        bigint id PK
        string series_key UK
        string slug
        string title
        string series_url
        float latest_chapter
        int published_at
        string cover_url_source
        string source
        bigint site_id FK
        bigint added_by_user_id FK
        boolean scraper_tracked
        int scraped_at
        int manual_added_at
    }
    user_tracking {
        bigint id PK
        bigint user_id FK
        bigint manhwa_id FK
        float last_read_chapter
        boolean is_favorite
        int last_seen_published_at
    }
    scrape_logs {
        bigint id PK
        bigint site_id FK
        string site
        string table_name
        string trigger
        bigint user_id FK
        string status
        int inserted
        int updated
        int skipped
        int chapter_changes
        int duration_ms
        text error
        text output_tail
        int started_at
        int finished_at
    }
```

Column details, constraints and notes: [docs/DATABASE.md](docs/DATABASE.md).

## Tech Stack

| Layer | Choice |
|---|---|
| Backend | Laravel 11/12, PHP 8.6, Eloquent ORM, Blade |
| Auth | Laravel Breeze |
| Database | SQLite (local), PostgreSQL on Neon (production) |
| Frontend | Custom dark glass Blade UI, CSS variables, Instrument Serif + Inter, vanilla JS |
| Scraper | Python 3.11+, `requests`, `core/` + `sites/` adapters, `SmartFetcher` |
| API | `POST /api/scrape/ingest`, `VerifyScrapeSecret` middleware, `X-Scrape-Secret` header |
| Automation | GitHub Actions cron |
| Hosting plan | Railway free web service (or a VPS), Neon, Cloudflare DNS/CDN + SSL |

UI details: [docs/UI_DESIGN.md](docs/UI_DESIGN.md).

## Monorepo Structure

```text
manhwadeck/
├─ laravel/                       Laravel 11/12 app
│  └─ app/
│     ├─ Http/Controllers/        FeedController, ScrapeIngestController, ...
│     └─ Http/Middleware/         VerifyScrapeSecret
├─ scraper/                       Python 3.11+ modular scraper
│  ├─ core/                       BaseSite, Card, SmartFetcher
│  ├─ sites/arenascan/            site adapter
│  ├─ main.py                     entry point (python -m scraper.main)
│  ├─ runner.py                   fetch, dedupe by slug, write JSON
│  └─ send_to_laravel.py          normalize + POST to the API
├─ .github/workflows/scrape.yml   cron job
├─ docs/                          diagrams + design docs
└─ README.md
```

## Local Setup

### 1. Laravel

```bash
cd laravel
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # PowerShell: New-Item database/database.sqlite
php artisan migrate
php artisan serve
```

Set these in `laravel/.env`:

| Variable | Value |
|---|---|
| `DB_CONNECTION` | `sqlite` locally, `pgsql` in production |
| `SCRAPE_SECRET` | a long random string, compared against the `X-Scrape-Secret` header |

Make yourself an admin (needed for `/admin`):

```bash
php artisan tinker
>>> App\Models\User::where('email', 'you@example.com')->update(['is_admin' => true]);
```

### 2. Python scraper

```bash
# from the repo root
python -m venv .venv
source .venv/bin/activate           # Windows: .venv\Scripts\activate
pip install requests
python -m scraper.main
```

The ingest URL and the secret are read by `scraper/send_to_laravel.py`. Use the same secret value as `SCRAPE_SECRET` in `laravel/.env`.

### 3. Test the API

curl:

```bash
curl -X POST http://127.0.0.1:8000/api/scrape/ingest \
  -H "Content-Type: application/json" \
  -H "X-Scrape-Secret: your-secret" \
  -d '{"site":"arenascan","trigger":"manual","duration_seconds":1.2,"output_tail":"manual test","items":[{"title":"Example Series","slug":"example-series","series_url":"https://example.com/series/example-series","cover_url":"https://example.com/cover.jpg","latest_chapter":33,"source":"arenascan","published_at":1797518105}]}'
```

PowerShell:

```powershell
$body = @{
  site = "arenascan"; trigger = "manual"; duration_seconds = 1.2; output_tail = "manual test"
  items = @(@{
    title = "Example Series"; slug = "example-series"
    series_url = "https://example.com/series/example-series"
    cover_url = "https://example.com/cover.jpg"
    latest_chapter = 33; source = "arenascan"; published_at = 1797518105
  })
} | ConvertTo-Json -Depth 5

Invoke-RestMethod -Method Post -Uri "http://127.0.0.1:8000/api/scrape/ingest" `
  -Headers @{ "X-Scrape-Secret" = "your-secret" } `
  -ContentType "application/json" -Body $body
```

The first call returns `inserted: 1`. Run it again and it returns `skipped: 1`.

## API Reference

### `POST /api/scrape/ingest`

Stateless. Middleware: `scrape.secret` (`VerifyScrapeSecret`).

**Headers**

| Header | Value |
|---|---|
| `Content-Type` | `application/json` |
| `X-Scrape-Secret` | must match `SCRAPE_SECRET` (checked with `hash_equals`) |

**Request body**

```json
{"site":"arenascan","trigger":"cli","duration_seconds":28.93,"output_tail":"...","items":[{"title":"...","slug":"...","series_url":"...","cover_url":"...","latest_chapter":33,"source":"arenascan","published_at":1797518105}]}
```

- `trigger` is logged as one of `cli`, `manual`, `api`, `github-actions`.
- `cover_url` is stored in `manhwa_catalog.cover_url_source`.
- `duration_seconds` is stored as `scrape_logs.duration_ms`.

**Response**

```json
{"ok":true,"inserted":0,"updated":0,"skipped":200,"chapter_changes":0}
```

This is the response to a second identical 200-item `arenascan` run. Nothing changed, so everything is skipped.

**Troubleshooting**

| Status | Likely cause | Fix |
|---|---|---|
| 401 | `X-Scrape-Secret` is missing or does not match `SCRAPE_SECRET` | Check the header name and that both sides use the same value. Run `php artisan config:clear` after editing `.env`. |
| 404 | Wrong domain or path | The route is `/api/scrape/ingest`. Run `php artisan route:list` to confirm it exists. |
| 500 | Server error inside the request | Read `laravel/storage/logs/laravel.log`. Check that `php artisan migrate` ran and the database connection works. |

Request flow: [docs/diagrams/api-request-flow.mmd](docs/diagrams/api-request-flow.mmd).

## Scraper Usage

**Full run** (scrape, write JSON, send to Laravel):

```bash
python -m scraper.main
```

`runner.py` fetches through `SmartFetcher`, runs the `sites/arenascan` adapter, dedupes by slug and writes `output/arenascan.json`. `send_to_laravel.py` then posts it to the API.

**Send only:** run `scraper/send_to_laravel.py` on its own to post an existing `output/arenascan.json` without scraping again.

**Error reporting:** if Python crashes, `send_error_to_laravel()` posts `status: "error"` with the traceback in `error` and `output_tail`. Open Admin → Scrape Logs → view to read it.

## Deployment

1. **Neon:** create a Postgres project and copy its connection string.
2. **Railway:** create a web service from this repo with `laravel/` as the root. Railway has no native PHP runtime, so build it from a Dockerfile in `laravel/`.
3. **Railway env vars:** `APP_KEY`, `DB_CONNECTION=pgsql`, `DB_URL` (Neon connection string), `SCRAPE_SECRET`. Run `php artisan migrate --force` on deploy.
4. **GitHub Actions:** add the ingest URL (`https://spectacular-hope-production-55bd9589.up.railway.app`) and the same secret value as repository secrets. `.github/workflows/scrape.yml` runs `python -m scraper.main` on the cron.
5. **Cloudflare:** point `https://spectacular-hope-production-55bd9589.up.railway.app` at the Railway service with a CNAME and turn on SSL.
6. **Custom domain:** add the same domain in Railway's dashboard.

Why Railway, Neon and the rest: [docs/SYSTEM_DESIGN.md](docs/SYSTEM_DESIGN.md#design-decisions).

## Roadmap / v2

- User submissions: a staging table plus a weekly scraper check, then re-enable Manual Add Series.
- More site adapters under `scraper/sites/`.
- Email notifications for new chapters.

## Author

**Kavindu Sankalpa** - 1st Year Software Engineering, Open University of Sri Lanka (OUSL)

Live site: `https://spectacular-hope-production-55bd9589.up.railway.app`

## License

MIT. See `LICENSE`.