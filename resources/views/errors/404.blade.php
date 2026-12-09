@extends('layouts.site')

{{-- Branded 404. Laravel still sends the 404 status; this only replaces the
     framework's plain "Not Found" page, so a visitor who follows an old or
     mistyped link lands somewhere useful instead of leaving. No canonical
     and noindex: a missing page has nothing to index. --}}
@section('title', 'Page not found | XpertVA')
@section('meta_description', 'This page does not exist or has moved. Find XpertVA services, case studies and guides for Amazon, Shopify, Walmart and eBay sellers.')

@push('head')
<meta name="robots" content="noindex">
@endpush

@section('content')
<section class="phead">
    <div class="wrap" style="max-width:52rem">
        <p class="eyebrow mb-2">Error 404</p>
        <h1 class="display display--sm mb-3">We could not find that page</h1>
        <p class="lede mb-4" style="max-width:52ch">
            The link may be old, or the address may have a typo. These are the places most
            people are looking for:
        </p>
        <ul class="caps" style="margin-top:0;list-style:none;padding:0">
            @foreach ([
                ['Amazon account management', 'services.amazon', 'Listings, PPC, account health and brand protection, run day to day.'],
                ['All services', 'services.index', 'Amazon, Shopify, Walmart, eBay, virtual assistants and web builds.'],
                ['Case studies', 'work', 'Real accounts, real numbers, and Amazon\'s own replies to our cases.'],
                ['Guides and articles', 'blog.index', 'How-to guides for marketplace sellers, written by our account managers.'],
            ] as [$label, $route, $desc])
                @if (Route::has($route))
                    <li class="caps__item">
                        <h2 class="h3"><a href="{{ route($route) }}">{{ $label }}</a></h2>
                        <p>{{ $desc }}</p>
                    </li>
                @endif
            @endforeach
        </ul>
        <div class="mt-4" style="display:flex;flex-wrap:wrap;gap:.6rem">
            <a class="btn btn--primary" href="{{ route('home') }}">Go to the home page @include('site.arrow')</a>
            @if (Route::has('contact'))
                <a class="btn btn--ghost" href="{{ route('contact') }}">Tell us what you were looking for</a>
            @endif
        </div>
    </div>
</section>
@endsection
