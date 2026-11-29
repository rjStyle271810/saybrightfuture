@extends('layouts.admin')

@section('title', 'Manage Users & Roles')
@section('page-title', 'Users & RBAC Roles')

@section('content')
@php
    $activeSort = $sort ?? request()->query('sort', '');
    $activeDir = $dir ?? (strtolower((string) request()->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc');
    $userSortUrl = function (string $col) use ($activeSort, $activeDir) {
        $nextDir = ($activeSort === $col && $activeDir === 'asc') ? 'desc' : 'asc';
        return request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir, 'page' => null]);
    };
    $userSortIcon = function (string $col) use ($activeSort, $activeDir) {
        if ($activeSort !== $col) return 'fa-sort text-muted opacity-50';
        return $activeDir === 'asc' ? 'fa-sort-up text-brand' : 'fa-sort-down text-brand';
    };
@endphp
<div class="apex-card">
    <div class="apex-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold m-0">System Users &amp; Permissions</h6>
            <small class="text-muted">Manage system administrators, editors, authors and subscribers</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('admin.users.index') }}" class="d-inline-flex align-items-center gap-2">
                @foreach(request()->except(['role', 'page']) as $qKey => $qVal)
                    @if(is_scalar($qVal))
                        <input type="hidden" name="{{ $qKey }}" value="{{ $qVal }}">
                    @endif
                @endforeach
                <select name="role" class="form-select form-select-sm" style="width: 160px;" aria-label="Filter by role" onchange="this.form.submit()">
                    <option value="">All Roles</option>
                    @foreach(['superadmin' => 'Superadmin', 'admin' => 'Admin', 'editor' => 'Editor', 'author' => 'Author', 'subscriber' => 'Subscriber'] as $rVal => $rLabel)
                        <option value="{{ $rVal }}" @selected(($role ?? '') === $rVal)>{{ $rLabel }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-brand px-3">
                + Add New User
            </a>
        </div>
    </div>
    <div class="apex-table-container">
        <table class="table apex-table">
            <thead>
                <tr>
                    <th>
                        <a href="{{ $userSortUrl('name') }}" class="cms-sort-link">
                            <span>Name</span>
                            <i class="fa-solid {{ $userSortIcon('name') }}" aria-hidden="true"></i>
                        </a>
                    </th>
                    <th>Email Address</th>
                    <th>
                        <a href="{{ $userSortUrl('role') }}" class="cms-sort-link">
                            <span>Assigned Role</span>
                            <i class="fa-solid {{ $userSortIcon('role') }}" aria-hidden="true"></i>
                        </a>
                    </th>
                    <th>Account Status</th>
                    <th>
                        <a href="{{ $userSortUrl('date') }}" class="cms-sort-link">
                            <span>Last Active</span>
                            <i class="fa-solid {{ $userSortIcon('date') }}" aria-hidden="true"></i>
                        </a>
                    </th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $user->name }}</div>
                            @if($user->id === auth()->id())
                                <span class="badge bg-primary-subtle text-primary">Current Session</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary text-uppercase fw-bold">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td>
                            <span class="status-pill {{ $user->status === 'active' ? 'published' : 'draft' }}">
                                ● {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</small>
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.users.edit', $user) }}" class="action-btn action-btn-edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>Edit User</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-3 border-top">
            {{ $users->links('vendor.pagination.admin-compact') }}
        </div>
    </div>
</div>
@endsection
