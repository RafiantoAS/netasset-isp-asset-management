<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Reset Password | NETASSET</title>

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


            {{-- RESET PASSWORD CARD --}}
            <section class="auth-card">

                <div class="auth-card-header">

                    <h2 class="auth-card-title">
                        Reset your password
                    </h2>

                    <p class="auth-card-description">
                        Enter your new password below.
                    </p>

                </div>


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
                    action="{{ route('password.update') }}"
                >

                    @csrf


                    {{-- TOKEN --}}
                    <input
                        type="hidden"
                        name="token"
                        value="{{ $token }}"
                    >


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
                            value="{{ old('email', request()->email) }}"
                            placeholder="Enter your email"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>


                    {{-- NEW PASSWORD --}}
                    <div class="auth-field">

                        <label
                            class="auth-label"
                            for="password"
                        >
                            New Password
                        </label>

                        <input
                            class="auth-input"
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Enter your new password"
                            autocomplete="new-password"
                            required
                        >

                    </div>


                    {{-- CONFIRM PASSWORD --}}
                    <div class="auth-field">

                        <label
                            class="auth-label"
                            for="password_confirmation"
                        >
                            Confirm New Password
                        </label>

                        <input
                            class="auth-input"
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Confirm your new password"
                            autocomplete="new-password"
                            required
                        >

                    </div>


                    {{-- RESET BUTTON --}}
                    <button
                        class="auth-button"
                        type="submit"
                    >
                        Reset Password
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
