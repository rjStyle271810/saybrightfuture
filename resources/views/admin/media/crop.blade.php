@extends('layouts.admin')

@section('title', 'Crop Image: ' . $media->title)
@section('page-title', 'Image Cropping Studio')

@push('styles')
<!-- Cropper.js CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
<style>
    .crop-canvas-wrapper {
        max-height: 520px;
        background-color: #0b1219;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: var(--radius-md);
    }
    .crop-canvas-wrapper img {
        max-width: 100%;
        max-height: 500px;
        display: block;
    }
    .preview-box {
        width: 100%;
        height: 180px;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid var(--apex-card-border);
        border-radius: var(--radius-md);
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        @include('admin.partials.back-button', ['url' => route('admin.media.index'), 'label' => 'Back to Media Library', 'sm' => true, 'class' => 'mb-2'])
        <h5 class="fw-bold m-0">Cropping: {{ $media->title }}</h5>
        <small class="text-muted">Drag or resize the selection anywhere across the image to crop</small>
    </div>
</div>

<div class="row g-4">
    <!-- Main Cropping Canvas -->
    <div class="col-lg-8">
        <div class="apex-card mb-4">
            <div class="apex-card-body p-3">
                <div class="crop-canvas-wrapper">
                    <img id="imageToCrop" src="{{ $media->url }}" alt="{{ $media->alt_text }}">
                </div>

                <!-- Aspect Ratio & Transform Toolbar -->
                <div class="d-flex flex-wrap align-items-center justify-content-between mt-3 gap-2 pt-3 border-top">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="setRatio(NaN)">Free Crop</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setRatio(1)">1:1 Square</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setRatio(4/3)">4:3 Standard</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="setRatio(16/9)">16:9 Landscape</button>
                    </div>

                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="cropper.rotate(-90)" title="Rotate Left">↶ -90°</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="cropper.rotate(90)" title="Rotate Right">↷ +90°</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="cropper.reset()" title="Reset Box">Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Live Preview & Crop Form Submission -->
    <div class="col-lg-4">
        <div class="apex-card mb-4">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Crop Preview &amp; Output</h6>
            </div>
            <div class="apex-card-body p-3">
                <div class="preview-box mb-3 d-flex align-items-center justify-content-center">
                    <div class="img-preview" style="width: 100%; height: 100%; overflow: hidden;"></div>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block font-monospace" id="cropCoordinatesText">Selection: —</small>
                </div>

                <form method="POST" action="{{ route('admin.media.crop-save', $media) }}" id="cropForm">
                    @csrf
                    <input type="hidden" name="x" id="cropX">
                    <input type="hidden" name="y" id="cropY">
                    <input type="hidden" name="width" id="cropWidth">
                    <input type="hidden" name="height" id="cropHeight">

                    <button type="submit" class="btn btn-brand w-100 py-2 mb-2">
                        ✂ Crop &amp; Save as WebP
                    </button>
                    <a href="{{ route('admin.media.index') }}" class="btn btn-light border w-100 py-2">
                        Cancel
                    </a>
                </form>
            </div>
        </div>

        <div class="apex-card">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Original Image Info</h6>
            </div>
            <div class="apex-card-body">
                <div class="mb-2">
                    <small class="text-muted text-uppercase fw-bold">Original Name</small>
                    <div class="small fw-semibold">{{ $media->original_name }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted text-uppercase fw-bold">Resolution</small>
                    <div class="small">{{ $media->dimensions ?? 'Unknown' }}</div>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-bold">File Size</small>
                    <div class="small">{{ $media->formatted_size }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
<script>
    let cropper;
    const image = document.getElementById('imageToCrop');
    const cropX = document.getElementById('cropX');
    const cropY = document.getElementById('cropY');
    const cropWidth = document.getElementById('cropWidth');
    const cropHeight = document.getElementById('cropHeight');
    const coordsText = document.getElementById('cropCoordinatesText');

    window.addEventListener('DOMContentLoaded', function () {
        cropper = new Cropper(image, {
            viewMode: 1,
            preview: '.img-preview',
            responsive: true,
            autoCropArea: 0.8,
            crop(event) {
                const data = event.detail;
                const x = Math.round(data.x);
                const y = Math.round(data.y);
                const w = Math.round(data.width);
                const h = Math.round(data.height);

                cropX.value = x;
                cropY.value = y;
                cropWidth.value = w;
                cropHeight.value = h;

                coordsText.textContent = `X: ${x}px, Y: ${y}px | ${w} × ${h}px`;
            },
        });
    });

    function setRatio(ratio) {
        if (cropper) {
            cropper.setAspectRatio(ratio);
        }
    }
</script>
@endpush
@endsection
