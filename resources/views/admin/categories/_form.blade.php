@csrf

<div class="image-preview" id="category-image-preview">
    @if (isset($category) && $category->image)
        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
    @else
        🗂️
    @endif
</div>
<div class="form-field">
    <label>Category Image {{ isset($category) ? '(leave blank to keep current)' : '' }}</label>
    <input type="file" name="image" accept="image/png,image/jpeg" data-preview-target="#category-image-preview">
    @error('image') <p class="form-error">{{ $message }}</p> @enderror
</div>

<div class="form-row">
    <div class="form-field">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" placeholder="Pens &amp; Pencils">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label>Icon (emoji, shown on Shop by Category)</label>
        <input type="text" name="icon" value="{{ old('icon', $category->icon ?? '') }}" placeholder="✏️" maxlength="10">
    </div>
</div>

<div class="form-field">
    <label>Description</label>
    <textarea name="description" placeholder="Short description shown in the storefront">{{ old('description', $category->description ?? '') }}</textarea>
</div>

<div class="form-field">
    <label>Status</label>
    <select name="status">
        <option value="active" @selected(old('status', $category->status ?? 'active') === 'active')>Active</option>
        <option value="inactive" @selected(old('status', $category->status ?? 'active') === 'inactive')>Inactive</option>
    </select>
</div>

<div class="admin-form-card__actions">
    <button type="submit" class="btn btn--primary">{{ isset($category) ? 'Update Category' : 'Create Category' }}</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn--outline">Cancel</a>
</div>
