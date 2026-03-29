@extends('layouts.app')

@section('content')
<section class="auth-shell">
    <div class="auth-intro panel panel-dark">
        <span class="eyebrow">Welcome back</span>
        <h1>Log in to continue writing.</h1>
        <p>Pick up where you left off, reopen your shared notes, and keep everything organized in one place.</p>
        <ul class="feature-list">
            <li>Rich-text notes with code blocks</li>
            <li>Category-based organization</li>
            <li>Public share links when you need them</li>
        </ul>
    </div>

    <div class="panel auth-panel">
        <div class="section-heading compact">
            <div>
                <span class="eyebrow">Account</span>
                <h2>Login</h2>
            </div>
            <p class="section-copy">Use your email and password to access your workspace.</p>
        </div>

        <form method="POST" action="{{ route('login.submit') }}" class="stack-form">
            @csrf
            <div class="form-group">
                <label for="login-email">Email</label>
                <input id="login-email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
                <input id="login-password" type="password" name="password" required>
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <label class="checkbox-row">
                <input type="checkbox" name="remember">
                <span>Keep me signed in on this device</span>
            </label>
            <button class="btn" type="submit">Login</button>
        </form>
    </div>
</section>
@endsection
