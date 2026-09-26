<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Forgot Password | NETASSET</title>

    @vite([
        'resources/css/auth.css'
    ])

</head>

<body>

    <main class="auth-page">

        <div class="auth-container">


            {{-- BRAND --}}

            <div class="auth-brand">

                <h1 class="auth-logo">
                    NETASSET
                </h1>

                <p class="auth-subtitle">
                    ISP Asset Management System
                </p>

            </div>


            {{-- FORGOT PASSWORD CARD --}}

            <section class="auth-card">

                <div class="auth-card-header">

                    <h2 class="auth-card-title">
                        Forgot your password?
                    </h2>

                    <p class="auth-card-description">
                        Enter your registered email address and we'll send you
                        a password reset link.
                    </p>

                </div>


                {{-- SUCCESS MESSAGE --}}

                @if (session('status'))

                    <div class="auth-success">
                        {{ session('status') }}
                    </div>

                @endif


                {{-- ERRORS --}}

                @if ($errors->any())

                    <div class="auth-errors">

                        @foreach ($errors->all() as $error)

                            <p>
                                {{ $error }}
                            </p>

                        @endforeach

                    </div>

                @endif


                {{-- FORM --}}

                <form
                    class="auth-form"
                    method="POST"
                    action="{{ route('password.email') }}"
                >

                    @csrf


                    {{-- EMAIL --}}

                    <div class="auth-field">

                        <label
                            class="auth-label"
                            for="email"
                        >
                            Email
                        </label>

                        <input
                            class="auth-input"
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>


                    {{-- SEND RESET LINK --}}

                    <button
                        class="auth-button"
                        type="submit"
                    >
                        Send Reset Link
                    </button>

                </form>


                {{-- BACK TO LOGIN --}}

                <div class="auth-back">

                    <a href="{{ route('login') }}">
                        ← Back to Sign In
                    </a>

                </div>

            </section>


            {{-- FOOTER --}}

            <div class="auth-footer">

                NETASSET • ISP Asset Management

            </div>

        </div>

    </main>

</body>

</html>