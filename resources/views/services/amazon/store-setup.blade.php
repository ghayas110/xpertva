@extends('layouts.site')

@section('title', 'Amazon Store Setup Services | XpertVA')
@section('meta_description', 'Amazon store setup services: seller account registration, Brand Registry, first listings, FBA settings and your Amazon Store, done in order.')
@section('head_tone', 'site-head--on-dark')

@push('head')
<link rel="canonical" href="{{ url('/services/amazon/store-setup') }}">
<meta property="og:type" content="website">
<meta property="og:title" content="Amazon Store Setup Services | XpertVA">
<meta property="og:description" content="Seller Central registration, Brand Registry, first listings, FBA and your Amazon Store, set up in the right order.">
<meta property="og:url" content="{{ url('/services/amazon/store-setup') }}">
<meta property="og:image" content="{{ asset('assets/photos/packaging-kraft.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
@endpush

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Service",
  "name": "Amazon Store Setup",
  "serviceType": "Amazon Seller Account and Store Setup",
  "provider": { "@@id": "https://xpertva.com/#organization" },
  "areaServed": { "@@type": "Country", "name": "United States" },
  "description": "Amazon seller account registration support, Brand Registry enrolment, first product listings, shipping and FBA settings, and Amazon Store design for brands launching on Amazon.",
  "url": "{{ url('/services/amazon/store-setup') }}"
}
</script>
@endpush

@section('content')
@include('site.service', [
    'parent'   => ['label' => 'Amazon services', 'route' => 'services.amazon'],
    'title'    => 'Amazon Store Setup Services',
    'kicker'   => 'Launching on Amazon',
    'lede'     => 'Most launch problems on Amazon are set up in the first week. We set the account up so they never start.',
    'photo'    => 'assets/photos/packaging-kraft.jpg',
    'photoAlt' => 'Kraft-paper product packaging stacked ready for a first shipment.',
    'intro'    => 'A new Amazon account asks for dozens of decisions before the first sale: the selling plan, tax and bank details, identity verification, Brand Registry, product IDs, categories that need approval, shipping templates and whether to use FBA. Getting them wrong costs weeks later in verification loops, duplicate listings and suppressed offers. Our Amazon store setup service handles that work in the right order.',
    'definition' => 'Amazon store setup is the work of getting a brand ready to sell on Amazon: registering the seller account, enrolling in Brand Registry, creating the first product listings, setting shipping or Fulfillment by Amazon, and building the brand\'s Amazon Store. XpertVA prepares and submits each step with you, so avoidable errors do not hold up the account or the first listings.',
    'process' => [
        ['name' => 'Plan the account', 'desc' => 'We agree the marketplaces, the selling plan, fulfillment method and the catalog you will launch with, and list the documents registration will ask for.'],
        ['name' => 'Register and verify', 'desc' => 'You hold the account and its login. We prepare the business, tax and bank details with you and get you prepared for verification, with every document Amazon asks for ready beforehand. The decision is Amazon\'s.'],
        ['name' => 'Brand and catalog', 'desc' => 'Brand Registry enrolment with your trademark, category approvals where needed, and the first listings built from keyword research.'],
        ['name' => 'Ready to sell', 'desc' => 'Shipping templates or FBA settings, the first inbound shipment, your Amazon Store and a launch checklist handed over in writing.'],
    ],
    'deliverables' => [
        'A setup plan with the documents you need ready',
        'Seller Central account settings checked: tax, bank, returns, notifications and user permissions',
        'Brand Registry enrolment submitted with your trademark details',
        'First product listings built and live',
        'Shipping templates or FBA settings and the first shipment plan',
        'Your Amazon Store built and submitted for review',
    ],
    'fitFor' => [
        'Brands opening their first Amazon seller account',
        'Shopify or wholesale brands adding Amazon as a channel',
        'Sellers whose registration is stuck in verification or was set up in a hurry',
        'Brands expanding to another Amazon marketplace',
    ],
    'notFitFor' => [
        'You want us to own or register the account in our name: the account must always be yours',
        'You have no trademark plan and need Brand Registry tomorrow',
        'The products are restricted and you cannot get the approvals Amazon requires',
    ],
    'faqs' => [
        ['What do I need to set up an Amazon seller account?', 'Amazon asks for business details, a government-issued ID, a bank account for payouts, a chargeable credit card, a phone number and tax information. Most new sellers also complete an identity verification call. The exact list depends on your country and the marketplace.'],
        ['Should I choose the Individual or Professional selling plan?', 'Individual charges a fee per item sold; Professional is a monthly subscription. Professional is needed for most brand tools, advertising and selling at volume. Check the current fees on Amazon\'s own pricing page, because they change.'],
        ['Do I need a trademark for Amazon Brand Registry?', 'Yes. Brand Registry needs a registered trademark or, in many countries, a pending trademark application. Your brand name must also appear on your products or packaging.'],
        ['How long does Amazon store setup take?', 'It depends mostly on Amazon\'s verification and on your trademark. Account registration can take a few days to a few weeks. Brand Registry follows once your trademark details are accepted.'],
        ['How much do Amazon store setup services cost?', 'We quote after a free consultation, in writing, based on the marketplaces, the number of products and whether you need Brand Registry and an Amazon Store. You see the scope and the figure before we start.'],
    ],
    'capabilities' => [
        ['name' => 'Seller account registration', 'desc' => 'Business, tax and payout details prepared with you, and your identity documents checked and prepared for verification.'],
        ['name' => 'Brand Registry', 'desc' => 'Enrolment with your trademark, brand roles set, and the brand tools switched on once approved.'],
        ['name' => 'First product listings', 'desc' => 'Titles, bullets, images and backend terms built from keyword research, with variations structured correctly from day one.'],
        ['name' => 'Category approvals', 'desc' => 'Ungating requests for restricted categories and brands, with the invoices and documents Amazon asks for.'],
        ['name' => 'FBA and shipping', 'desc' => 'Fulfillment by Amazon or merchant-fulfilled shipping templates, labeling rules and the first inbound shipment.'],
        ['name' => 'Amazon Store and A+', 'desc' => 'A branded multi-page Amazon Store and A+ Content once Brand Registry is approved.'],
    ],
    'proof' => [
        ['value' => '500+', 'label' => 'Brands supported since we opened in 2011'],
        ['value' => '15 yrs', 'label' => 'Setting up and running Seller Central accounts'],
    ],
    'related' => [
        ['Amazon product listing services', 'services.amazon.product-listing'],
        ['Amazon A+ Content and Storefront design', 'services.amazon.a-plus-storefront'],
        ['Amazon store management', 'services.amazon-ops'],
        ['Amazon PPC management', 'services.amazon.ppc-management'],
    ],
])
@endsection
