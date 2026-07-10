# AI crawler access — the foundation of GEO

**To be CITED by an AI engine, that engine's crawler must be allowed to read your
site.** Blocking them = invisibility in AI answers.

## Current status: ✅ already open
Your live robots.txt ends with the Yoast block:
```
User-agent: *
Disallow:
```
An empty `Disallow:` means **everything is allowed**, including all AI crawlers.
So you are NOT blocking anyone today — good. No urgent action.

## Optional: make the allow explicit (reassurance, not required)
Some teams like to name the AI bots explicitly so it's documented and obvious.
If you want that, add this block to robots.txt (Yoast → Tools → File editor, or
Kinsta). It's purely declarative — it doesn't grant anything the current rules
don't already allow.

```
# --- AI / LLM crawlers: explicitly allowed (GEO) ---
User-agent: GPTBot
Allow: /

User-agent: OAI-SearchBot
Allow: /

User-agent: ChatGPT-User
Allow: /

User-agent: PerplexityBot
Allow: /

User-agent: ClaudeBot
Allow: /

User-agent: Claude-Web
Allow: /

User-agent: Google-Extended
Allow: /

User-agent: Applebot-Extended
Allow: /

User-agent: CCBot
Allow: /
# --- end AI crawlers ---
```

## What each bot feeds
| Crawler | Powers |
|---|---|
| GPTBot / OAI-SearchBot / ChatGPT-User | ChatGPT + ChatGPT Search citations |
| PerplexityBot | Perplexity answers |
| ClaudeBot / Claude-Web | Claude |
| Google-Extended | Google Gemini / AI Overviews training |
| Applebot-Extended | Apple Intelligence / Siri |
| CCBot | Common Crawl (feeds many open models) |

## ⚠️ Business decision
Allowing these is what MAKES citation possible. The only reason to block is if
you don't want your content used for AI training — but for a business that WANTS
to be recommended by AI, keep them allowed (as you are now).
