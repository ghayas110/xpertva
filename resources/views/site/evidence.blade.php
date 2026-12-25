{{--
  One real screenshot with a plain reading of it, for a service page.
    $evidence : ['heading', 'text', 'image', 'alt', 'ratio' (CSS aspect-ratio),
                 'link' => [label, url] (optional)]
--}}
<section class="section">
    <div class="wrap">
        <div class="duo">
            <div>
                <h2 class="h2 mb-3" data-split-heading>{{ $evidence['heading'] }}</h2>
                <p class="body">{{ $evidence['text'] }}</p>
                @isset($evidence['link'])
                    <p class="mt-3"><a class="tlink" href="{{ $evidence['link'][1] }}">{{ $evidence['link'][0] }}</a></p>
                @endisset
            </div>
            <div class="photo reveal-media duo__media" style="aspect-ratio:{{ $evidence['ratio'] ?? '16/9' }}">
                <x-img src="{{ asset($evidence['image']) }}" alt="{{ $evidence['alt'] }}" loading="lazy" decoding="async" sizes="(min-width: 900px) 55vw, 100vw" />
            </div>
        </div>
    </div>
</section>
