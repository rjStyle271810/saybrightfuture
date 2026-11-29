@php
    $loginTitle = option_field('auth_login_title') ?: 'Sign in';
    $loginWelcomeBadge = option_field('auth_login_welcome_badge') ?: 'Sayo Bright Future • Enterprise CMS';
    $loginWelcomeTitle = option_field('auth_login_welcome_title') ?: 'Welcome to Sayo Bright Future';
    $loginWelcomeDesc = option_field('auth_login_welcome_description') ?: 'Manage your website content, services, and enquiries from the admin dashboard.';
    $loginBgImage = option_field('auth_login_bg_image');
    $loginBgUrl = is_string($loginBgImage) && trim($loginBgImage) !== ''
        ? (\Illuminate\Support\Str::startsWith(trim($loginBgImage), ['http://', 'https://']) ? trim($loginBgImage) : asset(trim($loginBgImage)))
        : null;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In | Sayo Bright Future CMS</title>
    <link rel="icon" href="{{ asset('assets/sayo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-login.css') }}?v={{ filemtime(public_path('css/admin-login.css')) }}" rel="stylesheet">
</head>
<body>
    <main class="admin-login">
        <section class="login-panel" aria-labelledby="login-title">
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

                    <h1 id="login-title">{{ $loginTitle }}</h1>
                    <p class="login-intro">Need an account? <a href="{{ route('register') }}">Create an account</a></p>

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

                    <form method="POST" action="{{ route('login.submit') }}">
                        @csrf
                        <div class="login-field">
                            <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', $savedEmail ?? '') }}" placeholder=" " autocomplete="username" required autofocus>
                            <label for="email">Email address</label>
                        </div>

                        <div class="login-field login-password">
                            <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" value="{{ old('password', $savedPassword ?? '') }}" placeholder=" " autocomplete="current-password" required>
                            <label for="password">Password</label>
                            <button class="password-toggle" type="button" aria-controls="password" aria-label="Toggle password visibility" hidden>Show</button>
                        </div>

                        <div class="login-options">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember', $savedRemember ?? false))>
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            <a href="{{ route('password.request') }}">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn login-submit w-100">Sign in</button>
                    </form>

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

        <aside class="login-welcome{{ $loginBgUrl ? ' has-bg-image' : '' }}" aria-labelledby="welcome-title"@if($loginBgUrl) style="background-image: url('{{ $loginBgUrl }}');"@endif>
            <div class="welcome-bg-grid" aria-hidden="true"></div>
            <div class="welcome-content">
                <div class="welcome-badge">
                    <span class="welcome-dot"></span>
                    {{ $loginWelcomeBadge }}
                </div>
                <h2 id="welcome-title">
                    @if (\Illuminate\Support\Str::startsWith($loginWelcomeTitle, 'Welcome to '))
                        Welcome to<br><span class="welcome-highlight">{{ \Illuminate\Support\Str::after($loginWelcomeTitle, 'Welcome to ') }}</span>
                    @else
                        {{ $loginWelcomeTitle }}
                    @endif
                </h2>
                <p>{{ $loginWelcomeDesc }}</p>

                <div class="welcome-footer">
                    <span>Sayo Bright Future CMS &middot; Laravel 11 &middot; Protected Admin Portal</span>
                </div>
            </div>
        </aside>
    </main>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.querySelector('.password-toggle');

            if (passwordInput && passwordToggle) {
                passwordToggle.addEventListener('click', () => {
                    const showPassword = passwordInput.type === 'password';
                    passwordInput.type = showPassword ? 'text' : 'password';
                    passwordToggle.textContent = showPassword ? 'Hide' : 'Show';
                    passwordToggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
                });

                passwordToggle.hidden = false;
            }

            const fieldInputs = document.querySelectorAll('.login-field .form-control');

            const syncFilledState = (input) => {
                const isFilled = input.value.trim().length > 0 || input.matches(':-webkit-autofill');
                input.classList.toggle('is-filled', isFilled);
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
