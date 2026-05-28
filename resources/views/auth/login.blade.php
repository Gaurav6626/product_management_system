@extends('layouts.app')

@section('content')
<div class="auth-card">
    <h1>Login</h1>
    @include('components.errors')
    <form method="POST" action="{{ route('login') }}" class="form-stack">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <label class="checkbox-row">
            <input type="checkbox" name="remember" value="1">
            <span>Remember me</span>
        </label>
        <button type="submit" class="primary-btn">Login</button>
    </form>
</div>
@endsection
