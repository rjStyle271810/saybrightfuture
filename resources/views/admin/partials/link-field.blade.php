<fieldset class="border rounded p-3 mb-3">
    <legend class="float-none w-auto px-2 mb-0 fs-6 fw-semibold">{{ $label }} <span class="small text-muted ms-1">Link</span></legend>
    <div class="row g-2">
        <label class="col-sm-5 small fw-semibold">Label
            <input class="form-control mt-1" name="{{ $labelName }}" value="{{ $linkLabel }}" maxlength="100">
        </label>
        <label class="col-sm-7 small fw-semibold">Destination
            <input class="form-control mt-1" name="{{ $urlName }}" value="{{ $linkUrl }}" maxlength="{{ $urlMax ?? 255 }}" placeholder="/path, #section or https://…">
        </label>
    </div>
</fieldset>
