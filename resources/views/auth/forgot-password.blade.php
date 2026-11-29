@php
    $forgotTitle = option_field('auth_forgot_title') ?: 'Forgot Password?';
    $forgotSubtitle = option_field('auth_forgot_subtitle') ?: "Enter your email and we'll send you instructions to reset your password.";
    $forgotWelcomeBadge = option_field('auth_forgot_welcome_badge') ?: 'Sayo Bright Future • Account Recovery';
    $forgotWelcomeTitle = option_field('auth_forgot_welcome_title') ?: 'Reset your access';
    $forgotWelcomeDesc = option_field('auth_forgot_welcome_description') ?: 'Recover your CMS credentials securely with time-limited verification links.';
    $forgotBgImage = option_field('auth_forgot_bg_image');
    $forgotBgUrl = is_string($forgotBgImage) && trim($forgotBgImage) !== ''
        ? (\Illuminate\Support\Str::startsWith(trim($forgotBgImage), ['http://', 'https://']) ? trim($forgotBgImage) : asset(trim($forgotBgImage)))
        : null;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password | Sayo Bright Future CMS</title>
    <link rel="icon" href="{{ asset('assets/sayo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-login.css') }}?v={{ filemtime(public_path('css/admin-login.css')) }}" rel="stylesheet">
</head>
<body>
    <main class="admin-login">
        <section class="login-panel" aria-labelledby="forgot-title">
            <div class="login-card">
                <div class="login-content">
                    <div class="login-brand">
                        <div class="login-logo-badge">
                            <img class="login-logo brand-mark" src="{{ asset('assets/sayo.svg') }}" alt="Sayo Bright Future">
                        </div>
                        <div class="login-brand-text">
                            <span class="login-brand-name">Sayo Bright Future</span>
                            <span class="login-brand-badge">CMS Admin</span>
                        </div>
                    </div>

                    <h1 id="forgot-title">{{ $forgotTitle }}</h1>
                    <p class="login-intro">{{ $forgotSubtitle }}</p>

                    @foreach (['status', 'success'] as $message)
                        @if (session($message))
                            <div class="alert alert-success" role="status">{{ session($message) }}</div>
                        @endif
                    @endforeach
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="login-field">
                            <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" placeholder=" " autocomplete="email" required autofocus>
                            <label for="email">Email address</label>
                        </div>

                        <button type="submit" class="btn login-submit w-100">Send Reset Link</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="d-inline-flex align-items-center gap-1 small">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                            <span>Back to login</span>
                        </a>
                    </div>

                    <div class="login-security-note">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>Encrypted session &amp; role-based access</span>
                    </div>
                </div>
            </div>
        </section>

        <aside class="login-welcome{{ $forgotBgUrl ? ' has-bg-image' : '' }}" aria-labelledby="welcome-title"@if($forgotBgUrl) style="background-image: url('{{ $forgotBgUrl }}');"@endif>
            <div class="welcome-bg-grid" aria-hidden="true"></div>
            <div class="welcome-content">
                <div class="welcome-badge">
                    <span class="welcome-dot"></span>
                    {{ $forgotWelcomeBadge }}
                </div>
                <h2 id="welcome-title">
                    @if (\Illuminate\Support\Str::startsWith($forgotWelcomeTitle, 'Welcome to '))
                        Welcome to<br><span class="welcome-highlight">{{ \Illuminate\Support\Str::after($forgotWelcomeTitle, 'Welcome to ') }}</span>
                    @else
                        {{ $forgotWelcomeTitle }}
                    @endif
                </h2>
                <p>{{ $forgotWelcomeDesc }}</p>

                <div class="welcome-footer">
                    <span>Sayo Bright Future CMS &middot; Laravel 11 &middot; Protected Admin Portal</span>
                </div>
            </div>
        </aside>
    </main>

    <script>
        (function () {
            const fieldInputs = document.querySelectorAll('.login-field .form-control');

            const syncFilledState = (input) => {
                const field = input.closest('.login-field');
                if (!field) {
                    return;
                }
                const isFilled = input.value.trim().length > 0 || input.matches(':-webkit-autofill');
                field.classList.toggle('is-filled', isFilled);
            };

            const syncAllFields = () => {
                fieldInputs.forEach(syncFilledState);
            };

            fieldInputs.forEach((input) => {
                input.addEventListener('input', () => syncFilledState(input));
                input.addEventListener('change', () => syncFilledState(input));
            });

            syncAllFields();
            window.setTimeout(syncAllFields, 150);
            window.setTimeout(syncAllFields, 600);
        })();
    </script>
</body>
</html>
