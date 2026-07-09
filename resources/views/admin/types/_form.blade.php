@csrf

<div class="form-row">
    <div class="form-field">
        <label>Category</label>
        <select name="category_id">
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $type->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label>Type Name</label>
        <input type="text" name="name" value="{{ old('name', $type->name ?? '') }}" placeholder="Gel Pens">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-field">
    <label>Description</label>
    <textarea name="description">{{ old('description', $type->description ?? '') }}</textarea>
</div>

<div class="form-field">
    <label>Status</label>
    <select name="status">
        <option value="active" @selected(old('status', $type->status ?? 'active') === 'active')>Active</option>
        <option value="inactive" @selected(old('status', $type->status ?? 'active') === 'inactive')>Inactive</option>
    </select>
</div>

<div class="admin-form-card__actions">
    <button type="submit" class="btn btn--primary">{{ isset($type) ? 'Update Type' : 'Create Type' }}</button>
    <a href="{{ route('admin.types.index') }}" class="btn btn--outline">Cancel</a>
</div>
