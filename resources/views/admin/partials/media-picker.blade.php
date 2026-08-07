<div class="media-picker" data-media-picker data-upload-url="{{ route('admin.media.store') }}">
    <input type="hidden" name="image" value="{{ $selected }}" data-media-input>
    <div class="media-selected">
        <div class="media-preview">@if($selected)<img src="{{ asset($selected) }}" alt="">@else<span>No image selected</span>@endif</div>
        <div><b>Featured image</b><small data-media-path>{{ $selected ?: 'Upload an image or enter an asset path' }}</small></div>
        <button class="button secondary" type="button" data-media-clear>Clear</button>
    </div>
    <div class="media-upload-row">
        <label class="button secondary media-upload-button">Upload image<input type="file" accept="image/jpeg,image/png,image/gif,image/webp,image/svg+xml" data-media-upload></label>
        <a class="button secondary" href="{{ route('admin.media') }}">Media library</a>
        <small data-media-upload-status></small>
    </div>
    <label>Or enter asset path<input name="image_path_display" value="{{ $selected }}" data-media-text placeholder="storage/media/2026/06/image.jpg"></label>
</div>
