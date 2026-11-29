@php
    $registerTitle = option_field('auth_register_title') ?: 'Adventure starts here';
    $registerSubtitle = option_field('auth_register_subtitle') ?: 'Create your CMS account to manage pages, services, and enquiries.';
    $registerWelcomeBadge = option_field('auth_register_welcome_badge') ?: 'Sayo Bright Future • Enterprise CMS';
    $registerWelcomeTitle = option_field('auth_register_welcome_title') ?: 'Welcome to Sayo Bright Future';
    $registerWelcomeDesc = option_field('auth_register_welcome_description') ?: 'Streamline your content publishing, SEO metadata, and enquiry workflows in one place.';
    $registerBgImage = option_field('auth_register_bg_image');
    $registerBgUrl = is_string($registerBgImage) && trim($registerBgImage) !== ''
        ? (\Illuminate\Support\Str::startsWith(trim($registerBgImage), ['http://', 'https://']) ? trim($registerBgImage) : asset(trim($registerBgImage)))
        : null;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account | Sayo Bright Future CMS</title>
    <link rel="icon" href="{{ asset('assets/sayo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-login.css') }}?v={{ filemtime(public_path('css/admin-login.css')) }}" rel="stylesheet">
</head>
<body>
    <main class="admin-login admin-login--reversed">
        <section class="login-panel" aria-labelledby="register-title">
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

                    <h1 id="register-title">{{ $registerTitle }}</h1>
                    <p class="login-intro">{{ $registerSubtitle }} Already have an account? <a href="{{ route('login') }}">Sign in</a></p>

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

                    <form method="POST" action="{{ route('register.submit') }}">
                        @csrf
                        <div class="login-field">
                            <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name" value="{{ old('name') }}" placeholder=" " autocomplete="name" required autofocus>
                            <label for="name">Full name</label>
                        </div>

                        <div class="login-field">
                            <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" placeholder=" " autocomplete="email" required>
                            <label for="email">Email address</label>
                        </div>

                        <div class="login-field login-password">
                            <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" placeholder=" " autocomplete="new-password" required>
                            <label for="password">Password</label>
                            <button class="password-toggle" type="button" aria-controls="password" aria-label="Toggle password visibility" hidden>Show</button>
                        </div>

                        <div class="login-options">
                            <div class="form-check mb-0">
                                <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" @checked(old('terms')) required>
                                <label class="form-check-label" for="terms">
                                    I agree to <a href="{{ route('privacy') }}" target="_blank" rel="noopener">privacy policy &amp; terms</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn login-submit w-100">Create account</button>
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

        <aside class="login-welcome{{ $registerBgUrl ? ' has-bg-image' : '' }}" aria-labelledby="welcome-title"@if($registerBgUrl) style="background-image: url('{{ $registerBgUrl }}');"@endif>
            <div class="welcome-bg-grid" aria-hidden="true"></div>
            <div class="welcome-content">
                <div class="welcome-badge">
                    <span class="welcome-dot"></span>
                    {{ $registerWelcomeBadge }}
                </div>
                <h2 id="welcome-title">
                    @if (\Illuminate\Support\Str::startsWith($registerWelcomeTitle, 'Welcome to '))
                        Welcome to<br><span class="welcome-highlight">{{ \Illuminate\Support\Str::after($registerWelcomeTitle, 'Welcome to ') }}</span>
                    @else
                        {{ $registerWelcomeTitle }}
                    @endif
                </h2>
                <p>{{ $registerWelcomeDesc }}</p>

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
