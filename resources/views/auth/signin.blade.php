@extends('layouts.app')

@section('title', 'Sign In • Djobzy')

@section('hero')
<section class="hero hero-small">
  <div class="container hero-inner">
    <h1>Sign In</h1>
  </div>
</section>
@endsection

@section('content')
<section class="container pad-xy">
  <div class="auth-card">
    <form action="#" method="post" onsubmit="return false;">
      <div class="field">
        <label>Email</label>
        <input type="email" placeholder="you@example.com" required>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" placeholder="••••••••" required>
      </div>
      <div class="actions">
        <button class="btn btn-primary" type="submit">Sign In</button>
        <a class="link" href="{{ route('signup') }}">Create an account</a>
      </div>
    </form>
  </div>
</section>
@endsection
