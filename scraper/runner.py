"""
Generic runner: scrape any BaseSite across pages, dedupe by slug,
write JSON, print a readout, and ingest into Laravel.

NO cover images are downloaded — only metadata + raw cover_url.
"""
import json
import os
import random
import sys
import time
import traceback
from datetime import datetime, timezone

from scraper.core.fetcher import SmartFetcher
from scraper.core.printer import (
    print_page_header,
    print_card,
    print_page_summary,
    print_final_summary,
)
from scraper.core import send_site_json_to_laravel
from scraper.core.send_to_laravel import send_error_to_laravel


def run_scraper(site, pages: int = 5, output: str = "output.json",
                pause_range=(3.0, 6.0), verbose_cards: bool = True):
    start_time = time.time()

    try:
        fetcher = SmartFetcher(referer=site.referer or site.base_url)
        all_items = {}

        # ---- Phase 1: scrape every page ----
        for page_num in range(1, pages + 1):
            url = site.page_url(page_num)
            print_page_header(site.name, page_num, url)

            try:
                html = fetcher.get_html(url)
                fetch_time = datetime.now(timezone.utc)
                cards = site.parse_page(html, fetch_time)

                for c in cards:
                    existing = all_items.get(c.slug)
                    if existing is None or c.published_at > existing.published_at:
                        all_items[c.slug] = c

                print_page_summary(page_num, len(cards))

                if verbose_cards:
                    for idx, c in enumerate(cards, 1):
                        print_card(idx, c)

            except Exception as e:
                print(f"  [!] Error on Page {page_num}: {e}")

            if page_num < pages:
                pause = random.uniform(*pause_range)
                print(f"\n  ... waiting {pause:.1f}s before next page")
                time.sleep(pause)

        # ---- Phase 2: sort newest -> oldest ----
        sorted_cards = sorted(all_items.values(),
                              key=lambda c: c.published_at, reverse=True)
        payload = [c.__dict__ for c in sorted_cards]

        # ---- Phase 3: write JSON ----
        with open(output, "w", encoding="utf-8") as f:
            json.dump(payload, f, indent=2, ensure_ascii=False)

        # ---- Phase 4: report ----
        print("\n  FINAL ORDER (newest -> oldest):")
        for idx, r in enumerate(payload, 1):
            print(f"    {idx:02d}. {r['title']}  |  ch {r['latest_chapter']}  |  ts {r['published_at']}")

        print_final_summary(site.name, len(payload), output)

        # ---- Phase 5: send to Laravel ----
        elapsed = round(time.time() - start_time, 2)
        os.environ["SCRAPE_DURATION"] = str(elapsed)
        send_site_json_to_laravel(site.name, output)

        return payload

    except Exception as e:
        elapsed = round(time.time() - start_time, 2)
        os.environ["SCRAPE_DURATION"] = str(elapsed)
        tb = traceback.format_exc()
        print(f"\n[!] Scraper crashed for {site.name}:\n{tb}", file=sys.stderr)
        send_error_to_laravel(site.name, str(e), output_tail=tb[-4000:])
        raise