"""
Reusable parsing helpers:
  - relative_time_to_timestamp(): "9 minutes" / "2 hours ago" -> UTC Unix seconds
  - extract_chapter_number():     "Ch. 149" / "Chapter 12.5" -> float
"""
import re
from datetime import datetime, timedelta, timezone


def relative_time_to_timestamp(time_str: str, reference_time: datetime = None) -> int:
    if reference_time is None:
        reference_time = datetime.now(timezone.utc)

    if not time_str or not time_str.strip():
        return int(reference_time.timestamp())

    text = time_str.lower().strip()

    if "just now" in text or text == "now" or "刚刚" in text:
        return int(reference_time.timestamp())

    text = re.sub(r"\ban?\s+", "1 ", text)

    match = re.search(
        r"(\d+)\s*(sec|second|min|minute|hour|hr|day|week|month|year)s?\b",
        text,
    )
    if not match:
        return int(reference_time.timestamp())

    val = int(match.group(1))
    unit = match.group(2)

    if unit.startswith("sec"):
        delta = timedelta(seconds=val)
    elif unit.startswith("min"):
        delta = timedelta(minutes=val)
    elif unit.startswith("hour") or unit == "hr":
        delta = timedelta(hours=val)
    elif unit.startswith("day"):
        delta = timedelta(days=val)
    elif unit.startswith("week"):
        delta = timedelta(weeks=val)
    elif unit.startswith("month"):
        delta = timedelta(days=val * 30)
    elif unit.startswith("year"):
        delta = timedelta(days=val * 365)
    else:
        delta = timedelta(0)

    return int((reference_time - delta).timestamp())


def extract_chapter_number(chapter_text: str):
    if not chapter_text:
        return None
    m = re.search(r"(\d+(?:\.\d+)?)", chapter_text)
    if not m:
        return None
    try:
        return float(m.group(1))
    except ValueError:
        return None
