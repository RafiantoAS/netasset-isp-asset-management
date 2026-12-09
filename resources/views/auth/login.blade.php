
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#071d35">

    <title>Login | NETASSET</title>

    @vite(['resources/css/auth.css'])
</head>

<body>


<main class="auth-layout">

    {{-- FULL PAGE BACKGROUND --}}
    <div class="auth-background-layer" aria-hidden="true">
        <img
            src="{{ asset('image/isp-network-bg.png') }}"
            alt=""
        >
    </div>


    {{-- LEFT: BRANDING & ISP VISUAL --}}
    
<section class="auth-visual">

    <div class="visual-content">

        <div class="visual-brand">
            <div class="brand-symbol">
                <span>N</span>
            </div>

            <div class="brand-divider"></div>

            <div class="brand-information">
                <h1>NETASSET</h1>
                <p>ISP Asset Management System</p>
            </div>
        </div>

        <div class="visual-hero">

            <span class="visual-kicker">
                ISP INFRASTRUCTURE MANAGEMENT
            </span>

            <h2>
                Complete Control.<br>
                <span>Connected Infrastructure.</span>
            </h2>

            <p class="visual-description">
                Manage physical assets, network resources,
                and infrastructure in one integrated platform.
            </p>

        </div>

        <div class="visual-bottom">
            <div class="visual-bottom-line"></div>

            <div class="visual-bottom-info">
                <span>ASSET MANAGEMENT</span>
                <span>NETWORK RESOURCES</span>
                <span>INFRASTRUCTURE</span>
            </div>
        </div>

    </div>

</section>



    {{-- RIGHT: LOGIN --}}
    <section class="auth-panel">

        <div class="auth-panel-inner">

            <div class="auth-card">

                {{-- LOGIN BRAND --}}
                <div class="login-brand">

                    <div class="login-brand-symbol">
                        <span>N</span>
                    </div>

                    <div>
                        <h2>NETASSET</h2>
                        <p>ISP Asset Management System</p>
                    </div>

                </div>


                {{-- HEADER --}}
                <div class="auth-card-header">

                    <span class="auth-eyebrow">
                        ACCOUNT ACCESS
                    </span>

                    <h1>Welcome back</h1>

                    <p>
                        Sign in to access your NETASSET dashboard.
                    </p>

                </div>


                {{-- ERRORS --}}
                @if ($errors->any())

                    <div class="auth-errors" role="alert">

                        <strong>Unable to sign in</strong>

                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach

                    </div>

                @endif


                {{-- LOGIN FORM --}}
                <form
                    class="auth-form"
                    method="POST"
                    action="{{ route('login.submit') }}"
                >

                    @csrf

                    {{-- EMAIL --}}
                    <div class="auth-field">

                        <label for="email">
                            <span class="field-icon">✉</span>
                            Email address
                        </label>

                        <input
                            class="auth-input"
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="name@company.com"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>


                    {{-- PASSWORD --}}
                    <div class="auth-field">

                        <label for="password">
                            <span class="field-icon">♙</span>
                            Password
                        </label>

                        <input
                            class="auth-input"
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                    </div>


                    {{-- OPTIONS --}}
                    <div class="auth-options">

                        <label class="auth-checkbox">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >

                            <span>Remember me</span>

                        </label>

                        <a
                            href="{{ route('password.request') }}"
                            class="auth-forgot"
                        >
                            Forgot password?
                        </a>

                    </div>


                    {{-- SUBMIT --}}
                    <button type="submit" class="auth-button">

                        <span>Sign In</span>

                        <span class="button-arrow">
                            →
                        </span>

                    </button>

                </form>

                {{-- EXPLORE DEMO --}}
<div class="demo-access">
    <a href="{{ route('demo.access') }}" class="demo-access-button">
        <span class="demo-access-icon" aria-hidden="true">
    N
</span>

        <span class="demo-access-content">
            <strong>Explore Demo</strong>
            <small>Explore NETASSET without creating an account</small>
        </span>

        <span class="demo-access-arrow">→</span>
    </a>
</div>

<div class="register-login-link">
    <span>Don't have an account?</span>

    <a href="{{ route('register') }}">
        Create an account
    </a>
</div>


                {{-- LOGIN FOOTER --}}
                <div class="login-card-footer">

                    <div class="footer-decoration">
                        <span></span>
                        <div class="footer-city">
                            <span>▥</span>
                            <span>▥</span>
                            <span>⌁</span>
                            <span>▤</span>
                            <span>⌂</span>
                        </div>
                        <span></span>
                    </div>

                    <p>
                        <strong>NETASSET</strong>
                        <span class="footer-divider">|</span>
                        ISP Asset Management System
                    </p>

                </div>

            </div>

            <div class="auth-panel-footer">
                © {{ date('Y') }} NETASSET. All rights reserved.
            </div>

        </div>

    </section>

</main>

</body>
</html>