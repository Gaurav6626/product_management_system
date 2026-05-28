@extends('layouts.admin')

@section('admin_content')
<div class="section-header"><div><h1>Edit User</h1><p>Update user role and details</p></div></div>
@include('components.errors')
<div class="card">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="form-stack">
        @csrf
        @method('PUT')
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        <label>Role</label>
        <select name="role" required>
            @foreach($roles as $role)
                <option value="{{ $role->name }}" @selected(old('role', $user->roles->first()?->name) === $role->name)>{{ $role->name }}</option>
            @endforeach
        </select>
        <div class="form-actions">
            <button type="submit" class="primary-btn">Save</button>
            <a href="{{ route('admin.users.index') }}" class="secondary-btn">Cancel</a>
        </div>
    </form>
</div>
@endsection
