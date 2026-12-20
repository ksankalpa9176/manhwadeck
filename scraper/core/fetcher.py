"""
Site-agnostic hybrid HTTP fetcher.

Strategy:
  1. Try curl_cffi (fast, Chrome TLS fingerprint).
  2. If Cloudflare serves a JS challenge or the connection is reset,
     launch headless Chromium via Playwright, let it solve the
     challenge, then copy harvested cookies back into curl_cffi.
"""
import random
import time

from curl_cffi import requests
from playwright.sync_api import sync_playwright


class SmartFetcher:
    def __init__(self, referer: str = None, impersonate: str = "chrome"):
        self.session = requests.Session(impersonate=impersonate)
        self.headers = {"Referer": referer} if referer else {}

    def _is_blocked(self, status_code: int, html: str) -> bool:
        if status_code in (403, 503):
            return True
        markers = [
            "Just a moment...",
            "cf-browser-verification",
            "Enable JavaScript and cookies",
            "Attention Required! | Cloudflare",
        ]
        return any(marker in html for marker in markers)

    def _solve_with_playwright(self, url: str) -> str:
        print("  [Playwright] Solving Cloudflare challenge in headless Chrome...")
        with sync_playwright() as p:
            browser = p.chromium.launch(
                headless=True,
                channel="chrome",
                args=["--disable-blink-features=AutomationControlled"],
            )
            context = browser.new_context(
                viewport={"width": 1366, "height": 768},
                user_agent=(
                    "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
                    "AppleWebKit/537.36 (KHTML, like Gecko) "
                    "Chrome/131.0.0.0 Safari/537.36"
                ),
            )
            page = context.new_page()
            page.add_init_script(
                "Object.defineProperty(navigator, 'webdriver', {get: () => undefined})"
            )
            page.goto(url, wait_until="networkidle", timeout=60000)
            page.wait_for_timeout(random.randint(3000, 5000))
            html = page.content()
            for cookie in context.cookies():
                self.session.cookies.set(
                    cookie["name"], cookie["value"], domain=cookie["domain"]
                )
            self.headers["User-Agent"] = page.evaluate("navigator.userAgent")
            browser.close()
            return html

    def get_html(self, url: str, max_retries: int = 3) -> str:
        for attempt in range(1, max_retries + 1):
            try:
                resp = self.session.get(url, headers=self.headers, timeout=30)

                if resp.status_code in (429, 503):
                    wait_time = (attempt * 8) + random.uniform(2, 4)
                    print(f"  [!] Rate limited ({resp.status_code}). Waiting {wait_time:.1f}s...")
                    time.sleep(wait_time)
                    continue

                if resp.status_code == 200 and not self._is_blocked(resp.status_code, resp.text):
                    print("  [curl_cffi] Page fetched cleanly!")
                    return resp.text

                print(f"  [!] curl_cffi blocked (Status {resp.status_code}). Switching to Playwright...")
                return self._solve_with_playwright(url)

            except Exception as e:
                print(f"  [!] Attempt {attempt}/{max_retries} failed: {e}")
                if "Connection was reset" in str(e) or "curl: (35)" in str(e):
                    print("  [Playwright] Connection reset detected. Trying Playwright fallback...")
                    try:
                        return self._solve_with_playwright(url)
                    except Exception as pe:
                        print(f"  [!] Playwright fallback also failed: {pe}")

                if attempt < max_retries:
                    time.sleep((attempt * 4) + random.uniform(1, 3))
                else:
                    raise
