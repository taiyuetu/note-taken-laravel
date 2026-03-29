@extends('layouts.app')

@section('content')
<section class="auth-shell">
    <div class="auth-intro panel panel-dark">
        <span class="eyebrow">New workspace</span>
        <h1>Create an account for a cleaner notes workflow.</h1>
        <p>Organize drafts, share polished public links, and keep attachments connected to each note.</p>
        <ul class="feature-list">
            <li>Fast note capture and editing</li>
            <li>Autosave while you write</li>
            <li>Custom share slugs and file attachments</li>
        </ul>
    </div>

    <div class="panel auth-panel">
        <div class="section-heading compact">
            <div>
                <span class="eyebrow">Account</span>
                <h2>Register</h2>
            </div>
            <p class="section-copy">Set up your account details below.</p>
        </div>

        <form method="POST" action="{{ route('register.submit') }}" class="stack-form">
            @csrf
            <div class="form-group">
                <label for="register-name">Name</label>
                <input id="register-name" type="text" name="name" value="{{ old('name') }}" required>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="register-email">Email</label>
                <input id="register-email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            @if($inviteRequired)
                <div class="form-group">
                    <label for="register-invite">Invite code</label>
                    <input id="register-invite" type="text" name="invite_code" value="{{ old('invite_code') }}" required>
                    @error('invite_code')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            @endif
            <div class="form-group">
                <label for="register-password">Password</label>
                <input id="register-password" type="password" name="password" required>
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="register-password-confirmation">Confirm password</label>
                <input id="register-password-confirmation" type="password" name="password_confirmation" required>
            </div>
            <button class="btn" type="submit">Create account</button>
        </form>
    </div>
</section>
@endsection
