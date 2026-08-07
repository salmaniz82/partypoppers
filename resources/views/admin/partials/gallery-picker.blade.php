@php($selectedGallery = collect($selected ?? [])->filter()->values()->all())
<div class="gallery-picker" data-gallery-picker data-upload-url="{{ route('admin.media.store') }}">
    <div data-gallery-inputs>
        @foreach($selectedGallery as $image)
            <input type="hidden" name="gallery_images[]" value="{{ $image }}">
        @endforeach
    </div>
    <div class="gallery-preview-grid" data-gallery-preview>
        @forelse($selectedGallery as $image)
            <div class="gallery-preview-item"><img src="{{ asset($image) }}" alt=""><button type="button" data-gallery-remove="{{ $image }}">Remove</button></div>
        @empty
            <p class="empty-state">No gallery images selected.</p>
        @endforelse
    </div>
    <div class="media-upload-row">
        <label class="button secondary media-upload-button">Upload gallery images<input type="file" accept="image/jpeg,image/png,image/gif,image/webp,image/svg+xml" multiple data-gallery-upload></label>
        <small data-gallery-upload-status></small>
    </div>
</div>
