# SEO plan: United States first, then the UK and other Amazon countries

22 December 2026, for xpertva.com

## The short version

1. **The US already sees you. It doesn't click, because you rank around page 4.** More US content helps, but moving the pages you have up to page 1 matters more.
2. **Make the whole site clearly American.** Don't build a separate "US section": the US is your main market, so your main pages should be the US pages.
3. **Build one strong UK page,** then one page for sellers expanding abroad. Don't copy the site for each country.
4. **Reviews and links from US websites are your weakest point.** Content alone won't fix that.

## Where you are now

Search Console, 90 days to 8 December 2026, all searches:

| Country | Impressions | Share | Clicks | Share | Average position |
|---|---|---|---|---|---|
| United States | 1,709 | 56% | 4 | 9% | 37 |
| India | 238 | 8% | 1 | 2% | 53 |
| Pakistan | 166 | 5% | 34 | 79% | 12 |
| United Kingdom | not in the rows I kept | – | 0 | 0% | – |
| **All countries** | **3,075** | | **43** | | **34** |

- **Your 59% Pakistan and 18% US figures look like clicks, not impressions.** I couldn't confirm it, because Search Console currently refuses the saved sign-in. If they are clicks, the US share has doubled from 9%, though the numbers are too small to be sure.
- **Pakistan's clicks are probably staff and people who know you.** 32 of the 43 clicks were searches for "xpertva". They do no harm, so don't block or hide from Pakistan.
- **The number to watch is US clicks from searches that don't include "xpertva".** It was 4 or fewer in 90 days.

## What tells Google which country you serve

Google's guide names these signals: the domain, hreflang tags, server location, local addresses and phone numbers, local language and currency, links from local sites, and your Business Profile. It ignores geo meta tags. ([Google](https://developers.google.com/search/docs/specialty/international/managing-multi-regional-sites))

| Signal | Now | Change |
|---|---|---|
| Address and phone | Englishtown NJ and a 732 number in the footer and contact page | Good. Also show the phone and Eastern hours on the service pages |
| Page text | The home page mentions the US twice, the virtual assistant page once | Say who you work for: "US brands selling on Amazon.com" |
| Company schema | `areaServed` is "Worldwide" on every page | List the US first, then the other countries you really serve |
| Proof | All your case studies are US accounts, but the pages hardly say so | Label them "US Amazon account" next to the figures |
| Links from US sites | About 42 genuine linking sites; Domain Rating 1.2 (Ahrefs, 5 December) | Step 4 below |
| Reviews | Clutch and Trustpilot profiles exist, with no reviews | Step 4 below |
| Google Business Profile | I haven't confirmed one exists | Step 4 below |

---

## Step 1: Publish what is already written (this week)

Nine finished posts are not live. For example, `/blog/how-to-reinstate-a-deactivated-amazon-asin` still returns 404. The new service pages are live, but today's fixes are not.

Follow [DEPLOY-2026-12-22.md](DEPLOY-2026-12-22.md). Nothing below matters as much as this.

## Step 2: Make the site American (week 1–2, code)

- `areaServed`: United States first, then the countries you confirm.
- Home, `/services/amazon`, PPC and virtual assistant pages: name the US in the opening text and in one heading, where it reads naturally.
- A short "Working with US sellers" block on service pages: New Jersey address, phone, Monday to Friday 9 to 6 Eastern, prices in US dollars.
- Label the case studies and ad screenshots as US accounts.
- New Jersey: one section on the contact page. "amazon ppc management nj" had 17 impressions, so it deserves a mention but not a set of city pages.

`/services/amazon` stays the page for "Amazon agency USA" searches. A second US page would compete with it.

## Step 3: Content for US sellers (weeks 2–9, one post a week)

These are current US problems, and each post supports a service you sell.

| # | Post | Why now | Supports |
|---|---|---|---|
| 1 | Amazon's 75-character title rule: how to rewrite your titles | In force since 27 July 2026; Amazon's AI rewrites titles left too long. **Your site doesn't mention it** ([Amazon](https://sellercentral.amazon.com/seller-forums/discussions/t/33f0a42a-17f1-46ef-b110-ba7512a3c881)) | Listing optimization |
| 2 | Prepaid return labels for seller-fulfilled orders | Reported to start 18 December 2026 | Store management |
| 3 | Amazon's $1M insurance rule: who needs it, what to upload | Extended on 2 November 2026 ([PPC Land](https://ppc.land/amazon-forces-1m-cover-on-small-safety-category-sellers-from-november-2/)) | Account health |
| 4 | Amazon PPC agency pricing in the US | "amazon ppc agency pricing" is a Google suggestion | PPC |
| 5 | FBA prep after Amazon stopped offering it | Reported to have ended 1 January 2026 | Store management |
| 6 | Section 3 suspensions explained | "suspended section 3" is a Google suggestion. Only if you take appeals | Account health |
| 7 | How to choose an Amazon agency: 12 questions to ask | Buyers comparing agencies | Amazon services |
| 8 | What two US ad accounts did in Q4 2026 | Your own data. Nobody else has it, so it can earn links | PPC |

**Check posts 2, 3 and 5 in Seller Central before writing.** I found those dates in trade press, not on Amazon's own pages. Post 1 is confirmed by Amazon.

Update the listing optimization page with the 75-character rule at the same time. That page also states "$150 to $600 per listing" and "2 to 4 weeks" with no source; source them or remove them.

## Step 4: US reviews and links (start now, never stops)

This is the slowest part and probably the most important one.

1. **Reviews:** ask five real US clients to review you on Clutch, then Trustpilot. Never write or pay for one.
2. **US directories:** complete the Clutch profile, and add Semrush Agencies and DesignRush. All three have a New Jersey list, and they fill most of the results for "Amazon PPC agency New Jersey".
3. **Amazon's Service Provider Network:** apply. Sellers look for agencies there.
4. **Google Business Profile:** only if the New Jersey address is a real, staffed location. Google doesn't accept virtual offices or mailboxes. ([rules](https://support.google.com/business/answer/3038177))
5. **Guest posts and podcasts:** two pitches a week from `guest-post-pitch-emails.md`, US sites first. Offer post 8.
6. **Same facts everywhere:** the audit read different founding years on LinkedIn, Clutch and Trustpilot. Make them all 2011.

## Step 5: United Kingdom (weeks 6–10)

**One page: `/services/amazon/uk`, "Amazon Agency UK: Account Management for Amazon.co.uk Sellers".** "amazon agency uk", "best amazon agency uk", "amazon ppc agency uk" and "amazon fba agency uk" are all Google suggestions.

It must be about the UK, not a copy with the country swapped:
- Amazon.co.uk listings: British spelling, metric sizes, prices shown with VAT.
- VAT in plain words. UK sellers register above £90,000 turnover, and different rules apply to sellers based abroad ([GOV.UK](https://www.gov.uk/register-for-vat)). Say you don't give tax advice.
- Your UK working hours.
- **A real Amazon.co.uk account you have run.** Without one, wait. UK agencies will out-prove you.

Two supporting posts: "How to sell on Amazon UK from the US" (it also brings US sellers) and "Amazon UK and US listings: what to change".

## Step 6: Other Amazon countries (month 4 onwards)

Amazon lists [23 stores](https://developer-docs.amazon.com/sp-api/docs/seller-central-urls). Take them in this order:

| Order | Countries | Why | What to build |
|---|---|---|---|
| 1 | Canada, Mexico | A US account already covers them, plus Brazil ([Amazon](https://sell.amazon.com/global-selling/usa-to-international)), so it's an easy sale to US clients | One page: "Expand from Amazon US to Canada, Mexico and the UK" |
| 2 | UAE, Australia | English works | One page each, only with a client there |
| 3 | Germany, France, Italy, Spain | People search in their own language ("amazon agentur") | Nothing until a native speaker can write and answer clients |
| – | The rest | No sign of demand for you yet | Nothing |

---

## Don't do these

- **A page for every US state or city.** Google's spam policy names pages "targeted at specific regions or cities that funnel users to one page". ([policy](https://developers.google.com/search/docs/essentials/spam-policies))
- **A copied UK or Canadian version of the site.** It splits your ranking strength. You don't need hreflang tags unless you build matching pages for two countries.
- **Redirecting visitors by location, or blocking Pakistan.** Google advises against changing content by IP address.
- **Buying links.** You already have a spam-link problem.
- **Implying the team is in the US if it isn't.** If a US company has operators abroad, say so plainly. US buyers will ask.

## Goals

These are targets I chose, not forecasts. Count from the day Step 1 is live.

| US only, searches without "xpertva" | Now | 3 months | 6 months |
|---|---|---|---|
| Clicks a month | 1–2 at most | 15 | 50 |
| Average position (all US searches) | 37 | 25 | 15 |
| Service pages on page 1 or 2 | not measured by country | 2 (ASIN reinstatement first) | 5 |
| Genuine client reviews | 0 | 5 | 12 |
| New links from real US sites | – | 6 | 15 |

**If US positions haven't moved after 12 weeks,** the pages aren't the problem, the links are. Stop writing weekly and put that time into Step 4.

**How to check, monthly:** Search Console → Performance → last 28 days → add filter Country = United States → add filter Query "not containing" xpertva → tick Average position.

## What I need from you

1. **Which countries have you really run accounts in?** The listing page claims the US, UK, Canada, Mexico, Germany, France, Italy, Spain and the UAE. All the proof I've seen is US.
2. **Is the Englishtown address a staffed office?** This decides the Business Profile.
3. **Do you take one-off suspension appeals?** Two pages currently say no.
4. **Can you name five US clients to ask for a review?**
5. **Access:** sign in to Search Console again so I can see fresh numbers by country.
