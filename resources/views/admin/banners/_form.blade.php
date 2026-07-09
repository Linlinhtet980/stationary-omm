@csrf

<div class="image-preview" id="banner-image-preview">
    @if (isset($banner) && $banner->image)
        <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}">
    @else
        🖼️
    @endif
</div>
<div class="form-field">
    <label>Banner Image {{ isset($banner) ? '(leave blank to keep current)' : '' }}</label>
    <input type="file" name="image" accept="image/png,image/jpeg" data-preview-target="#banner-image-preview">
    @error('image') <p class="form-error">{{ $message }}</p> @enderror
</div>

<div class="form-row">
    <div class="form-field">
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $banner->title ?? '') }}" placeholder="Let's Make Learning Fun!">
        @error('title') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label>Sort Order</label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
    </div>
</div>

<div class="form-field">
    <label>Subtitle</label>
    <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle ?? '') }}" placeholder="Discover cute notebooks, pastel pens, and more...">
</div>

<div class="form-row">
    <div class="form-field">
        <label>Button Text</label>
        <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text ?? 'Shop Now') }}">
    </div>
    <div class="form-field">
        <label>Button Link</label>
        <input type="text" name="button_link" value="{{ old('button_link', $banner->button_link ?? '/products') }}">
    </div>
</div>

<div class="form-field">
    <label>Status</label>
    <select name="status">
        <option value="active" @selected(old('status', $banner->status ?? 'active') === 'active')>Active</option>
        <option value="inactive" @selected(old('status', $banner->status ?? 'active') === 'inactive')>Inactive</option>
    </select>
</div>

<div class="admin-form-card__actions">
    <button type="submit" class="btn btn--primary">{{ isset($banner) ? 'Update Banner' : 'Create Banner' }}</button>
    <a href="{{ route('admin.banners.index') }}" class="btn btn--outline">Cancel</a>
</div>
