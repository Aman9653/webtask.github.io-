@extends('layouts.app')

@section('title', 'Sign Up • Djobzy')

@section('hero')
<section class="hero hero-small">
  <div class="container hero-inner">
    <h1>Sign Up</h1>
  </div>
</section>
@endsection

@section('content')
<section class="container pad-xy">
  <div class="auth-card">
    <form action="#" method="post" onsubmit="return false;">
      <div class="grid-2col gap-16">
        <div class="field">
          <label>First name</label>
          <input type="text" placeholder="Aman" required>
        </div>
        <div class="field">
          <label>Last name</label>
          <input type="text" placeholder="Yadav" required>
        </div>
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" placeholder="you@example.com" required>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" placeholder="Create a strong password" required>
      </div>
      <div class="actions">
        <button class="btn btn-primary" type="submit">Create Account</button>
        <a class="link" href="{{ route('signin') }}">Already have an account?</a>
      </div>
    </form>
  </div>
</section>
@endsection
