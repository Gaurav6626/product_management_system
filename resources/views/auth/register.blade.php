@extends('layouts.app')

@section('content')
<div class="auth-card">
    <h1>Create Account</h1>
    @include('components.errors')
    <form method="POST" action="{{ route('register') }}" class="form-stack">
        @csrf
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>
        <button type="submit" class="primary-btn">Register</button>
    </form>
</div>
@endsection
