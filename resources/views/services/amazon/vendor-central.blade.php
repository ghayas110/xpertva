@extends('layouts.site')

@section('title', 'Amazon Vendor Central Management Services | XpertVA')
@section('meta_description', 'Amazon Vendor Central management: purchase orders, catalogue and content, chargeback disputes, Amazon Ads and reporting for brands that sell to Amazon Retail as a 1P vendor.')
@section('head_tone', 'site-head--on-dark')

@push('head')
<link rel="canonical" href="{{ url('/services/amazon/vendor-central') }}">
<meta property="og:type" content="website">
<meta property="og:title" content="Amazon Vendor Central Management | XpertVA">
<meta property="og:description" content="Purchase orders, catalogue, chargebacks, advertising and reporting for 1P Amazon vendors.">
<meta property="og:url" content="{{ url('/services/amazon/vendor-central') }}">
<meta property="og:image" content="{{ asset('assets/photos/warehouse-aisles.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
@endpush

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Service",
  "name": "Amazon Vendor Central Management",
  "serviceType": "Amazon Vendor Central Management",
  "provider": { "@@id": "https://xpertva.com/#organization" },
  "areaServed": "Worldwide",
  "description": "Management of Amazon Vendor Central accounts for first-party (1P) vendors: purchase order confirmation, catalogue and content, operational chargeback disputes, Amazon Ads and retail analytics reporting.",
  "url": "{{ url('/services/amazon/vendor-central') }}"
}
</script>
@endpush

@section('content')
@include('site.service', [
    'parent'   => ['label' => 'Amazon services', 'route' => 'services.amazon'],
    'title'    => 'Amazon Vendor Central Management Services',
    'kicker'   => 'Amazon 1P vendors',
    'lede'     => 'Selling to Amazon Retail trades control for volume. Managed well, you keep more of both.',
    'photo'    => 'assets/photos/warehouse-aisles.jpg',
    'photoAlt' => 'Long aisles of racked inventory inside a fulfilment warehouse.',
    'intro'    => 'On Vendor Central, Amazon is your customer. It sends purchase orders, sets the retail price, and charges you back when shipments miss its rules. Margin leaks through unconfirmed POs, avoidable chargebacks, shortage claims nobody disputes and detail pages nobody owns. Our Amazon Vendor Central management service keeps the operational, content and advertising side of a 1P account under control.',
    'definition' => 'Amazon Vendor Central management is the day-to-day running of a first-party (1P) vendor account, where a brand sells wholesale to Amazon instead of to shoppers. It covers confirming purchase orders, keeping the catalogue and detail pages correct, disputing chargebacks and shortages, running Amazon Ads and reading Amazon\'s retail analytics. XpertVA handles that work alongside your sales and logistics team.',
    'process' => [
        ['name' => 'Vendor account review', 'desc' => 'We review open purchase orders, fill rates, chargebacks, shortage claims, catalogue errors and advertising, and list where margin is being lost.'],
        ['name' => 'Fix the catalogue', 'desc' => 'Detail pages, images, attributes and A+ Content are corrected so the products Amazon buys can actually sell through.'],
        ['name' => 'Run the routine', 'desc' => 'Purchase orders are confirmed on time, chargebacks and shortages are disputed with evidence, and cases are followed to an answer.'],
        ['name' => 'Report and plan', 'desc' => 'You get a weekly note and a monthly view of shipped revenue, sell-through, deductions and advertising, read from Amazon\'s vendor reports.'],
    ],
    'deliverables' => [
        'A written vendor account review with deductions and errors listed',
        'Purchase orders reviewed and confirmed against your stock',
        'Chargeback and shortage disputes filed with evidence',
        'Detail pages, images and A+ Content kept correct',
        'Amazon Ads campaigns managed for your 1P ASINs',
        'A monthly report from Amazon\'s retail analytics',
    ],
    'fitFor' => [
        'Brands already selling to Amazon Retail through Vendor Central',
        'Vendors losing margin to chargebacks, shortage claims and deductions',
        'Brands with incorrect detail pages they cannot get fixed',
        'Vendors deciding whether to stay on 1P, move to Seller Central or run both',
    ],
    'notFitFor' => [
        'You do not yet have a Vendor Central invitation: Amazon decides who becomes a vendor',
        'You need someone to negotiate your annual terms for you',
        'You want to sell direct to shoppers and set your own prices: that is Seller Central',
    ],
    'faqs' => [
        ['What is Amazon Vendor Central?', 'Vendor Central is the portal brands use when they sell to Amazon as a wholesale supplier, known as first-party or 1P. Amazon issues purchase orders, buys the stock, sets the retail price and sells it to shoppers. Seller Central is the third-party (3P) route, where you sell directly to shoppers and set your own prices.'],
        ['How do you get onto Amazon Vendor Central?', 'Vendor Central is invitation-only. Amazon Retail invites brands it wants to buy from, usually based on demand and sales on Amazon or elsewhere.'],
        ['What are Amazon vendor chargebacks?', 'Chargebacks are fees Amazon deducts when a shipment breaks its supply chain rules, for example on labelling, packaging, appointments or advance shipping notices. Some are avoidable with better processes, and some are raised in error and can be disputed.'],
        ['Should I use Vendor Central or Seller Central?', 'It depends on how much control you want over price, stock and content, and on your margins after Amazon\'s terms. Many brands run both for different products. We can review your numbers and tell you which route makes sense.'],
        ['How much does Vendor Central management cost?', 'We quote after a free consultation, in writing, based on the size of the catalogue and the work the account needs. You see the scope and the figure before we start.'],
    ],
    'capabilities' => [
        ['name' => 'Purchase order management', 'desc' => 'POs reviewed against stock and confirmed on time, so fill rates stay healthy and Amazon keeps ordering.'],
        ['name' => 'Chargebacks and shortages', 'desc' => 'Deductions reviewed line by line and disputed with proof of delivery, ASNs and carrier records where they are wrong.'],
        ['name' => 'Catalogue and content', 'desc' => 'Detail page corrections, images, attributes and A+ Content, with cases opened when Amazon\'s data overrides yours.'],
        ['name' => 'Amazon Ads for vendors', 'desc' => 'Sponsored Products, Sponsored Brands and Sponsored Display for 1P ASINs, managed against sell-through and margin.'],
        ['name' => 'Retail analytics', 'desc' => 'Sales, traffic, inventory and forecast reports read every week and turned into actions.'],
        ['name' => '1P and 3P planning', 'desc' => 'A clear view of which products belong on Vendor Central and which would earn more through Seller Central.'],
    ],
    'related' => [
        ['Amazon account management', 'services.amazon'],
        ['Amazon PPC management', 'services.amazon.ppc-management'],
        ['Amazon A+ Content and Storefront design', 'services.amazon.a-plus-storefront'],
        ['Amazon brand protection', 'services.amazon.brand-protection'],
    ],
])
@endsection
