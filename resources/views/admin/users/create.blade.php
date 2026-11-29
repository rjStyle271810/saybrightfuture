@extends('layouts.admin')

@section('title', 'Add New User')
@section('page-title', 'Add New User')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="apex-card">
            <div class="apex-card-header">
                <h6 class="fw-bold m-0">Create New Team User</h6>
            </div>
            <div class="apex-card-body p-4">
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold text-uppercase text-secondary">Full Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Sarah Jenkins">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-uppercase text-secondary">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required placeholder="e.g. s.jenkins@saybrightfuture.test">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-bold text-uppercase text-secondary">Initial Password *</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="8" placeholder="Minimum 8 characters">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="role" class="form-label small fw-bold text-uppercase text-secondary">Role Assignment</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="superadmin">Superadmin (Full Access)</option>
                                <option value="admin">Admin</option>
                                <option value="editor" selected>Editor (Content &amp; Pages)</option>
                                <option value="author">Author</option>
                                <option value="subscriber">Subscriber (Read Only)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label small fw-bold text-uppercase text-secondary">Account Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label small fw-bold text-uppercase text-secondary">Contact Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="e.g. 0402 933 561">
                    </div>

                    <div class="mb-4">
                        <label for="bio" class="form-label small fw-bold text-uppercase text-secondary">Staff Notes / Bio</label>
                        <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Position, specialization or responsibilities">{{ old('bio') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brand px-4 py-2">Create User Account</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-3 py-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
