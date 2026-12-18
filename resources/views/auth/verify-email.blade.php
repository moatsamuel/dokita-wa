@extends('layouts.site')

@section('title', 'Verify your email | dokita wa')

@section('content')
  <main id="main" class="auth-page">
    <div class="panel auth-card">
      <header class="auth-intro">
        <span class="auth-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
        <h1 id="verify-email-title" class="display page-title auth-title">Verify your email</h1>
        <p class="muted">Before getting started, verify your email address using the link we sent you. If you didn’t receive it, request another below.</p>
      </header>

      @if (session('status') === 'verification-link-sent')
        <p class="muted small" role="status">A new verification link has been sent to your email address.</p>
      @endif

      <form class="auth-form" method="POST" action="{{ route('verification.send') }}" aria-labelledby="verify-email-title">
        @csrf
        <button type="submit" class="button">Resend verification email</button>
      </form>

      <div class="auth-links small">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="text-link button-link">Log out</button>
        </form>
      </div>
    </div>
  </main>
@endsection
