@csrf

<div class="form-row">
    <div class="form-field">
        <label>Full Name</label>
        <input type="text" name="name" value="{{ old('name', $staff->name ?? '') }}">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label>Role</label>
        <select name="role_id">
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" @selected(old('role_id', $staff->role_id ?? '') == $role->id)>{{ ucfirst($role->name) }}</option>
            @endforeach
        </select>
        @error('role_id') <p class="form-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-field">
        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email', $staff->email ?? '') }}">
        @error('email') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div class="form-field">
        <label>Phone Number</label>
        <input type="text" name="phone" value="{{ old('phone', $staff->phone ?? '') }}">
        @error('phone') <p class="form-error">{{ $message }}</p> @enderror
    </div>
</div>

{{--
    Per the SRS, staff registration has no Confirm Password field
    (unlike the customer register form). On edit, leave blank to keep
    the current password.
--}}
<div class="form-field">
    <label>Password {{ isset($staff) ? '(leave blank to keep current)' : '' }}</label>
    <input type="password" name="password" placeholder="Min. 8 characters" autocomplete="new-password">
    @error('password') <p class="form-error">{{ $message }}</p> @enderror
</div>

<div class="form-field">
    <label>Status</label>
    <select name="status">
        <option value="active" @selected(old('status', $staff->status ?? 'active') === 'active')>Active</option>
        <option value="inactive" @selected(old('status', $staff->status ?? 'active') === 'inactive')>Inactive</option>
    </select>
</div>

<div class="admin-form-card__actions">
    <button type="submit" class="btn btn--primary">{{ isset($staff) ? 'Update Staff Account' : 'Create Staff Account' }}</button>
    <a href="{{ route('admin.staff.index') }}" class="btn btn--outline">Cancel</a>
</div>
