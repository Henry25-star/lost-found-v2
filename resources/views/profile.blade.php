@extends('layouts.app')
@section('title','My Profile')
@section('content')
<div class="auth-card panel"><span class="eyebrow">ACCOUNT SETTINGS</span>
    <h1>My Profile</h1>
    <form method="POST" action="{{ route('profile.update') }}">@csrf
        <label>Full name<input name="name" value="{{ old('name',auth()->user()->name) }}" required></label>
        <label>Email<input type="email" name="email" value="{{ old('email',auth()->user()->email) }}" required></label>
        <label>Phone<input name="phone" value="{{ old('phone',auth()->user()->phone) }}"></label>
        <button class="btn full-btn">Save Changes</button>
    </form>
</div>
@endsection