import json
import os
import sys
from pathlib import Path
import requests


def send_site_json_to_laravel(site: str, json_path: str | Path, output_tail: str | None = None) -> dict | None:
    """
    Sends one site's scraped JSON file to Laravel's /api/scrape/ingest endpoint.
    """
    url = os.environ.get("LARAVEL_INGEST_URL")
    secret = os.environ.get("SCRAPE_SECRET")

    if not url or not secret:
        print(f"[{site}] Skipping Laravel ingest (LARAVEL_INGEST_URL or SCRAPE_SECRET not set).")
        return None

    path = Path(json_path)
    if not path.exists():
        print(f"[{site}] Skipping ingest: file not found at {path}")
        return None

    with open(path, "r", encoding="utf-8") as f:
        raw = json.load(f)

    if isinstance(raw, list):
        items = raw
    elif isinstance(raw, dict):
        items = raw.get("items") or raw.get("series") or raw.get("data") or []
    else:
        items = []

    normalized = []
    for x in items:
        pub = x.get("published_at")
        if isinstance(pub, float):
            pub = int(pub)
        elif isinstance(pub, str):
            try:
                pub = int(float(pub))
            except ValueError:
                pub = None

        normalized.append({
            "title": x.get("title") or x.get("name"),
            "slug": x.get("slug"),
            "series_url": x.get("series_url") or x.get("url"),
            "cover_url": x.get("cover_url") or x.get("cover"),
            "latest_chapter": x.get("latest_chapter") if x.get("latest_chapter") is not None else x.get("chapter"),
            "source": x.get("source") or site,
            "published_at": pub,
        })

    # Build fallback output_tail if not provided
    if not output_tail:
        lines = [f"SCRAPE COMPLETE | {site} | {len(normalized)} unique card(s)"]
        for idx, r in enumerate(normalized, 1):
            lines.append(
                f"  {idx:03d}. {r['title']}  |  ch {r['latest_chapter']}  |  ts {r['published_at']}"
            )
        output_tail = "\n".join(lines)

    raw_duration = os.environ.get("SCRAPE_DURATION", "").strip()
    duration_seconds = float(raw_duration) if raw_duration else None

    payload = {
        "site": site,
        "trigger": os.environ.get("SCRAPE_TRIGGER", "cli"),
        "duration_seconds": duration_seconds,
        "output_tail": output_tail,
        "items": normalized,
    }

    print(f"[{site}] Posting {len(normalized)} items to Laravel ({url}) ...")
    res = requests.post(
        url,
        json=payload,
        headers={
            "X-Scrape-Secret": secret,
            "Accept": "application/json",
        },
        timeout=180,
    )

    if not res.ok:
        print(f"[{site}] Laravel ingest failed: HTTP {res.status_code}", file=sys.stderr)
        print(f"[{site}] Response body: {res.text[:1500]}", file=sys.stderr)
        res.raise_for_status()

    try:
        result = res.json()
    except ValueError:
        print(f"[{site}] Non-JSON response (HTTP {res.status_code}): {res.text[:1500]}", file=sys.stderr)
        raise RuntimeError("Laravel returned non-JSON response")

    print(f"[{site}] Laravel ingest OK: {result}")
    return result


def send_error_to_laravel(site: str, error_text: str, output_tail: str | None = None) -> dict | None:
    """
    Sends a failed scrape run to Laravel so it appears in Admin -> Scrape Logs.
    """
    url = os.environ.get("LARAVEL_INGEST_URL")
    secret = os.environ.get("SCRAPE_SECRET")

    if not url or not secret:
        print(f"[{site}] Skipping Laravel error report (env not set).")
        return None

    raw_duration = os.environ.get("SCRAPE_DURATION", "").strip()
    duration_seconds = float(raw_duration) if raw_duration else None

    payload = {
        "site": site,
        "trigger": os.environ.get("SCRAPE_TRIGGER", "cli"),
        "duration_seconds": duration_seconds,
        "status": "error",
        "error": (error_text or "Unknown error")[:5000],
        "output_tail": (output_tail or "")[:5000],
    }

    try:
        res = requests.post(
            url,
            json=payload,
            headers={
                "X-Scrape-Secret": secret,
                "Accept": "application/json",
            },
            timeout=60,
        )
        print(f"[{site}] Error report sent to Laravel: HTTP {res.status_code}")
        return res.json() if res.ok else None
    except Exception as e:
        print(f"[{site}] Failed to send error report: {e}", file=sys.stderr)
        return None


if __name__ == "__main__":
    path = sys.argv[1] if len(sys.argv) > 1 else "output/arenascan.json"
    site = sys.argv[2] if len(sys.argv) > 2 else "arenascan"
    send_site_json_to_laravel(site, path)