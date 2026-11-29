<section class="cta section">
  <div class="wrap">
    <div class="stack">
      @if(!empty($data['sections']['cta_eyebrow']))
        <p class="eyebrow">{{ $data['sections']['cta_eyebrow'] }}</p>
      @endif
      <h2>
        @if(!empty($data['sections']['cta_title']))
          {{ $data['sections']['cta_title'] }}
        @else
          Let&rsquo;s make everyday living <em>brighter.</em>
        @endif
      </h2>
      <p>{{ ($data['sections']['cta_content'] ?? null) ?: 'Have a question about accommodation support or cleaning services? We’d love to hear from you.' }}</p>
    </div>
    <div class="actions">
      <a class="button bright" href="{{ ($data['sections']['cta_button_url'] ?? null) ?: route('contact', $contactParameters ?? []) }}">{{ ($data['sections']['cta_button_label'] ?? null) ?: 'Contact Us Today' }}</a>
      @if(!empty($site_brand['phone']))
        <a class="text-link" href="tel:{{ $site_brand['phone_raw'] ?? $site_brand['phone'] }}">{{ $site_brand['phone'] }}</a>
      @endif
    </div>
  </div>
</section>
