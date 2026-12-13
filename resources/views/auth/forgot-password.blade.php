@extends('layouts.auth')

@section('title', 'Forgot password | AchieveHub')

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

        <section class="auth-form-section" aria-labelledby="reset-heading">
            <div class="auth-card">
                <div class="form-heading">
                    <span class="eyebrow">ACCOUNT RECOVERY</span>
                    <h2 id="reset-heading">Reset your password</h2>
                    <p>Enter your email address and we'll send you a password reset link.</p>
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

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            placeholder="you@example.com"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>

                    <button class="login-button" type="submit">
                        <span>Send password reset link</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <p class="register-prompt">
                    Remember your password?
                    <a href="{{ route('login') }}">Back to sign in</a>
                </p>

                <p class="copyright">© {{ date('Y') }} ACHIEVEHUB</p>
            </div>
        </section>
    </main>
@endsection
