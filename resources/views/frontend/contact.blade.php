@extends('frontend.layout')

@section('content')
@php
    $contactEyebrow = get_field('contact_intro_eyebrow', $page) ?: $page?->subtitle;
    $contactIntroDesc = get_field('contact_intro_description', $page) ?: $page?->content;
    $bannerImg = $page?->banner_image ?: option_field('common_banner');
    $bannerImgUrl = $bannerImg ? (\Illuminate\Support\Str::startsWith($bannerImg, ['http://', 'https://']) ? $bannerImg : asset($bannerImg)) : null;
    $contactTalkHeading = get_field('contact_talk_heading', $page);
    $contactTalkDesc = get_field('contact_talk_description', $page);
    $contactFormHeading = get_field('contact_form_heading', $page);
    $contactFormNote = get_field('contact_form_note', $page);
@endphp
<section class="page-intro section">
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $page?->title ?? 'Contact Us' }}</span>
    </nav>
    <div class="stack">
      @if(!empty($contactEyebrow))<p class="eyebrow">{{ $contactEyebrow }}</p>@endif
      @if(!empty($page?->title))<h1>{{ $page->title }}</h1>@endif
      @if($bannerImgUrl)
        <img class="cms-public-image" src="{{ $bannerImgUrl }}" alt="{{ $page?->title ?? '' }}" loading="lazy">
      @endif
      @if(!empty($contactIntroDesc))
        <div>{!! \App\Support\RichText::render($contactIntroDesc) !!}</div>
      @endif
    </div>
  </div>
</section>

<section class="section">
  <div class="split contact-layout wrap">
    <div class="stack">
      @if(!empty($contactTalkHeading))<h2>{{ $contactTalkHeading }}</h2>@endif
      @if(!empty($contactTalkDesc))<p>{{ $contactTalkDesc }}</p>@endif
      @if(!empty($site_brand['phone']))
        <a class="button" href="tel:{{ $site_brand['phone_raw'] ?? $site_brand['phone'] }}">Call {{ $site_brand['phone'] }}</a>
      @endif
      
      @if(!empty($data['contact_address']))
        <div class="location-card">
          <address>
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 10c0 5-7 10-7 10s-7-5-7-10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.3"/></svg>
            <strong>{{ $data['contact_address'] }}</strong>
            <a href="{{ 'https://www.google.com/maps/search/?'.http_build_query(['api' => 1, 'query' => $data['contact_address']]) }}" target="_blank" rel="noopener">View area on map</a>
          </address>
        </div>
      @endif
    </div>

    <!-- Enquiry Form -->
    <form class="contact-panel stack" id="enquiry-form" method="post" action="{{ route('enquiries.submit') }}" data-endpoint="{{ route('api.enquiries.submit') }}" aria-labelledby="enquiry-title">
      @csrf

      @if(!empty($contactFormHeading))<h2 id="enquiry-title">{{ $contactFormHeading }}</h2>@endif
      
      @if(session('success'))
        <div style="padding: 1rem; background: var(--sage); border: 1px solid var(--ink); border-radius: 0.5rem; color: var(--ink); font-weight: 700;">
          {{ session('success') }}
        </div>
      @endif

      @if($errors->any())
        <div style="padding: 1rem; background: #fee2e2; border: 1px solid #ef4444; border-radius: 0.5rem; color: #991b1b; font-size: 0.9rem;">
          <ul style="margin: 0; padding-left: 1.25rem;">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if(!empty($contactFormNote))<p class="form-note" id="form-note">{{ $contactFormNote }}</p>@endif
      
      <div class="form-grid">
        <label for="name">Name (required)
          <input id="name" name="name" autocomplete="name" required maxlength="100" value="{{ old('name') }}">
        </label>
        
        <label for="email">Email (required)
          <input id="email" name="email" type="email" autocomplete="email" required maxlength="254" value="{{ old('email') }}">
        </label>
        
        <label for="phone">Phone
          <input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="35" value="{{ old('phone') }}">
        </label>
        
        <label for="service">Service (required)
          <select id="service" name="service" required>
            <option value="">Select a service</option>
            <option value="accommodation" {{ (old('service') === 'accommodation' || request('service') === 'accommodation') ? 'selected' : '' }}>Accommodation Support</option>
            <option value="cleaning" {{ (old('service') === 'cleaning' || request('service') === 'cleaning') ? 'selected' : '' }}>Cleaning Services</option>
            <option value="general" {{ (old('service') === 'general' || request('service') === 'general') ? 'selected' : '' }}>General Enquiry</option>
          </select>
        </label>
        
        <label class="field-wide" for="message">Message (required)
          <textarea id="message" name="message" required maxlength="2000" aria-describedby="message-help">{{ old('message') }}</textarea>
        </label>
      </div>
      
      <p class="form-note" id="message-help">Include your suburb and preferred timing. Keep health and other sensitive details out of this form.</p>
      <p class="form-note"><a href="{{ route('privacy') }}">Privacy Policy</a></p>
      
      <div>
        <button class="button" type="submit">Send Enquiry</button>
      </div>
      <p class="form-status" id="form-status" role="status"></p>
    </form>
  </div>
</section>
@endsection
