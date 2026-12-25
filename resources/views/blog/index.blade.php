@extends('layouts.site')

@section('title', 'Blog: Amazon & eCommerce Growth Insights | XpertVA')
@section('meta_description', 'Playbooks and case studies on Amazon listing optimization, PPC strategy, Shopify growth and virtual assistant best practice, from the XpertVA team.')

@push('head')
{{-- Each listing names itself as canonical, keeping only the parameters
     that change what is listed (category, search, page > 1). Tracking
     parameters such as utm_* are dropped. Pointing ?page=2 and the filtered
     views at plain /blog told Google they were copies of page 1, which they
     are not, and Search Console filed them as "Alternate page with proper
     canonical tag" (527 URLs on 15 Dec 2026).
     Filtered and searched views are for visitors, not the index: their
     content is a subset of /blog. noindex,follow keeps the posts they link
     to discoverable while keeping hundreds of filter combinations out of
     Google. Plain /blog and its pages (?page=2) stay indexable. --}}
@php
    $canonicalParams = array_filter([
        'category' => request('category'),
        'q'        => request('q'),
        'page'     => (int) request('page', 1) > 1 ? (int) request('page') : null,
    ], fn ($v) => $v !== null && $v !== '');
    $blogCanonical = url('/blog') . ($canonicalParams ? '?' . http_build_query($canonicalParams, '', '&', PHP_QUERY_RFC3986) : '');
@endphp
<link rel="canonical" href="{{ $blogCanonical }}">
@if (request()->filled('q') || request()->filled('category'))
<meta name="robots" content="noindex, follow">
@endif
<meta property="og:type" content="website">
<meta property="og:title" content="Blog & Insights | XpertVA">
<meta property="og:description" content="Playbooks, case studies, and expert insights for Amazon, eBay, Shopify, and Walmart sellers.">
<meta property="og:url" content="{{ $blogCanonical }}">
<meta name="twitter:card" content="summary_large_image">
<meta property="og:image" content="{{ asset('assets/images/blog/seo-strategies.png') }}">
@endpush

@section('content')

{{-- Header: the heading and the tools to find an article sit together, so
     the page opens with something to do rather than a block of empty space.
     The old two-column grid put "Writing" alone on the left and squeezed the
     heading into the narrow right column, four lines tall. --}}
<section class="phead bloghead">
    <div class="wrap">
        <div class="bloghead__grid">
            <div>
                <p class="eyebrow mb-2">The XpertVA blog</p>
                <h1 class="display display--sm">Amazon and eCommerce Growth Insights</h1>
            </div>
            <div class="bloghead__side">
                <p class="lede">
                    Playbooks from running Amazon, Shopify and Walmart accounts every day:
                    PPC, listings, account health and hiring, written so you can use them
                    whether or not you ever hire us.
                </p>
                <form method="GET" action="{{ route('blog.index') }}" class="searchbar" role="search">
                    <label for="blog-q" class="sr-only">Search articles</label>
                    <input id="blog-q" type="search" name="q" value="{{ request('q') }}" placeholder="Search articles">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <button type="submit" class="btn btn--primary">Search</button>
                </form>
            </div>
        </div>

        <div class="bloghead__bar">
            @if ($categories->count())
                <div class="chips" role="group" aria-label="Filter articles by category">
                    <a class="chip" href="{{ route('blog.index') }}"
                       aria-pressed="{{ request('category') ? 'false' : 'true' }}">All</a>
                    @foreach ($categories as $category)
                        {{-- Category links never carry the search term: category x search term
                             was the source of the URL explosion in Search Console. --}}
                        @php
                            // A category with a hub page links straight to it: the
                            // ?category= URL only 301s there anyway, and an internal
                            // link should never point at a redirect.
                            $hub = collect((array) config('content.blog_categories', []))
                                ->search(fn ($m) => ($m['name'] ?? null) === $category);
                        @endphp
                        <a class="chip" href="{{ $hub ? route('blog.category', $hub) : route('blog.index', ['category' => $category]) }}"
                           aria-pressed="{{ request('category') === $category ? 'true' : 'false' }}">{{ $category }}</a>
                    @endforeach
                </div>
            @endif
            <p class="bloghead__count">
                @if (request('q') || request('category'))
                    {{ $blogs->total() }} {{ \Illuminate\Support\Str::plural('article', $blogs->total()) }} found
                    &middot; <a class="tlink" href="{{ route('blog.index') }}">Clear filters</a>
                @else
                    {{ $blogs->total() }} articles
                @endif
            </p>
        </div>
    </div>
</section>

<section class="section" style="padding-top:clamp(1rem,2vw,1.75rem)">
    <div class="wrap">

        @if ($blogs->count())
            @php
                $featured = $blogs->first();
                $rest = $blogs->slice(1);
            @endphp

            <div class="posts">
                @include('blog._card', ['post' => $featured, 'lead' => true])
                @foreach ($rest as $post)
                    @include('blog._card', ['post' => $post])
                @endforeach
            </div>

            @if ($blogs->hasPages())
                <nav class="pager" aria-label="Article pages">
                    {{ $blogs->onEachSide(1)->links('blog._pager') }}
                </nav>
            @endif
        @else
            <div class="empty">
                <p class="h3">Nothing matches that yet</p>
                <p class="body">
                    @if (request('q') || request('category'))
                        Try a different search, or browse everything we have published.
                    @else
                        The first articles are on their way.
                    @endif
                </p>
                <a class="btn btn--ghost mt-2" href="{{ route('blog.index') }}">Show all articles</a>
            </div>
        @endif
    </div>
</section>

@include('site.cta', [
    'heading' => 'Rather have this done for you?',
    'body'    => 'Book thirty minutes with an operator who runs accounts like yours. You leave with a written view of what to change first.',
])

@endsection
