@extends('layouts.site')

@section('title', 'Amazon Account Health Management Services | XpertVA')
@section('meta_description', 'Amazon account health management: daily Account Health Rating checks, cases, suspension appeals, listing reinstatement and FBA reimbursement claims.')
@section('head_tone', 'site-head--on-dark')

@push('head')
<link rel="canonical" href="{{ url('/services/amazon/account-management') }}">
<meta property="og:title" content="Amazon Account Health Management Services | XpertVA">
<meta property="og:description" content="End-to-end Amazon Seller Central management, account health, cases, suspensions, FBA, and reimbursements.">
<meta name="keywords" content="amazon account management, seller central management, amazon account health, amazon case management, amazon suspension appeal, amazon fba management, amazon reimbursement, amazon a-to-z claims">
<meta property="og:image" content="{{ asset('assets/proof/hero-dashboard.jpg') }}">
<meta property="og:url" content="{{ url('/services/amazon/account-management') }}">
<meta name="twitter:card" content="summary_large_image">
@endpush

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Service",
  "name": "Amazon Account Health Management Services",
  "serviceType": "Amazon account health management",
  "provider": { "@@id": "https://xpertva.com/#organization" },
  "description": "End-to-end Amazon Seller Central management including account health monitoring, case management, listing reinstatement, suspension appeals, FBA shipment support, and FBA reimbursement claims.",
  "url": "{{ url('/services/amazon/account-management') }}"
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    { "@@type": "Question", "name": "What does an Amazon account manager do?", "acceptedAnswer": { "@@type": "Answer", "text": "An Amazon account manager handles day-to-day Seller Central operations: monitoring Account Health metrics (ODR, late shipment rate, policy violations), opening and following up on cases, fixing suppressed and stranded listings, managing FBA shipments and reimbursements, and responding to A-to-Z Guarantee claims." } },
    { "@@type": "Question", "name": "What is Amazon Account Health?", "acceptedAnswer": { "@@type": "Answer", "text": "Amazon Account Health is a Seller Central dashboard that tracks customer service performance (Order Defect Rate under 1%), policy compliance, and shipping performance. Amazon scores it from 0 to 1,000: 200 and above is Healthy, 100 to 199 is At Risk, and 0 to 99 is Critical, which means the account is at risk of deactivation." } },
    { "@@type": "Question", "name": "How do you appeal an Amazon suspension?", "acceptedAnswer": { "@@type": "Answer", "text": "An Amazon suspension appeal requires a Plan of Action (POA) that identifies the root cause, the immediate corrective actions taken, and the long-term preventive measures. We draft, submit, and escalate the POA through Seller Performance and Account Health Specialists." } },
    { "@@type": "Question", "name": "Can you recover lost FBA inventory reimbursements?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. We audit FBA inventory reports and file reimbursement claims for lost, damaged, and incorrectly weighed inventory, customer return discrepancies, and FBA fee overcharges, and track each claim until Amazon pays or explains the decision. Our FBA lost inventory case file shows one investigation in full." } },
    { "@@type": "Question", "name": "What is an A-to-Z Guarantee Claim?", "acceptedAnswer": { "@@type": "Answer", "text": "An A-to-Z Guarantee Claim is a buyer-initiated dispute Amazon files when the customer believes they did not receive the item or it differs significantly from the listing. Sellers have 72 hours to answer Amazon\u2019s request for information, and 30 calendar days to appeal a decision. Claims granted to the buyer count toward the Order Defect Rate." } }
  ]
}
</script>
@endpush

@section('content')
@include('site.breadcrumbs', [
    'trail'   => [['Services', route('services.index')], ['Amazon', route('services.amazon')]],
    'current' => 'Amazon Account Health Management Services',
])

<section class="phead phead--photo">
    <x-img class="phead__bg" src="{{ asset('assets/photos/fulfilment-floor.jpg') }}" alt="A fulfilment warehouse floor stacked with outbound cartons." fetchpriority="high" decoding="async" />
    <div class="wrap">
            <a class="crumb" href="{{ route('services.amazon') }}">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
            Back to Amazon Services
        </a>
            <h1 class="display display--sm mb-3">Amazon Account Health Management Services</h1>
            <p class="lede mb-3">
                Keeping a Seller Central account healthy: daily Account Health monitoring, case handling, suspension appeals, listing reinstatement, FBA shipment support, and reimbursement recovery.
            </p>
            @include('site.updated')
            <div class="callout">
                <p class="callout__label">Quick answer</p>
                <p>
                    An <strong>Amazon account manager</strong> handles day-to-day Seller Central operations: monitoring Account Health metrics (ODR &lt; 1%, late shipment rate, policy violations), opening and escalating cases, fixing suppressed listings, managing FBA shipments, and recovering reimbursements. A healthy account keeps its Account Health Rating at 200 or above and its Order Defect Rate below 1%.
                </p>
            </div>
        <div class="mt-3" style="display:flex;flex-wrap:wrap;gap:.6rem">
            <button type="button" class="btn btn--primary" data-open="consult">
                Book a consultation
                @include('site.arrow')
            </button>
            <button type="button" class="btn btn--ghost" data-open="audit">Free listing audit</button>
        </div>
    </div>
</section>

    <section class="section">
        <div class="wrap">
        <h2 class="h2 mb-3" data-split-heading>What's Included in Amazon Account Management</h2>
        <div class="caps">
            @foreach([
                ['Account Health Monitoring', 'Daily dashboard checks on ODR, late shipment rate, policy violations, and Account Health Rating with same-day issue escalation.'],
                ['Case Management', 'Opening, following up, and escalating Seller Central cases with Seller Performance and Account Health Specialists.'],
                ['Suspension & Reinstatement', 'Plan of Action drafting and appeals for account, listing, and ASIN suspensions, including Section 3 violations.'],
                ['Listing Issue Resolution', 'Fixing suppressed, stranded, blocked, and search-suppressed listings caused by missing attributes or policy flags.'],
                ['A-to-Z Guarantee Claims', 'Fact-based answers to A-to-Z claims and chargebacks inside Amazon\'s 72-hour window, and appeals within the 30 days Amazon allows, to protect ODR.'],
                ['FBA Reimbursements', 'Inventory audits and reimbursement filings for lost, damaged, mis-weighed, and customer-returned units.'],
            ] as [$title, $desc])
            <div class="caps__item" data-anim>
                <h3>{{ $title }}</h3>
                <p>{{ $desc }}</p>
            </div>
            @endforeach
        </div>
        @if (\Illuminate\Support\Facades\Route::has('services.amazon.asin-reinstatement'))
        <p class="body mt-4">
            Only need deactivated listings back? Our <a class="tlink" href="{{ route('services.amazon.asin-reinstatement') }}">Amazon ASIN reinstatement service</a>
            handles single ASINs and groups of them, without an ongoing contract.
        </p>
        @endif
        </div>
    </section>

    <section class="section">
        <div class="wrap">
        <h2 class="h2 mb-4" data-split-heading>Amazon Account Health Metrics We Watch</h2>
        <div class="tablewrap">
            <table class="dtable">
                <thead><tr><th>Metric</th><th>Target</th><th>Why It Matters</th></tr></thead>
                <tbody>
                    <tr><td>Order Defect Rate</td><td>&lt; 1%</td><td>Above 1% can lead to deactivation</td></tr>
                    <tr><td>Late Shipment Rate</td><td>&lt; 4%</td><td>Affects MFN feature eligibility</td></tr>
                    <tr><td>Pre-fulfillment Cancel</td><td>&lt; 2.5%</td><td>Indicates inventory accuracy</td></tr>
                    <tr><td>Valid Tracking Rate</td><td>&gt; 95%</td><td>Required for category compliance</td></tr>
                    <tr><td>Account Health Rating</td><td>200 to 1,000 (Healthy)</td><td>100 to 199 is At Risk; below 100 is Critical (risk of deactivation)</td></tr>
                </tbody>
            </table>
        </div>
        <h3 class="h3 mt-4 mb-2">Account Health Rating explained</h3>
        <p class="body" style="max-width:65ch">
            The Account Health Rating (AHR) is Amazon's single score for how well an account follows its selling policies.
            It runs from 0 to 1,000 and is driven by policy violations, not sales. At 200 or above the account is Healthy.
            From 100 to 199 it is At Risk, and from 0 to 99 it is Critical: the account is at risk of deactivation.
            Resolving the violations behind the score, usually by appeal or by fixing the listing, is what moves it back up.
        </p>
        </div>
    </section>

    @include('site.service-detail', [
    'process' => [
        ['name' => 'Account audit', 'desc' => 'We review Account Health, open cases, suppressed and stranded listings, inventory and reimbursement gaps, and give you the findings in writing.'],
        ['name' => 'Clear the backlog', 'desc' => 'Urgent items go first: anything that threatens the account, then listings that cannot sell, then money Amazon owes you.'],
        ['name' => 'Daily checks', 'desc' => 'Your account manager checks Account Health, buyer messages, performance notifications and inventory every working day.'],
        ['name' => 'Cases and appeals', 'desc' => 'Cases are opened, chased and escalated until they close. Appeals get a written Plan of Action that you approve before it is sent.'],
        ['name' => 'Weekly report', 'desc' => 'A short written summary of what changed, what was recovered and what needs your decision.'],
    ],
    'deliverables' => [
        'A written account audit with a priority list',
        'Daily Account Health and notification checks',
        'A case log showing every open case and its status',
        'Plans of Action drafted for your approval',
        'FBA reimbursement claims filed and tracked',
        'A weekly written report',
    ],
    'fitFor' => [
        'Sellers spending hours each week on cases, notifications and listing errors',
        'Accounts with an Account Health warning or a recent suspension',
        'Brands with stranded or suppressed inventory that never seems to clear',
        'Owners who want one named person accountable for the account',
    ],
    'notFitFor' => [
        'You only need a single suspension appeal and no ongoing help',
        'You cannot give us user access with the permissions the work needs',
        'You want someone to work around Amazon\'s rules rather than within them',
    ],
])

    <section class="section">
        <div class="wrap" style="max-width:60rem">
        <h2 class="h2 mb-4" data-split-heading>Frequently Asked Questions</h2>
        <div class="faq">
            @foreach([
                ['What does an Amazon account manager do?', 'Monitors Account Health (ODR, late shipment rate, policy violations), opens and follows up on cases, fixes suppressed listings, manages FBA shipments and reimbursements, and responds to A-to-Z claims.'],
                ['What is Amazon Account Health?', 'A Seller Central dashboard tracking customer service, policy compliance, and shipping performance. Its Account Health Rating runs from 0 to 1,000: 200 and above is Healthy, 100 to 199 is At Risk, and 0 to 99 is Critical, which puts the account at risk of deactivation.'],
                ['How do you appeal an Amazon suspension?', 'A Plan of Action (POA) that identifies root cause, immediate corrective actions, and long-term preventive measures. We draft, submit, and escalate it through Seller Performance.'],
                ['Can you recover lost FBA reimbursements?', 'Yes. We audit FBA inventory and file claims for lost, damaged, mis-weighed inventory, customer return discrepancies, and fee overcharges, then follow each claim until Amazon pays or explains why not.'],
                ['What is an A-to-Z Guarantee Claim?', 'A buyer-initiated dispute when the customer believes they did not receive the item or it differs from the listing. Sellers have 72 hours to answer Amazon’s request for information, and 30 calendar days to appeal a decision. Claims granted to the buyer count toward the Order Defect Rate.'],
                ['Do you need my Seller Central password?', 'No. You add us as a secondary user under User Permissions, with access only to the areas the work needs. You never share your primary login and can remove our access at any time.'],
                ['What happens if my account is suspended?', 'We read the notification, find the root cause from your account data, and write a Plan of Action that explains the cause, what has been fixed and what stops it happening again. You approve it before we submit, and we follow up until Amazon responds.'],
                ['How quickly do you respond to a problem?', 'Your account manager checks the account every working day, so most issues are picked up the day they appear. Anything that threatens the account is raised with you straight away, not saved for the weekly report.'],
            ] as [$q, $a])
            <details>
                <summary>{{ $q }}</summary>
                <p>{{ $a }}</p>
            </details>
            @endforeach
        </div>
        </div>
    </section>

    @include('site.reading')


    @include('site.cta', [
    'heading' => 'Protect Your Amazon Account',
    'body'    => 'Free Account Health audit and reimbursement scan from a Seller Central specialist.',
])

@endsection
