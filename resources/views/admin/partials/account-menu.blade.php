<div class="dropdown admin-account-dropdown">
    <button class="btn admin-account-trigger d-inline-flex align-items-center gap-2" type="button"
            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
        <span class="admin-user-avatar" aria-hidden="true">
            @if($account->avatar)<img src="{{ $account->avatar_url }}" alt="">@else{{ $account->initials }}@endif
        </span>
        <span class="admin-account-trigger-name">{{ $account->display_name }}</span>
        <span class="admin-account-chevron" aria-hidden="true"></span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end admin-account-menu">
        <li class="admin-account-summary">
            <span class="admin-user-avatar admin-account-avatar-large" aria-hidden="true">
                @if($account->avatar)<img src="{{ $account->avatar_url }}" alt="">@else{{ $account->initials }}@endif
            </span>
            <div class="min-w-0">
                <strong class="d-block text-break">{{ $account->display_name }}</strong>
                <small class="d-block text-muted text-break">{{ $account->email }}</small>
                <small class="admin-account-role">{{ ucfirst($account->role) }}</small>
            </div>
        </li>
        @foreach([
            ['settings', 'General Settings', route('admin.settings.index')],
            ['user', 'View profile', route('admin.profile.show')],
            ['shield', 'Security', route('admin.profile.show', ['tab' => 'security'])],
            ['bell', 'Notifications', route('admin.profile.show', ['tab' => 'notifications'])],
        ] as [$menuIcon, $label, $url])
            <li><a class="dropdown-item admin-account-action" href="{{ $url }}">@include('admin.partials.toolbar-icon', ['icon' => $menuIcon]){{ $label }}</a></li>
        @endforeach
        <li><hr class="dropdown-divider"></li>
        <li><button class="dropdown-item admin-account-action text-danger" type="button" onclick="promptLogout()">@include('admin.partials.toolbar-icon', ['icon' => 'logout'])Log out</button></li>
    </ul>
</div>
