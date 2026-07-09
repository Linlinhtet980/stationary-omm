@csrf

<div class="image-preview" id="product-image-preview">
    @if (isset($item) && $item->image)
        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
    @else
        📦
    @endif
</div>
<div class="form-field">
    <label>Product Image {{ isset($item) ? '(leave blank to keep current)' : '' }}</label>
    <input type="file" name="image" accept="image/png,image/jpeg" data-preview-target="#product-image-preview">
    @error('image') <p class="form-error">{{ $message }}</p> @enderror
</div>

<div class="form-row">
    <div class="form-field">
        <label>Type</label>
        <select name="type_id">
            @foreach ($types as $type)
                <option value="{{ $type->id }}" @selected(old('type_id', $item->type_id ?? '') == $type->id)>
                    {{ $type->category->name }} &rsaquo; {{ $type->name }}
                </option>
            @endforeach
        </select>
        @error('type_id') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label>Product Name (3–100 characters)</label>
        <input type="text" name="name" minlength="3" maxlength="100" value="{{ old('name', $item->name ?? '') }}" placeholder="Lavender Cat Dreams Journal">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-field">
        <label>Price (MMK)</label>
        <input type="number" name="price" min="0" step="0.01" value="{{ old('price', $item->price ?? '') }}">
        @error('price') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label>Stock Quantity</label>
        <input type="number" name="stock_quantity" min="0" step="1" value="{{ old('stock_quantity', $item->stock_quantity ?? '') }}">
        @error('stock_quantity') <p class="form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-field">
    <label>Description</label>
    <textarea name="description">{{ old('description', $item->description ?? '') }}</textarea>
</div>

<div class="form-row">
    <div class="form-field">
        <label>Status</label>
        <select name="status">
            <option value="active" @selected(old('status', $item->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $item->status ?? 'active') === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="form-field">
        <label>Badges</label>
        <div style="display:flex; gap:18px; padding-top:10px;">
            <label class="checkbox">
                <input type="checkbox" name="is_new" value="1" @checked(old('is_new', $item->is_new ?? false))>
                Mark as "New"
            </label>
            <label class="checkbox">
                <input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $item->is_popular ?? false))>
                Mark as "Popular"
            </label>
        </div>
    </div>
</div>

<div class="admin-form-card__actions">
    <button type="submit" class="btn btn--primary">{{ isset($item) ? 'Update Product' : 'Create Product' }}</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn--outline">Cancel</a>
</div>
