#!/usr/bin/env python3
"""
Creates the ManhwaDeck documentation package:

    README.md
    LICENSE
    docs/SYSTEM_DESIGN.md
    docs/DATABASE.md
    docs/UI_DESIGN.md
    docs/diagrams/*.mmd   (6 Mermaid files)

Usage (run from your repo root, the folder that contains laravel/ and scraper/):

    python setup_manhwadeck_docs.py
    python setup_manhwadeck_docs.py --domain example.com
    python setup_manhwadeck_docs.py --target path/to/manhwadeck --force

Options:
    --target   folder to write into (default: current folder)
    --domain   replaces YOUR_DOMAIN in every file (e.g. kavindusankalpa.com)
    --force    overwrite files that already exist (default: skip them)
"""

import argparse
from pathlib import Path

FILES = {}

# ---------------------------------------------------------------------------
# README.md
# ---------------------------------------------------------------------------
FILES["README.md"] = r'''# ManhwaDeck

Track manhwa series, log the last chapter you read, and see new chapters as soon as the scraper finds them.

![PHP](https://img.shields.io/badge/PHP-8.6-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11%2F12-FF2D20?logo=laravel&logoColor=white)
![Python](https://img.shields.io/badge/Python-3.11%2B-3776AB?logo=python&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Neon-4169E1?logo=postgresql&logoColor=white)
![GitHub Actions](https://img.shields.io/badge/GitHub%20Actions-cron-2088FF?logo=githubactions&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)

## Overview

- ManhwaDeck is a manhwa tracker. Users add series to a reading list, log their progress, and get a bell badge when a tracked series has new chapters.
- A Python scraper runs daily on GitHub Actions and posts its results to a protected Laravel REST API. Admins check every run in the dashboard and the scrape logs.
- I built it as a 1st-year Software Engineering student at OUSL. The Laravel app, the scraper, the workflow and the docs live in one monorepo.

## Features

### User
- **Feed:** 3D glass hero deck, a Most Tracked ranking, and a Latest Updates grid with equal-height cards and pill pagination.
- **Hero deck (Option C):** true new arrivals (`latest_chapter < 10`) first, then latest updates fill it up to 6 cards.
- **Auth:** Laravel Breeze login, register, logout, and a dark glass Profile page.
- **My Reading List** (`/my-tracking`): All / New chapters / Favorites tabs, search, a progress bar (`Ch. read/latest`, `X left` or a checkmark), Open / Read / Untrack buttons, a favorite star, and clear all new.
- **Bell icon:** badge from `unseenChapterCount()`, linking to `tracking.index?filter=new`.
- **Visit toast:** shown when a logged-in user has unseen chapters.

### Admin
- **Dashboard:** stats cards, an SVG donut chart (scraped vs manual vs missing covers), bars for the latest scrape run (inserted / updated / skipped), a Sites table, Recent runs, and Latest catalog entries.
- **Scrape Logs:** table with an expandable view showing site, trigger, result, duration, `error` and `output_tail`.
- **Sites:** enable or disable scraper sites.
- Manual Add Series is disabled for now (`tracking.create` and `tracking.store` are blocked). See [Roadmap](#roadmap--v2).

### Scraper & API
- Idempotent ingestion: re-sending the same data creates no duplicates.
- Constant-time secret check with `hash_equals()`.
- Modular scraper: `BaseSite`, `Card`, `SmartFetcher`, one adapter per site in `sites/`.
- Python crashes are posted to the API and show up in Admin → Scrape Logs.

## Architecture

```mermaid
flowchart LR
    subgraph GH["GitHub Actions - scrape.yml"]
        CRON["cron 0 3 * * *"] --> MAIN["python -m scraper.main"]
        MAIN --> RUNNER["runner.py"]
        RUNNER --> FETCH["core/fetcher.py SmartFetcher"]
        FETCH --> ADAPTER["sites/arenascan.py"]
        ADAPTER --> JSON["output/arenascan.json"]
        JSON --> SEND["core/send_to_laravel.py"]
    end
    SEND -- "POST LARAVEL_INGEST_URL + X-Scrape-Secret" --> MW["VerifyScrapeSecret"]
    subgraph LV["Laravel app"]
        MW --> CTRL["Api/ScrapeIngestController@ingest"]
        CTRL --> TX["DB::transaction"]
        TX --> CAT[("manhwa_catalog")]
        CTRL --> LOGS[("scrape_logs")]
        FEED["FeedController@index"] --> CAT
        TRK["UserTrackingController"] --> UT[("user_tracking")]
        ADM["Admin controllers + EnsureAdmin"] --> LOGS
        ADM --> SITES[("sites")]
    end
```

Details: [docs/SYSTEM_DESIGN.md](docs/SYSTEM_DESIGN.md). Other diagrams: [docs/diagrams/](docs/diagrams/).

## Database Schema

```mermaid
erDiagram
    users ||--o{ user_tracking : "user_id"
    manhwa_catalog ||--o{ user_tracking : "manhwa_id"
    sites |o--o{ manhwa_catalog : "site_id"
    users |o--o{ manhwa_catalog : "added_by_user_id"
    sites |o--o{ scrape_logs : "site_id"
    users |o--o{ scrape_logs : "user_id"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        boolean is_admin
        string remember_token
        timestamp created_at
        timestamp updated_at
    }
    sites {
        bigint id PK
        string name
        string table_name
        string base_url
        string python_module
        boolean enabled
        int last_scraped_at
        timestamp created_at
        timestamp updated_at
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
        timestamp created_at
        timestamp updated_at
    }
    user_tracking {
        bigint id PK
        bigint user_id FK
        bigint manhwa_id FK
        float last_read_chapter
        boolean is_favorite
        int last_seen_published_at
        timestamp created_at
        timestamp updated_at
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

Columns, defaults and constraints: [docs/DATABASE.md](docs/DATABASE.md).

## Tech Stack

| Layer | Choice |
|---|---|
| Backend | Laravel 11/12, PHP 8.6, Blade, Eloquent ORM |
| Auth + profile | Laravel Breeze |
| Database | SQLite (`database/database.sqlite`) locally, Neon Postgres in production |
| Frontend | Blade, custom CSS variables (dark glassmorphism), Instrument Serif + Inter, vanilla JS |
| Scraper | Python 3.11+, `requests`, modular `core/` + `sites/` |
| API security | `X-Scrape-Secret` header, `VerifyScrapeSecret` middleware, `hash_equals()` |
| Automation | GitHub Actions cron → `python -m scraper.main` → POST JSON to Laravel |
| Hosting plan | Render free web service (VPS later), Neon free tier, Cloudflare DNS/CDN/SSL |

UI details: [docs/UI_DESIGN.md](docs/UI_DESIGN.md).

## Monorepo Structure

```text
manhwadeck/
├─ .github/workflows/scrape.yml
├─ laravel/
│  ├─ app/
│  │  ├─ Http/
│  │  │  ├─ Controllers/
│  │  │  │  ├─ FeedController.php
│  │  │  │  ├─ UserTrackingController.php
│  │  │  │  ├─ ProfileController.php
│  │  │  │  ├─ Admin/ (DashboardController, ScrapeController, SitesController)
│  │  │  │  └─ Api/ScrapeIngestController.php
│  │  │  └─ Middleware/ (VerifyScrapeSecret.php, EnsureAdmin.php)
│  │  ├─ Models/ (Manhwa, UserTracking, ScrapeLog, Site, User)
│  │  └─ Services/ScraperRunner.php
│  ├─ bootstrap/app.php
│  ├─ config/
│  ├─ database/migrations/
│  ├─ resources/views/
│  │  ├─ feed.blade.php
│  │  ├─ tracking/index.blade.php
│  │  ├─ profile/ (edit.blade.php, partials/)
│  │  ├─ admin/ (dashboard, logs, sites/index)
│  │  └─ vendor/pagination/manhwa.blade.php
│  ├─ routes/ (web.php, api.php)
│  └─ public/images/ (logo.png, favicon.png)
├─ scraper/
│  ├─ main.py
│  ├─ runner.py
│  ├─ bootstrap.py
│  ├─ requirements.txt
│  ├─ core/ (base, fetcher, printer, time_utils, send_to_laravel)
│  ├─ sites/ (arenascan.py)
│  └─ output/arenascan.json        (created at runtime)
├─ docs/
│  ├─ diagrams/                    (.mmd sources)
│  └─ SYSTEM_DESIGN.md, DATABASE.md, UI_DESIGN.md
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

`laravel/.env`:

| Variable | Value |
|---|---|
| `DB_CONNECTION` | `sqlite` locally, `pgsql` in production |
| `SCRAPE_SECRET` | long random string, compared with the `X-Scrape-Secret` header |

Middleware aliases must sit in one array in `bootstrap/app.php`:

```php
'scrape.secret' => \App\Http\Middleware\VerifyScrapeSecret::class,
'admin'         => \App\Http\Middleware\EnsureAdmin::class,
```

Make yourself an admin:

```bash
php artisan tinker
>>> App\Models\User::where('email', 'you@example.com')->update(['is_admin' => true]);
```

### 2. Python scraper

From the repo root:

```bash
python -m venv .venv
source .venv/bin/activate           # Windows: .venv\Scripts\activate
pip install -r scraper/requirements.txt
```

| Variable | Value |
|---|---|
| `LARAVEL_INGEST_URL` | `http://127.0.0.1:8000/api/scrape/ingest` locally |
| `SCRAPE_SECRET` | same value as `SCRAPE_SECRET` in `laravel/.env` |

```bash
export LARAVEL_INGEST_URL=http://127.0.0.1:8000/api/scrape/ingest
export SCRAPE_SECRET=your-secret
python -m scraper.main
```

PowerShell: `$env:LARAVEL_INGEST_URL = "..."` and `$env:SCRAPE_SECRET = "..."`.

### 3. Test the API

curl:

```bash
curl -X POST http://127.0.0.1:8000/api/scrape/ingest \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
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
  -Headers @{ "X-Scrape-Secret" = "your-secret"; "Accept" = "application/json" } `
  -ContentType "application/json" -Body $body
```

First call: `inserted: 1`. Same call again: `skipped: 1`.

## API Reference

### `POST /api/scrape/ingest`

Route file: `routes/api.php`. Controller: `Api\ScrapeIngestController@ingest`. Middleware: `scrape.secret`.

**Headers**

| Header | Value |
|---|---|
| `Content-Type` | `application/json` |
| `Accept` | `application/json` |
| `X-Scrape-Secret` | must match `SCRAPE_SECRET` (`hash_equals()`) |

**Request body**

```json
{"site":"arenascan","trigger":"cli","duration_seconds":28.93,"output_tail":"...","items":[{"title":"...","slug":"...","series_url":"...","cover_url":"...","latest_chapter":33,"source":"arenascan","published_at":1797518105}]}
```

- `site` is required. Everything else is nullable, except `items.*.title` when `items` is sent.
- `trigger` defaults to `api`. Values used: `cli`, `manual`, `api`, `github-actions`.
- `cover_url` is stored in `manhwa_catalog.cover_url_source`.
- `duration_seconds` is stored as `scrape_logs.duration_ms`. Rules: [docs/SYSTEM_DESIGN.md](docs/SYSTEM_DESIGN.md#ingest-controller-logic).

**Response (normal)**

```json
{"ok":true,"inserted":0,"updated":0,"skipped":200,"chapter_changes":0}
```

This is a second identical 200-item run: nothing changed, so everything is skipped.

**Response (error report)**

Sent when `status` is `error` or `error` is present:

```json
{"ok":true,"logged_error":true}
```

**Troubleshooting**

| Status | Likely cause | Fix |
|---|---|---|
| 401 | Body is `{"error":"Unauthorized"}`. `X-Scrape-Secret` is missing or differs from `SCRAPE_SECRET`. | Check the header name and that both sides use the same value. Run `php artisan config:clear` after editing `.env`. |
| 404 | Wrong domain or path. | `LARAVEL_INGEST_URL` must end in `/api/scrape/ingest`. Run `php artisan route:list` to confirm the route. |
| 422 | Validation failed, for example no `site` or an item without `title`. | Fix the payload. Send `Accept: application/json` to get the error list. |
| 500 | Server error inside the request. | Read `laravel/storage/logs/laravel.log`. Check `php artisan migrate` ran and the DB connection works. |

Request flow: [docs/diagrams/api-request-flow.mmd](docs/diagrams/api-request-flow.mmd).

## Scraper Usage

**Full run** (scrape, write JSON, send):

```bash
python -m scraper.main
```

`main.py` loads the site class and calls `runner.run_scraper()`. Steps and verified outputs: [docs/SYSTEM_DESIGN.md](docs/SYSTEM_DESIGN.md).

**Send only** (re-post the existing JSON, no scraping):

```bash
python -c "from scraper.core.send_to_laravel import send_site_json_to_laravel as s; s('arenascan', 'scraper/output/arenascan.json')"
```

Needs `LARAVEL_INGEST_URL` and `SCRAPE_SECRET` set.

**Error reporting:** if Python crashes, `runner.py` calls `send_error_to_laravel(site.name, error, traceback)`. The API stores a `scrape_logs` row with `status` = `error`. Open Admin → Scrape Logs → view to read the traceback.

## Deployment

1. **Neon:** create a Postgres project and copy the connection string.
2. **Render:** create a free web service from this repo with Root Directory = `laravel`. Render has no native PHP runtime, so the service needs a Dockerfile in `laravel/`.
3. **Render env vars:** `APP_KEY`, `DB_CONNECTION=pgsql`, `DB_URL` (Neon connection string), `SCRAPE_SECRET`. Run `php artisan migrate --force` on deploy.
4. **GitHub secrets:** add `SCRAPE_SECRET` (same value as Render) and `LARAVEL_INGEST_URL` (`https://YOUR_DOMAIN/api/scrape/ingest`).
5. **GitHub Actions:** `.github/workflows/scrape.yml` runs daily at `0 3 * * *` (UTC) and has `workflow_dispatch` for manual runs.
6. **Cloudflare:** point `manhwadeck.YOUR_DOMAIN` at the Render service with a CNAME and turn on SSL.
7. **Custom domain:** add the same domain in Render's dashboard.

The free Render service has a cold start of about 30–60 s, so the scraper's request timeout is 180 s. Why Render, Neon and not Vercel: [docs/SYSTEM_DESIGN.md](docs/SYSTEM_DESIGN.md#design-decisions).

## Roadmap / v2

- User submissions: a staging table plus a weekly scraper check, then re-enable Manual Add Series.
- More site adapters under `scraper/sites/`.
- Email notifications for new chapters.
- Move to a VPS if the free tier is not enough.

## Author

**Kavindu Sankalpa** - 1st Year Software Engineering, Open University of Sri Lanka (OUSL)

Live site: `https://manhwadeck.YOUR_DOMAIN`

## License

MIT. See `LICENSE`.
'''

# ---------------------------------------------------------------------------
# LICENSE
# ---------------------------------------------------------------------------
FILES["LICENSE"] = r'''MIT License

Copyright (c) 2026 Kavindu Sankalpa

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
'''

# ---------------------------------------------------------------------------
# docs/diagrams/*.mmd
# ---------------------------------------------------------------------------
FILES["docs/diagrams/architecture.mmd"] = r'''flowchart LR
    subgraph GH["GitHub Actions - scrape.yml"]
        CRON["cron 0 3 * * *"] --> MAIN["python -m scraper.main"]
        MAIN --> RUNNER["runner.py"]
        RUNNER --> FETCH["core/fetcher.py SmartFetcher"]
        FETCH --> ADAPTER["sites/arenascan.py"]
        ADAPTER --> JSON["output/arenascan.json"]
        JSON --> SEND["core/send_to_laravel.py"]
    end
    SEND -- "POST LARAVEL_INGEST_URL + X-Scrape-Secret" --> MW["VerifyScrapeSecret"]
    subgraph LV["Laravel app"]
        MW --> CTRL["Api/ScrapeIngestController@ingest"]
        CTRL --> TX["DB::transaction"]
        TX --> CAT[("manhwa_catalog")]
        CTRL --> LOGS[("scrape_logs")]
        FEED["FeedController@index"] --> CAT
        TRK["UserTrackingController"] --> UT[("user_tracking")]
        ADM["Admin controllers + EnsureAdmin"] --> LOGS
        ADM --> SITES[("sites")]
    end
'''

FILES["docs/diagrams/er-diagram.mmd"] = r'''erDiagram
    users ||--o{ user_tracking : "user_id"
    manhwa_catalog ||--o{ user_tracking : "manhwa_id"
    sites |o--o{ manhwa_catalog : "site_id"
    users |o--o{ manhwa_catalog : "added_by_user_id"
    sites |o--o{ scrape_logs : "site_id"
    users |o--o{ scrape_logs : "user_id"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        boolean is_admin
        string remember_token
        timestamp created_at
        timestamp updated_at
    }
    sites {
        bigint id PK
        string name
        string table_name
        string base_url
        string python_module
        boolean enabled
        int last_scraped_at
        timestamp created_at
        timestamp updated_at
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
        timestamp created_at
        timestamp updated_at
    }
    user_tracking {
        bigint id PK
        bigint user_id FK
        bigint manhwa_id FK
        float last_read_chapter
        boolean is_favorite
        int last_seen_published_at
        timestamp created_at
        timestamp updated_at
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
'''

FILES["docs/diagrams/sequence-diagram.mmd"] = r'''sequenceDiagram
    autonumber
    participant GA as GitHub Actions cron
    participant RUN as main.py + runner.py
    participant SF as SmartFetcher
    participant AD as sites/arenascan.py
    participant SL as core/send_to_laravel.py
    participant MW as VerifyScrapeSecret
    participant IC as Api/ScrapeIngestController
    participant DB as manhwa_catalog + scrape_logs
    participant ADM as admin.dashboard + admin.logs

    GA->>RUN: python -m scraper.main
    RUN->>SF: SmartFetcher(referer = site.referer or site.base_url)
    loop pages 1..N
        SF->>AD: page_url, parse_page()
        AD-->>RUN: Card list
    end
    RUN->>RUN: dedupe by slug (keep newest published_at), sort newest first
    RUN->>RUN: write output/arenascan.json, set env SCRAPE_DURATION
    RUN->>SL: send_site_json_to_laravel(site.name, output)
    SL->>SL: normalize items, build output_tail, read SCRAPE_DURATION
    SL->>MW: POST LARAVEL_INGEST_URL with X-Scrape-Secret, timeout 180
    MW->>MW: hash_equals(SCRAPE_SECRET, header)
    alt secret matches
        MW->>IC: ingest()
        IC->>DB: DB::transaction, find by series_key OR slug OR title
        IC->>DB: insert new rows, update changed rows, count skipped
        IC->>DB: ScrapeLog::create(status ok, duration_ms, output_tail, trigger)
        IC-->>SL: ok, inserted, updated, skipped, chapter_changes
    else secret differs
        MW-->>SL: 401 error Unauthorized
    end
    opt Python raises an exception
        RUN->>SL: send_error_to_laravel(site.name, error, traceback)
        SL->>MW: POST status error, error, output_tail, timeout 60
        MW->>IC: ingest()
        IC->>DB: ScrapeLog::create(status error)
        IC-->>SL: ok, logged_error
    end
    ADM->>DB: read latest scrape_logs rows
'''

FILES["docs/diagrams/deployment-diagram.mmd"] = r'''flowchart TB
    USER["Browser"] --> DOMAIN
    subgraph CF["Cloudflare - DNS, CDN, SSL"]
        DOMAIN["manhwadeck.YOUR_DOMAIN"]
    end
    DOMAIN --> APP

    subgraph RENDER["Render free web service, Root Directory = laravel"]
        APP["Laravel app, VerifyScrapeSecret reads SCRAPE_SECRET"]
    end
    APP --> NEON[("Neon Postgres, DB_CONNECTION=pgsql")]

    subgraph GHA["GitHub Actions runner, ubuntu-latest"]
        WF["scrape.yml, Python 3.11, python -m scraper.main"]
    end
    SECRETS["repo secrets: SCRAPE_SECRET, LARAVEL_INGEST_URL"] --> WF
    WF -- "POST /api/scrape/ingest, timeout 180 for cold start" --> DOMAIN

    subgraph LOCAL["Local development"]
        ART["php artisan serve"] --> SQLITE[("database/database.sqlite")]
    end
'''

FILES["docs/diagrams/data-flow.mmd"] = r'''flowchart LR
    SRC["arenascan source site"] --> CARD["Card: slug, title, series_url, cover_url, latest_chapter, published_at, source"]
    CARD --> DEDUPE["runner.py: dedupe by slug, sort newest first"]
    DEDUPE --> JSON["output/arenascan.json"]
    JSON --> NORM["send_to_laravel.py: items, duration_seconds, output_tail"]
    NORM --> INGEST["Api/ScrapeIngestController@ingest"]
    INGEST --> MATCH{"series_key = slug OR slug = slug OR title = title"}
    MATCH -- "no row" --> INS["Manhwa::create, inserted++"]
    MATCH -- "row found" --> DIFF{"newChapter > oldChapter, or cover_url, series_url, source, site_id differ"}
    DIFF -- "yes" --> UPD["save, updated++"]
    DIFF -- "no" --> SKIP["skipped++"]
    INS --> CAT[("manhwa_catalog")]
    UPD --> CAT
    INGEST --> LOGS[("scrape_logs")]
    CAT --> FEED["FeedController@index: hero deck, Most Tracked, Latest Updates"]
    CAT --> TRK["UserTrackingController@index: progress, New chapters tab"]
    UT[("user_tracking")] --> TRK
    UT --> FEED
    LOGS --> ADMIN["admin.dashboard, admin.logs"]
    CAT --> ADMIN
'''

FILES["docs/diagrams/api-request-flow.mmd"] = r'''flowchart TD
    REQ["POST /api/scrape/ingest"] --> MW{"VerifyScrapeSecret: hash_equals(SCRAPE_SECRET, X-Scrape-Secret)"}
    MW -- "differs" --> R401["401 error Unauthorized"]
    MW -- "matches" --> VAL{"validation: site required, items.*.title required_with items"}
    VAL -- "fails" --> R422["422"]
    VAL -- "passes" --> ERR{"status = error or error present?"}
    ERR -- "yes" --> ERRLOG["ScrapeLog::create status error, error, output_tail, duration_ms, site, trigger"]
    ERRLOG --> R200E["200 ok, logged_error"]
    ERR -- "no" --> TX["DB::transaction"]
    TX --> LOOP["per item: Str::slug, find existing, insert or update or skip"]
    LOOP --> DUR{"duration_seconds > 0?"}
    DUR -- "yes" --> D1["duration_ms = round(seconds * 1000)"]
    DUR -- "no" --> D2["duration_ms from REQUEST_TIME_FLOAT, floor 100 ms"]
    D1 --> LOG["ScrapeLog::create status ok, counts, output_tail, started_at, finished_at"]
    D2 --> LOG
    LOG --> R200["200 ok, inserted, updated, skipped, chapter_changes"]
    TX -- "exception" --> R500["500"]
'''

# ---------------------------------------------------------------------------
# docs/SYSTEM_DESIGN.md
# ---------------------------------------------------------------------------
FILES["docs/SYSTEM_DESIGN.md"] = r'''# System Design

How ManhwaDeck's parts fit together. Setup and usage are in the [README](../README.md). Tables are in [DATABASE.md](DATABASE.md), UI in [UI_DESIGN.md](UI_DESIGN.md).

## Diagrams

Sources are in [`docs/diagrams/`](diagrams/).

- [architecture.mmd](diagrams/architecture.mmd): components and links.
- [sequence-diagram.mmd](diagrams/sequence-diagram.mmd): one scrape run, including the crash path.
- [data-flow.mmd](diagrams/data-flow.mmd): from `Card` to feed, reading list and admin.
- [api-request-flow.mmd](diagrams/api-request-flow.mmd): one POST, step by step.
- [deployment-diagram.mmd](diagrams/deployment-diagram.mmd): Cloudflare, Render, Neon, GitHub Actions.
- [er-diagram.mmd](diagrams/er-diagram.mmd): the five tables.

## Scraper

| File | Job |
|---|---|
| `main.py` | Entry point. Loads the site class and runs `runner.run_scraper()`. |
| `runner.py` | Starts a timer, creates `SmartFetcher(referer=site.referer or site.base_url)`, loops pages 1..N, dedupes by slug (keeps the newest `published_at`), sorts newest to oldest, writes the JSON, prints a final readout, sets env `SCRAPE_DURATION`, then calls `send_site_json_to_laravel(site.name, output)`. On an exception it calls `send_error_to_laravel(site.name, error, traceback)`. |
| `core/base.py` | `BaseSite` and the `Card` dataclass (`slug`, `title`, `series_url`, `cover_url`, `latest_chapter`, `published_at`, `source`). |
| `core/fetcher.py` | `SmartFetcher`: a `requests` session with user-agent, referer and pauses. |
| `core/time_utils.py` | `relative_time_to_timestamp()`, `extract_chapter_number()`. |
| `core/printer.py` | `print_page_header`, `print_card`, `print_page_summary`, `print_final_summary`. |
| `core/send_to_laravel.py` | Normalizes and POSTs the data (below). |
| `sites/arenascan.py` | Adapter subclassing `BaseSite`. Defines `page_url` and `parse_page()`. |

**`send_site_json_to_laravel(site, json_path, output_tail=None)`**
- Reads env `LARAVEL_INGEST_URL` and `SCRAPE_SECRET`.
- Normalizes items: `title`, `slug`, `series_url`, `cover_url`, `latest_chapter`, `source`, `published_at` (int).
- Builds a fallback `output_tail` list if none is passed.
- Reads `SCRAPE_DURATION` into `duration_seconds`.
- Sends headers `X-Scrape-Secret` and `Accept: application/json`, with `timeout=180`.
- Handles non-OK and non-JSON responses without crashing.

**`send_error_to_laravel(site, error_text, output_tail=None)`**
- Posts `status="error"`, `error` and `output_tail` with `timeout=60`.

## Laravel

| Piece | Job |
|---|---|
| `VerifyScrapeSecret` | Reads `env('SCRAPE_SECRET')` and header `X-Scrape-Secret`. Uses `hash_equals((string)$secret, (string)$header)`. Returns 401 `{"error":"Unauthorized"}` on mismatch. |
| `EnsureAdmin` | Alias `admin`. Guards `/admin` routes together with `auth`. |
| `Api\ScrapeIngestController@ingest` | Validates, upserts `manhwa_catalog`, writes `scrape_logs`. |
| `FeedController@index` | Public feed at `/`. |
| `UserTrackingController` | Reading list and the `tracking.*` actions. |
| `Admin\DashboardController`, `ScrapeController`, `SitesController` | Admin dashboard, logs, sites. |
| `Services\ScraperRunner` | Service class in `app/Services/`. |

Aliases in `bootstrap/app.php` must be one array: `'scrape.secret'` → `VerifyScrapeSecret`, `'admin'` → `EnsureAdmin`.

## Ingest Controller Logic

**Validation**

| Field | Rule |
|---|---|
| `site` | required, string |
| `trigger` | nullable, string |
| `duration_seconds` | nullable, numeric |
| `status` | nullable, `in:ok,error` |
| `error`, `output_tail` | nullable, string |
| `items` | nullable, array |
| `items.*.title` | `required_with:items`, string |
| `items.*.slug`, `series_url`, `cover_url`, `source` | nullable |
| `items.*.latest_chapter` | nullable, numeric |
| `items.*.published_at` | nullable, integer |

**Error branch.** If `status === 'error'` or `error` is present, it creates a `ScrapeLog` (status error, error text, `output_tail`, `duration_ms`, `site`, `trigger`) and returns `{"ok": true, "logged_error": true}`.

**Normal branch.** Inside `DB::transaction`, for each item:

1. `$title = trim(title)`, `$slug = Str::slug(slug or title)`.
2. Find `Manhwa` where `series_key = $slug` OR `slug = $slug` OR `title = $title`.
3. `$publishedTs` = item `published_at`, or `now()->timestamp`.
4. **Not found:** create with `series_key = slug`, `slug`, `title`, `series_url`, `cover_url_source = cover_url`, `latest_chapter` (or 0), `published_at`, `source = siteName`, `site_id`, `scraper_tracked = true`, `scraped_at = now()->timestamp`. `inserted++`.
5. **Found:** mark `$changed` if any of these apply:
   - `newChapter > oldChapter`: set `latest_chapter`, `chapter_changes++`.
   - `cover_url` is non-empty and different: set `cover_url_source`.
   - `series_url` is non-empty and different: set `series_url`.
   - `source !== siteName`: set `source`.
   - `site_id` differs from the site row id: set `site_id`.
6. If `$changed`: set `published_at = $publishedTs` and `scraped_at = now()->timestamp`, save, `updated++`. Otherwise `skipped++`.

**Duration.** If `duration_seconds > 0`: `duration_ms = round(seconds * 1000)`. Otherwise it measures from `REQUEST_TIME_FLOAT` to now, with a floor of 100 ms.

**Log row.** `ScrapeLog::create` with `site_id`, `site`, `table_name`, `trigger` (default `api`), `user_id` null, `status` `ok`, the four counters, `duration_ms`, `error` null, `output_tail` (payload or null), `started_at`, `finished_at`.

## Verified Behaviour

Real test outputs from local runs against the `arenascan` adapter.

| Test | Result |
|---|---|
| First ingest of 200 items | `inserted: 74`, `updated: 4`, `skipped: 122` (`chapter_changes` not recorded) |
| Second identical ingest | `inserted: 0`, `updated: 0`, `skipped: 200`, `chapter_changes: 0` |
| Normalization pass | `inserted: 0`, `updated: 74`, `skipped: 126`, `chapter_changes: 0` |
| Chapter bump (lowered one series chapter, re-sent) | `updated: 1`, `chapter_changes: 1` |
| Local run duration | 28.93 s, shown in Admin Logs |
| Python crash | `send_error_to_laravel` → `scrape_logs` row with `status` error and the traceback in the view |

## GitHub Actions

`.github/workflows/scrape.yml` (name: Run Manhwa Scraper):

- Triggers: `schedule` with cron `0 3 * * *` (UTC) and `workflow_dispatch`.
- Job `scrape` on `ubuntu-latest`: `actions/checkout@v4`, `actions/setup-python@v5` (Python 3.11), `pip install -r requirements.txt`, then `python -m scraper.main`.
- Env for the run step: `SCRAPE_SECRET`, `LARAVEL_INGEST_URL` (both from repo secrets) and `SCRAPE_TRIGGER: github-actions`.

## Design Decisions

- **Stateless API (`POST /api/scrape/ingest`)**
  Why: the scraper runs on a fresh GitHub Actions runner with no login session, so every request carries what it needs.
- **Secret header with `hash_equals()`**
  Why: this is a machine-to-machine call, so one shared secret is enough. `hash_equals()` compares in constant time, so response timing does not show how much of a guess was right.
- **Monorepo**
  Why: a payload change touches `send_to_laravel.py` and `ScrapeIngestController` together, and one commit can cover both.
- **Render free web service (Root Directory = `laravel`)**
  Why: it is free and deploys straight from the repo. Trade-off: the cold start is about 30–60 s, so the scraper sets `timeout=180`.
- **Vercel rejected**
  Why: account verification failed, because the SMS to a Sri Lankan phone number never worked.
- **VPS as a later option (Provider.lk, HostAsia.lk, about LKR 3,800–6,750/month)**
  Why: it removes cold starts, but it costs money and I would manage the server.
- **Neon Postgres, SQLite locally**
  Why: Neon's free tier has no 30-day expiry, unlike Render's free Postgres. SQLite needs no setup on my machine, and Eloquent hides the difference.
- **`output_tail` on `scrape_logs`**
  Why: the last lines of scraper output are stored with the run, so I can see what happened without opening the GitHub Actions log.
- **Error reporting to Laravel (`send_error_to_laravel`)**
  Why: a crash would otherwise only show in GitHub Actions. Posting `status: "error"` puts it in the Admin page I already check.
- **`series_key` as a normalized slug**
  Why: it gives one unique key to match on, and `slug` and `title` act as fallbacks when a series changes its slug.
- **`latest_chapter` only moves up (`newChapter > oldChapter`)**
  Why: a lower number from a scrape is not treated as an update.

## Current Limits

- One adapter exists: `sites/arenascan.py`.
- Manual Add Series is disabled: `tracking.create` and `tracking.store` are blocked.
- Free-tier hosting means cold starts.
'''

# ---------------------------------------------------------------------------
# docs/DATABASE.md
# ---------------------------------------------------------------------------
FILES["docs/DATABASE.md"] = r'''# Database

Five tables. SQLite locally (`database/database.sqlite`), Neon Postgres in production. Diagram: [er-diagram.mmd](diagrams/er-diagram.mmd). Back to the [README](../README.md).

Columns ending in `_at` typed `int` hold unix timestamps.

## users

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| name | string | |
| email | string | unique |
| email_verified_at | timestamp | nullable |
| password | string | |
| is_admin | boolean | default false |
| remember_token | string | |
| created_at, updated_at | timestamp | |

## sites

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| name | string | e.g. `arenascan` |
| table_name | string | e.g. `arenascan` |
| base_url | string | nullable |
| python_module | string | nullable |
| enabled | boolean | default true. Toggled by `admin.sites.toggle` |
| last_scraped_at | int | nullable, unix timestamp |
| created_at, updated_at | timestamp | |

## manhwa_catalog

Model: `Manhwa`.

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| series_key | string | unique, indexed. Normalized slug |
| slug | string | indexed |
| title | string | indexed |
| series_url | string | nullable |
| latest_chapter | float | cast float |
| published_at | int | unix timestamp, cast integer |
| cover_url_source | string | nullable |
| source | string | nullable, e.g. `arenascan` |
| site_id | bigint | FK → `sites.id`, nullable |
| added_by_user_id | bigint | FK → `users.id`, nullable |
| scraper_tracked | boolean | default true |
| scraped_at | int | unix timestamp, cast integer |
| manual_added_at | int | nullable, cast integer |
| created_at, updated_at | timestamp | |

Accessors:
- `getCoverUrlAttribute()` returns `cover_url_source`.
- `getAgoAttribute()` returns `Carbon::createFromTimestamp(published_at, 'UTC')->diffForHumans()`.

## user_tracking

Model: `UserTracking`.

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| user_id | bigint | FK → `users.id` |
| manhwa_id | bigint | FK → `manhwa_catalog.id` |
| last_read_chapter | float | default 0 |
| is_favorite | boolean | default false |
| last_seen_published_at | int | nullable, unix timestamp |
| created_at, updated_at | timestamp | |

Constraint: `unique(user_id, manhwa_id)`.

## scrape_logs

Model: `ScrapeLog` with `$timestamps = false`. No `created_at` or `updated_at`.

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| site_id | bigint | FK → `sites.id`, nullable |
| site | string | |
| table_name | string | nullable |
| trigger | string | `cli`, `manual`, `api` or `github-actions` |
| user_id | bigint | FK → `users.id`, nullable |
| status | string | `ok` or `error` |
| inserted | int | |
| updated | int | |
| skipped | int | |
| chapter_changes | int | |
| duration_ms | int | nullable |
| error | text | nullable |
| output_tail | text | nullable |
| started_at | int | unix timestamp |
| finished_at | int | unix timestamp |

Accessors:
- `getDurationAttribute()` returns `duration_ms / 1000` formatted with `" s"`, or `"—"`.
- `getStartedAgoAttribute()` returns a Carbon `diffForHumans()`.

## Relationships

- `sites` 1 → many `manhwa_catalog` (`site_id`, nullable)
- `sites` 1 → many `scrape_logs` (`site_id`, nullable)
- `users` 1 → many `user_tracking` (`user_id`)
- `manhwa_catalog` 1 → many `user_tracking` (`manhwa_id`)
- `users` 1 → many `manhwa_catalog` (`added_by_user_id`, nullable)
- `users` 1 → many `scrape_logs` (`user_id`, nullable)

Ingest matching rules and counters: [SYSTEM_DESIGN.md](SYSTEM_DESIGN.md#ingest-controller-logic).
'''

# ---------------------------------------------------------------------------
# docs/UI_DESIGN.md
# ---------------------------------------------------------------------------
FILES["docs/UI_DESIGN.md"] = r'''# UI Design

Blade views, custom CSS variables and vanilla JS. No UI framework. Back to the [README](../README.md).

## Palette

| Variable | Value |
|---|---|
| `--ink` | `#0a090e` |
| `--board` | `#100f16` |
| `--surface` | `#1a1822` |
| `--line` | `rgba(255,255,255,.09)` |
| `--line-hi` | `rgba(255,255,255,.18)` |
| `--text` | `#f4f1eb` |
| `--muted` | `#b0acbb` |
| `--faint` | `#8d899a` |
| `--accent` | `#e11d48` |
| `--accent-hi` | `#f43f5e` |
| `--gold` | `#f5c451` |
| `--ok` | `#6ee7b7` |

## Typography

- Instrument Serif for headings.
- Inter for UI text.

## Pages

| Page | Route | View |
|---|---|---|
| Feed | `GET /` (`feed`) | `feed.blade.php` |
| My Reading List | `GET /my-tracking` (`tracking.index`) | `tracking/index.blade.php` |
| Profile | `GET /profile` (`profile.edit`) | `profile/edit.blade.php` + 3 partials |
| Admin Dashboard | `GET /admin` (`admin.dashboard`) | `admin/dashboard.blade.php` |
| Scrape Logs | `GET /admin/logs` (`admin.logs`) | `admin/logs.blade.php` |
| Sites | `GET /admin/sites` (`admin.sites.index`) | `admin/sites/index.blade.php` |

Profile partials: `update-profile-information-form`, `update-password-form`, `delete-user-form`, all in the dark glass style.

## Components

### `.glass` card
- `backdrop-filter` blur and a gradient border made with a mask.

### 3D hero deck
- Classes: `.scene`, `.sheet-1`, `.sheet-2`, `.sheet-3`, `.cover-frame`.
- Pointer or touch movement sets the CSS variables `--rx` and `--ry`, which tilt the deck in perspective.
- Option C: true new arrivals (`latest_chapter < 10`) first, then latest updates up to 6 cards.

### Equal-height Latest Updates grid
- Problem: titles wrap to one or two lines, so card footers sat at different heights.
- Fix:

```css
.card       { height: 100%; }
.card-title { min-height: calc(1.35em * 2); }
.pbar       { margin-top: auto; }
```

- Why: the title always takes two lines of space, and `margin-top: auto` pushes `.pbar` to the bottom of the card.

### Pill pagination
- View: `resources/views/vendor/pagination/manhwa.blade.php`.
- Registered with `Paginator::defaultView` in `AppServiceProvider`.

### Reading list
- Tabs: All, New chapters, Favorites. Search box above the list.
- Progress bar shows `Ch. read/latest`, then `X left` or a checkmark when caught up.

| Control | Route |
|---|---|
| Open | `tracking.open` |
| Read | `tracking.markRead` |
| Untrack | `tracking.untrack` |
| Favorite star | `tracking.favorite` |
| Progress modal | `tracking.setProgress` |
| Clear all new | `tracking.clearNew` |

### Notifications
- Bell badge: number from `unseenChapterCount()`, links to `tracking.index?filter=new`.
- Visit toast: shown when a logged-in user has unseen chapters.

### Admin charts
- SVG donut: scraped vs manual vs missing covers.
- Run bars: `inserted`, `updated`, `skipped` for the latest scrape run.
- Why SVG: the charts are small and static, so no chart library is needed.

## Branding
- `public/images/logo.png` and `public/images/favicon.png`.

## Not Built Yet
- Manual Add Series form is disabled until the v2 staging table exists.
'''


def main() -> None:
    parser = argparse.ArgumentParser(description="Create the ManhwaDeck docs package.")
    parser.add_argument("--target", default=".", help="folder to write into (default: current folder)")
    parser.add_argument("--domain", default=None, help="replace YOUR_DOMAIN in every file")
    parser.add_argument("--force", action="store_true", help="overwrite files that already exist")
    args = parser.parse_args()

    root = Path(args.target).resolve()
    created, skipped = [], []

    for rel_path, content in FILES.items():
        if args.domain:
            content = content.replace("YOUR_DOMAIN", args.domain)
        path = root / rel_path
        if path.exists() and not args.force:
            skipped.append(rel_path)
            continue
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_text(content, encoding="utf-8", newline="\n")
        created.append(rel_path)

    print(f"Target folder: {root}\n")
    for rel_path in created:
        print(f"  created  {rel_path}")
    for rel_path in skipped:
        print(f"  skipped  {rel_path}  (already exists, use --force to overwrite)")
    print(f"\nDone: {len(created)} created, {len(skipped)} skipped.")
    if not args.domain:
        print("Tip: search the files for YOUR_DOMAIN and replace it, or re-run with --domain yourdomain.com --force")


if __name__ == "__main__":
    main()