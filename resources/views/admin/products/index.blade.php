@extends('layouts.admin')

@section('admin_content')
<div class="section-header">
    <div><h1>Products</h1><p>Manage product catalog</p></div>
    <a href="{{ route('admin.products.create') }}" class="primary-btn">Add Product</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td><img src="{{ $product->image_url }}" class="thumb" alt="{{ $product->name }}"></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category?->name }}</td>
                    <td>₹{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->status ? 'Active' : 'Inactive' }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        @role('Admin')
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this product?')">Delete</button>
                            </form>
                        @endrole
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $products->links() }}
</div>
@endsection
