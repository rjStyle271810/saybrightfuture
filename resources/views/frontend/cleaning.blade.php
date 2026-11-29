@extends('frontend.layout')

@section('content')
<section class="page-intro section">
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">Cleaning Services</span>
    </nav>
    <div class="stack">
      <h1>{{ $service->title ?? 'Cleaning Services' }}</h1>
      <p>{{ $service->short_description ?? 'Professional cleaning to help keep everyday spaces fresh, tidy and welcoming.' }}</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="split wrap">
    <div class="interior-photo">
      <img src="{{ asset($service?->banner_image ?: ($service?->image ?: 'frontend/assets/images/cleaning.jpg')) }}" alt="A woman wipes a kitchen counter with a cloth and spray bottle" fetchpriority="high">
    </div>
    <div class="stack prose">
      <h2>Cleaning for the spaces you use every day.</h2>
      <div>{!! \App\Support\RichText::render($service->full_description ?? 'Tell us which areas need attention, any access requirements and when you’d like the work done. We can discuss what’s available for your property.') !!}</div>
      <h2>What to include in your enquiry.</h2>
      <ul>
        @if(!empty($service->features))
          @foreach($service->features as $feature)
            <li>{{ $feature }}</li>
          @endforeach
        @else
          <li>Property location and the rooms or spaces to be cleaned</li>
          <li>Priority areas and any surfaces that need special care</li>
          <li>Preferred dates and whether you need a once-off or routine clean</li>
        @endif
      </ul>
      <a class="button" href="{{ route('contact') }}?service=cleaning">Enquire About Cleaning</a>
    </div>
  </div>
</section>

<section class="approach section">
  <div class="wrap stack">
    <h2>How to get started.</h2>
    <ol class="process">
      <li><h3>Connect With Us</h3><p>Tell us about your accommodation or cleaning needs.</p></li>
      <li><h3>Discuss Your Requirements</h3><p>We take time to understand what support you are looking for.</p></li>
      <li><h3>Plan the Next Steps</h3><p>Our team explains the available options and how to proceed.</p></li>
    </ol>
  </div>
</section>

@include('frontend.service-gallery')

@include('frontend.shared-cta', ['contactParameters' => ['service' => 'cleaning']])
@endsection
