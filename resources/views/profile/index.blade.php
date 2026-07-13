@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <!-- Cover & Avatar -->
    <div class="profile-cover">
        <label class="profile-header-avatar" onclick="document.getElementById('photo-input').click(); return false;">
            @if ($customer->image)
                <img src="{{ asset('storage/' . $customer->image) }}" alt="{{ $customer->name }}" id="avatar-preview">
            @else
                <span id="avatar-fallback">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                <img src="" alt="Preview" id="avatar-preview" class="d-none">
            @endif
            <div class="profile-header-avatar-overlay">📷</div>
        </label>
        
        <!-- Upload Form (Hidden) -->
        <form id="avatar-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="d-none">
            @csrf @method('PATCH')
            <input type="file" name="image" id="photo-input" accept="image/png,image/jpeg">
            <input type="hidden" name="name" value="{{ $customer->name }}">
            <input type="hidden" name="email" value="{{ $customer->email }}">
            <input type="hidden" name="phone" value="{{ $customer->phone }}">
        </form>
    </div>

    <!-- User Name Header -->
    <div class="profile-name-header">
        <h1>{{ $customer->name }}</h1>
        <p>{{ $customer->email }}</p>
        <p id="upload-status" class="profile-upload-status">Photo Selected! Click "Save" below.</p>
    </div>

    <!-- Horizontal Tabs -->
    <div class="profile-nav-tabs">
        <button class="profile-nav-tab profile-nav-tab--active" onclick="switchTab('orders', this)">My Orders 📦</button>
        <button class="profile-nav-tab" onclick="switchTab('addresses', this)">Saved Addresses 📍</button>
        <button class="profile-nav-tab" onclick="switchTab('personal', this)">Settings ⚙️</button>
    </div>

    <div class="profile-content-area">
        <!-- TAB 1: Orders -->
        <div id="tab-orders" class="profile-content profile-content--active">
            @if($customer->orders->isEmpty())
                <div class="profile-empty-orders">
                    <div class="profile-empty-orders-icon">🛍️</div>
                    <h3>No orders yet</h3>
                    <p>Looks like you haven't bought anything yet.</p>
                    <a href="{{ route('products.index') }}" class="btn btn--primary">Start Shopping</a>
                </div>
            @else
                <div class="order-list">
                    @foreach($customer->orders->sortByDesc('created_at') as $order)
                        <div class="profile-order-card">
                            <div class="profile-order-header">
                                <div>
                                    <h4>Order #{{ $order->order_number }}</h4>
                                    <span class="profile-order-date">{{ $order->created_at->format('M d, Y') }}</span>
                                </div>
                                <div>
                                    <span class="badge badge--{{ $order->status }}">{{ strtoupper($order->status) }}</span>
                                </div>
                            </div>
                            <div class="profile-order-footer">
                                <div class="profile-order-meta">
                                    {{ $order->items->count() }} items • {{ ucfirst($order->payment_method) }}
                                </div>
                                <div class="profile-order-total">
                                    MMK {{ number_format($order->total_amount) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB 2: Addresses -->
        <div id="tab-addresses" class="profile-content">
            <div class="profile-section-header">
                <h2>My Addresses</h2>
                <button class="btn btn--primary btn--sm" onclick="openAddressModal()">+ Add New</button>
            </div>
            
            <div class="profile-address-grid">
                @foreach ($addresses as $address)
                    <div class="profile-address-card">
                        <div class="address-card-actions">
                            <button class="address-card-action-btn" onclick="editAddress({{ $address }})" title="Edit">✏️</button>
                            <form action="{{ route('addresses.destroy', $address) }}" method="POST" style="margin:0;" onsubmit="return confirm('Delete this address?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="address-card-action-btn address-card-action-btn--delete" title="Delete">🗑️</button>
                            </form>
                        </div>
                        
                        <h3>
                            {{ $address->receiver_name }}
                            @if($address->is_default)
                                <span class="badge badge--default profile-address-badge">DEFAULT</span>
                            @endif
                        </h3>
                        <p class="profile-address-phone">📞 {{ $address->phone_number }}</p>
                        <p class="profile-address-line">🏠 {{ $address->address_line }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- TAB 3: Personal Settings -->
        <div id="tab-personal" class="profile-content">
            <div class="profile-settings-card">
                <h2>Personal Information</h2>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PATCH')
                    
                    <div class="profile-form-grid">
                        <div class="form-field">
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $customer->name) }}">
                        </div>
                        <div class="form-field">
                            <label>Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $customer->email) }}">
                        </div>
                        <div class="form-field">
                            <label>Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}">
                        </div>
                    </div>
                    
                    <div class="profile-form-actions">
                        <button type="button" class="btn btn--outline profile-logout-btn" onclick="document.getElementById('logout-form').submit()">Log Out</button>
                        <button type="submit" class="btn btn--primary">Save Info</button>
                    </div>
                </form>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>

            <div class="profile-settings-card">
                <h2>Security & Password 🔒</h2>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="profile-form-grid">
                        <div class="form-field">
                            <label>Current Password</label>
                            <input type="password" name="current_password" placeholder="••••••••">
                            @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-field">
                            <label>New Password</label>
                            <input type="password" name="password" placeholder="Min. 8 characters">
                            @error('password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="form-field">
                        <label>Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="Confirm your new password">
                    </div>
                    <div class="profile-form-actions">
                        <button type="submit" class="btn btn--primary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Address Modal (Add/Edit) -->
    <div class="modal-overlay" id="address-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="address-modal-title">Add New Address</h3>
                <button class="modal-close" onclick="closeAddressModal()">&times;</button>
            </div>
            <form id="address-form" method="POST" action="{{ route('addresses.store') }}">
                @csrf
                <input type="hidden" name="_method" value="POST" id="address-method">
                
                <div class="form-field">
                    <label>Receiver Name</label>
                    <input type="text" name="receiver_name" id="address-name" required>
                </div>
                <div class="form-field">
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" id="address-phone" required>
                </div>
                <div class="form-field">
                    <label>Full Address</label>
                    <textarea name="address_line" id="address-line" rows="3" required></textarea>
                </div>
                <label class="checkbox profile-modal-checkbox">
                    <input type="checkbox" name="is_default" value="1" id="address-default"> Set as default address
                </label>
                
                <div class="profile-modal-actions">
                    <button type="button" class="btn btn--outline" onclick="closeAddressModal()">Cancel</button>
                    <button type="submit" class="btn btn--primary">Save Address</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab switching logic
        function switchTab(tabId, btn) {
            document.querySelectorAll('.profile-nav-tab').forEach(t => t.classList.remove('profile-nav-tab--active'));
            document.querySelectorAll('.profile-content').forEach(c => c.classList.remove('profile-content--active'));
            
            btn.classList.add('profile-nav-tab--active');
            document.getElementById('tab-' + tabId).classList.add('profile-content--active');
        }

        // Image upload preview and auto-submit
        document.getElementById('photo-input').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('avatar-preview');
                    const fallback = document.getElementById('avatar-fallback');
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    if (fallback) fallback.classList.add('d-none');
                    
                    document.getElementById('upload-status').style.display = 'block';
                    document.getElementById('avatar-form').submit();
                }
                reader.readAsDataURL(file);
            }
        });

        // Modal Logic
        const modal = document.getElementById('address-modal');
        const form = document.getElementById('address-form');
        const methodInput = document.getElementById('address-method');
        const title = document.getElementById('address-modal-title');
        
        function openAddressModal() {
            form.action = "{{ route('addresses.store') }}";
            methodInput.value = 'POST';
            title.innerText = 'Add New Address';
            form.reset();
            modal.classList.add('is-active');
        }

        function editAddress(address) {
            form.action = `/profile/addresses/${address.id}`;
            methodInput.value = 'PATCH';
            title.innerText = 'Edit Address';
            
            document.getElementById('address-name').value = address.receiver_name;
            document.getElementById('address-phone').value = address.phone_number;
            document.getElementById('address-line').value = address.address_line;
            document.getElementById('address-default').checked = address.is_default;
            
            modal.classList.add('is-active');
        }

        function closeAddressModal() {
            modal.classList.remove('is-active');
        }
    </script>
@endsection
