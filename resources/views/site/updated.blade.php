{{--
  "Updated <date>" for a service page, from config/content.php
  (page_updated, keyed by route name). Also sends the same date as
  dateModified, so what the reader sees and what search engines read agree.
  Renders nothing for a route with no date.

  Optional: $route (defaults to the current route name).
--}}
@php
    $updatedRoute = $route ?? request()->route()?->getName();
    $updatedOn = config('content.page_updated', [])[$updatedRoute] ?? null;
@endphp
@if ($updatedOn)
    <p class="updated">Updated <time datetime="{{ $updatedOn }}">{{ \Illuminate\Support\Carbon::parse($updatedOn)->format('F j, Y') }}</time></p>
    @push('schema')
    <script type="application/ld+json">
    {!! json_encode([
        '@@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'url' => url()->current(),
        'dateModified' => $updatedOn,
        'isPartOf' => ['@id' => 'https://xpertva.com/#website'],
        'publisher' => ['@id' => 'https://xpertva.com/#organization'],
    ], JSON_UNESCAPED_SLASHES) !!}
    </script>
    @endpush
@endif
