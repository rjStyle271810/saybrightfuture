@extends('frontend.layout')

@php
    $badgeText = get_field('thank_you_badge_text', $page) ?: 'Enquiry received';
    $eyebrow = get_field('thank_you_eyebrow', $page) ?: ($page?->subtitle ?: "YOU'RE ONE STEP CLOSER");
    $heading = get_field('thank_you_heading', $page) ?: ($page?->title ?: 'Thank you');
    $headingAccent = get_field('thank_you_heading_accent', $page) ?: 'A brighter future awaits.';
    $description = get_field('thank_you_description', $page) ?: ($page?->content ?: 'Your enquiry has been received. Our team will be in touch to help with your next steps.');
    $stepsTitle = get_field('thank_you_steps_title', $page) ?: 'What happens next';
    $steps = get_field('thank_you_steps', $page);
    if (!is_array($steps) || empty($steps)) {
        $steps = [
            ['title' => '1. Enquiry review', 'description' => 'Our Melbourne team reviews your support needs and preferred services.'],
            ['title' => '2. Personalised consultation', 'description' => 'We arrange a friendly phone or in-home discussion at a time that suits you.'],
            ['title' => '3. Tailored support plan', 'description' => 'Your support services are thoughtfully matched and scheduled around your goals.'],
        ];
    }
    $btnLabel = get_field('thank_you_button_label', $page) ?: 'Explore Services';
    $btnUrl = get_field('thank_you_button_url', $page) ?: route('services.index');

    $cardImg = get_field('thank_you_image', $page) ?: ($page?->banner_image ?: option_field('common_banner'));
    $cardImgUrl = $cardImg ? (\Illuminate\Support\Str::startsWith($cardImg, ['http://', 'https://']) ? $cardImg : asset($cardImg)) : null;
    $imgTitle = get_field('thank_you_image_title', $page) ?: ($site_brand['site_name'] ?? 'Sayo Bright Future Support');
    $imgSubtitle = get_field('thank_you_image_subtitle', $page) ?: 'Thoughtful accommodation support & trusted home care across Melbourne';
@endphp

@section('meta_title', $page?->meta_title ?: ($heading . ' ' . $headingAccent))
@section('meta_description', $page?->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($description), 155))

@section('content')
<section class="thank-you-page-section section">
  <div class="wrap">
    <div class="thank-you-split-card">

      {{-- Left Content Column --}}
      <div class="thank-you-left">
        @if(filled($badgeText))
          <div class="thank-you-pill">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ $badgeText }}</span>
          </div>
        @endif

        @if(filled($eyebrow))
          <p class="thank-you-kicker">{{ $eyebrow }}</p>
        @endif

        <h1 class="thank-you-headline">
          {{ $heading }}
          @if(filled($headingAccent))
            <em>{{ $headingAccent }}</em>
          @endif
        </h1>

        @if(filled($description))
          <div class="thank-you-lead prose">
            {!! \App\Support\RichText::render($description) !!}
          </div>
        @endif

        @if(!empty($steps))
          <div class="thank-you-next-box">
            <div class="thank-you-next-header">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
              <span>{{ $stepsTitle }}</span>
            </div>
            <ul class="thank-you-steps-list">
              @foreach($steps as $step)
                @continue(empty($step['title']) && empty($step['description']))
                <li>
                  @if(!empty($step['title']))<strong>{{ $step['title'] }}</strong>@endif
                  @if(!empty($step['description']))<span>{{ $step['description'] }}</span>@endif
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="thank-you-cta-row">
          @if(filled($btnLabel) && filled($btnUrl))
            <a class="thank-you-outline-btn" href="{{ $btnUrl }}">
              <span>{{ $btnLabel }}</span>
              <span aria-hidden="true">&rarr;</span>
            </a>
          @endif

          @if(!empty($site_brand['phone']))
            <a class="thank-you-phone-link" href="tel:{{ $site_brand['phone_raw'] ?? $site_brand['phone'] }}">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <span>{{ $site_brand['phone'] }}</span>
            </a>
          @endif
        </div>
      </div>

      {{-- Right Image Column --}}
      @if($cardImgUrl)
        <div class="thank-you-right">
          <div class="thank-you-photo-card">
            <img src="{{ $cardImgUrl }}" alt="{{ $imgTitle }}" fetchpriority="high">
            @if(filled($imgTitle) || filled($imgSubtitle))
              <div class="thank-you-photo-caption">
                @if(filled($imgTitle))<strong>{{ $imgTitle }}</strong>@endif
                @if(filled($imgSubtitle))<span>{{ $imgSubtitle }}</span>@endif
              </div>
            @endif
          </div>
        </div>
      @endif

    </div>
  </div>
</section>
@endsection
