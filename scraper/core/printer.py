"""
Terminal readout helpers.
"""
from datetime import datetime, timezone


def _fmt_ago(ts: int) -> str:
    delta = int(datetime.now(timezone.utc).timestamp()) - ts
    if delta < 0:
        return "in the future?!"
    if delta < 60:
        return f"{delta}s ago"
    if delta < 3600:
        return f"{delta // 60}m ago"
    if delta < 86400:
        return f"{delta // 3600}h ago"
    return f"{delta // 86400}d ago"


def print_page_header(site_name: str, page_num: int, url: str):
    print("\n" + "─" * 78)
    print(f"  [{site_name}] Page {page_num} → {url}")
    print("─" * 78)


def print_card(idx: int, card):
    ts = card.published_at
    iso = datetime.fromtimestamp(ts, tz=timezone.utc).strftime("%Y-%m-%d %H:%M:%S UTC")
    print(f"\n  #{idx:02d}  {card.title}")
    print(f"       slug        : {card.slug}")
    print(f"       chapter     : {card.latest_chapter}")
    print(f"       published   : {ts}  ({iso}, {_fmt_ago(ts)})")
    print(f"       series_url  : {card.series_url}")
    print(f"       cover_url   : {card.cover_url}")


def print_page_summary(page_num: int, count: int):
    print(f"\n  [+] Page {page_num}: extracted {count} card(s)")


def print_final_summary(site_name: str, total_unique: int, output_path: str):
    print("\n" + "=" * 78)
    print(f"  SCRAPE COMPLETE | {site_name} | {total_unique} unique card(s)")
    print(f"  Saved → {output_path}")
    print("=" * 78)
