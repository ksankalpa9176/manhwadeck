"""
Site adapter for arenascan.com.

The only file with arenascan-specific knowledge:
  - where the card grid is in the DOM
  - which CSS selectors get title / cover / chapter / time
"""
from datetime import datetime, timezone

from scraper.core.base import BaseSite


class ArenaScanSite(BaseSite):
    name = "arenascan"
    base_url = "https://arenascan.com/"
    referer = "https://arenascan.com/"

    def locate_cards(self, soup):
        heading = soup.find(
            lambda t: t.name == "h2"
            and "latest update" in t.get_text(strip=True).lower()
        )
        if heading:
            block = heading.find_next("div", class_="listupd")
            if block:
                cards = (
                    block.select(".bs.styletere.stylefiv .bsx")
                    or block.select(".bs .bsx")
                )
                if cards:
                    return cards

        first = soup.select_one(".listupd")
        return first.select(".bs .bsx") if first else []

    def extract(self, card):
        title_link = (
            card.select_one(".bigor .tt a")
            or card.select_one("a[href*='/manga/']")
        )
        if not title_link:
            return None

        title = (title_link.get("title") or title_link.get_text(strip=True) or "").strip()
        series_url = (title_link.get("href") or "").strip()

        img = card.select_one("img")
        cover = ""
        if img:
            cover = (
                img.get("data-src")
                or img.get("data-lazy-src")
                or img.get("src")
                or ""
            ).strip()

        chapter_text, time_ago = "", ""
        first_li = card.select_one("ul.chfiv li")
        if first_li:
            chap_el = first_li.select_one(".fivchap")
            time_el = first_li.select_one(".fivtime")
            if chap_el:
                chapter_text = chap_el.get_text(strip=True)
            if time_el:
                time_ago = time_el.get_text(strip=True)

        published_ts = None
        time_tag = card.select_one("time[datetime]")
        if time_tag and time_tag.get("datetime"):
            try:
                dt = datetime.fromisoformat(time_tag["datetime"].replace("Z", "+00:00"))
                if dt.tzinfo is None:
                    dt = dt.replace(tzinfo=timezone.utc)
                published_ts = int(dt.timestamp())
                time_ago = time_ago or time_tag.get_text(strip=True)
            except Exception:
                published_ts = None

        return {
            "title": title,
            "series_url": series_url,
            "cover_url": cover,
            "chapter_text": chapter_text,
            "time_ago": time_ago,
            "published_ts": published_ts,
        }
