# UI Design

The UI is custom Blade with CSS variables and vanilla JS. No UI framework. Back to the [README](../README.md).

## Look

- Dark glass style: translucent panels over a dark background, defined with CSS variables.
- Fonts: Instrument Serif and Inter.
- Why vanilla JS: the page only needs a few small interactions, so a framework would add more than it saves.

## Pages

| Page | Route | Contents |
|---|---|---|
| Feed | `GET /` (`feed`) | Hero deck, Most Tracked ranking, Latest Updates grid, pill pagination |
| My Reading List | `GET /my-tracking` (`tracking.index`) | All / New chapters / Favorites tabs, search, progress bar, action buttons |
| Profile | `/profile` (`profile.edit`) | Dark glass Breeze profile page |
| Admin Dashboard | `GET /admin` (`admin.dashboard`) | Stats cards, SVG donut, latest run bars, Sites table, Recent runs, Latest catalog entries |
| Scrape Logs | `GET /admin/logs` (`admin.logs`) | Expandable rows with site, trigger, result, duration, `error`, `output_tail` |
| Sites | `GET /admin/sites` (`admin.sites.index`) | Enable or disable sites |

## Components

### Hero deck
- 3D glass cover cards that tilt with pointer or touch.
- Option C: true new arrivals (`latest_chapter < 10`) first, filled with latest updates up to 6 cards.
- Why Option C: new series get the front spot, and the deck still has 6 cards when few new series exist.

### Latest Updates grid
- Equal-height cards using `min-height: calc(1.35em * 2)` on the title and `margin-top: auto` on the footer.
- Why: titles can wrap to one or two lines. The fixed two-line minimum keeps the buttons aligned across a row.
- Pill pagination below the grid.

### Reading list
- Tabs: All, New chapters, Favorites. Search box above the list.
- Progress bar shows `Ch. read/latest`, then `X left` or a checkmark when caught up.
- Buttons and routes:

| Button | Route |
|---|---|
| Open | `tracking.open` |
| Read | `tracking.markRead` |
| Untrack | `tracking.untrack` |
| Favorite star | `tracking.favorite` |
| Progress modal | `tracking.setProgress` |
| Clear all new | `tracking.clearNew` |

### Notifications
- **Bell badge:** number from `unseenChapterCount()`, links to `tracking.index?filter=new`.
- **Visit toast:** appears when a logged-in user opens the site with unseen chapters.

### Admin charts
- SVG donut: scraped vs manual vs missing covers.
- Latest run bars: `inserted`, `updated`, `skipped`.
- Why SVG: the donut is small and static, so no chart library is needed.

## Not Built Yet

- Manual Add Series form is disabled until the v2 staging table exists.