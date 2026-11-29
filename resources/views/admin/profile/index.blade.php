@extends('layouts.admin')

@section('title', 'My Profile & Account Settings')
@section('page-title', 'My Account')

@section('content')
@php
    $requestedTab = request('tab');
    if ($errors->hasAny(['current_password', 'new_password'])) {
        $requestedTab = 'security';
    }
    $activeTab = old('theme') !== null ? 'appearance' : (in_array($requestedTab, ['security', 'appearance', 'notifications'], true) ? $requestedTab : 'account');
@endphp
<nav class="profile-breadcrumb mb-2" aria-label="Breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span aria-hidden="true" class="mx-2">/</span>
    <span aria-current="page">My profile</span>
</nav>
<h1 class="h3 mb-3">My profile</h1>
<div class="profile-hero-banner apex-card rounded-3 mb-4 p-4 position-relative">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="profile-hero-avatar" aria-hidden="true">
                @if($user->avatar)<img src="{{ $user->avatar_url }}" alt="">@else{{ $user->initials }}@endif
            </div>
            <div>
                <span class="small text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.1em;">Your Account</span>
                <h4 class="fw-bold m-0">{{ $user->display_name }}</h4>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <span class="small text-muted">{{ $user->job_title ?? 'Website Team Member' }}</span>
                    <span class="badge bg-secondary-subtle text-body text-uppercase px-2 py-1 fw-bold" style="font-size: 0.65rem;">{{ $user->role }}</span>
                </div>
            </div>
        </div>

        <div class="text-md-end text-muted small">
            <div><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" class="me-1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>{{ $user->email }}</div>
            <div class="mt-1">Joined {{ $user->created_at->format('M d, Y') }}</div>
            <div class="mt-1"><span class="text-success fw-bold">●</span> Active account</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Navigation Tabs (Matching Image 5) -->
    <div class="col-lg-3">
        <div class="apex-card mb-4">
            <div class="apex-card-body p-2">
                <div class="nav flex-column nav-pills" id="profileTabs" role="tablist">
                    <button class="nav-link {{ $activeTab === 'account' ? 'active' : '' }} text-start py-2 px-3 d-flex align-items-center gap-2" id="tab-account-btn" data-bs-toggle="pill" data-bs-target="#tab-account" type="button" role="tab">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <div>
                            <div class="fw-bold small">Account</div>
                            <small class="text-muted" style="font-size: 0.7rem;">Personal information</small>
                        </div>
                    </button>
                    <button class="nav-link {{ $activeTab === 'security' ? 'active' : '' }} text-start py-2 px-3 d-flex align-items-center gap-2" id="tab-security-btn" data-bs-toggle="pill" data-bs-target="#tab-security" type="button" role="tab">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <div>
                            <div class="fw-bold small">Security</div>
                            <small class="text-muted" style="font-size: 0.7rem;">Password &amp; sessions</small>
                        </div>
                    </button>
                    <button class="nav-link {{ $activeTab === 'appearance' ? 'active' : '' }} text-start py-2 px-3 d-flex align-items-center gap-2" id="tab-appearance-btn" data-bs-toggle="pill" data-bs-target="#tab-appearance" type="button" role="tab">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4 5 5 0 015-5c1.1 0 2.1.4 3 1.1A5.99 5.99 0 0117 12a6 6 0 016 6v3H7z"></path></svg>
                        <div>
                            <div class="fw-bold small">Appearance</div>
                            <small class="text-muted" style="font-size: 0.7rem;">Theme colors &amp; gradients</small>
                        </div>
                    </button>
                    <button class="nav-link {{ $activeTab === 'notifications' ? 'active' : '' }} text-start py-2 px-3 d-flex align-items-center gap-2" id="tab-notifications-btn" data-bs-toggle="pill" data-bs-target="#tab-notifications" type="button" role="tab">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <div>
                            <div class="fw-bold small">Notifications</div>
                            <small class="text-muted" style="font-size: 0.7rem;">Alert preferences</small>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Content Tabs -->
    <div class="col-lg-9">
        <div class="tab-content">
            <!-- TAB 1: ACCOUNT / PERSONAL INFORMATION -->
            <div class="tab-pane fade {{ $activeTab === 'account' ? 'show active' : '' }}" id="tab-account" role="tabpanel">
                <div class="apex-card mb-4">
                    <div class="apex-card-header">
                        <div>
                            <h6 class="fw-bold m-0">Personal Information</h6>
                            <small class="text-muted">Keep your team profile and contact details up to date</small>
                        </div>
                    </div>
                    <div class="apex-card-body p-4">
                        <form method="POST" action="{{ route('admin.profile.update') }}" id="profileForm">
                            @csrf
                            @method('PUT')

                            <!-- Profile Photo with Media Library Picker -->
                            @php
                                $avatarValue = old('avatar', $user->avatar);
                                $hasAvatar = filled($avatarValue);
                                $avatarPreviewUrl = $hasAvatar
                                    ? (str_starts_with($avatarValue, 'http') ? $avatarValue : asset($avatarValue))
                                    : '';
                            @endphp
                            <div class="mb-4 pb-3 border-bottom">
                                <label class="form-label small fw-bold text-uppercase text-secondary mb-2">Profile Photo</label>
                                <div class="profile-photo-picker" data-cms-image-field>
                                    <input type="hidden" name="avatar" id="profileAvatarInput"
                                           value="{{ $avatarValue }}" data-image-value data-track-changes>

                                    <button type="button" class="profile-photo-avatar" data-image-pick
                                            aria-label="Choose profile photo" title="Choose profile photo">
                                        <span class="profile-photo-initials" data-avatar-initials @if($hasAvatar) hidden @endif>{{ $user->initials }}</span>
                                        <img class="profile-photo-img" data-image-preview alt="{{ $user->display_name }}"
                                             @if($hasAvatar) src="{{ $avatarPreviewUrl }}" @else hidden @endif>
                                    </button>

                                    <div class="profile-photo-actions">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <div class="profile-photo-filled-actions" data-image-filled @unless($hasAvatar) hidden @endunless>
                                                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" data-image-pick>
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                        <circle cx="12" cy="13" r="3"/>
                                                    </svg>
                                                    <span>Change Photo</span>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none px-2 profile-photo-remove" data-image-remove>
                                                    Remove
                                                </button>
                                            </div>

                                            <button type="button" class="btn btn-sm btn-brand d-inline-flex align-items-center gap-1 profile-photo-select-btn"
                                                    data-image-pick data-image-drop @if($hasAvatar) hidden @endif>
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                <span>Select Image</span>
                                            </button>
                                        </div>
                                        <small class="text-muted d-block mt-2">Recommended: square image, PNG, JPG, SVG or WebP. Save your profile to apply photo changes.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">First Name</label>
                                    <input type="text" class="form-control" name="first_name" value="{{ old('first_name', $user->first_name) }}" placeholder="e.g. John">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Last Name</label>
                                    <input type="text" class="form-control" name="last_name" value="{{ old('last_name', $user->last_name) }}" placeholder="e.g. Doe">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Display Name *</label>
                                    <input type="text" class="form-control" name="display_name" value="{{ old('display_name', $user->display_name) }}" required>
                                    <small class="text-muted" style="font-size: 0.72rem;">Shown in the administration bar.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Job Title</label>
                                    <input type="text" class="form-control" name="job_title" value="{{ old('job_title', $user->job_title) }}" placeholder="e.g. Support Coordinator">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Email Address *</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Phone Number</label>
                                    <input type="text" class="form-control" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="e.g. 0402 933 561">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Website</label>
                                    <input type="url" class="form-control" name="website" value="{{ old('website', $user->website) }}" placeholder="https://...">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Country</label>
                                    <input type="text" class="form-control" name="country" value="{{ old('country', $user->country ?? 'Australia') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary">Address / Office Location</label>
                                    <textarea class="form-control" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary">Biographical Info</label>
                                    <textarea class="form-control" name="bio" rows="3">{{ old('bio', $user->bio) }}</textarea>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-brand px-4 py-2">Save Profile Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- TAB 2: SECURITY & PASSWORD -->
            <div class="tab-pane fade {{ $activeTab === 'security' ? 'show active' : '' }}" id="tab-security" role="tabpanel">
                <div class="apex-card mb-4">
                    <div class="apex-card-header">
                        <h6 class="fw-bold m-0">Change Account Password</h6>
                    </div>
                    <div class="apex-card-body p-4">
                        <form method="POST" action="{{ route('admin.profile.password', ['tab' => 'security']) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Current Password</label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">New Password</label>
                                <input type="password" class="form-control" name="new_password" required minlength="8">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Confirm New Password</label>
                                <input type="password" class="form-control" name="new_password_confirmation" required minlength="8">
                            </div>

                            <button type="submit" class="btn btn-brand px-4 py-2">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- TAB 3: APPEARANCE (10 GRADIENT, 10 SOLID, 2 LOGO SPECIFIC COLORS) -->
            <div class="tab-pane fade {{ $activeTab === 'appearance' ? 'show active' : '' }}" id="tab-appearance" role="tabpanel">
                @include('admin.profile.appearance')
            </div>

            <!-- TAB 4: NOTIFICATIONS -->
            <div class="tab-pane fade {{ $activeTab === 'notifications' ? 'show active' : '' }}" id="tab-notifications" role="tabpanel">
                <div class="apex-card mb-4">
                    <div class="apex-card-header">
                        <h6 class="fw-bold m-0">Notification Preferences</h6>
                    </div>
                    <form class="apex-card-body p-4" method="POST" action="{{ route('admin.profile.notifications') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="notify_inquiries" value="0">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="notifInquiry" name="notify_inquiries" value="1"
                                   @checked(old('notify_inquiries', $user->notify_inquiries ?? true))>
                            <label class="form-check-label fw-semibold" for="notifInquiry">
                                New lead alerts
                                <small class="text-muted d-block fw-normal">Show recent inquiries and the new-lead count in the top bar.</small>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-brand">Save preferences</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.media.modal')

@push('scripts')
<script>
    const appearanceForm = document.getElementById('appearanceForm');
    const preview = document.getElementById('customThemePreview');
    appearanceForm.querySelectorAll('input[type="color"]').forEach(input => {
        const updatePreview = () => {
            preview.style.setProperty('--preview-' + input.dataset.color, input.value);
            input.nextElementSibling.textContent = input.value;
            if (input.dataset.color === 'button') {
                const [red, green, blue] = input.value.slice(1).match(/../g).map(hex => {
                    const channel = parseInt(hex, 16) / 255;
                    return channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
                });
                const luminance = 0.2126 * red + 0.7152 * green + 0.0722 * blue;
                preview.style.setProperty('--preview-button-text', luminance > 0.179 ? '#000' : '#fff');
            }
        };
        input.addEventListener('input', () => {
            updatePreview();
            document.getElementById('appearance-custom').checked = true;
        });
        updatePreview();
    });
    const profileAvatarInput = document.getElementById('profileAvatarInput');
    if (profileAvatarInput) {
        const photoField = profileAvatarInput.closest('[data-cms-image-field]');
        const photoImg = photoField?.querySelector('[data-image-preview]');
        const photoInitials = photoField?.querySelector('[data-avatar-initials]');
        profileAvatarInput.addEventListener('change', () => {
            const hasValue = Boolean(profileAvatarInput.value && profileAvatarInput.value.trim() !== '');
            if (photoImg) photoImg.hidden = !hasValue;
            if (photoInitials) photoInitials.hidden = hasValue;
        });
    }
</script>
<style>
    .profile-photo-picker {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        flex-wrap: wrap;
    }
    .profile-photo-avatar {
        position: relative;
        flex: 0 0 84px;
        width: 84px;
        height: 84px;
        padding: 0;
        border-radius: 50%;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: var(--sage, #dce9d6);
        color: var(--ink, #143e38);
        border: 2px solid rgba(20, 62, 56, 0.14);
        box-shadow: 0 4px 12px rgba(20, 62, 56, 0.08);
        cursor: pointer;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }
    .profile-photo-avatar:hover,
    .profile-photo-avatar:focus-visible {
        border-color: var(--ink, #143e38);
        box-shadow: 0 6px 16px rgba(20, 62, 56, 0.14);
        transform: translateY(-1px);
        outline: none;
    }
    .profile-photo-initials {
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        line-height: 1;
        user-select: none;
    }
    .profile-photo-initials[hidden],
    .profile-photo-img[hidden] {
        display: none;
    }
    .profile-photo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .profile-photo-actions {
        flex: 1 1 240px;
        min-width: 0;
    }
    .profile-photo-filled-actions {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .profile-photo-filled-actions[hidden],
    .profile-photo-select-btn[hidden] {
        display: none;
    }
    .profile-photo-remove:hover {
        text-decoration: underline !important;
    }
    .nav-pills .nav-link.active {
        background: var(--admin-header-fill);
        color: var(--admin-header-foreground, #fff);
    }
    .nav-pills .nav-link.active small {
        color: inherit !important;
    }
    .nav-pills .nav-link {
        color: var(--apex-text-main);
        border-radius: var(--radius-sm);
        margin-bottom: 4px;
    }
</style>
@endpush
@endsection
