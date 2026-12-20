"""
Entry point. Run with:

    python -m scraper.main
    python -m scraper.main --site arenascan
    python -m scraper.main --site arenascan --pages 5

Scrapes metadata only (no cover images downloaded).
Writes output/<site>.json.
"""
import argparse
import os

from scraper import run_scraper
from scraper.sites import ArenaScanSite


# Registry: site name → adapter class.
# Add new sites here after creating sites/<name>.py.
SITE_REGISTRY = {
    "arenascan": ArenaScanSite,
    # "siteb": SiteBSite,
    # "sitec": SiteCSite,
}


def parse_args():
    p = argparse.ArgumentParser(description="Scrape manhwa sites (tracker mode).")
    p.add_argument(
        "--site",
        default="arenascan",
        choices=list(SITE_REGISTRY.keys()),
        help="Which site adapter to use (default: arenascan)",
    )
    p.add_argument("--pages", type=int, default=5, help="Pages per site")
    return p.parse_args()


if __name__ == "__main__":
    args = parse_args()
    site_cls = SITE_REGISTRY[args.site]

    os.makedirs("output", exist_ok=True)

    run_scraper(
        site=site_cls(),
        pages=args.pages,
        output=f"output/{args.site}.json",
        verbose_cards=True,
    )