@extends('layouts.site')

{{-- Suffix kept short: titles were running to 113 characters and Google cuts
     at about 60, so every post was being truncated mid-sentence in results. --}}
{{-- The <title> uses the short keyword-first version from config/content.php
     (seo_titles); the H1 below keeps the full title from the admin. --}}
@section('title', $blog->seoTitle() . ' | XpertVA')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($blog->description ?? $blog->content), 155, '…', true))

@php
    /*
     | One cover URL for the whole page.
     |
     | The old inline expression was asset('assets/images/' . $blog->image),
     | which for a post with no image produced ".../assets/images" — a folder.
     | Google cannot read that as an article image, so 8 of 17 posts were
     | ineligible for Article rich results. Fall back to a real file that is
     | wide enough (1600px) to qualify.
    */
    $author = $blog->author();

    $cover = filled($blog->image)
        ? (filter_var($blog->image, FILTER_VALIDATE_URL) ? $blog->image : asset('assets/images/' . $blog->image))
        : asset('assets/proof/hero-dashboard.jpg');
@endphp

@push('head')
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="article">
<meta property="og:title" content="{{ $blog->seoTitle() }}">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($blog->description ?? $blog->content), 155, '…', true) }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $cover }}">
<meta property="article:published_time" content="{{ $blog->created_at->toIso8601String() }}">
<meta property="article:modified_time" content="{{ $blog->updated_at->toIso8601String() }}">
<meta property="article:section" content="{{ $blog->category }}">
<meta name="twitter:card" content="summary_large_image">
@endpush

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BlogPosting",
  "headline": {!! json_encode($blog->title) !!},
  "description": {!! json_encode(\Illuminate\Support\Str::limit(strip_tags($blog->description ?? $blog->content), 155, '…', true)) !!},
  "image": "{{ $cover }}",
  "wordCount": {{ $wordCount }},
  "articleSection": {!! json_encode($blog->category) !!},
  "datePublished": "{{ $blog->created_at->toIso8601String() }}",
  "dateModified": "{{ $blog->updated_at->toIso8601String() }}",
  "author": {!! json_encode($author ? \App\Support\Authors::schema($author) : ['@type' => 'Organization', '@id' => 'https://xpertva.com/#organization', 'name' => 'XpertVA', 'url' => 'https://xpertva.com'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!},
  "publisher": {
    "@@type": "Organization",
    "@@id": "https://xpertva.com/#organization",
    "name": "XpertVA",
    "logo": { "@@type": "ImageObject", "url": "https://xpertva.com/assets/images/logo-xpertva.png" }
  },
  "mainEntityOfPage": { "@@type": "WebPage", "@@id": "{{ url()->current() }}" }
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
    { "@@type": "ListItem", "position": 2, "name": "Blog", "item": "{{ route('blog.index') }}" },
    { "@@type": "ListItem", "position": 3, "name": {!! json_encode($blog->title) !!}, "item": "{{ url()->current() }}" }
  ]
}
</script>
@endpush

@section('content')

@php
    $shareUrl = urlencode(url()->current());
    $shareTitle = urlencode($blog->title);
@endphp

<div class="reading-bar" data-reading-bar aria-hidden="true"><span></span></div>

<article>
    <header class="phead">
        <div class="wrap" style="max-width:56rem">
            <a class="crumb" href="{{ route('blog.index') }}">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
                All writing
            </a>

            <h1 class="display display--sm mb-3">{{ $blog->title }}</h1>

            @if ($blog->description)
                <p class="lede mb-3">{{ $blog->description }}</p>
            @endif

            @if ($author)
                <a class="byline mb-2" href="{{ $author['url'] }}" rel="author">
                    <x-img src="{{ asset($author['photo']) }}" alt="" width="40" height="40" sizes="40px" loading="lazy" decoding="async" />
                    <span>By <strong>{{ $author['name'] }}</strong>, {{ $author['role'] }}</span>
                </a>
            @elseif (Route::has('team'))
                <a class="byline mb-2" href="{{ route('team') }}"><span>By the <strong>XpertVA team</strong></span></a>
            @endif

            <p class="post__meta">
                <a href="{{ route('blog.index', ['category' => $blog->category]) }}">{{ $blog->category }}</a>
                &nbsp;&nbsp;
                <time datetime="{{ $blog->created_at->toIso8601String() }}">{{ $blog->created_at->format('F j, Y') }}</time>
                &nbsp;&nbsp;{{ $readingMinutes }} min read
                @if ($blog->updated_at->ne($blog->created_at))
                    &nbsp;&nbsp;Updated {{ $blog->updated_at->format('M j, Y') }}
                @endif
            </p>
        </div>
    </header>

    @if ($blog->image)
        <div class="wrap" style="max-width:68rem">
            <div class="photo photo--wide reveal-media">
                <x-img src="{{ $cover }}" alt="{{ $blog->title }}" fetchpriority="high" decoding="async" sizes="(min-width: 1088px) 1040px, 100vw" />
            </div>
        </div>
    @endif

    <div class="section">
        <div class="wrap" style="max-width:56rem">
            @php
                // .prose styles h2, h3, ul, ol and blockquote, but escaping the
                // content meant no article could ever use them — every post
                // rendered as one unbroken wall of text with no headings.
                //
                // Posts written as HTML now render as HTML. The older plain-text
                // posts carry no block tags, so they keep the nl2br treatment
                // and look exactly as they do today.
                $hasMarkup = (bool) preg_match('/<(h2|h3|p|ul|ol|blockquote|table|figure)\b/i', $blog->content);
            @endphp
            <div class="prose" id="article-body">
                {!! $hasMarkup ? $blog->content : nl2br(e($blog->content)) !!}
            </div>

            {{-- Hand the reader on to the service this post supports. The post
                 answers the how-to; the service page is the one meant to rank
                 for the commercial query. The service page links back. --}}
            @if ($service = $blog->supportedService())
                <aside class="callout mt-4" aria-label="Related service">
                    <p class="callout__label">{{ $service['label'] }}</p>
                    <p class="mb-2">{{ $service['pitch'] }}</p>
                    <a class="tlink" href="{{ $service['url'] }}">Explore {{ $service['label'] }}</a>
                </aside>
            @endif

            @if ($blog->tags)
                <ul class="chips mt-4" style="flex-wrap:wrap">
                    @foreach (array_filter(array_map('trim', explode(',', $blog->tags))) as $tag)
                        <li><a class="chip" href="{{ route('blog.index', ['q' => $tag]) }}" rel="nofollow">{{ $tag }}</a></li>
                    @endforeach
                </ul>
            @endif

            <div class="crail__item mt-4" style="border-bottom:1px solid var(--line)">
                <span class="small">Share this article</span>
                <span style="display:flex;gap:1.25rem;flex-wrap:wrap">
                    <a class="tlink" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    <a class="tlink" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer">Facebook</a>
                    <a class="tlink" href="https://x.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer">X</a>
                    <a class="tlink" href="mailto:?subject={{ $shareTitle }}&body={{ $shareUrl }}">Email</a>
                </span>
            </div>
        </div>
    </div>
</article>

@if ($related->count())
    <section class="section" style="background:var(--paper-2)">
        <div class="wrap">
            <h2 class="h2 mb-4" data-split-heading>Keep reading</h2>
            <div class="posts">
                @foreach ($related as $post)
                    @include('blog._card', ['post' => $post])
                @endforeach
            </div>
        </div>
    </section>
@endif

@include('site.cta', [
    'heading' => 'Rather have this done for you?',
    'body'    => 'Book thirty minutes with an operator who runs accounts like yours. You leave with a written view of what to change first.',
])

@endsection
