@extends('layouts.admin')

@section('admin_content')
<div class="section-header">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome back, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card"><span>Products</span><strong>{{ $productsCount }}</strong></div>
    <div class="stat-card"><span>Categories</span><strong>{{ $categoriesCount }}</strong></div>
    <div class="stat-card"><span>Users</span><strong>{{ $usersCount }}</strong></div>
</div>

<div class="card">
    <h2>Latest Products</h2>
    <table class="table">
        <thead>
            <tr><th>Name</th><th>Category</th><th>Price</th></tr>
        </thead>
        <tbody>
            @forelse($latestProducts as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category?->name }}</td>
                    <td>₹{{ number_format($product->price, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
