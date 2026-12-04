@extends('layouts.auth')

@section('title', 'Sign in | AchieveHub')

@section('content')
    <main class="auth-page">
        <section class="auth-brand" aria-label="About AchieveHub">
            <a class="brand-logo" href="/" aria-label="AchieveHub home">
                <span class="brand-icon" aria-hidden="true">✦</span>
                <span>Achieve<span class="brand-highlight">Hub</span></span>
            </a>

            <div class="brand-content">
                <span class="eyebrow">YOUR PROGRESS, RECOGNIZED</span>
                <h1>Make every milestone <span>count.</span></h1>
                <p>
                    Keep your achievements in one place, celebrate how far you have come,
                    and stay focused on what you want to accomplish next.
                </p>

                <div class="brand-features">
                    <div>
                        <span class="feature-icon" aria-hidden="true">✓</span>
                        <span>Track the milestones that matter to you</span>
                    </div>
                    <div>
                        <span class="feature-icon feature-icon-cyan" aria-hidden="true">↗</span>
                        <span>See your progress build over time</span>
                    </div>
                    <div>
                        <span class="feature-icon" aria-hidden="true">✦</span>
                        <span>Celebrate every step forward</span>
                    </div>
                </div>
            </div>

            <p class="brand-footer">A LITTLE PROGRESS ADDS UP</p>
        </section>

        <section class="auth-form-section" aria-labelledby="login-heading">
            <div class="auth-card">
                <div class="form-heading">
                    <span class="eyebrow">WELCOME BACK</span>
                    <h2 id="login-heading">Sign in to AchieveHub</h2>
                    <p>Pick up where you left off.</p>
                </div>

                @if (session('status'))
                    <div class="success-message" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="error-message" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            placeholder="you@example.com"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="form-options">
                        <label class="remember-label" for="remember">
                            <input id="remember" type="checkbox" name="remember" value="1">
                            <span>Remember me</span>
                        </label>
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </div>

                    <button class="login-button" type="submit">
                        <span>Sign in</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <p class="register-prompt">
                    New to AchieveHub?
                    <a href="{{ route('register') }}">Create an account</a>
                </p>

                <p class="copyright">© {{ date('Y') }} ACHIEVEHUB</p>
            </div>
        </section>
    </main>
@endsection
