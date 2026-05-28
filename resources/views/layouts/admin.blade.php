@extends('layouts.app')

@section('content')
<div class="admin-shell">
    <aside class="sidebar">
        
        <h3> {{ auth()->user()->name }} Panel</h3>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        @hasanyrole('Admin|Manager')
            <a href="{{ route('admin.categories.index') }}">Categories</a>
            <a href="{{ route('admin.products.index') }}">Products</a>
        @endhasanyrole
        @role('Admin')
            <a href="{{ route('admin.users.index') }}">Users</a>
        @endrole
    </aside>
    <section class="admin-content">
        @yield('admin_content')
    </section>
</div>
@endsection
