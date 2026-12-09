
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#071d35">

    <title>Forgot Password | NETASSET</title>

    @vite(['resources/css/auth.css'])
</head>

<body>

<main
    class="auth-layout forgot-page"
    style="--auth-background-image: url('{{ asset('image/isp-network-bg.png') }}');"
>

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
                    Secure Your Access.<br>
                    <span>Stay Connected.</span>
                </h2>

                <p class="visual-description">
                    Recover access to your NETASSET account
                    and continue managing your network infrastructure
                    with confidence.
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


    {{-- RIGHT: FORGOT PASSWORD PANEL --}}
    <section class="auth-panel">

        <div class="auth-panel-inner">

            <div class="auth-card forgot-card">

                {{-- BRAND --}}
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
                        ACCOUNT RECOVERY
                    </span>

                    <h1>Forgot your password?</h1>

                    <p>
                        Enter your registered email address and
                        we'll send you a password reset link.
                    </p>

                </div>


                {{-- SUCCESS MESSAGE --}}
                @if (session('status'))

                    <div class="auth-success" role="status">
                        {{ session('status') }}
                    </div>

                @endif


                {{-- VALIDATION ERRORS --}}
                @if ($errors->any())

                    <div class="auth-errors" role="alert">

                        <strong>Unable to send reset link</strong>

                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach

                    </div>

                @endif


                {{-- RESET PASSWORD FORM --}}
                <form
                    class="auth-form forgot-form"
                    method="POST"
                    action="{{ route('password.email') }}"
                >

                    @csrf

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


                    {{-- SUBMIT --}}
                    <button type="submit" class="auth-button">

                        <span>Send Reset Link</span>

                        <span class="button-arrow">
                            →
                        </span>

                    </button>

                </form>


                {{-- BACK TO LOGIN --}}
                <div class="forgot-back-link">

                    <a href="{{ route('login') }}">
                        <span>←</span>
                        Back to Sign In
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const messages = document.querySelectorAll(
            '.auth-errors, .auth-success'
        );

        messages.forEach(function (message) {
            setTimeout(function () {
                message.classList.add('message-hide');

                setTimeout(function () {
                    message.remove();
                }, 400);
            }, 5000);
        });
    });
</script>

</body>
</html>