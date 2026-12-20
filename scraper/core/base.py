"""
BaseSite — the contract every site adapter satisfies.

Only two methods are site-specific:
    locate_cards(soup)  -> list[Tag]
    extract(card)       -> dict with
        title, series_url, cover_url, chapter_text, time_ago,
        optional: published_ts (if <time datetime="..."> exists)

Everything else (fetching, time parsing, dedup, sorting, JSON output,
printing) is shared.
"""
import hashlib
from dataclasses import dataclass
from datetime import datetime
from typing import Optional
from urllib.parse import urlsplit

from bs4 import BeautifulSoup

from .time_utils import relative_time_to_timestamp, extract_chapter_number


def canonical_url(u: str) -> str:
    """Strip query/fragment/trailing-slash/case so URLs compare equal."""
    p = urlsplit(u)
    return f"{p.scheme}://{p.netloc}{p.path}".rstrip("/").lower()


@dataclass
class Card:
    """Normalized record produced by every site adapter."""
    series_key: str                 # sha256(canonical_url)[:32] — stable identity
    slug: str                       # URL-derived readable id
    title: str
    series_url: str
    latest_chapter: Optional[float]
    published_at: int               # UTC Unix seconds (only time field we keep)
    cover_url: str                  # raw source URL — hotlinked, not mirrored


class BaseSite:
    name: str = "unknown"
    base_url: str = ""
    referer: str = None

    def page_url(self, page_num: int) -> str:
        return self.base_url if page_num == 1 else f"{self.base_url}page/{page_num}/"

    def locate_cards(self, soup: BeautifulSoup) -> list:
        raise NotImplementedError

    def extract(self, card) -> Optional[dict]:
        raise NotImplementedError

    def parse_page(self, html: str, fetch_time: datetime) -> list[Card]:
        soup = BeautifulSoup(html, "html.parser")
        cards = self.locate_cards(soup)
        out: list[Card] = []

        for el in cards:
            data = self.extract(el)
            if not data:
                continue

            title = (data.get("title") or "").strip()
            series_url = (data.get("series_url") or "").strip()
            if not title or not series_url:
                continue

            slug = series_url.rstrip("/").split("/")[-1] or title[:12]
            series_key = hashlib.sha256(
                canonical_url(series_url).encode("utf-8")
            ).hexdigest()[:32]

            latest_chapter = extract_chapter_number(data.get("chapter_text") or "")

            published_ts = data.get("published_ts")
            if published_ts is None:
                published_ts = relative_time_to_timestamp(
                    data.get("time_ago") or "", reference_time=fetch_time
                )

            out.append(Card(
                series_key=series_key,
                slug=slug,
                title=title,
                series_url=series_url,
                latest_chapter=latest_chapter,
                published_at=int(published_ts),
                cover_url=(data.get("cover_url") or "").strip(),
            ))
        return out
