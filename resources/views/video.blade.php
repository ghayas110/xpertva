@extends('layouts.site')

{{-- A watch page: one video as the main content of the page, which is what
     Google needs before it will index a video. Content: config/content.php
     (videos). The same file still plays inline on the home and team pages;
     this page is the one Google indexes it from. --}}
@section('title', $video['title'])
@section('meta_description', \Illuminate\Support\Str::limit($video['description'], 155, '…', true))

@php
    $url = route('videos.show', $slug);
    $services = collect($video['services'] ?? [])
        ->map(fn ($r) => (config('content.services', [])[$r] ?? null) ? ['route' => $r] + config('content.services')[$r] : null)
        ->filter(fn ($s) => $s && Route::has($s['route']))
        ->values();
    $hasCases = class_exists(\App\Support\AmazonCases::class) && Route::has('work.amazon-cases');
@endphp

@push('head')
<link rel="canonical" href="{{ $url }}">
{{-- The poster is the page's largest paint on phones; fetch it first. --}}
<link rel="preload" as="image" href="{{ asset($video['poster']) }}" fetchpriority="high">
<meta property="og:type" content="video.other">
<meta property="og:title" content="{{ $video['h1'] }}">
<meta property="og:description" content="{{ $video['description'] }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:image" content="{{ asset($video['poster']) }}">
<meta property="og:video" content="{{ asset($video['file']) }}">
<meta property="og:video:type" content="video/mp4">
<meta property="og:video:width" content="{{ $video['width'] }}">
<meta property="og:video:height" content="{{ $video['height'] }}">
<meta name="twitter:card" content="summary_large_image">
@endpush

@include('site.breadcrumbs', ['trail' => [['Work', route('work')]], 'current' => $video['h1']])

@push('schema')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@@context' => 'https://schema.org',
    '@type' => 'VideoObject',
    '@id' => $url . '#video',
    'name' => $video['h1'],
    'description' => $video['description'],
    'thumbnailUrl' => [asset($video['poster'])],
    'uploadDate' => $video['uploaded'],
    'duration' => $video['duration'],
    'contentUrl' => asset($video['file']),
    'encodingFormat' => 'video/mp4',
    'width' => $video['width'],
    'height' => $video['height'],
    'inLanguage' => 'en',
    'transcript' => $video['transcript'] ? implode("\n\n", $video['transcript']) : null,
    'publisher' => ['@id' => 'https://xpertva.com/#organization'],
    'mainEntityOfPage' => $url,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')

<section class="phead">
    <div class="wrap">
        <a class="crumb" href="{{ route('work') }}">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
            All work
        </a>
        <div class="watch">
            <div class="watch__player">
                <video controls preload="metadata" playsinline
                       width="{{ $video['width'] }}" height="{{ $video['height'] }}"
                       poster="{{ asset($video['poster']) }}"
                       title="{{ $video['h1'] }}">
                    <source src="{{ asset($video['file']) }}" type="video/mp4">
                    Your browser cannot play this video. <a href="{{ asset($video['file']) }}">Download it (MP4)</a>.
                </video>
            </div>
            <div class="watch__text">
                <p class="eyebrow mb-2">Client video</p>
                <h1 class="display display--sm mb-3" style="max-width:18ch">{{ $video['h1'] }}</h1>
                <p class="lede" style="max-width:52ch">{{ $video['description'] }}</p>
                <dl class="casefacts mt-3">
                    <div><dt>Speaker</dt><dd>{{ $video['speaker'] }}</dd></div>
                    <div><dt>Account</dt><dd>{{ $video['context'] }}</dd></div>
                    <div><dt>Length</dt><dd>{{ $video['length'] }}</dd></div>
                    <div><dt>Published</dt><dd><time datetime="{{ $video['uploaded'] }}">{{ \Illuminate\Support\Carbon::parse($video['uploaded'])->format('F j, Y') }}</time></dd></div>
                </dl>
            </div>
        </div>
    </div>
</section>

@if (! empty($video['transcript']))
<section class="section--tight" style="padding-block:clamp(3rem,6vw,5rem)">
    <div class="wrap">
        <h2 class="h3 mb-3">Transcript</h2>
        <div class="prose" style="max-width:65ch">
            @foreach ($video['transcript'] as $para)
                <p class="body mb-2">{{ $para }}</p>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section--tight" style="background:var(--paper-2);padding-block:clamp(3rem,6vw,5rem)">
    <div class="wrap">
        <div class="duo" style="align-items:start">
            <div>
                <h2 class="h3 mb-2">What we do for sellers like this</h2>
                <p class="body mb-3">The account in this video is run through these services.</p>
                <div class="related">
                    @foreach ($services as $svc)
                        <a href="{{ route($svc['route']) }}"><span>{{ $svc['label'] }}</span>@include('site.arrow')</a>
                    @endforeach
                </div>
            </div>
            <div>
                <h2 class="h3 mb-2">See the results in writing</h2>
                <p class="body mb-3">Seller Central figures and Amazon's own replies, with brand names removed.</p>
                <div class="related">
                    @foreach (config('content.case_studies', []) as $caseSlug => $study)
                        @if (Route::has('work.case'))
                            <a href="{{ route('work.case', $caseSlug) }}"><span>{{ $study['h1'] }}</span>@include('site.arrow')</a>
                        @endif
                    @endforeach
                    @if ($hasCases)
                        <a href="{{ route('work.amazon-cases') }}"><span>All Amazon case files</span>@include('site.arrow')</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@include('site.cta')

@endsection
