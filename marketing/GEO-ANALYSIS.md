# GEO Analysis: xpertva.com

*AI search readiness (Google AI Overviews and AI Mode, ChatGPT Search, Perplexity, Claude, Bing Copilot), 5 December 2026*

Google's own guidance is that optimising for generative AI search "is still SEO". Everything below is SEO fundamentals applied to AI answer surfaces, not a separate discipline.

---

## 1. GEO Readiness Score: 60 / 100

This is a heuristic checklist score, not a predicted citation rate.

| Category | Weight | Score | Why |
|---|---|---|---|
| Citability | 25% | 68 | Service pages open with a plain definition and specific facts; case files carry unique numbers. Blog posts and the homepage bury the answer. |
| Structural readability | 20% | 70 | Service pages have question headings, FAQs and tables. Blog posts have only about 5 headings each and no tables. |
| Multi-modal | 15% | 45 | Screenshots and one client video. No tool, calculator or YouTube content. |
| Authority and brand | 20% | 30 | No author bylines live on posts, no visible update dates on service or case pages, almost no off-site brand presence, and directory profiles that contradict the site. |
| Technical access | 20% | 80 | Pages are rendered on the server, robots.txt allows every AI crawler, and the sitemap is clean. `Crawl-delay: 10` slows some crawlers, and Cloudflare's AI bot setting is unverified. |

## 2. Platform readiness (not measured with a visibility tool)

No AI-visibility tool (DataForSEO, SE Ranking, Profound) is connected, so these are readiness judgements, not measured citation rates.

| Platform | Readiness | What it depends on |
|---|---|---|
| Google AI Overviews | Low to medium | Cites pages that already rank. With an Ahrefs Domain Rating of 1.2, few xpertva.com pages rank yet, so links and rankings come first. |
| Google AI Mode | Medium | Draws on a wider pool where freshness and entity authority matter. The service-page definitions and case files suit it. Visible update dates would help. |
| ChatGPT Search | Low | Leans on entity presence (Wikipedia, Reddit, reviews). XpertVA has almost none. |
| Perplexity | Low | Leans heavily on Reddit and community discussion. No XpertVA mentions found. |
| Bing Copilot | Medium | Uses Bing's index. Removing `Crawl-delay` and submitting the sitemap in Bing Webmaster Tools both help directly. |

## 3. AI crawler access

robots.txt has a single `User-agent: *` group that only blocks portal paths, so **every crawler below is allowed by robots.txt**. None has a rule of its own.

**Search citability crawlers** (decide whether a page can be cited):

| Crawler | Governs | robots.txt |
|---|---|---|
| `Googlebot` | Google Search, AI Overviews, AI Mode | Allowed |
| `OAI-SearchBot` | ChatGPT Search citations | Allowed |
| `Claude-SearchBot` | Claude search citations | Allowed |
| `PerplexityBot` | Perplexity search | Allowed |
| `Bingbot` | Bing and Copilot | Allowed, but slowed by `Crawl-delay: 10` |
| `Applebot` | Siri, Spotlight, Safari | Allowed |

**Training crawlers** (model training only; no effect on search citations):

| Crawler | Governs | robots.txt |
|---|---|---|
| `GPTBot` | OpenAI model training | Allowed |
| `ClaudeBot` | Anthropic model training | Allowed |
| `Google-Extended` | Gemini and Vertex training and grounding (not Google Search) | Allowed |
| `CCBot` | Common Crawl training data | Allowed |
| `Applebot-Extended` | Apple Intelligence training opt-out | Allowed |

**Two checks robots.txt can't answer:**

- **Cloudflare (needs checking).** The domain moved to a new Cloudflare account this week. New Cloudflare zones can block AI crawlers at the firewall, whatever robots.txt says. Check **AI Crawl Control** (or Security → Bots) in the new account: `OAI-SearchBot`, `Claude-SearchBot`, `PerplexityBot`, `Googlebot` and `Bingbot` should be allowed. Training bots are a licensing choice.
- **SiteGround bot protection (now passing).** Earlier this month, non-browser requests got a 202 challenge page instead of content. Today a plain request gets the full page (200, about 55 KB of HTML). Re-test after any SiteGround security change.

## 4. llms.txt status

**Missing (404).** It carries no weight in this score. Google says it neither helps nor hurts Search, and no major AI provider has confirmed using it. If you want one for non-Google tools anyway, this is enough:

```
# XpertVA
> Amazon, Shopify, Walmart and eBay account management for eCommerce brands, run by in-house operators since 2011. Englishtown, New Jersey.

## Services
- [Amazon virtual assistant services](https://xpertva.com/services/amazon-virtual-assistant): a dedicated Amazon VA trained on Seller Central
- [Amazon account management](https://xpertva.com/services/amazon/account-management): account health, cases, appeals, reimbursements
- [Amazon PPC management](https://xpertva.com/services/amazon/ppc-management): Sponsored Products, Brands and Display
- [Amazon listing optimization](https://xpertva.com/services/amazon/listing-optimization)
- [Walmart marketplace management](https://xpertva.com/services/walmart)

## Proof
- [Amazon case files](https://xpertva.com/work/amazon-cases): nine Seller Central cases with Amazon's replies
- [Case studies](https://xpertva.com/work)

## Contact
- https://xpertva.com/contact · hello@xpertva.com · +1 732 490 6272
```

## 5. Brand mention analysis

| Platform | Found | Note |
|---|---|---|
| Wikipedia or Wikidata | No | Not realistic yet. Notability needs independent press coverage first. |
| Reddit | No mentions found | Perplexity and ChatGPT draw heavily on Reddit. |
| YouTube | Channel exists (2 videos at the 23 Nov audit) | YouTube mentions correlate most strongly with AI visibility in Ahrefs' 2025 brand study. |
| LinkedIn | Company page linked in schema | No articles or posts found in search |
| Trustpilot | Profile with **0 reviews** | [trustpilot.com/review/xpertva.com](https://www.trustpilot.com/review/xpertva.com) |
| GoodFirms | Profile exists | [goodfirms.co/company/xpertva](https://www.goodfirms.co/company/xpertva) |
| UpCity | Profile exists, **no reviews** | [upcity.com/profiles/xpertva](https://upcity.com/profiles/xpertva) |
| Krowdbase | Profile exists | [krowdbase.com/service/xpertva](https://www.krowdbase.com/service/xpertva) says "established 2011, 250–999 employees". The founding year now matches the site (corrected to 2011 on 5 Dec). Check the staff count is right. |

**Consistent facts matter for AI search.** AI systems combine facts from several sources about a company, so a wrong figure on one profile can end up in an AI answer. The site said "founded 2017" until 5 December; it now says 2011, matching Krowdbase. Make every directory say the same thing: name, founded 2011, Englishtown NJ, phone and services.

## 6. Passage-level citability

Self-contained answer blocks of roughly 130–170 words are a readability heuristic, not a Google rule. Google says you don't need to chunk content for AI.

**Strong, already quotable:**

- **Service pages.** Each opens with an "In short" or "Quick answer" definition in its first 60 words (Amazon VA, eCommerce VA, Walmart, PPC). The Amazon VA page also has 6 question headings, 8 FAQs and 2 comparison tables.
- **Case files.** The headline, figures and summary sit at the top. For example: "169 units reimbursed, 27 missing units found, 7 damaged units paid for." Specific numbers that appear nowhere else are exactly what answer engines quote.
- **Case study.** "$32,361 in Q1 2024 to $214,036 in Q4 2024" sits in the first sentence.

**Weak:**

- **Homepage.** The first 60 words are a slogan and buttons, with no sentence saying what XpertVA is.
- **Blog posts.** The live versions have about 5 headings, no tables, no byline, and open with scene-setting. For example, "Running an Amazon store involves far more than listing products…" comes before any answer.
- **Case files and service pages** show no "last updated" date anywhere.

## 7. Server-side rendering check

**Pass.** Laravel renders every page on the server. A plain request with no JavaScript returns the complete HTML: about 55 KB for the homepage, with every heading, FAQ and table in the source. Crawlers that don't run JavaScript, like GPTBot and PerplexityBot, see the same content as Googlebot. The animation scripts only add motion. Nothing written on the page depends on them.

## 8. Top 5 highest-impact changes

1. **Confirm Cloudflare isn't blocking AI search crawlers** in the new account (AI Crawl Control). This takes five minutes and decides whether ChatGPT, Claude and Perplexity can read the site at all. *How you'd know it failed:* Cloudflare's Security Events show `OAI-SearchBot` or `PerplexityBot` requests being blocked.
2. **Deploy the blog template and run the Amazon VA import.**
   - Both are already built and committed but not live.
   - They add author bylines with `Person` schema, short keyword-led titles, and the rewritten "What does an Amazon VA do" guide.
   - Then show a visible "Updated [date]" on service pages and case files, matching the date in the schema.

   *Leading indicator:* the posts show "By Ali Zaidi" and the schema author is a `Person`.
3. **Make the entity facts consistent everywhere.** Check the staff count on Krowdbase, then complete GoodFirms, UpCity and Trustpilot with the same facts. Ask 5–10 clients for reviews on Trustpilot or Clutch, and add those profiles to the `sameAs` list.
4. **Give AI engines something to quote from the blog.** Rewrite the opening of the four pillar posts as a direct 40–60 word answer. Turn the H2s into questions, and add one comparison table each. Posts: Amazon VA, PPC, listing optimization, account health.
5. **Build off-site brand mentions where AI engines look:**
   - **YouTube:** a 3–5 minute walkthrough of each case file
   - **Reddit:** genuine, helpful answers in Amazon seller communities, without self-promotion
   - **LinkedIn:** articles from Ali Zaidi's profile
   - the guest posts from the 30-day plan

## 9. Schema recommendations

| Page | Add | Notes |
|---|---|---|
| Blog posts | `Person` author with `url`, `jobTitle` and `sameAs` | Already built and committed. It goes live with the blog template deploy. |
| Case files and case studies | `Article` with `headline`, `author` (Person), `datePublished`, `dateModified`, `image` | Currently only `BreadcrumbList`. Use real dates. |
| Organization (layout) | Extend `sameAs` | Add the YouTube channel, Trustpilot, GoodFirms, UpCity and Clutch (once it has reviews). Only add profiles that exist and match the site's facts. Today the list is just Facebook, Instagram and LinkedIn. |
| Service pages | `dateModified` on the `Service` node, or a `WebPage` with `dateModified` | Pair it with a visible "Updated" date |
| Author bios | `sameAs` with LinkedIn URLs | Fill in `linkedin` in `config/content.php`. The schema picks it up automatically. |

Don't add new `FAQPage` markup for Google. FAQ rich results were retired on 7 May 2026. The existing FAQPage blocks on the six Amazon sub-pages are harmless, so leave them in place. Keep FAQs as visible content.

## 10. Content reformatting suggestions

**Homepage.** Add one plain sentence directly under the H1, before the buttons:

> XpertVA is an eCommerce account management company that runs Amazon, Shopify, Walmart and eBay accounts for brands: listings, advertising, account health and creative, handled by in-house operators since 2011.

**PPC post** (`/blog/amazon-ppc-management-in-2026-…`). Replace the opening with a direct answer:

> To lower ACoS on Amazon, cut spend on search terms that don't convert, move proven terms into exact-match campaigns, and set bids from your break-even ACoS, which equals your profit margin before ad spend. Most accounts see ACoS fall within 30–60 days of a full restructure.

Then turn the H2s into questions, such as "What is a good ACoS on Amazon?" and "How do you calculate break-even ACoS?".

**"What does an Amazon VA do" post.** Running the import replaces it with the rewritten version, which already opens with a direct definition and has question headings and a task table.

**Case files.** Add a one-line "Result" in bold above "The problem". For example:

> **Result:** 169 units reimbursed, 27 found, 7 damaged units paid, on one case.

That puts the most quotable line first.

**Case studies.** Once the client supplies "The challenge" and "What we did", the pages reach about 700–900 words with real narrative. Today they're 372–401 words of figures.

---

## What was checked

- Live requests on 5 December 2026: robots.txt, llms.txt, and the raw server HTML of 12 key pages read without JavaScript (home, five service pages, two blog posts, a case file, a case study, a bio page).
- A search for brand mentions.
- Not measured: actual citation rates in ChatGPT, Perplexity or AI Overviews (that needs an AI-visibility tool), and the Cloudflare AI bot setting (dashboard only).

Sources:
- [Trustpilot – XpertVA](https://www.trustpilot.com/review/xpertva.com)
- [GoodFirms – XpertVA](https://www.goodfirms.co/company/xpertva)
- [UpCity – XpertVA](https://upcity.com/profiles/xpertva)
- [Krowdbase – XpertVA](https://www.krowdbase.com/service/xpertva)
