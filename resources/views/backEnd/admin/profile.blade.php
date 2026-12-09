@extends('backEnd.layouts.master')
@section('title', 'Admin Profile')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Profile</li>
                    </ol>
                </div>
                <h4 class="page-title">Admin Profile</h4>
            </div>
        </div>
    </div>

    @php
        $avatarUrl = \App\Helpers\MediaHelper::url($user->image, 'avatar');
        $defaultAvatarUrl = asset(\App\Helpers\MediaHelper::DEFAULT_AVATAR);
        $hasCustomAvatar = !empty($user->image) && $avatarUrl !== $defaultAvatarUrl;
        $roleNames = $user->getRoleNames();
    @endphp

    <div class="row g-3">
        <!-- Left Overview Card -->
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-body text-center p-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img
                            id="profileAvatarPreview"
                            src="{{ $avatarUrl }}"
                            data-default-src="{{ $defaultAvatarUrl }}"
                            data-current-src="{{ $avatarUrl }}"
                            alt="{{ $user->name }}"
                            class="rounded-circle border"
                            style="width: 112px; height: 112px; object-fit: cover; border-width: 3px !important; border-color: #e2e8f0 !important; background: #f8fafc;"
                        />
                    </div>

                    <h4 class="mb-1 fw-bold">{{ $user->name }}</h4>
                    <div class="mb-2">
                        @if($roleNames->isNotEmpty())
                            @foreach($roleNames as $roleName)
                                <span class="badge bg-primary me-1">{{ $roleName }}</span>
                            @endforeach
                        @else
                            <span class="badge bg-primary">Administrator</span>
                        @endif
                        <span class="badge {{ $user->status ? 'bg-success' : 'bg-secondary' }}">
                            {{ $user->status ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    @if(!empty($user->bio))
                        <p class="text-muted font-13 mb-3">{{ $user->bio }}</p>
                    @endif

                    <div class="text-start border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
                            <span class="text-muted text-nowrap flex-shrink-0"><i class="fe-mail me-1"></i> Email</span>
                            <strong class="text-dark text-end text-break">{{ $user->email }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
                            <span class="text-muted text-nowrap flex-shrink-0"><i class="fe-phone me-1"></i> Phone</span>
                            <strong class="text-dark text-end">{{ $user->phone ?: 'Not set' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
                            <span class="text-muted text-nowrap flex-shrink-0"><i class="fe-map-pin me-1"></i> Address</span>
                            <strong class="text-dark text-end">{{ $user->address ?: 'Not set' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-start gap-2 py-2">
                            <span class="text-muted text-nowrap flex-shrink-0"><i class="fe-calendar me-1"></i> Joined</span>
                            <strong class="text-dark text-end">{{ $user->created_at ? $user->created_at->format('d M, Y') : 'N/A' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Edit Forms -->
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header bg-light border-bottom">
                    <h5 class="card-title mb-0"><i class="fe-user me-1 text-primary"></i> Personal Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name *</label>
                                <input
                                    type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    required
                                    placeholder="Enter your full name"
                                />
                                @error('name')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address *</label>
                                <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    required
                                    placeholder="admin@example.com"
                                />
                                @error('email')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input
                                    type="text"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $user->phone) }}"
                                    placeholder="e.g. 01700000000"
                                />
                                @error('phone')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input
                                    type="text"
                                    class="form-control @error('address') is-invalid @enderror"
                                    id="address"
                                    name="address"
                                    value="{{ old('address', $user->address) }}"
                                    placeholder="City, Country"
                                />
                                @error('address')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="bio" class="form-label">Bio / Note</label>
                                <textarea
                                    class="form-control @error('bio') is-invalid @enderror"
                                    id="bio"
                                    name="bio"
                                    rows="3"
                                    placeholder="Short note or role description"
                                >{{ old('bio', $user->bio) }}</textarea>
                                @error('bio')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="profileImageInput" class="form-label">Profile Photo</label>
                                <input
                                    type="file"
                                    class="form-control @error('image') is-invalid @enderror"
                                    id="profileImageInput"
                                    name="image"
                                    accept="image/jpeg,image/png,image/webp,image/gif"
                                />
                                <small class="text-muted d-block mt-1">Allowed: JPG, PNG, WEBP (max 2MB). Leave empty to keep current photo.</small>
                                @error('image')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror

                                @if($hasCustomAvatar)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" value="1" id="removeProfileImage" name="remove_image">
                                    <label class="form-check-label text-danger" for="removeProfileImage">
                                        Remove custom photo and use default user avatar
                                    </label>
                                </div>
                                @endif
                            </div>

                            <div class="col-12 pt-1">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fe-save me-1"></i> Save Profile Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security / Password Card -->
            <div class="card mb-0">
                <div class="card-header bg-light border-bottom">
                    <h5 class="card-title mb-0"><i class="fe-lock me-1 text-warning"></i> Update Password</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('new_password') }}" method="POST">
                        @csrf
                        <input type="hidden" name="redirect_to" value="profile" />
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="old_password" class="form-label">Current Password *</label>
                                <input
                                    type="password"
                                    class="form-control @error('old_password') is-invalid @enderror"
                                    id="old_password"
                                    name="old_password"
                                    required
                                    placeholder="Current password"
                                />
                                @error('old_password')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="new_password" class="form-label">New Password *</label>
                                <input
                                    type="password"
                                    class="form-control @error('new_password') is-invalid @enderror"
                                    id="new_password"
                                    name="new_password"
                                    required
                                    placeholder="Minimum 6 characters"
                                />
                                @error('new_password')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="confirm_password" class="form-label">Confirm Password *</label>
                                <input
                                    type="password"
                                    class="form-control @error('confirm_password') is-invalid @enderror"
                                    id="confirm_password"
                                    name="confirm_password"
                                    required
                                    placeholder="Confirm new password"
                                />
                                @error('confirm_password')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-12 pt-1">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fe-key me-1"></i> Change Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('profileImageInput');
    var preview = document.getElementById('profileAvatarPreview');
    var removeToggle = document.getElementById('removeProfileImage');

    if (input && preview) {
        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
                if (removeToggle) {
                    removeToggle.checked = false;
                }
            }
        });
    }

    if (removeToggle && preview) {
        removeToggle.addEventListener('change', function () {
            if (this.checked) {
                if (input) input.value = '';
                preview.src = preview.dataset.defaultSrc || preview.src;
            } else {
                preview.src = preview.dataset.currentSrc || preview.src;
            }
        });
    }
});
</script>
@endpush
