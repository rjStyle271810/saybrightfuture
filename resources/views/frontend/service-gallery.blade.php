@if(!empty($service?->gallery))
<section class="section">
    <div class="wrap stack">
        <h2>Gallery</h2>
        <div class="cms-public-gallery">
            @foreach($service->gallery as $image)
                <a href="{{ asset($image) }}"><img src="{{ asset($image) }}" alt="{{ $service->title }} gallery image {{ $loop->iteration }}" loading="lazy"></a>
            @endforeach
        </div>
    </div>
</section>
@endif
