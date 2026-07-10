# AllCPR — GEO/SEO changes (paste-ready, no file upload needed)

Everything here is applied **inside WordPress admin** — nothing gets uploaded as
a file. Do it on **Kinsta Staging first**, verify, then push Staging → Live.

## Order of operations

### 1. Schema (Code Snippets plugin — already installed)
For each file: `Snippets → Add New` → paste the code (everything after `<?php`)
→ **Run everywhere** → **Save Changes and Activate**.

| File | What it adds | Notes |
|---|---|---|
| `01-organization-schema.php` | Site-wide Organization / EducationalOrganization | Add Facebook/IG/LinkedIn URLs in the `sameAs` TODO |
| `02-course-schema.php` | Course schema on every CPR/BLS/First-Aid product | Automatic, scales to all city products |
| `03-faq-schema.php` | FAQ schema on homepage | ALSO add the same Q&As as a visible FAQ section in Elementor |

### 2. Redirects & typo fixes (Redirection plugin — already installed)
Follow `04-redirects-audit.md`. **Verify each pair before redirecting** (some
may be separate real locations).

### 3. H1 fix (Elementor — no plugin/code)
Homepage currently has **9 `<h1>` tags**. Keep ONE (the main hero:
"Get CPR & BLS Certified — Fast, Simple, Nationwide"); change the others to
`H2`/`H3` in each Elementor Heading widget → Advanced → HTML Tag. Repeat on any
template with multiple H1s.

## Validate after applying (on staging)
1. **Google Rich Results Test** — https://search.google.com/test/rich-results
   → paste a product URL (Course) and the homepage (Organization + FAQ).
2. **Schema Markup Validator** — https://validator.schema.org/
3. View page source → confirm the `<script type="application/ld+json">` blocks appear.
4. Re-crawl in Google Search Console once live.

## Then push to Live
Kinsta dashboard → Staging environment → **Push to Live**.
