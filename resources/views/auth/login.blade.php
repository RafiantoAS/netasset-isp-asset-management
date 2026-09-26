<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login | NETASSET</title>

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


            {{-- LOGIN CARD --}}
            <section class="auth-card">

                <div class="auth-card-header">

                    <h2 class="auth-card-title">
                        Welcome back
                    </h2>

                    <p class="auth-card-description">
                        Sign in to access your NETASSET dashboard.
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
                    action="{{ route('login.submit') }}"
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


                    {{-- PASSWORD --}}
                    <div class="auth-field">

                        <label
                            class="auth-label"
                            for="password"
                        >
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
        >

        <span>
            Remember me
        </span>

    </label>

    <a
        href="{{ route('password.request') }}"
        class="auth-forgot"
    >
        Forgot password?
    </a>

</div>


                    {{-- LOGIN BUTTON --}}
                    <button
                        class="auth-button"
                        type="submit"
                    >
                        Sign In
                    </button>

                </form>

            </section>


            {{-- FOOTER --}}
            <div class="auth-footer">

                NETASSET • ISP Asset Management

            </div>

        </div>

    </main>

</body>
</html>
