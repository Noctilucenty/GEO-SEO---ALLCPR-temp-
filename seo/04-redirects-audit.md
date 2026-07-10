# AllCPR — Duplicate / Typo URL Audit & Redirect Plan

Applied via the **Redirection** plugin you already have:
`WordPress Admin → Tools → Redirection → Add new` → Source URL, Target URL, HTTP 301.

⚠️ **Do NOT blindly redirect.** For a 160-location business, some "duplicates"
are actually *different real locations* that were just named lazily. Decide per
row using this rule:

- **Same location, accidental duplicate** → 301 redirect the `…2` version to the
  clean URL (keeps link equity, kills cannibalization).
- **Genuinely different location** → DON'T redirect. Instead rename the slug to
  something descriptive (e.g. `/chicago-downtown/`, `/chicago-ohare/`) and make
  the page content clearly distinct.

Quick way to tell: open both pages. Same address → duplicate. Different address → distinct location.

---

## A. Duplicate pairs — confirm then 301 (default assumption: clean URL is canonical)

| Redirect FROM (source) | Redirect TO (target) | Check first? |
|---|---|---|
| /atlanta2/ | /atlanta/ | verify same address |
| /bloomington2/ | /bloomington/ | verify |
| /charlotte2/ | /charlotte/ | verify |
| /chicago2/ | /chicago/ | ⚠️ 3 Chicago pages — likely multiple locations |
| /chicago3/ | /chicago/ | ⚠️ likely distinct location — rename instead |
| /cincinnati2/ | /cincinnati/ | verify |
| /colorado-springs2/ | /colorado-springs/ | verify |
| /greenville2/ | /greenville/ | verify |
| /houston2/ | /houston/ | verify |
| /jacksonville2/ | /jacksonville/ | verify |
| /kansas-city2/ | /kansas-city/ | verify |
| /las-vegas2/ | /las-vegas/ | ⚠️ verify — Vegas may have 2 sites |
| /las-vegas/arc2/ | /las-vegas/arc/ | verify |
| /memphis2/ | /memphis/ | verify |
| /portsmouth/arc2/ | /portsmouth/arc/ | verify |
| /raleigh2/ | /raleigh/ | verify |
| /sacramento2/ | /sacramento/ | verify |
| /san-francisco2/ | /san-francisco/ | verify |
| /seattle2/ | /seattle/ | verify |
| /tampa2/ | /tampa/ | verify |
| /virginia-beach/arc2/ | /virginia-beach/arc/ | verify |

## B. Typo slugs — RENAME the page, then 301 the old slug

These are misspelled URLs. Fix the slug in the page editor (Elementor/WordPress
"Permalink") to the correct spelling, then add a 301 from the old typo so no
existing links/rankings break.

| Current (typo) | Correct slug | Action |
|---|---|---|
| /wiston-salem/ | /winston-salem/ | Rename slug → then 301 /wiston-salem/ → /winston-salem/ |
| /pittsburg/ | /pittsburgh/ | ⚠️ Verify city: Pittsburgh PA (add "h") vs Pittsburg CA/KS (no "h"). If it's PA, rename + 301. |

---

## Why this matters for SEO/GEO
- **Kills keyword cannibalization** — two pages targeting "CPR class in Tampa"
  split ranking signals; consolidating to one makes it rank stronger.
- **Clean, correct URLs** are easier for Google *and* AI engines to map to
  "CPR class in [city]" intent.
- **301 (not 404/delete)** preserves the SEO value the old page already earned.
