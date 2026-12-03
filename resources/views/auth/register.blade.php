@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="auth-card panel"><span class="eyebrow">JOIN OUR COMMUNITY</span>
    <h1>Create an account</h1>
    <form method="POST" action="{{ route('register.post') }}">@csrf
        <label>Full name<input name="name" value="{{ old('name') }}" required></label>
        <label>Email address<input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Phone number<input name="phone" value="{{ old('phone') }}"></label>
        <label>Password<input type="password" name="password" required minlength="8"></label>
        <label>Confirm password<input type="password" name="password_confirmation" required></label>
        <button class="btn full-btn">Create Account</button>
    </form>
    <p>Already registered? <a href="{{ route('login') }}">Login</a></p>
</div>
@endsection