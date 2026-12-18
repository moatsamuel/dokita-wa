@extends('layouts.site')

@section('title', 'Reset password | dokita wa')

@section('content')
  <main id="main" class="auth-page">
    <div class="panel auth-card">
      <header class="auth-intro">
        <span class="auth-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></svg></span>
        <h1 id="reset-password-title" class="display page-title auth-title">Reset your password</h1>
        <p class="muted">Choose a new password for your account.</p>
      </header>

      <form class="auth-form" method="POST" action="{{ route('password.store') }}" aria-labelledby="reset-password-title">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="field">
          <label for="email">Email address</label>
          <input class="control" id="email" type="email" name="email" value="{{ old('email', $request->email) }}" autocomplete="username" required autofocus>
          @error('email')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <div class="field">
          <label for="password">New password</label>
          <input class="control" id="password" type="password" name="password" autocomplete="new-password" required>
          @error('password')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <div class="field">
          <label for="password_confirmation">Confirm new password</label>
          <input class="control" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
          @error('password_confirmation')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <button type="submit" class="button">Reset password</button>
      </form>

      <div class="auth-links small">
        <p><a class="text-link" href="{{ route('login') }}">Back to log in</a></p>
      </div>
    </div>
  </main>
@endsection
