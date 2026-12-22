{{--
    Client video testimonial, shared by the home and team pages.
    The quote is word for word from the video. The transcript lives in
    config/content.php (videos.amazon-seller-video-testimonial) so this block
    and the /videos watch page always show the same text.
--}}
@php($testimonial = config('content.videos', [])['amazon-seller-video-testimonial'] ?? null)
<figure class="quote">
    <div>
        <blockquote data-split-heading>
            "It's like having an entire expert team in my back pocket."
        </blockquote>
        <figcaption data-anim data-anim-delay="0.1">
            <strong>Managed Amazon seller</strong>
            US marketplace, home and lighting category, selling on Amazon for close to 11 years
            @if (Route::has('videos.show') && $testimonial)
                <a class="quote__watch" href="{{ route('videos.show', 'amazon-seller-video-testimonial') }}">Watch the full video testimonial</a>
            @endif
        </figcaption>
        @if (! empty($testimonial['transcript']))
            <details class="quote__transcript">
                <summary>Read the transcript</summary>
                @foreach ($testimonial['transcript'] as $para)
                    <p>{{ $para }}</p>
                @endforeach
            </details>
        @endif
    </div>
    <div class="quote__media reveal-media" data-anim data-anim-delay="0.15">
        <video controls preload="none" playsinline
               poster="{{ asset('assets/images/customer-poster.jpg') }}"
               title="XpertVA client video testimonial">
            <source src="{{ asset('assets/videos/customer.mp4') }}" type="video/mp4">
            Your browser does not support video playback.
        </video>
    </div>
</figure>
