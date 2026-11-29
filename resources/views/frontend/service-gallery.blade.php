@php
    $galleryRecord = $galleryRecord ?? $service ?? $article ?? $page ?? $record ?? null;
    $galleryItems = [];
    if ($galleryRecord) {
        if (method_exists($galleryRecord, 'get_field')) {
            $galleryItems = $galleryRecord->get_field('service_gallery')
                ?: $galleryRecord->get_field('blog_gallery')
                ?: $galleryRecord->get_field('gallery')
                ?: [];
        }
        if (empty($galleryItems) && !empty($galleryRecord->gallery)) {
            $galleryItems = $galleryRecord->gallery;
        }
        if (is_string($galleryItems)) {
            $decoded = json_decode($galleryItems, true);
            $galleryItems = is_array($decoded) ? $decoded : array_filter([$galleryItems]);
        }
        $galleryItems = is_array($galleryItems) ? array_values(array_filter($galleryItems)) : [];
    }
@endphp

@if(!empty($galleryItems))
<section class="section">
    <div class="wrap stack">
        <h2>Gallery</h2>
        <div class="cms-public-gallery">
            @foreach($galleryItems as $image)
                <a href="{{ asset($image) }}"><img src="{{ asset($image) }}" alt="{{ $galleryRecord->title ?? 'Gallery' }} image {{ $loop->iteration }}" loading="lazy"></a>
            @endforeach
        </div>
    </div>
</section>
@endif
