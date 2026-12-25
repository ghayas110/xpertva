@extends('layouts.site')

@section('title', $meta['title'] ?? $meta['h1'])
@section('meta_description', $meta['description'])

@push('head')
{{-- Unlike the ?category= filter views, a hub page is meant to be indexed:
     it has its own URL, its own copy and a stable set of posts. The filter
     views 301 here when they carry no search term, so one URL collects the
     signal instead of dozens of noindex combinations. --}}
@php
    $catUrl = route('blog.category', $slug)
        . ($posts->currentPage() > 1 ? '?page=' . $posts->currentPage() : '');
@endphp
<link rel="canonical" href="{{ $catUrl }}">
<meta property="og:type" content="website">
<meta property="og:title" content="{{ $meta['title'] ?? $meta['h1'] }}">
<meta property="og:description" content="{{ $meta['description'] }}">
<meta property="og:url" content="{{ $catUrl }}">
<meta name="twitter:card" content="summary_large_image">
<meta property="og:image" content="{{ asset('assets/images/blog/seo-strategies.png') }}">

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'CollectionPage',
    'name'     => $meta['h1'],
    'description' => $meta['description'],
    'url'      => $catUrl,
    'isPartOf' => ['@type' => 'Blog', 'name' => 'The XpertVA blog', 'url' => url('/blog')],
    'mainEntity' => [
        '@type' => 'ItemList',
        'numberOfItems' => $posts->total(),
        'itemListElement' => $posts->values()->map(fn ($p, $i) => [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'url'      => route('blog.show', $p->slug),
            'name'     => $p->title,
        ])->all(),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => url('/blog')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $meta['h1'], 'item' => $catUrl],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')

<section class="phead bloghead">
    <div class="wrap">
        {{-- Matches the back link on a post page: .crumb is a single link with
             a chevron, not a trail. The BreadcrumbList above still describes
             the full Home > Blog > category path for Google. --}}
        <a class="crumb" href="{{ route('blog.index') }}">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
            All writing
        </a>

        <div class="bloghead__grid">
            <div>
                <p class="eyebrow mb-2">The XpertVA blog</p>
                <h1 class="display display--sm">{{ $meta['h1'] }}</h1>
            </div>
            <div class="bloghead__side">
                @foreach ($meta['intro'] as $i => $para)
                    <p class="{{ $i === 0 ? 'lede' : 'body' }}">{{ $para }}</p>
                @endforeach
            </div>
        </div>

        <div class="bloghead__bar">
            <div class="chips" role="group" aria-label="Browse the blog">
                <a class="chip" href="{{ route('blog.index') }}">All articles</a>
                <a class="chip" href="{{ route('blog.category', $slug) }}" aria-pressed="true">{{ $meta['name'] }}</a>
            </div>
            <p class="bloghead__count">
                {{ $posts->total() }} {{ \Illuminate\Support\Str::plural('article', $posts->total()) }}
            </p>
        </div>
    </div>
</section>

<section class="section" style="padding-top:clamp(1rem,2vw,1.75rem)">
    <div class="wrap">
        @php
            $featured = $posts->first();
            $rest = $posts->slice(1);
        @endphp

        <div class="posts">
            @include('blog._card', ['post' => $featured, 'lead' => true])
            @foreach ($rest as $post)
                @include('blog._card', ['post' => $post])
            @endforeach
        </div>

        @if ($posts->hasPages())
            <nav class="pager" aria-label="Article pages">
                {{ $posts->onEachSide(1)->links('blog._pager') }}
            </nav>
        @endif

        @if (! empty($meta['service']) && \Illuminate\Support\Facades\Route::has($meta['service']))
            <p class="body mt-3">
                Want this run for you rather than done yourself?
                See <a class="tlink" href="{{ route($meta['service']) }}">what our {{ $meta['name'] }} team handles</a>.
            </p>
        @endif
    </div>
</section>

@include('site.cta', [
    'heading' => 'Rather have this done for you?',
    'body'    => 'Book thirty minutes with an operator who runs accounts like yours. You leave with a written view of what to change first.',
])

@endsection
