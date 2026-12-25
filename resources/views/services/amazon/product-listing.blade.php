@extends('layouts.site')

@section('title', 'Amazon Product Listing Services | XpertVA')
@section('meta_description', 'Amazon product listing services: new ASINs, variation families and flat-file uploads, checked live in Seller Central. One product or a whole catalog.')
@section('head_tone', 'site-head--on-dark')

@push('head')
<link rel="canonical" href="{{ url('/services/amazon/product-listing') }}">
<meta property="og:type" content="website">
<meta property="og:title" content="Amazon Product Listing Services | XpertVA">
<meta property="og:description" content="New Amazon listings created, variations built and catalog uploads handled, then checked until every offer is live.">
<meta property="og:url" content="{{ url('/services/amazon/product-listing') }}">
<meta property="og:image" content="{{ asset('assets/photos/retail-bags.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
@endpush

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Service",
  "name": "Amazon Product Listing Services",
  "serviceType": "Amazon Product Listing Creation",
  "provider": { "@@id": "https://xpertva.com/#organization" },
  "areaServed": { "@@type": "Country", "name": "United States" },
  "description": "Creation of new Amazon product listings: product IDs and categories, titles, bullets, images and attributes, variation families, bulk flat-file uploads and listing error fixes.",
  "url": "{{ url('/services/amazon/product-listing') }}"
}
</script>
@endpush

@section('content')
@include('site.service', [
    'parent'   => ['label' => 'Amazon services', 'route' => 'services.amazon'],
    'title'    => 'Amazon Product Listing Services',
    'kicker'   => 'New listings and catalog uploads',
    'lede'     => 'Every product you add to Amazon has to be listed right once. After that, every fix costs more.',
    'photo'    => 'assets/photos/retail-bags.jpg',
    'photoAlt' => 'Branded retail bags lined up for a product shoot.',
    'intro'    => 'Creating a listing looks simple until a variation family splits, a flat file fails on one column, a product lands in the wrong category or Amazon merges your item into someone else\'s ASIN. Our Amazon product listing services create new listings and whole catalogs properly: the right product ID and category, complete attributes, keyword-led copy, correct images and variations that hold together.',
    'definition' => 'Amazon product listing services create new product pages in Seller Central. That covers choosing the category and product type, adding the GTIN or GTIN exemption, writing the title, bullets and description, uploading images, filling the attributes buyers filter by, and building parent and child variations. Large catalogs are uploaded in bulk with flat files. XpertVA does the work and checks each listing is live and correct.',
    'process' => [
        ['name' => 'Collect the product data', 'desc' => 'We gather your product IDs, dimensions, materials, compliance details and images, and flag anything Amazon will require for the category.'],
        ['name' => 'Map keywords and attributes', 'desc' => 'Keyword research decides the title and bullet wording, and every attribute buyers can filter by is filled in.'],
        ['name' => 'Build and upload', 'desc' => 'Single listings are created in Seller Central; catalogs go up through flat files, with variation families built parent first.'],
        ['name' => 'Check it is live', 'desc' => 'We clear upload errors, check each detail page on Amazon, confirm the offer is buyable and record what was created.'],
    ],
    'deliverables' => [
        'New ASINs created, or your offer added to the correct existing ASIN',
        'Titles, bullets, descriptions and backend search terms written from keyword research',
        'Images uploaded to Amazon\'s image rules',
        'Variation families built with the right variation theme',
        'Bulk flat files prepared, uploaded and error-free',
        'A listing log with every ASIN and SKU created',
    ],
    'fitFor' => [
        'Brands launching new products or a new range on Amazon',
        'Sellers moving a catalog onto Amazon from Shopify, Walmart or a wholesale price list',
        'Accounts with failed flat-file uploads or broken variation families',
        'Teams without the time to list hundreds of SKUs properly',
    ],
    'notFitFor' => [
        'Your listings already exist and need to rank and convert better: that is listing optimization',
        'You do not have product IDs, images or product details yet',
        'The products are restricted and you do not have Amazon\'s approval to sell them',
    ],
    'faqs' => [
        ['What is the difference between product listing and listing optimization?', 'Product listing creates a new listing that does not yet exist, or adds your product to Amazon\'s catalog correctly. Listing optimization improves listings that are already live so they rank and convert better. Most new products need the first; most established ones need the second.'],
        ['Do I need a UPC or GTIN to list on Amazon?', 'Usually yes. Amazon asks for a GTIN such as a UPC or EAN, and checks it against the GS1 database. Brands that sell their own products without barcodes can apply for a GTIN exemption.'],
        ['Can you create variation listings?', 'Yes. We build parent and child listings with the correct variation theme, such as size and color, so reviews and rank are shared across the family.'],
        ['Can you list a large catalog in bulk?', 'Yes. We prepare Amazon\'s category flat files, upload them and fix the processing errors until every row is accepted.'],
        ['How much do Amazon product listing services cost?', 'We quote after a free consultation, in writing, based on the number of products, variations and categories. You see the scope and the figure before we start.'],
    ],
    'capabilities' => [
        ['name' => 'New ASIN creation', 'desc' => 'Category, product type, GTIN or exemption and every required attribute, so the listing is accepted and found.'],
        ['name' => 'Keyword-led copy', 'desc' => 'Titles of 75 characters or less, Item Highlights, bullets, descriptions and backend terms written from search data, inside Amazon\'s rules.'],
        ['name' => 'Variation families', 'desc' => 'Parent and child listings with the right variation theme, and broken families repaired.'],
        ['name' => 'Bulk flat-file uploads', 'desc' => 'Catalogs prepared in Amazon\'s category templates and uploaded with every processing error cleared.'],
        ['name' => 'Images and A+', 'desc' => 'Main images to Amazon\'s white-background rules, secondary images that answer buyer questions, and A+ Content for brand owners.'],
        ['name' => 'Listing error fixes', 'desc' => 'Suppressed, stranded and incomplete listings found and fixed after upload.'],
    ],
    'proof' => [
        ['value' => '500+', 'label' => 'Brands supported since we opened in 2011'],
        ['value' => '15 yrs', 'label' => 'Building catalogs in Seller Central'],
    ],
    'related' => [
        ['Amazon listing optimization', 'services.amazon.listing-optimization'],
        ['Amazon SEO and keyword research', 'services.amazon.seo-keyword-research'],
        ['Amazon store setup', 'services.amazon.store-setup'],
        ['Amazon A+ Content and Storefront design', 'services.amazon.a-plus-storefront'],
    ],
])
@endsection
