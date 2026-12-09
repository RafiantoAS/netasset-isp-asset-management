
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#071d35">

    <title>Create Account | NETASSET</title>

    @vite(['resources/css/auth.css'])
</head>

<body>

<main class="auth-layout register-page">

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
                    Build Your Account.<br>
                    <span>Connect Your Infrastructure.</span>
                </h2>

                <p class="visual-description">
                    Start exploring a smarter way to manage physical assets,
                    network resources, and infrastructure in one integrated platform.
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


    {{-- RIGHT: REGISTER PANEL --}}
    <section class="auth-panel">

        <div class="auth-panel-inner">

            <div class="auth-card">

                {{-- REGISTER BRAND --}}
                <div class="login-brand">

                    <div class="login-brand-symbol">
                        <span>N</span>
                    </div>

                    <div>
                        <h2>NETASSET</h2>
                        <p>ISP Asset Management System</p>
                    </div>

                </div>


                {{-- REGISTER HEADER --}}
                <div class="auth-card-header">

                    <span class="auth-eyebrow">
                        GET STARTED
                    </span>

                    <h1>Create your account</h1>

                    <p>
                        Enter your details to create your NETASSET account.
                    </p>

                </div>


                {{-- VALIDATION ERRORS --}}
                @if ($errors->any())

                    <div class="auth-errors" role="alert">

                        <strong>Unable to create account</strong>

                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach

                    </div>

                @endif


                {{-- REGISTER FORM --}}
                <form
                    class="auth-form register-form"
                    method="POST"
                    action="{{ route('register.submit') }}"
                >

                    @csrf

                    {{-- FORM FIELDS --}}
                    <div class="register-fields">

                        {{-- FULL NAME --}}
                        <div class="auth-field">

                            <label for="name">
                                <span class="field-icon">♙</span>
                                Full name
                            </label>

                            <input
                                class="auth-input"
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Enter your full name"
                                autocomplete="name"
                                maxlength="255"
                                required
                                autofocus
                            >

                        </div>


                        {{-- EMAIL ADDRESS --}}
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
                            >

                        </div>


<div class="auth-field">
    <label for="role">Account Role</label>

    <select
        id="role"
        name="role"
        class="auth-input"
        required
    >
        <option value="">Select your role</option>

        @foreach ([
            'Administrator',
            'Asset Manager',
            'Network Engineer',
            'Technician',
            'Viewer'
        ] as $role)
            <option
                value="{{ $role }}"
                {{ old('role') === $role ? 'selected' : '' }}
            >
                {{ $role }}
            </option>
        @endforeach
    </select>

    @error('role')
        <span class="auth-error">{{ $message }}</span>
    @enderror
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
                                placeholder="Minimum 8 characters"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                        </div>


                        {{-- CONFIRM PASSWORD --}}
                        <div class="auth-field">

                            <label for="password_confirmation">
                                <span class="field-icon">♙</span>
                                Confirm password
                            </label>

                            <input
                                class="auth-input"
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                placeholder="Re-enter your password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                        </div>

                    </div>


                    {{-- SUBMIT BUTTON --}}
                    <button type="submit" class="auth-button">

                        <span>Create Account</span>

                        <span class="button-arrow">
                            →
                        </span>

                    </button>

                </form>


                {{-- SIGN IN LINK --}}
                <div class="register-login-link">

                    <span>Already have an account?</span>

                    <a href="{{ route('login') }}">
                        Sign in
                    </a>

                </div>


                {{-- CARD FOOTER --}}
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


            {{-- COPYRIGHT --}}
            <div class="auth-panel-footer">
                © {{ date('Y') }} NETASSET. All rights reserved.
            </div>

        </div>

    </section>

</main>

</body>
</html>