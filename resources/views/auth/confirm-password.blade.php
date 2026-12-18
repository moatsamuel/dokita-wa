@extends('layouts.site')

@section('title', 'Confirm password | dokita wa')

@section('content')
  <main id="main" class="auth-page">
    <div class="panel auth-card">
      <header class="auth-intro">
        <span class="auth-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></svg></span>
        <h1 id="confirm-password-title" class="display page-title auth-title">Confirm your password</h1>
        <p class="muted">This is a secure area. Please confirm your password before continuing.</p>
      </header>

      <form class="auth-form" method="POST" action="{{ route('password.confirm') }}" aria-labelledby="confirm-password-title">
        @csrf
        <div class="field">
          <label for="password">Password</label>
          <input class="control" id="password" type="password" name="password" autocomplete="current-password" required autofocus>
          @error('password')
            <p class="small" role="alert">{{ $message }}</p>
          @enderror
        </div>
        <button type="submit" class="button">Confirm</button>
      </form>
    </div>
  </main>
@endsection
