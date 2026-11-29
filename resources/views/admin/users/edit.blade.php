@extends('layouts.admin')

@section('title', 'Edit User: ' . $user->name)
@section('page-title', 'User Profile & Role Management')

@section('content')
<!-- Hero User Banner -->
<div class="rounded-3 mb-4 p-4 text-white position-relative" style="background: linear-gradient(135deg, #143e38 0%, #1e5a52 40%, #0f2d29 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border border-3 border-white shadow-sm" style="width: 76px; height: 76px; object-fit: cover;">
            <div>
                <span class="small text-uppercase text-white-50 fw-bold" style="font-size: 0.7rem; letter-spacing: 0.1em;">Team Member</span>
                <h4 class="fw-bold m-0 text-white">{{ $user->name }}</h4>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <span class="badge bg-white text-dark text-uppercase px-2 py-1 fw-bold" style="font-size: 0.65rem;">{{ $user->role }}</span>
                    <span class="status-pill {{ $user->status === 'active' ? 'published' : 'closed' }}" style="font-size: 0.7rem;">
                        ● {{ ucfirst($user->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="text-md-end text-white-50 small">
            <div>{{ $user->email }}</div>
            <div class="mt-1">Member since {{ $user->created_at->format('M d, Y') }}</div>
            @if($user->last_login_at)
                <div class="text-light mt-1">Last login: {{ $user->last_login_at->diffForHumans() }}</div>
            @endif
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="apex-card mb-4">
            <div class="apex-card-header">
                <div>
                    <h6 class="fw-bold m-0">User Profile &amp; Role Assignment</h6>
                    <small class="text-muted">Configure staff access credentials, role permissions, and contact details</small>
                </div>
                @include('admin.partials.back-button', ['url' => route('admin.users.index'), 'label' => 'Back to Users', 'sm' => true])
            </div>
            <div class="apex-card-body p-4">
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-4 mb-4 pb-3 border-bottom">
                        <div class="col-md-6">
                            <label for="name" class="form-label small fw-bold text-uppercase text-secondary">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-bold text-uppercase text-secondary">Email Address</label>
                            <input type="email" class="form-control bg-light" id="email" value="{{ $user->email }}" readonly>
                            <small class="text-muted" style="font-size: 0.72rem;">Email address cannot be changed directly.</small>
                        </div>
                    </div>

                    <div class="row g-4 mb-4 pb-3 border-bottom">
                        <div class="col-md-6">
                            <label for="role" class="form-label small fw-bold text-uppercase text-secondary">Assigned Role</label>
                            @if($user->id === auth()->id() && $user->isSuperAdmin())
                                <input type="hidden" name="role" value="superadmin">
                                <select class="form-select bg-light" disabled>
                                    <option value="superadmin" selected>Superadmin (Full Access)</option>
                                </select>
                                <small class="text-muted" style="font-size: 0.72rem;">You cannot demote your own active Superadmin account.</small>
                            @else
                                <select name="role" id="role" class="form-select">
                                    <option value="superadmin" {{ old('role', $user->role) === 'superadmin' ? 'selected' : '' }}>Superadmin (Full Access)</option>
                                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                                    <option value="editor" {{ old('role', $user->role) === 'editor' ? 'selected' : '' }}>Editor</option>
                                    <option value="author" {{ old('role', $user->role) === 'author' ? 'selected' : '' }}>Author</option>
                                    <option value="subscriber" {{ old('role', $user->role) === 'subscriber' ? 'selected' : '' }}>Subscriber (Read-only)</option>
                                </select>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label small fw-bold text-uppercase text-secondary">Account Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-bold text-uppercase text-secondary">Contact Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="e.g. 0402 933 561">
                        </div>

                        <div class="col-md-6">
                            <label for="job_title" class="form-label small fw-bold text-uppercase text-secondary">Job Title / Designation</label>
                            <input type="text" class="form-control" id="job_title" name="job_title" value="{{ old('job_title', $user->job_title) }}" placeholder="e.g. Lead Administrator">
                        </div>

                        <div class="col-12">
                            <label for="bio" class="form-label small fw-bold text-uppercase text-secondary">Staff Notes / Bio</label>
                            <textarea class="form-control" id="bio" name="bio" rows="4">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                    </div>

                    @if(auth()->user()?->isSuperAdmin() && !$user->isSuperAdmin())
                        <div class="mb-4 p-3 rounded-3 border bg-light-subtle">
                            <input type="hidden" name="permissions_present" value="1">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="fw-bold mb-0">Module Access Permissions</h6>
                                    <small class="text-muted">Only Superadmin can grant or revoke access to specific modules for this user.</small>
                                </div>
                            </div>
                            <div class="row g-2">
                                @foreach(\App\Support\ModuleManager::definitions() as $modKey => $modMeta)
                                    @continue($modKey === 'acf')
                                    @php
                                        $hasAccess = is_array($user->permissions)
                                            ? (bool) ($user->permissions[$modKey] ?? true)
                                            : true;
                                    @endphp
                                    <div class="col-sm-6 col-md-4">
                                        <label class="form-check d-flex align-items-center gap-2 p-2 rounded border bg-white mb-0" style="cursor: pointer;">
                                            <input class="form-check-input mt-0" type="checkbox" name="permissions[{{ $modKey }}]" value="1" @checked($hasAccess)>
                                            <span class="small fw-semibold">{{ $modMeta['label'] }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-brand px-4">Save User</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
