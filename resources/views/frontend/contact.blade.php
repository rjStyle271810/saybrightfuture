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
    $googleMapEmbed = $data['google_map_embed'] ?? null;
@endphp

{{-- ═══ Hero Banner ═══ --}}
<section class="page-intro section{{ $bannerImgUrl ? ' has-banner-image' : '' }}" @if($bannerImgUrl) style="background-image: url('{{ $bannerImgUrl }}');" @endif>
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $page?->title ?? 'Contact Us' }}</span>
    </nav>
    <div class="stack">
      @if(!empty($contactEyebrow))<p class="eyebrow">{{ $contactEyebrow }}</p>@endif
      @if(!empty($page?->title))<h1>{{ $page->title }}</h1>@endif
      @if(!empty($contactIntroDesc))
        <div>{!! \App\Support\RichText::render($contactIntroDesc) !!}</div>
      @endif
    </div>
  </div>
</section>

{{-- ═══ Trust Strip ═══ --}}
<section class="contact-trust-strip">
  <div class="wrap">
    <div class="trust-badges">
      <div class="trust-badge">
        <svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <span>Secure & Encrypted</span>
      </div>
      <div class="trust-badge">
        <svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span>Response within 24h</span>
      </div>
      <div class="trust-badge">
        <svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <span>No Obligation Enquiry</span>
      </div>
    </div>
  </div>
</section>

{{-- ═══ Contact Info Cards + Form ═══ --}}
<section class="section contact-section">
  <div class="contact-modern-layout wrap">

    {{-- Left Column: Info Cards --}}
    <div class="contact-info-col">
      @if(!empty($contactTalkHeading))
        <h2 class="contact-info-title">{{ $contactTalkHeading }}</h2>
      @endif
      @if(!empty($contactTalkDesc))
        <p class="contact-info-desc">{{ $contactTalkDesc }}</p>
      @endif

      <div class="contact-cards-grid">
        {{-- Phone Card --}}
        @if(!empty($site_brand['phone']))
          <a href="tel:{{ $site_brand['phone_raw'] ?? $site_brand['phone'] }}" class="contact-info-card">
            <div class="contact-info-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <div>
              <strong>Call Us</strong>
              <span>{{ $site_brand['phone'] }}</span>
            </div>
          </a>
        @endif

        {{-- Email Card --}}
        @if(!empty($data['contact_email'] ?? $site_brand['email'] ?? null))
          @php $contactEmail = $data['contact_email'] ?? $site_brand['email']; @endphp
          <a href="mailto:{{ $contactEmail }}" class="contact-info-card">
            <div class="contact-info-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div>
              <strong>Email Us</strong>
              <span>{{ $contactEmail }}</span>
            </div>
          </a>
        @endif

        {{-- Address Card --}}
        @if(!empty($data['contact_address']))
          <a href="{{ 'https://www.google.com/maps/search/?'.http_build_query(['api' => 1, 'query' => $data['contact_address']]) }}" target="_blank" rel="noopener" class="contact-info-card">
            <div class="contact-info-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div>
              <strong>Visit Us</strong>
              <span>{{ $data['contact_address'] }}</span>
            </div>
          </a>
        @endif

        {{-- Service Area Card --}}
        @if(!empty($data['service_area']))
          <div class="contact-info-card">
            <div class="contact-info-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <div>
              <strong>Service Area</strong>
              <span>{{ $data['service_area'] }}</span>
            </div>
          </div>
        @endif
      </div>

      {{-- Office Hours --}}
      <div class="contact-hours">
        <h3>
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          Office Hours
        </h3>
        <div class="hours-grid">
          <span>Monday – Friday</span><span>9:00 AM – 5:00 PM</span>
          <span>Saturday</span><span>By Appointment</span>
          <span>Sunday</span><span>Closed</span>
        </div>
      </div>

      {{-- Social Follow --}}
      @if(!empty($site_brand['social_follow']) && is_array($site_brand['social_follow']))
        <div class="contact-social-box">
          <h3>Connect With Us</h3>
          @include('frontend.partials.social-links', ['variant' => 'contact'])
        </div>
      @endif
    </div>

    {{-- Right Column: Enquiry Form --}}
    <form class="contact-panel contact-form-modern stack js-ajax-enquiry-form" id="enquiry-form" method="post" action="{{ route('enquiries.submit') }}" data-endpoint="{{ route('api.enquiries.submit') }}" aria-labelledby="enquiry-title" novalidate>
      @csrf
      <input type="hidden" name="form_name" value="Contact Form">

      <div class="form-header">
        @if(!empty($contactFormHeading))<h2 id="enquiry-title">{{ $contactFormHeading }}</h2>@endif
        @if(!empty($contactFormNote))<p class="form-note" id="form-note">{{ $contactFormNote }}</p>@endif
      </div>

      @if(session('success'))
        <div class="form-alert form-alert--success">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          {{ session('success') }}
        </div>
      @endif

      @if($errors->any())
        <div class="form-alert form-alert--error">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <ul>
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="form-grid">
        <div class="form-field-group">
          <label for="name">
            <span class="label-text">Full Name <abbr title="required">*</abbr></span>
            <input id="name" name="name" autocomplete="name" required maxlength="100" value="{{ old('name') }}" placeholder="e.g. John Smith" data-msg-required="Please enter your full name.">
          </label>
          <div class="invalid-feedback"></div>
        </div>

        <div class="form-field-group">
          <label for="email">
            <span class="label-text">Email Address <abbr title="required">*</abbr></span>
            <input id="email" name="email" type="email" autocomplete="email" required maxlength="254" value="{{ old('email') }}" placeholder="you@example.com" data-msg-required="Please enter your email address." data-msg-email="Please enter a valid email address.">
          </label>
          <div class="invalid-feedback"></div>
        </div>

        <div class="form-field-group">
          <label for="phone">
            <span class="label-text">Phone Number <abbr title="required">*</abbr></span>
            <input id="phone" name="phone" type="tel" autocomplete="tel" required maxlength="35" value="{{ old('phone') }}" placeholder="04XX XXX XXX" data-msg-required="Please enter your phone number." data-msg-phone="Please enter a valid phone number (at least 8 digits).">
          </label>
          <div class="invalid-feedback"></div>
        </div>

        <div class="form-field-group">
          <label for="service">
            <span class="label-text">Service <abbr title="required">*</abbr></span>
            <select id="service" name="service" required data-msg-required="Please select a service.">
              <option value="">Choose a service…</option>
              @foreach($services as $slug => $title)
                <option value="{{ $slug }}" {{ (old('service') === $slug || request('service') === $slug) ? 'selected' : '' }}>{{ $title }}</option>
              @endforeach
              <option value="general" {{ (old('service') === 'general' || request('service') === 'general') ? 'selected' : '' }}>General Enquiry</option>
            </select>
          </label>
          <div class="invalid-feedback"></div>
        </div>

        <div class="form-field-group field-wide">
          <label for="message">
            <span class="label-text">Your Message <abbr title="required">*</abbr></span>
            <textarea id="message" name="message" required maxlength="2000" aria-describedby="message-help" placeholder="Tell us about your needs, include your suburb and preferred timing…" data-msg-required="Please enter your message.">{{ old('message') }}</textarea>
          </label>
          <div class="invalid-feedback"></div>
        </div>
      </div>

      <div class="form-footer">
        <button class="button" type="submit">
          <svg class="btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          <span class="btn-label">Send Enquiry</span>
          <span class="btn-spinner" aria-hidden="true"></span>
        </button>
        <p class="form-note" id="message-help">Keep health and other sensitive details out of this form. <a href="{{ route('privacy') }}">Privacy Policy</a></p>
      </div>
      <p class="form-status" id="form-status" role="status"></p>
    </form>
  </div>
</section>

{{-- ═══ Map Section ═══ --}}
@if(!empty($googleMapEmbed))
<section class="contact-map-section">
  <div class="wrap">
    <div class="contact-map-frame">
      {!! $googleMapEmbed !!}
    </div>
  </div>
</section>
@elseif(!empty($data['contact_address']))
<section class="contact-map-section">
  <div class="wrap">
    <div class="contact-map-frame">
      <iframe
        src="https://maps.google.com/maps?{{ http_build_query(['q' => $data['contact_address'], 'output' => 'embed']) }}"
        width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        title="Office location map"></iframe>
    </div>
  </div>
</section>
@endif

@endsection
