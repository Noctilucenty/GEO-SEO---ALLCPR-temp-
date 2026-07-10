# AllCPR — GEO & SEO Implementation Pack

**For:** Jonathan (allcpr.org website owner)
**Site:** allcpr.org (WordPress on Kinsta — Elementor + WooCommerce + Appointments + CartFlows)

This repo contains everything needed to apply a round of SEO and GEO
(Generative Engine Optimization — being cited by ChatGPT / Perplexity / Google AI
Overviews) improvements. **Nothing here requires changing the theme or touching
the booking/checkout system.** Most changes are pasted into existing plugins.

---

## 👉 Start here
Open **[START-HERE.md](START-HERE.md)** — one ordered checklist, top to bottom,
across security → schema → content → URLs → validate → go live → GEO → off-site.

## The golden rule
Do all website changes on a **Kinsta Staging** environment first, test that
booking + checkout still work, then **Push to Live**. Never edit Live directly.

---

## What's in here

### `/seo` — apply inside WordPress (paste, no file upload)
| File | Purpose | Where it goes |
|---|---|---|
| `01-organization-schema.php` | Site-wide Organization structured data | Code Snippets plugin |
| `02-course-schema.php` | Auto Course schema on all CPR/BLS products | Code Snippets plugin |
| `03-faq-schema.php` | Homepage FAQ structured data | Code Snippets plugin |
| `04-redirects-audit.md` | Fix 21 duplicate + 2 typo city URLs | Redirection plugin |
| `05-visible-faq-elementor.md` | Visible FAQ block (pairs with 03) | Elementor |
| `06-google-business-profile-checklist.md` | Google Business Profile per location | Off-site |
| `README.md` | SEO section notes + validation | — |

### `/geo` — AI answer-engine optimization
| File | Purpose | Where it goes |
|---|---|---|
| `01-ai-crawlers-robots.md` | AI crawler access (already open — optional) | robots.txt |
| `02-llms.txt` | Rename to `llms.txt`, upload to site root | Kinsta SFTP → `/public/` |
| `03-answer-first-content.md` | Ready-to-publish answer-first + comparison pages | Elementor (new pages) |
| `04-geo-offsite-playbook.md` | Off-site citations, reviews, measurement | Off-site |

---

## How to paste a schema snippet (the `.php` files)
1. WordPress admin → **Snippets → Add New** (Code Snippets plugin, already installed).
2. Copy the code from the file **starting after the `<?php` line**.
3. Set **Run everywhere** → **Save Changes and Activate**.
4. Validate at https://search.google.com/test/rich-results.

## Notes
- `seo/01-organization-schema.php` has a `sameAs` TODO — add the Facebook /
  Instagram / LinkedIn URLs before pasting.
- `seo/03` (FAQ schema) requires `seo/05` (visible FAQ) to be on the same page —
  Google requires the answers to be visible.
- A separate **security report** (plugin updates + one critical plugin to remove)
  was shared privately — do the security phase in START-HERE first.

_Questions on any step: check the file's own notes, or ask._
