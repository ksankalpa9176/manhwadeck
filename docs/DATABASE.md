# Database

Five tables. SQLite locally, PostgreSQL (Neon) in production. ER diagram: [er-diagram.mmd](diagrams/er-diagram.mmd). Back to the [README](../README.md).

`timestamps` below means Laravel's `created_at` and `updated_at`. Columns named `*_at` typed `int` hold unix timestamps.

## users

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| name | string | |
| email | string | |
| password | string | |
| is_admin | boolean | Checked by the admin middleware for `/admin` routes |
| email_verified_at | timestamp | |
| timestamps | | |

## sites

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| name | string | |
| table_name | string | |
| base_url | string | |
| python_module | string | |
| enabled | boolean | Toggled by `admin.sites.toggle` |
| last_scraped_at | timestamp | |
| timestamps | | |

## manhwa_catalog

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| series_key | string | Unique |
| slug | string | |
| title | string | |
| series_url | string | |
| latest_chapter | float | |
| published_at | int | Unix timestamp |
| cover_url_source | string | Filled from `cover_url` in the ingest payload |
| source | string | |
| site_id | bigint | FK → `sites.id` |
| added_by_user_id | bigint | FK → `users.id`, nullable |
| scraper_tracked | boolean | |
| scraped_at | int | Unix timestamp |
| manual_added_at | int | Unix timestamp |
| timestamps | | |

## user_tracking

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| user_id | bigint | FK → `users.id` |
| manhwa_id | bigint | FK → `manhwa_catalog.id` |
| last_read_chapter | float | Used for the `Ch. read/latest` progress bar |
| is_favorite | boolean | |
| last_seen_published_at | int | Unix timestamp. Used by the bell badge and the New chapters tab |
| timestamps | | |

Constraint: `unique(user_id, manhwa_id)`, so a user tracks a series once.

## scrape_logs

No `timestamps`. Times are stored as unix integers.

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| site_id | bigint | FK → `sites.id` |
| site | string | |
| table_name | string | |
| trigger | string | `cli`, `manual`, `api` or `github-actions` |
| user_id | bigint | FK → `users.id`, nullable |
| status | string | `ok` or `error` |
| inserted | int | |
| updated | int | |
| skipped | int | |
| chapter_changes | int | |
| duration_ms | int | Payload sends `duration_seconds` |
| error | text | Python traceback when `status` is `error` |
| output_tail | text | Last lines of scraper output |
| started_at | int | Unix timestamp |
| finished_at | int | Unix timestamp |

## Relationships

- `sites` 1 → many `manhwa_catalog` (`site_id`)
- `sites` 1 → many `scrape_logs` (`site_id`)
- `users` 1 → many `user_tracking` (`user_id`)
- `manhwa_catalog` 1 → many `user_tracking` (`manhwa_id`)
- `users` 1 → many `manhwa_catalog` (`added_by_user_id`, nullable)
- `users` 1 → many `scrape_logs` (`user_id`, nullable)

## Matching Rule for Ingest

`ScrapeIngestController` looks up an existing `manhwa_catalog` row by `series_key`, then `slug`, then `title`. `series_key` is the only unique column, so it is the safest match.