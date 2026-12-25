@extends('layouts.site')

@section('title', 'eCommerce Case Studies and Results | XpertVA')
@section('meta_description', 'XpertVA case studies from Amazon seller accounts: $9.2M in sales over 14 months, reinstated ASINs, a restored Buy Box and FBA reimbursements.')
@section('head_tone', 'site-head--on-dark')

@push('head')
<link rel="canonical" href="{{ url('/work') }}">
<meta property="og:type" content="website">
<meta property="og:title" content="Work | XpertVA">
<meta property="og:description" content="Real Seller Central reports and catalog work from managed XpertVA client accounts.">
<meta property="og:url" content="{{ url('/work') }}">
<meta property="og:image" content="{{ asset('assets/proof/case-year.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
@endpush

@section('content')

<section class="phead phead--photo">
    <x-img class="phead__bg" src="{{ asset('assets/photos/warehouse-aisles.jpg') }}" alt="Long aisles of racked inventory inside a fulfillment warehouse." fetchpriority="high" decoding="async" />
    <div class="wrap">
        <div class="phead__grid">
            <p class="eyebrow">Work</p>
            <h1 class="display">eCommerce Case Studies and Results</h1>
            <div>
                <p class="lede">
                    Screenshots from live client accounts, not mockups. Brand names are removed
                    because most of these accounts are still trading.
                </p>
                <div class="mt-3">
                    <button type="button" class="btn btn--primary" data-open="consult">
                        Book a consultation
                        @include('site.arrow')
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Case studies: one page per account, figures read off its own reports.
     Driven by config/content.php (case_studies). --}}
@if (Route::has('work.case') && Route::has('work.amazon-case') && class_exists(\App\Support\AmazonCases::class))
<section class="section" style="padding-bottom:0">
    <div class="wrap">
        <h2 class="h2 mb-3" data-split-heading>Case studies</h2>
        <div class="related">
            @foreach (config('content.case_studies', []) as $caseSlug => $case)
                <a href="{{ route('work.case', $caseSlug) }}">
                    <span><strong>{{ $case['h1'] }}</strong><br><span class="small">{{ $case['timeframe'] }} &middot; {{ $case['account'] }}</span></span>
                    @include('site.arrow')
                </a>
            @endforeach
        </div>
        <h2 class="h3 mt-4 mb-3">Amazon case files</h2>
        <div class="related">
            @foreach (\App\Support\AmazonCases::all() as $caseSlug => $amazonCase)
                <a href="{{ route('work.amazon-case', $caseSlug) }}"><span>{{ $amazonCase['h1'] }}</span>@include('site.arrow')</a>
            @endforeach
        </div>
        <p class="small mt-3"><a class="tlink" href="{{ route('work.amazon-cases') }}">All Amazon case results, grouped by type</a></p>
        @if ($review = config('content.review_profile'))
            <p class="small mt-3">Read what clients say about us on <a class="tlink" href="{{ $review['url'] }}" target="_blank" rel="noopener">{{ $review['name'] }}</a>.</p>
        @endif
    </div>
</section>
@endif

{{-- The three headline reports, at full size --}}
<section class="section">
    <div class="wrap">
        <h2 class="h2 mb-4" data-split-heading>Three reports worth<br>reading properly.</h2>
        <div class="stack-lg">
            @php
                $reports = [
                    [
                        'img'    => 'assets/proof/case-year.jpg',
                        'figure' => '$9,226,488.00',
                        'title'  => 'Fourteen months on one managed US account',
                        'body'   => '54,039 order items and 85,277 units between September 2024 and November 2025, with units ordered climbing steadily across the period.',
                        'alt'    => 'Amazon Seller Central sales dashboard showing 9,226,488 dollars in ordered product sales and a rising units ordered trend from September 2024 to November 2025.',
                    ],
                    [
                        'img'    => 'assets/proof/case-q4.jpg',
                        'figure' => '$2,086,577.20',
                        'title'  => 'Peak season, October to December 2024',
                        'body'   => '7,638 order items and 12,585 units through the busiest quarter of the retail year.',
                        'alt'    => 'Amazon Seller Central sales snapshot for October to December 2024 showing 2,086,577 dollars and 20 cents in ordered product sales.',
                    ],
                    [
                        'img'    => 'assets/proof/case-q1.jpg',
                        'figure' => '$976,715.50',
                        'title'  => 'A single quarter, earlier in the same account',
                        'body'   => '4,308 order items and 7,355 units of ordered product sales across the quarter.',
                        'alt'    => 'Amazon Seller Central sales snapshot showing 976,715 dollars and 50 cents in ordered product sales from 4,308 order items.',
                    ],
                ];
            @endphp
            @foreach ($reports as $r)
                <article class="duo {{ $loop->odd ? '' : 'duo--flip' }}" data-anim>
                    <div class="photo reveal-media duo__media" style="aspect-ratio:2/1">
                        <x-img src="{{ asset($r['img']) }}" alt="{{ $r['alt'] }}" loading="lazy" decoding="async" sizes="(min-width: 900px) 55vw, 100vw" />
                    </div>
                    <div>
                        <p class="case__figure num mb-2">{{ $r['figure'] }}</p>
                        <h3 class="h3 mb-2">{{ $r['title'] }}</h3>
                        <p class="body">{{ $r['body'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Filterable catalog of day to day work --}}
<section class="section" style="background:var(--paper-2)">
    <div class="wrap">
        <h2 class="h2 mb-3" data-split-heading>The daily record</h2>
        <p class="body mb-3">
            Claims won, cases closed, listings fixed, campaigns rebuilt.
            Showing <span data-filter-count class="num">all</span> pieces of work.
        </p>

        <div class="chips mb-4" data-filters role="group" aria-label="Filter work by category">
            @php
                $categories = [
                    'All', 'Success Stories', 'Keyword Research', 'Infographics', 'Listing Optimization',
                    'MAP Enforcement', 'A to Z Claim', 'Amazon Cases', 'Account Health',
                    'Listing Issues', 'A+ Premium', 'Storefront Creation',
                    'Amazon PPC Optimization', 'Coupon & Promotion', 'Reimbursement',
                ];
            @endphp
            @foreach ($categories as $cat)
                <button type="button" class="chip" data-cat-filter="{{ $cat }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $cat }}</button>
            @endforeach
        </div>

        @php
        $portfolio = [
        // INFOGRAPHICS
        ['title' => 'Smart ceiling fan', 'cat' => 'Infographics', 'img' => 'images/fan.jpg', 'desc' => 'Infographics & lifestyle images.', 'ar' => 1.0],
        ['title' => 'Rechargeable table lamps', 'cat' => 'Infographics', 'img' => 'images/lightning-lamp.jpg', 'desc' => 'Lighting solutions for modern living.', 'ar' => 1.0],
        ['title' => '15A self-test outlet', 'cat' => 'Infographics', 'img' => 'images/self-test-outlet.jpg', 'desc' => 'Product feature highlights.', 'ar' => 1.0],
        ['title' => 'LED light fixture', 'cat' => 'Infographics', 'img' => 'images/Transverse-led.jpg', 'desc' => 'High quality rendering.', 'ar' => 1.0],
        ['title' => 'Chandelier Lift System', 'cat' => 'Infographics', 'img' => 'images/chandelier-lift-system.jpg', 'desc' => 'Infographics integration.', 'ar' => 1.0],

        // A TO Z CLAIM
        ['title' => 'A-to-Z decision reversed: $82.07 order', 'cat' => 'A to Z Claim', 'img' => 'a-to-z-claims/a-to-z-claim-granted-odr-reversed-1.jpg', 'desc' => 'Amazon reversed its decision, removed the ODR impact and agreed to reimburse the refund', 'ar' => 0.256],
        ['title' => 'A-to-Z decision reversed: $83.20 order', 'cat' => 'A to Z Claim', 'img' => 'a-to-z-claims/a-to-z-claim-granted-odr-reversed-2.jpg', 'desc' => 'Amazon reversed its decision, removed the ODR impact and agreed to reimburse the refund', 'ar' => 0.26],
        ['title' => 'A-to-Z claim withdrawn', 'cat' => 'A to Z Claim', 'img' => 'a-to-z-claims/a-to-z-claim-granted-odr-reversed-3.jpg', 'desc' => 'Claim closed with no Order Defect Rate impact', 'ar' => 0.16],
        ['title' => 'Two A-to-Z claims closed', 'cat' => 'A to Z Claim', 'img' => 'a-to-z-claims/a-to-z-claim-granted-odr-reversed-4.jpg', 'desc' => 'One refunded, one denied, neither with an Order Defect Rate impact', 'ar' => 0.35],
        ['title' => 'A-to-Z claim closed after a refund', 'cat' => 'A to Z Claim', 'img' => 'a-to-z-claims/a-to-z-claim-granted-odr-reversed-5.jpg', 'desc' => 'Claim closed with no Order Defect Rate impact', 'ar' => 0.175],

        // ACCOUNT HEALTH
        ['title' => 'Account Health Safety', 'cat' => 'Account Health', 'img' => 'account-health/amazon-account-health-dashboard.jpg', 'desc' => 'Seller Central dashboard with every policy healthy', 'ar' => 0.497],

        // AMAZON CASES
        ['title' => 'Buy Box Recovered', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/featured-offer-buy-box-won.jpg', 'desc' => 'Featured Offer won after case escalation', 'ar' => 0.266],
        ['title' => 'Feedback Removed', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/negative-feedback-removal-approved.jpg', 'desc' => 'Policy-violating seller feedback struck', 'ar' => 0.376],
        ['title' => 'ASINs Reinstated', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/asin-reinstatement-approved.jpg', 'desc' => 'Suppressed ASINs returned to active', 'ar' => 0.281],
        ['title' => 'List Price Corrected', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/list-price-update-approved.jpg', 'desc' => 'Price fixed with manufacturer documentation', 'ar' => 0.256],
        ['title' => 'DG Capacity Raised', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/dangerous-goods-capacity-increase.jpg', 'desc' => 'Dangerous goods storage limit increased', 'ar' => 0.235],
        ['title' => 'Title Updated', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/product-title-change-approved.jpg', 'desc' => 'Product title changed via Brand Registry', 'ar' => 0.309],
        ['title' => 'Lost Units Recovered', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/fba-lost-inventory-reimbursed.jpg', 'desc' => 'Warehouse investigation found and reimbursed stock', 'ar' => 0.527],
        ['title' => 'Detail Page Fixed', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/product-page-image-fix.jpg', 'desc' => 'Incorrect product images corrected', 'ar' => 0.344],
        ['title' => 'Byline Link Restored', 'cat' => 'Amazon Cases', 'img' => 'amazon-cases/brand-byline-link-fix.jpg', 'desc' => 'Brand byline reconnected to the Store', 'ar' => 0.284],

        // KEYWORD RESEARCH
        ['title' => 'Keyword Optimization', 'cat' => 'Keyword Research', 'img' => 'keyword-research/amazon-keyword-research-competitor-matrix.jpg', 'desc' => 'Competitor keyword matrix with search volumes', 'ar' => 0.412],

        // LISTING ISSUES
        ['title' => 'Error 8541: conflicting brand name', 'cat' => 'Listing Issues', 'img' => 'listing-issues/amazon-listing-issue-resolved-1.jpg', 'desc' => 'Listing blocked because the brand name did not match the Amazon catalog', 'ar' => 0.387],
        ['title' => 'Variation error on two colors', 'cat' => 'Listing Issues', 'img' => 'listing-issues/amazon-listing-issue-resolved-2.jpg', 'desc' => 'Child SKUs rejected because their product IDs matched no ASIN', 'ar' => 0.52],
        ['title' => 'Error 8572: product ID mismatch', 'cat' => 'Listing Issues', 'img' => 'listing-issues/amazon-listing-issue-resolved-3.jpg', 'desc' => 'Amazon asking for a GS1 certificate or a letter from the brand', 'ar' => 0.554],
        ['title' => 'UPC not matching brand records', 'cat' => 'Listing Issues', 'img' => 'listing-issues/amazon-listing-issue-resolved-4.jpg', 'desc' => 'Product ID rejected on a new electrical outlet listing', 'ar' => 0.628],

        // LISTING OPTIMIZATION
        ['title' => 'Listing quality score: 10 of 10', 'cat' => 'Listing Optimization', 'img' => 'listing-optimization/amazon-listing-quality-score-analysis.jpg', 'desc' => 'Listing Quality Score analysis with every copy and image check passed', 'ar' => 0.355],

        // MAP ENFORCEMENT
        ['title' => 'Pricing Control', 'cat' => 'MAP Enforcement', 'img' => 'map-enforcement/map-enforcement-violation-tracker.png', 'desc' => 'MAP violation tracker across monitored resellers', 'ar' => 0.573],

        // PPC OPTIMIZATION
        ['title' => 'Ad account at 12.54% ACoS', 'cat' => 'Amazon PPC Optimization', 'img' => 'ppc-management/amazon-ppc-campaign-performance.jpg', 'desc' => 'Amazon Ads: $8,350.53 spend and $66,607.71 sales, September to November 2025', 'ar' => 0.492],
        ['title' => 'Ad account with $433,865 in ad sales', 'cat' => 'Amazon PPC Optimization', 'img' => 'ppc-management/amazon-ppc-campaign-manager-dashboard.jpg', 'desc' => 'Amazon Ads: $31,068.90 spend and 2,350 orders, September to November 2025', 'ar' => 0.492],

        // A+ PREMIUM
        ['title' => 'A+ for a pop-out wall outlet', 'cat' => 'A+ Premium', 'img' => 'a-plus-content/amazon-a-plus-content-module-2.jpg', 'desc' => 'A+ Content modules for an electrical outlet listing', 'ar' => 1.8],
        ['title' => 'A+ for LED filament bulbs', 'cat' => 'A+ Premium', 'img' => 'a-plus-content/amazon-a-plus-content-module-3.jpg', 'desc' => 'A+ Content modules for a light bulb listing', 'ar' => 1.8],
        ['title' => 'A+ Content Build', 'cat' => 'A+ Premium', 'img' => 'a-plus-content/amazon-a-plus-content-ceiling-fan.jpg', 'desc' => 'A+ modules for a smart ceiling fan listing', 'ar' => 1.8],
        ['title' => 'A+ for a 52-inch ceiling fan', 'cat' => 'A+ Premium', 'img' => 'a-plus-content/amazon-a-plus-content-module-4.jpg', 'desc' => 'A+ Content modules for a smart ceiling fan listing', 'ar' => 1.8],
        ['title' => 'A+ for a rechargeable table lamp', 'cat' => 'A+ Premium', 'img' => 'a-plus-content/amazon-a-plus-content-module-5.jpg', 'desc' => 'A+ Content modules for a cordless lamp listing', 'ar' => 1.8],
        ['title' => 'A+ for a slim LED downlight', 'cat' => 'A+ Premium', 'img' => 'a-plus-content/amazon-a-plus-content-module-6.jpg', 'desc' => 'A+ Content modules for a round ceiling light listing', 'ar' => 1.8],
        ['title' => 'A+ for an LED bi-pin lamp', 'cat' => 'A+ Premium', 'img' => 'a-plus-content/amazon-a-plus-content-module-7.jpg', 'desc' => 'A+ Content modules for a replacement lamp listing', 'ar' => 1.8],
        ['title' => 'A+ for a pendant light socket', 'cat' => 'A+ Premium', 'img' => 'a-plus-content/amazon-a-plus-content-module-8.jpg', 'desc' => 'A+ Content modules for a pendant socket listing', 'ar' => 1.8],

        // STOREFRONT
        ['title' => 'Storefront Build', 'cat' => 'Storefront Creation', 'img' => 'storefront/amazon-brand-storefront-nitrile-gloves.jpg', 'desc' => 'Amazon Brand Store built for a nitrile glove range', 'ar' => 1.8],
        ['title' => 'Storefront Design', 'cat' => 'Storefront Creation', 'img' => 'storefront/amazon-brand-storefront-design.jpg', 'desc' => 'Multi-page Amazon Brand Store layout', 'ar' => 1.8],

        // COUPON & PROMO
        ['title' => 'Coupon history by product', 'cat' => 'Coupon & Promotion', 'img' => 'coupon-promotions/amazon-coupon-setup.png', 'desc' => 'Past coupons with clips, redemptions and sales', 'ar' => 0.437],
        ['title' => 'A live 20% off coupon', 'cat' => 'Coupon & Promotion', 'img' => 'coupon-promotions/amazon-running-coupon.png', 'desc' => 'Coupon settings, budget and redemptions in Seller Central', 'ar' => 0.461],

        // REIMBURSEMENT
        ['title' => 'Label Refunds', 'cat' => 'Reimbursement', 'img' => 'reimbursement/fba-shipping-label-reimbursement.jpg', 'desc' => 'Unused FBA shipping labels reimbursed', 'ar' => 0.34],
        ['title' => 'Lost FBA units reimbursed', 'cat' => 'Reimbursement', 'img' => 'reimbursement/fba-reimbursement-approved-2.jpg', 'desc' => 'Amazon confirming reimbursement for lost units', 'ar' => 0.348],
        ['title' => 'FBA fees refunded after re-measuring', 'cat' => 'Reimbursement', 'img' => 'reimbursement/fba-reimbursement-approved-3.jpg', 'desc' => 'Amazon correcting the product dimensions and refunding fees', 'ar' => 0.228],

        // SUCCESS STORIES
        ['title' => 'Amazon brand sales, March 2024', 'cat' => 'Success Stories', 'img' => 'case-study-amazon-brand/sales-march-2024.jpg', 'desc' => '$288,423.84 in ordered product sales', 'ar' => 0.506],
        ['title' => 'Amazon brand sales, Sep 2024 to Nov 2025', 'cat' => 'Success Stories', 'img' => 'case-study-amazon-brand/sales-last-quarter-2025.jpg', 'desc' => '$9,226,488.00 in ordered product sales', 'ar' => 0.5],
        ['title' => 'Amazon brand sales, Q1 2024', 'cat' => 'Success Stories', 'img' => 'case-study-amazon-brand/sales-q1-2024.jpg', 'desc' => '$976,715.50 in ordered product sales', 'ar' => 0.506],
        ['title' => 'Amazon brand sales, Q4 2024', 'cat' => 'Success Stories', 'img' => 'case-study-amazon-brand/sales-q4-2024.jpg', 'desc' => '$2,086,577.20 in ordered product sales', 'ar' => 0.509],
        ['title' => 'Amazon brand sales, September 2024', 'cat' => 'Success Stories', 'img' => 'case-study-amazon-brand/sales-september-2024.jpg', 'desc' => '$658,138.75 in ordered product sales', 'ar' => 0.505],

        ['title' => 'Toy brand sales, Q1 2024', 'cat' => 'Success Stories', 'img' => 'case-study-toy-brand/sales-q1-2024.png', 'desc' => '$32,361.37 in ordered product sales', 'ar' => 0.556],
        ['title' => 'Toy brand sales, Q4 2024', 'cat' => 'Success Stories', 'img' => 'case-study-toy-brand/sales-q4-2024.png', 'desc' => '$214,036.28 in ordered product sales', 'ar' => 0.555],
        ];
        @endphp

        @php
            // Tiles whose screenshot has its own case page link to it.
            $caseByImage = class_exists(\App\Support\AmazonCases::class) && Route::has('work.amazon-case')
                ? collect(\App\Support\AmazonCases::all())->mapWithKeys(fn ($c, $k) => [$c['image'] => $k])->all()
                : [];
        @endphp
        <div class="masonry">
            @foreach ($portfolio as $item)
                <figure class="tile" data-cat="{{ $item['cat'] }}" style="--ar:{{ $item['ar'] ?? 1 }}">
                    <x-img src="{{ asset('assets/' . $item['img']) }}" alt="{{ $item['title'] }}: {{ $item['desc'] }}" loading="lazy" decoding="async" sizes="(min-width: 1100px) 25vw, (min-width: 700px) 50vw, 100vw" />
                    <figcaption class="tile__cap">
                        <span class="eyebrow">{{ $item['cat'] }}</span>
                        @if ($tileCase = $caseByImage['assets/' . $item['img']] ?? null)
                            <h3><a href="{{ route('work.amazon-case', $tileCase) }}">{{ $item['title'] }}</a></h3>
                        @else
                            <h3>{{ $item['title'] }}</h3>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <div class="empty mt-4" data-filter-empty hidden>
            <p class="h3">Nothing in that category yet</p>
            <p class="body">Pick another filter, or ask us for examples from your own category.</p>
            <button type="button" class="btn btn--ghost mt-2" data-open="consult">Book a consultation</button>
        </div>
    </div>
</section>

@include('site.cta', [
    'heading' => 'Want a report like these?',
    'body'    => 'Book thirty minutes. We will look at your account together and tell you what we would change first, whether or not you hire us.',
])

@endsection
