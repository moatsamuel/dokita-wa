@extends('layouts.site')

@section('title', 'Log in | dokita wa')

@section('content')
  <main id="main" class="auth-page">
    <div class="panel auth-card">
      <header class="auth-intro">
        <span class="auth-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></svg></span>
        <h1 id="login-title" class="display page-title auth-title">Log in</h1>
        <p class="muted">For patients, doctors, and administrators.</p>
      </header>

      @if (session('status'))
        <p class="muted small" role="status">{{ session('status') }}</p>
      @endif

      <form class="auth-form" action="{{ route('login') }}" method="POST" aria-labelledby="login-title">
        @csrf
        <div class="field">
          <label for="email">Email address</label>
          <input class="control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
          @error('email')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input class="control" id="password" name="password" type="password" autocomplete="current-password" required>
          @error('password')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <div class="login-options small">
          <label class="remember" for="remember"><input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))> Remember me</label>
          <a class="text-link" href="{{ route('password.request') }}">Forgot password?</a>
        </div>
        <button type="submit" class="button">Log in</button>
      </form>
      <div class="auth-links small">
        <p>New to dokita wa? <a class="text-link" href="{{ route('register') }}">Create an account</a></p>
      </div>
    </div>
  </main>
@endsection
