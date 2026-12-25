<?php

/*
|--------------------------------------------------------------------------
| Blog <-> service page linking
|--------------------------------------------------------------------------
|
| The 2026-11 SEO audit found blog posts competing with the service pages
| they should support: the PPC post against /services/amazon/ppc-management,
| the listing post against its service page, and so on. Google had two URLs
| answering one query and could not tell which to rank.
|
| The fix is a clear division of labor. Posts answer the how-to question
| and hand the reader on to the service; the service page sells and points
| back to the post for the background. This file is the single map both
| sides read, so the link always goes in both directions.
|
*/

return [

    // Every service page a post can hand off to. Keyed by route name.
    'services' => [
        'services.amazon' => [
            'label' => 'Amazon account management',
            'pitch' => 'We run Amazon accounts day to day: listings, advertising, account health and inventory, handled by one named operator.',
        ],
        'services.amazon.ppc-management' => [
            'label' => 'Amazon PPC management',
            'pitch' => 'Rather have someone run the campaigns? We build, bid and prune Sponsored Products, Brands and Display against your break-even ACoS.',
        ],
        'services.amazon.listing-optimization' => [
            'label' => 'Amazon listing optimization',
            'pitch' => 'We rewrite titles, bullets, backend terms and images from keyword research, then track rank and conversion after the change.',
        ],
        'services.amazon.a-plus-storefront' => [
            'label' => 'Amazon A+ Content and Storefront design',
            'pitch' => 'A+ modules, Brand Story and multi-page Amazon Stores, designed for a phone screen first and tested where your brand is eligible.',
        ],
        'services.amazon.brand-protection' => [
            'label' => 'Amazon brand protection',
            'pitch' => 'Hijacker removal, counterfeit reports and MAP enforcement through Brand Registry, with a monthly record of what was filed.',
        ],
        'services.amazon.asin-reinstatement' => [
            'label' => 'Amazon ASIN reinstatement',
            'pitch' => 'ASIN taken down? We find the reason in Account Health, fix the listing, and file the appeal or Plan of Action until it sells again.',
        ],
        'services.amazon.store-setup' => [
            'label' => 'Amazon store setup',
            'pitch' => 'Opening on Amazon? We set up the seller account, Brand Registry, first listings, FBA and your Amazon Store in the right order.',
        ],
        'services.amazon.product-listing' => [
            'label' => 'Amazon product listing services',
            'pitch' => 'New products or a whole catalog to add? We create the listings, build the variations and clear every upload error.',
        ],
        'services.amazon.vendor-central' => [
            'label' => 'Amazon Vendor Central management',
            'pitch' => 'Selling to Amazon as a 1P vendor? We confirm POs, dispute chargebacks, fix detail pages and run your vendor advertising.',
        ],
        'services.amazon.account-management' => [
            'label' => 'Amazon account health management',
            'pitch' => 'We watch account health daily, handle cases and appeals, and fix listing errors before they turn into suspensions.',
        ],
        'services.amazon-ops' => [
            'label' => 'Amazon store management',
            'pitch' => 'We run your Amazon store every day: stock, FBA shipments, cases, pricing and reimbursements, handled by an operator who knows your catalog.',
        ],
        'services.amazon-va' => [
            'label' => 'Amazon virtual assistant services',
            'pitch' => 'Hire a dedicated Amazon VA who already knows Seller Central: listings, buyer messages, FBA shipments, cases and weekly reporting.',
        ],
        'services.va' => [
            'label' => 'eCommerce virtual assistants',
            'pitch' => 'Hire a trained eCommerce virtual assistant who already knows Seller Central, Shopify and the marketplace tools you use.',
        ],
        'services.web-dev' => [
            'label' => 'eCommerce website development',
            'pitch' => 'Shopify, WooCommerce and custom builds, scoped in writing before any work starts.',
        ],
        'services.design' => [
            'label' => 'Design and development',
            'pitch' => 'Brand, product and interface design for eCommerce teams, delivered by the people who build it.',
        ],
        'services.marketing' => [
            'label' => 'eCommerce marketing',
            'pitch' => 'Paid search, paid social and marketplace advertising measured on blended acquisition cost.',
        ],
    ],

    // Which service each post supports. Keyed by blog slug.
    'post_service' => [
        'amazon-ppc-management-in-2026-how-to-lower-acos-and-scale-profitably' => 'services.amazon.ppc-management',
        'amazon-listing-optimization-in-2026-how-to-rank-higher-and-convert-more-shoppers' => 'services.amazon.listing-optimization',
        'amazon-75-character-title-limit' => 'services.amazon.listing-optimization',
        // A how-to-list guide is about creating listings, so it supports the product listing page.
        'how-to-list-items-on-amazon-a-step-by-step-guide-for-sellers' => 'services.amazon.product-listing',
        'how-to-create-an-amazon-variation-family' => 'services.amazon.product-listing',
        'why-amazon-account-management-can-make-or-break-your-store-and-how-xpertva-handles-it-for-you' => 'services.amazon.account-management',
        // Amazon VA cluster (from the keyword brief, 2026-11-25). The service
        // page targets "amazon virtual assistant services"; these three take
        // the informational and hiring questions and hand off to it.
        'what-does-an-amazon-virtual-assistant-do-a-complete-guide-for-sellers' => 'services.amazon-va',
        'how-to-choose-the-right-amazon-virtual-assistant-service-in-2026' => 'services.amazon-va',
        'amazon-virtual-assistant-job-description' => 'services.amazon-va',
        'virtual-assistant-cost-in-2026-offshore-va-vs-in-house-hire' => 'services.va',
        'what-is-the-amazon-forecast-algorithm-a-sellers-guide-to-predicting-demand' => 'services.amazon-ops',
        'what-is-an-amazon-product-manager-roles-responsibilities-and-importance' => 'services.amazon-ops',
        'the-ultimate-guide-to-successfully-launching-your-product-on-amazon' => 'services.amazon',
        'unveiling-success-the-ultimate-guide-to-selecting-profitable-products-on-amazon-fba' => 'services.amazon',
        '35-high-demand-and-trending-products-to-sell-online-in-2026' => 'services.amazon',
        'how-much-does-ecommerce-website-development-cost-in-2026-a-complete-breakdown' => 'services.web-dev',
        'how-long-does-it-take-to-build-design-a-website-in-usa' => 'services.web-dev',
        'graphic-designing-service-making-a-name-graphically' => 'services.design',
        'social-media-management-for-ecommerce-brands-a-practical-guide-for-2026' => 'services.marketing',
        // Google and Facebook ads, not Amazon, so it supports the marketing page.
        'what-i-learned-about-ppc-management-the-hard-way' => 'services.marketing',
        // Keyword cluster (15 Dec 2026): one post per landing page.
        'how-to-reinstate-a-deactivated-amazon-asin' => 'services.amazon.asin-reinstatement',
        'amazon-store-setup-checklist' => 'services.amazon.store-setup',
        'amazon-vendor-central-vs-seller-central' => 'services.amazon.vendor-central',
        'how-to-remove-hijackers-on-amazon' => 'services.amazon.brand-protection',
        'amazon-store-management-checklist' => 'services.amazon-ops',
        'how-to-list-products-on-walmart-marketplace' => 'services.walmart',
        'ebay-store-management-checklist' => 'services.ebay',
        'shopify-store-management-checklist' => 'services.shopify',
    ],

    /*
    |----------------------------------------------------------------------
    | Merged posts (301)
    |----------------------------------------------------------------------
    |
    | Three thin posts (370-436 words) all answered "should I hire an Amazon
    | virtual assistant" and split whatever authority that topic earned three
    | ways. "10 reasons" is folded into the "what does an Amazon VA do" guide
    | and answers with a 301. It drops out of the blog index, related posts
    | and the sitemap. The row stays in the database; deleting this entry
    | brings it back.
    |
    | "How to choose" was going to be merged too, but the keyword brief gave
    | it a job of its own (hire / agency / best / cheap), so it was rewritten
    | in place instead: database/content/amazon-va-cluster.json.
    |
    */
    'blog_redirects' => [
        '10-reasons-to-hire-an-amazon-virtual-assistant-for-your-fba-business'
            => 'what-does-an-amazon-virtual-assistant-do-a-complete-guide-for-sellers',
    ],

    /*
    |----------------------------------------------------------------------
    | When each service page's content last really changed
    |----------------------------------------------------------------------
    |
    | Shown as "Updated <date>" under the page heading and sent as
    | dateModified in the page's schema (site/updated.blade.php). Taken from
    | the git history of each view, not from file times, which reset on
    | every upload. Change a date only when the page's content changes.
    |
    */
    'page_updated' => [
        'home'                                 => '2026-12-22',
        'team'                                 => '2026-12-09',
        'work'                                 => '2026-12-22',
        'contact'                              => '2026-12-22',
        'services.index'                       => '2026-12-22',
        'privacy-policy'                       => '2026-11-23',
        'services.amazon'                      => '2026-12-22',
        'services.amazon-va'                   => '2026-12-22',
        'services.amazon-ops'                  => '2026-12-15',
        'services.va'                          => '2026-11-25',
        'services.shopify'                     => '2026-11-25',
        'services.walmart'                     => '2026-11-25',
        'services.ebay'                        => '2026-11-25',
        'services.marketing'                   => '2026-11-25',
        'services.web-dev'                     => '2026-11-25',
        'services.content-branding'            => '2026-11-25',
        'services.mobile-app'                  => '2026-11-25',
        'services.design'                      => '2026-11-25',
        'services.amazon.listing-optimization' => '2026-12-22',
        'services.amazon.ppc-management'       => '2026-12-22',
        'services.amazon.seo-keyword-research' => '2026-12-22',
        'services.amazon.a-plus-storefront'    => '2026-12-22',
        'services.amazon.account-management'   => '2026-12-22',
        'services.amazon.brand-protection'     => '2026-12-22',
        'services.amazon.asin-reinstatement'   => '2026-12-22',
        'services.amazon.store-setup'          => '2026-12-22',
        'services.amazon.product-listing'      => '2026-12-22',
        'services.amazon.vendor-central'       => '2026-12-15',
    ],

    /*
    |----------------------------------------------------------------------
    | Search titles for posts
    |----------------------------------------------------------------------
    |
    | The <title> tag only, keyword first and at most 50 characters so it
    | stays under 60 once " | XpertVA" is added. The on-page H1 keeps the
    | post's own title from the admin. Posts not listed here fall back to
    | that title. Keyed by slug.
    |
    */
    'seo_titles' => [
        'how-to-create-an-amazon-variation-family' => 'Amazon Variation Family: Parent and Child Setup',
        'amazon-75-character-title-limit' => 'Amazon 75-Character Title Limit: What to Change',
        'how-to-reinstate-a-deactivated-amazon-asin' => 'Amazon ASIN Reinstatement: How to Get It Back',
        'amazon-store-setup-checklist' => 'Amazon Store Setup Checklist for New Sellers',
        'amazon-vendor-central-vs-seller-central' => 'Vendor Central vs Seller Central: Which to Use',
        'how-to-remove-hijackers-on-amazon' => 'How to Remove Hijackers on Amazon',
        'amazon-store-management-checklist' => 'Amazon Store Management Checklist',
        'how-to-list-products-on-walmart-marketplace' => 'How to List Products on Walmart Marketplace',
        'ebay-store-management-checklist' => 'eBay Store Management Checklist',
        'shopify-store-management-checklist' => 'Shopify Store Management Checklist',
        'what-i-learned-about-ppc-management-the-hard-way' => 'PPC Management Services: Tasks, Cost, When to Hire',
        'a-4-step-guide-to-merging-listings-on-amazon-parent-child-variations-duplicate-asins' => 'How to Merge Listings on Amazon in 4 Steps',
        'the-ultimate-guide-to-training-your-amazon-virtual-assistant-for-maximum-efficiency' => 'How to Train an Amazon Virtual Assistant',
        'virtual-assistant-cost-in-2026-offshore-va-vs-in-house-hire' => 'Virtual Assistant Cost 2026: Offshore vs In-House',
        'social-media-management-for-ecommerce-brands-a-practical-guide-for-2026' => 'Social Media Management for eCommerce Brands',
        'how-much-does-ecommerce-website-development-cost-in-2026-a-complete-breakdown' => 'eCommerce Website Development Cost in 2026',
        'amazon-listing-optimization-in-2026-how-to-rank-higher-and-convert-more-shoppers' => 'How to Optimize an Amazon Listing in 2026',
        'amazon-ppc-management-in-2026-how-to-lower-acos-and-scale-profitably' => 'How to Lower ACoS on Amazon: A 2026 Guide',
        '35-high-demand-and-trending-products-to-sell-online-in-2026' => '35 Trending Products to Sell Online in 2026',
        'how-long-does-it-take-to-build-design-a-website-in-usa' => 'How Long Does It Take to Build a Website?',
        'how-to-choose-the-right-amazon-virtual-assistant-service-in-2026' => 'How to Hire an Amazon Virtual Assistant in 2026',
        'what-does-an-amazon-virtual-assistant-do-a-complete-guide-for-sellers' => 'What Does an Amazon Virtual Assistant Do?',
        'amazon-virtual-assistant-job-description' => 'Amazon VA Job Description: Duties and Skills',
        'what-is-the-amazon-forecast-algorithm-a-sellers-guide-to-predicting-demand' => 'Amazon Forecast Algorithm: Predicting Demand',
        'how-to-list-items-on-amazon-a-step-by-step-guide-for-sellers' => 'How to List Items on Amazon: Step-by-Step Guide',
        'what-is-an-amazon-product-manager-roles-responsibilities-and-importance' => 'Amazon Product Manager: Role and Responsibilities',
        'why-amazon-account-management-can-make-or-break-your-store-and-how-xpertva-handles-it-for-you' => 'Amazon Account Health: How to Avoid Suspension',
        'graphic-designing-service-making-a-name-graphically' => 'Graphic Design Services for eCommerce Brands',
        'unveiling-success-the-ultimate-guide-to-selecting-profitable-products-on-amazon-fba' => 'How to Find Profitable Products for Amazon FBA',
        'the-ultimate-guide-to-successfully-launching-your-product-on-amazon' => 'How to Launch a Product on Amazon: Full Guide',
    ],

    /*
    |----------------------------------------------------------------------
    | Authors
    |----------------------------------------------------------------------
    |
    | Only the two people on /team with real portraits. Bios say nothing
    | beyond their role, because nothing else about them has been supplied:
    | add experience, facts and a LinkedIn URL here and the bio page,
    | the byline and the Person schema all pick it up. A null linkedin is
    | simply left out of sameAs.
    |
    | post_author maps blog slug -> author key; anything unlisted gets
    | default_author. The split below is a proposal for the client to
    | confirm: operations and VA topics to the COO, the rest to the founder.
    |
    */
    'authors' => [
        'ali-zaidi' => [
            'name'     => 'Ali Zaidi',
            'role'     => 'Chief Executive Officer and founder',
            'photo'    => 'assets/images/alizaidi.jpeg',
            'linkedin' => 'https://www.linkedin.com/in/ali-zaidi-108135176/',
            'title'    => 'Ali Zaidi, CEO and Founder of XpertVA',
            // Meta description for the profile page; under 155 characters.
            'meta'     => 'Ali Zaidi founded XpertVA in 2011 in Englishtown, New Jersey, and leads its Amazon, Shopify, Walmart and eBay account management as CEO.',
            'bio'      => [
                'Ali Zaidi founded XpertVA in 2011 in Englishtown, New Jersey, and leads the company as Chief Executive Officer.',
                'XpertVA runs marketplace operations for brands selling on Amazon, Shopify, Walmart and eBay: listings, advertising, account health and creative, handled by in-house operators.',
            ],
            // Facts beside the bio: [label, value]. Only what is confirmed.
            'facts'    => [
                ['Role', 'Chief Executive Officer and founder, XpertVA'],
                ['Company founded', '2011, Englishtown, New Jersey'],
                ['Marketplaces', 'Amazon, Shopify, Walmart and eBay'],
            ],
            // Career history: [role, company, years, one line]. The section is
            // hidden while this is empty. Take it from Ali or his own profile.
            'experience' => [],
            // What clients get from the company he leads (same as /team).
            'commitments' => [
                ['Findings before contracts', 'You get the account audit in writing before you commit to anything. If you do not need us yet, we say so.'],
                ['A named operator', 'One person on your account, with a trained backup who knows it. You have both names.'],
                ['Nothing resold', 'Listings, advertising, account health and creative are all handled in house.'],
                ['Reports you can read', 'A weekly note in plain language: what changed, what it cost and what happens next.'],
            ],
            'links'    => [
                ['Amazon account management', 'services.amazon'],
                ['Amazon PPC management', 'services.amazon.ppc-management'],
                ['Amazon virtual assistant services', 'services.amazon-va'],
                ['Case studies and results', 'work'],
            ],
            'knowsAbout' => ['Amazon Seller Central', 'Amazon PPC', 'Amazon listing optimization', 'eCommerce operations'],
            // Sitemap lastmod for the profile page; change it when the bio changes.
            'updated'  => '2026-12-22',
        ],
        'ebraheem-azhar' => [
            'name'     => 'Ebraheem Azhar',
            'role'     => 'Chief Operating Officer',
            'photo'    => 'assets/images/Ebraheem.jpeg',
            'linkedin' => null,
            'meta'     => 'Ebraheem Azhar is Chief Operating Officer at XpertVA, in charge of day-to-day operations on Amazon, Shopify, Walmart and eBay client accounts.',
            'bio'      => [
                'Ebraheem Azhar is Chief Operating Officer at XpertVA.',
                'XpertVA puts one named operator on each client account, with a trained backup, across Amazon, Shopify, Walmart and eBay.',
            ],
            'knowsAbout' => ['Amazon virtual assistants', 'Amazon FBA operations', 'Seller Central account health'],
            'updated'  => '2026-12-09',
        ],
    ],

    'default_author' => 'ali-zaidi',

    'post_author' => [
        // Amazon VA cluster and staffing topics
        'what-does-an-amazon-virtual-assistant-do-a-complete-guide-for-sellers' => 'ebraheem-azhar',
        'how-to-choose-the-right-amazon-virtual-assistant-service-in-2026' => 'ebraheem-azhar',
        'amazon-virtual-assistant-job-description' => 'ebraheem-azhar',
        'the-ultimate-guide-to-training-your-amazon-virtual-assistant-for-maximum-efficiency' => 'ebraheem-azhar',
        'virtual-assistant-cost-in-2026-offshore-va-vs-in-house-hire' => 'ebraheem-azhar',
        'why-amazon-account-management-can-make-or-break-your-store-and-how-xpertva-handles-it-for-you' => 'ebraheem-azhar',
        'what-is-the-amazon-forecast-algorithm-a-sellers-guide-to-predicting-demand' => 'ebraheem-azhar',
        'how-to-reinstate-a-deactivated-amazon-asin' => 'ebraheem-azhar',
        'amazon-store-management-checklist' => 'ebraheem-azhar',
        // Nobody named has reviewed it yet; give it to a person once they have.
        'amazon-75-character-title-limit' => 'team',
        // PPC and listing posts, and everything else, fall to the default
        'amazon-ppc-management-in-2026-how-to-lower-acos-and-scale-profitably' => 'ali-zaidi',
        // Someone else's first-person story, so not credited to Ali. 'team' is
        // not a person: the page shows "By the XpertVA team" and the schema
        // names the company.
        'what-i-learned-about-ppc-management-the-hard-way' => 'team',
        'amazon-listing-optimization-in-2026-how-to-rank-higher-and-convert-more-shoppers' => 'ali-zaidi',
        'how-to-list-items-on-amazon-a-step-by-step-guide-for-sellers' => 'ali-zaidi',
        'a-4-step-guide-to-merging-listings-on-amazon-parent-child-variations-duplicate-asins' => 'ali-zaidi',
    ],

    /*
    |----------------------------------------------------------------------
    | Case studies
    |----------------------------------------------------------------------
    |
    | Every figure below was read off a Seller Central sales-dashboard
    | screenshot in public/assets. Nothing is estimated. Brand names stay
    | out, matching the rest of the site.
    |
    | "earliest" and "latest" are the first and last reports we hold, not
    | the start and end of the engagement, because the engagement dates
    | were not supplied. challenge and actions are null until someone fills
    | them in; the page shows those sections only when they are filled. For
    | the $9.2M account the challenge is read straight off its dashboards and
    | the actions were written by XpertVA (2026-12-09).
    |
    */
    'case_studies' => [
        'amazon-brand-9-2-million-in-14-months' => [
            'title'     => 'Amazon Case Study: $9.2M in Sales Over 14 Months',
            'h1'        => '$9.2 million in Amazon sales over fourteen months',
            'summary'   => 'One US Amazon account we manage, from $288K in March 2024 to $909.7K in October 2025, with $9.23M ordered across September 2024 to November 2025.',
            'account'   => 'US Amazon brand, name withheld at the client\'s request',
            'channel'   => 'Amazon US',
            'timeframe' => 'March 2024 to November 2025',
            'related'   => ['services.amazon', 'services.amazon.ppc-management', 'services.amazon.listing-optimization'],
            'cover'     => 'assets/proof/case-year.jpg',
            'headline'  => [
                ['value' => '$9,226,488', 'label' => 'Ordered product sales, Sep 15, 2024 to Nov 15, 2025'],
                ['value' => '54,039', 'label' => 'Order items in the same period'],
                ['value' => '+145%', 'label' => 'Units sold, October 2025 vs October 2024'],
            ],
            'before' => [
                'label'  => 'March 2024',
                'source' => 'assets/case-study-amazon-brand/sales-march-2024.jpg',
                'rows'   => [
                    ['Ordered product sales', '$288,423.84'],
                    ['Order items', '1,762'],
                    ['Units ordered', '2,950'],
                ],
            ],
            'after' => [
                'label'  => 'October 2025',
                'source' => null,
                'rows'   => [
                    ['Ordered product sales', '$909.7K (+26% year on year)'],
                    ['Units sold', '10,313 (+145% year on year)'],
                    ['Featured offer (Buy Box) share', '39.6% (+978 basis points year on year)'],
                ],
                'note'   => 'From Amazon\'s Business Performance Insights summary shown on the same dashboard.',
            ],
            'timeline' => [
                ['Jan to Mar 2024', '$976,715.50', '4,308 order items, 7,355 units', 'assets/case-study-amazon-brand/sales-q1-2024.jpg'],
                ['Sep 2024', '$658,138.75', '2,186 order items, 3,544 units', 'assets/case-study-amazon-brand/sales-september-2024.jpg'],
                ['Oct to Dec 2024', '$2,086,577.20', '7,638 order items, 12,585 units', 'assets/case-study-amazon-brand/sales-q4-2024.jpg'],
                ['Sep 15, 2024 to Nov 15, 2025', '$9,226,488.00', '54,039 order items, 85,277 units', 'assets/case-study-amazon-brand/sales-last-quarter-2025.jpg'],
            ],
            'challenge' => [
                'This was already a large account when our first report was taken: $976,715.50 across January to March 2024, and $288,423.84 in March alone. Demand was not the problem. Shoppers were reaching its listings; the account was not winning enough of the sales.',
                'In October 2024 it held the featured offer (the Buy Box) on about 30% of its page views, going by Amazon\'s own year-on-year figures. On listings shared with other sellers, that means most shoppers who landed on the page bought from someone else. Traffic was not going to rescue it either: page views in October 2025 were 9% lower than a year earlier. Growth had to come from turning the visits the account already had into orders.',
            ],
            'actions'   => [
                ['name' => 'Featured offer, ASIN by ASIN', 'desc' => 'We tracked featured offer share for each ASIN and worked out why each one was losing it: price, fulfillment method, stock level or account metrics. Fixes started with the products that carry the most volume.'],
                ['name' => 'Priced to win the sale', 'desc' => 'Prices on the volume products were set to win the featured offer rather than to hold the highest price per unit. Between October 2024 and October 2025 the average selling price fell from $171 to $88 while units sold rose 145%.'],
                ['name' => 'Account health kept clean', 'desc' => 'Order defect, late shipment and cancellation rates were checked every day, because a slip in any of them costs featured offer eligibility across the whole catalog.'],
                ['name' => 'Stock planned for peak', 'desc' => 'FBA inventory was sent in ahead of October to December 2024, the account\'s biggest quarter at $2,086,577.20, so the best sellers stayed in stock when demand was highest.'],
                ['name' => 'Listings and ads aimed at conversion', 'desc' => 'Listings were rewritten for the searches that convert, and Sponsored Products bids were managed against the account\'s break-even ACoS, so existing traffic turned into more orders instead of more spend.'],
            ],
            'published' => '2026-11-26',
            'updated'   => '2026-12-09',
        ],
        'toy-brand-amazon-q4-sales-up-6-6x' => [
            'title'     => 'Amazon Toy Brand Case Study: Q4 Sales 6.6x Q1',
            'h1'        => 'A toy brand\'s Amazon sales: Q4 2024 at 6.6 times Q1',
            'summary'   => 'An Amazon toy brand went from $32,361 in Q1 2024 to $214,036 in Q4 2024. A year later its featured offer share stood at 97.8%, up 96.6 points.',
            'account'   => 'US Amazon toy brand',
            'channel'   => 'Amazon US',
            'timeframe' => 'January 2024 to October 2025',
            'related'   => ['services.amazon', 'services.amazon.account-management', 'services.amazon.ppc-management'],
            'cover'     => 'assets/case-study-toy-brand/sales-q4-2024.png',
            'headline'  => [
                ['value' => '6.6x', 'label' => 'Ordered product sales, Q4 2024 vs Q1 2024'],
                ['value' => '$214,036', 'label' => 'Ordered product sales, October to December 2024'],
                ['value' => '97.8%', 'label' => 'Featured offer share, October 2025 (+96.6 points year on year)'],
            ],
            'before' => [
                'label'  => 'January to March 2024',
                'source' => 'assets/case-study-toy-brand/sales-q1-2024.png',
                'rows'   => [
                    ['Ordered product sales', '$32,361.37'],
                    ['Order items', '189'],
                    ['Units ordered', '243'],
                ],
            ],
            'after' => [
                'label'  => 'October to December 2024',
                'source' => 'assets/case-study-toy-brand/sales-q4-2024.png',
                'rows'   => [
                    ['Ordered product sales', '$214,036.28'],
                    ['Order items', '642'],
                    ['Units ordered', '666'],
                ],
            ],
            'timeline' => [
                ['Jan to Mar 2024', '$32,361.37', '189 order items, 243 units', 'assets/case-study-toy-brand/sales-q1-2024.png'],
                ['Oct to Dec 2024', '$214,036.28', '642 order items, 666 units', 'assets/case-study-toy-brand/sales-q4-2024.png'],
                ['Oct 2025', 'Featured offer 97.8%', '+96.6 percentage points year on year, per Amazon\'s insights summary', null],
            ],
            'challenge' => null,
            'actions'   => null,
            'published' => '2026-11-26',
            'updated'   => '2026-12-22',
        ],
    ],

    /*
    | A third-party review profile (Trustpilot, Clutch, Google). Shown on
    | /work and the case studies once set. Left null until a profile with
    | real reviews exists: linking an empty one hurts more than it helps.
    */
    'review_profile' => null,

    /*
    | Videos, one watch page each at /videos/{slug}.
    |
    | Google only indexes a video found on a page where the video is the main
    | content. The testimonial on the home and team pages sits beside a quote,
    | so Search Console reports it as "not the main content" and never indexes
    | it. Each entry here gets its own watch page, VideoObject schema and a
    | video sitemap entry.
    |
    | 'uploaded' is the day the file first went on the site (its first commit).
    | 'duration' is ISO 8601, read from the file. 'transcript' is a list of
    | paragraphs; leave it null until someone has written it down from the
    | recording, and the page simply leaves that section out.
    */
    'videos' => [
        'amazon-seller-video-testimonial' => [
            'title'       => 'Amazon Seller Video Testimonial | XpertVA',
            'h1'          => 'An Amazon seller on working with XpertVA',
            // Kept under 155 characters: it is also the meta description.
            'description' => 'A US Amazon seller in home and lighting explains, unscripted and in their own words, what it is like having XpertVA run their Seller Central account.',
            'file'        => 'assets/videos/customer.mp4',
            'poster'      => 'assets/images/customer-poster.jpg',
            // Display size. The file is coded 480x528 with a -90 rotation
            // flag, so it plays landscape: these must be the rotated size.
            'width'       => 528,
            'height'      => 480,
            'duration'    => 'PT1M32S',
            'length'      => '1 min 32 s',
            'uploaded'    => '2026-11-03',
            'speaker'     => 'Managed Amazon seller',
            'context'     => 'US marketplace, home and lighting category',
            'transcript'  => [
                'My name is Marshall. I\'m an Amazon seller. I\'ve been selling on Amazon for close to 11 years, and I\'ve been working with the team at XpertVA for about 18 months. I can honestly say it\'s the best purchase I\'ve ever made for anything Amazon related. It\'s like having an entire expert team in my back pocket.',
                'Whenever I need help, whether it comes to compliance or technical issues on Amazon, or optimizing and creating the best listings, XpertVA has been able to do it all for us. I know a lot about Amazon, but when I have questions, I go to my team at XpertVA. I love that I don\'t spend four to ten hours on the phone or in chats with Amazon Seller Support each week. The team at XpertVA is able to do that for me and create a real result.',
                'Overall, it\'s a partnership with XpertVA. The small amount that I pay per month, versus the value that I\'m able to drive in terms of sales, is unparalleled. I\'ve worked with expert gurus, I\'ve worked with several different agencies, and none of them have been able to come close to driving the value and creating the actual feeling of partnership that I get with my team at XpertVA.',
            ],
            'services'    => ['services.amazon', 'services.amazon-va'],
        ],
    ],

    /*
    | Blog category hub pages (/blog/category/{slug}).
    |
    | Only categories listed here get a hub page that Google may index: each
    | needs enough posts to be worth landing on and intro copy that is not
    | just a list of the titles below it. Every other category keeps working
    | as a ?category= filter on /blog, which stays noindex,follow.
    |
    | 'name' must match the category value stored on the posts exactly.
    */
    'blog_categories' => [
        'amazon' => [
            'name'        => 'Amazon',
            'h1'          => 'Amazon Seller Guides',
            'title'       => 'Amazon Seller Guides: Listings, PPC and FBA | XpertVA',
            'description' => 'Guides on Amazon listing optimization, PPC and ACoS, product research, FBA launches, variation families and account health, written by the XpertVA team.',
            'intro'       => [
                'Everything we have published for Amazon sellers, in one place: how listings rank and convert, what moves ACoS, how to pick products worth launching, and what account health actually asks of you week to week.',
                'These are working notes from running seller accounts, not theory. Where a process is long enough to get wrong, the guide walks the whole thing, step by step.',
            ],
            'service'     => 'services.amazon',
        ],
    ],

];
