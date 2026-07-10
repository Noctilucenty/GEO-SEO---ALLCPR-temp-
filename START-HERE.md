# AllCPR — START HERE: full SEO + GEO checklist

One ordered to-do list. Tick down top to bottom. Everything on the website is
done on **Kinsta Staging first**, then pushed to Live. Off-site items (Google,
Bing, reviews) happen outside WordPress.

All referenced files are in this folder (`/allcpr/seo/` and `/allcpr/geo/`).

**Status:** ⏳ waiting on team approval before applying. Deliverables are ready.

---

## PHASE 0 — Setup (once)
- [ ] Kinsta dashboard → AllCPR site → **create/refresh Staging** (clones Live).
- [ ] Do everything below on **staging** until Phase 6.

## PHASE 1 — Security (do first, ~30 min)
- [ ] Plugins → **WP File Manager** → Deactivate → **Delete** (critical vuln; you have SFTP instead).
- [ ] Update: **WPForms Lite, Yoast, WP Rocket, WP Mail SMTP**.
- [ ] Users → review the two flagged administrator accounts (names in the private security report); remove/downgrade if not needed.
- [ ] Revoke any temporary-login links (temporary-login plugin settings).
- [ ] **Test:** book a class → CartFlows checkout → confirm payment completes. Booking must still work.

## PHASE 2 — Schema (Code Snippets plugin, ~15 min)
For each: **Snippets → Add New** → paste code below `<?php` → **Run everywhere** → **Save & Activate**.
- [ ] Add socials to `sameAs` in `seo/01-organization-schema.php`, then paste it.
- [ ] Paste `seo/02-course-schema.php`.
- [ ] Paste `seo/03-faq-schema.php`.

## PHASE 3 — Content fixes (Elementor, ~45 min)
- [ ] Add visible FAQ to homepage (`seo/05-visible-faq-elementor.md`) — Accordion widget, 6 Q&As. (Required for file 03.)
- [ ] Homepage H1: keep ONE H1, change the other 8 heading widgets to H2/H3 (widget → Advanced → HTML Tag).

## PHASE 4 — URL cleanup (Redirection plugin, ~30–45 min)
- [ ] Work through `seo/04-redirects-audit.md`.
- [ ] For each `…2` page: open it + the clean twin. Same address → 301 redirect the `2` version. Different location → rename its slug instead.
- [ ] Fix typo slugs: `/wiston-salem/` → `winston-salem`, `/pittsburg/` → verify Pittsburgh vs Pittsburg. Rename + 301.

## PHASE 5 — Validate (on staging, ~10 min)
- [ ] Google Rich Results Test (https://search.google.com/test/rich-results): test staging homepage (Organization + FAQ) + a course product URL (Course). No errors.
- [ ] validator.schema.org as second check.
- [ ] View page source → confirm the `<script type="application/ld+json">` blocks appear.

## PHASE 6 — Go live
- [ ] Kinsta → Staging → **Push to Live**.
- [ ] Re-crawl in Google Search Console.

## PHASE 7 — GEO on-site (after go-live)
- [ ] Upload `geo/02-llms.txt` to site root via SFTP → live at `allcpr.org/llms.txt`.
- [ ] (Optional) add explicit AI-crawler allowlist from `geo/01-ai-crawlers-robots.md`.
- [ ] Publish answer-first pages from `geo/03-answer-first-content.md`:
  - [ ] `/red-cross-vs-aha/`
  - [ ] `/is-bls-the-same-as-cpr/`
  - [ ] `/how-long-does-cpr-certification-last/`
  - [ ] Apply the city-page answer-first pattern to top city pages.

## PHASE 8 — Off-site (ongoing, start this week — NOT in WordPress)
- [ ] Google Business Profile per top 5–10 cities (`seo/06-google-business-profile-checklist.md`). Link each to its city page (e.g. `/tampa/`), not the homepage.
- [ ] Bing Places + Apple Business Connect (same NAP).
- [ ] Yelp profile.
- [ ] Start a **reviews engine** — ask every student for a Google review.
- [ ] Pursue "best CPR class in [city]" roundup inclusions (`geo/04-geo-offsite-playbook.md`).

## PHASE 9 — Measure (monthly)
- [ ] Ask ChatGPT / Perplexity / Google AI Overviews: "Where can I get CPR certified in [city]?" — is AllCPR named + correct?
- [ ] Analytics: watch referral traffic from chat.openai.com, perplexity.ai, gemini.google.com.
- [ ] Google Alert for "AllCPR".

---

### Quick reference: where each thing goes
| Tool | Used for |
|---|---|
| Code Snippets plugin | The 3 schema `.php` files (paste) |
| Elementor | Visible FAQ, H1 fix, new GEO content pages |
| Redirection plugin | Duplicate/typo URL 301s |
| Kinsta SFTP | Upload `llms.txt` to `/public/` |
| Yoast (Tools→File editor) | Optional robots.txt allowlist |
| Google / Bing / Apple / Yelp | Off-site profiles + reviews |

### The one rule
Website changes → **Staging → validate → Push to Live.** Never edit Live directly.
