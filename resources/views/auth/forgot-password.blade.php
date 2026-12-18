@extends('layouts.site')

@section('title', 'Forgot password | dokita wa')

@section('content')
  <main id="main" class="auth-page">
    <div class="panel auth-card">
      <header class="auth-intro">
        <span class="auth-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></svg></span>
        <h1 id="forgot-password-title" class="display page-title auth-title">Forgot password?</h1>
        <p class="muted">Enter your email address and we’ll send you a password reset link.</p>
      </header>

      @if (session('status'))
        <p class="muted small" role="status">{{ session('status') }}</p>
      @endif

      <form class="auth-form" method="POST" action="{{ route('password.email') }}" aria-labelledby="forgot-password-title">
        @csrf
        <div class="field">
          <label for="email">Email address</label>
          <input class="control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
          @error('email')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <button type="submit" class="button">Email password reset link</button>
      </form>

      <div class="auth-links small">
        <p>Remembered your password? <a class="text-link" href="{{ route('login') }}">Log in</a></p>
      </div>
    </div>
  </main>
@endsection
