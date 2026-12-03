@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="auth-card panel"><span class="eyebrow">WELCOME BACK</span>
    <h1>Login to your account</h1>
    <form method="POST" action="{{ route('login.post') }}">@csrf
        <label>Email address<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Password<input type="password" name="password" required></label>
        <label class="check"><input type="checkbox" name="remember"> Remember me</label>
        <button class="btn full-btn">Login</button>
    </form>
    <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
</div>
@endsection