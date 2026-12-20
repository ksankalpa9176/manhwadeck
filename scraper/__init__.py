"""
Top-level package.

Public entry point: run_scraper(site, pages=5, output="output.json")
"""
from scraper.runner import run_scraper

__all__ = ["run_scraper"]
