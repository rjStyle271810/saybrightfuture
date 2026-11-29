@php
    $modalServices = \App\Models\Service::where('status', 'published')->orderBy('title')->pluck('title', 'slug');
    $popupHeading = option_field('inquiry_popup_heading') ?: "Let's build a brighter future together.";
    $popupDesc = option_field('inquiry_popup_description') ?: 'Tell us about your support needs and our friendly team will get back to you shortly.';
    $popupFormTitle = option_field('inquiry_popup_form_title') ?: "Let's Connect";
    $popupFormSub = option_field('inquiry_popup_form_subtitle') ?: "Share a few details and we'll take it from there.";
    $popupHighlights = option_field('inquiry_popup_highlights');
    if (!is_array($popupHighlights) || empty($popupHighlights)) {
        $popupHighlights = [
            ['title' => 'Quick response', 'description' => 'We value your time and reply within 24h.'],
            ['title' => 'Tailored consultation', 'description' => 'Guidance matched to your goals & routine.'],
            ['title' => 'No obligation', 'description' => 'Just a friendly, confidential conversation.'],
        ];
    }
    $highlightIcons = [
        '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
        '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    ];
@endphp

<div class="inquiry-modal-backdrop" id="inquiryModalBackdrop" hidden>
  <div class="inquiry-modal" id="inquiryModal" role="dialog" aria-modal="true" aria-labelledby="inquiryModalTitle">
    {{-- Left Brand Panel (Dynamic from General Settings) --}}
    <div class="inquiry-modal-brand">
      <div class="inquiry-modal-logo">
        @if(!empty($site_brand['logo_url']))
          <span class="inquiry-modal-logo-badge">
            <img src="{{ $site_brand['logo_url'] }}" alt="{{ $site_brand['site_name'] ?? 'Sayo Bright Future' }}" width="36" height="36">
          </span>
        @else
          <span class="brand-mark" aria-hidden="true">
            <svg class="icon" viewBox="0 0 24 24"><path d="M4 13h16M7 13a5 5 0 0 1 10 0M12 3v3m-7.1-.1L7 8m12.1-2.1L17 8M6 17h12m-9 4h6"/></svg>
          </span>
        @endif
        @if(!empty($site_brand['site_name']))
          <span class="inquiry-modal-brand-name">{{ $site_brand['site_name'] }}</span>
        @endif
      </div>

      <h2 class="inquiry-modal-brand-title">{{ $popupHeading }}</h2>
      @if(!empty($popupDesc))
        <p class="inquiry-modal-brand-desc">{{ $popupDesc }}</p>
      @endif

      <ul class="inquiry-modal-perks">
        @foreach($popupHighlights as $idx => $item)
          @continue(empty($item['title']) && empty($item['description']))
          <li>
            <span class="perk-icon" aria-hidden="true">
              {!! $highlightIcons[$idx % count($highlightIcons)] !!}
            </span>
            <div>
              @if(!empty($item['title']))<strong>{{ $item['title'] }}</strong>@endif
              @if(!empty($item['description']))<span>{{ $item['description'] }}</span>@endif
            </div>
          </li>
        @endforeach
      </ul>
    </div>

    {{-- Right Form Panel --}}
    <div class="inquiry-modal-form-col">
      <button type="button" class="inquiry-modal-close" id="inquiryModalClose" aria-label="Close modal">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>

      <div class="inquiry-modal-header">
        <h3 id="inquiryModalTitle">{{ $popupFormTitle }}</h3>
        @if(!empty($popupFormSub))<p>{{ $popupFormSub }}</p>@endif
      </div>

      <form id="get-in-touch-form"
            class="inquiry-modal-form js-ajax-enquiry-form"
            method="post"
            action="{{ route('enquiries.submit') }}"
            data-endpoint="{{ route('api.enquiries.submit') }}"
            novalidate>
        @csrf
        <input type="hidden" name="form_name" value="Get In Touch Form">

        <div class="modal-form-grid">
          <div class="form-field-group">
            <label for="modal-name">
              <span class="modal-label">Full Name <abbr title="required">*</abbr></span>
            </label>
            <div class="modal-input-wrap">
              <svg class="modal-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              <input id="modal-name" name="name" type="text" autocomplete="name" required maxlength="100" placeholder="Your full name" data-msg-required="Please enter your full name.">
            </div>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-field-group">
            <label for="modal-phone">
              <span class="modal-label">Phone Number <abbr title="required">*</abbr></span>
            </label>
            <div class="modal-input-wrap">
              <svg class="modal-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <input id="modal-phone" name="phone" type="tel" autocomplete="tel" required maxlength="35" placeholder="04XX XXX XXX" data-msg-required="Please enter your phone number." data-msg-phone="Please enter a valid phone number (at least 8 digits).">
            </div>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-field-group">
            <label for="modal-email">
              <span class="modal-label">Email Address <abbr title="required">*</abbr></span>
            </label>
            <div class="modal-input-wrap">
              <svg class="modal-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <input id="modal-email" name="email" type="email" autocomplete="email" required maxlength="254" placeholder="you@example.com" data-msg-required="Please enter your email address." data-msg-email="Please enter a valid email address.">
            </div>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-field-group">
            <label for="modal-service">
              <span class="modal-label">Service <abbr title="required">*</abbr></span>
            </label>
            <div class="modal-input-wrap">
              <svg class="modal-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
              <select id="modal-service" name="service" required data-msg-required="Please select a service.">
                <option value="">Select a service</option>
                @foreach($modalServices as $slug => $title)
                  <option value="{{ $slug }}">{{ $title }}</option>
                @endforeach
                <option value="general">General Enquiry</option>
              </select>
            </div>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-field-group field-wide">
            <label for="modal-message">
              <span class="modal-label">Message <abbr title="required">*</abbr></span>
            </label>
            <textarea id="modal-message" name="message" required maxlength="2000" placeholder="Briefly describe how we can support you, your suburb, and preferred timing…" data-msg-required="Please enter your message."></textarea>
            <div class="invalid-feedback"></div>
          </div>
        </div>

        <p class="form-status" role="status"></p>

        <button type="submit" class="button inquiry-modal-submit">
          <span class="btn-label">Send Enquiry</span>
          <span class="btn-arrow" aria-hidden="true">&rarr;</span>
          <span class="btn-spinner" aria-hidden="true"></span>
        </button>

        <p class="inquiry-modal-privacy">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Your information is safe with us. <a href="{{ route('privacy') }}">Privacy Policy</a>
        </p>
      </form>
    </div>
  </div>
</div>
