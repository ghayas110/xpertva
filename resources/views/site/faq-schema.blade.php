{{--
  FAQPage schema for the pages that already had it, built from the same
  $faqs array the page renders, so the markup can never say something the
  reader does not see. (Google retired FAQ rich results in May 2026; this
  keeps the existing markup accurate, it is not there to win a feature.)

  $faqs : array of [question, answer]
--}}
@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
    ], array_values($faqs)),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush
