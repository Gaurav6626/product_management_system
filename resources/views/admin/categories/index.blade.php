@extends('layouts.admin')

@section('admin_content')
<div class="section-header">
    <div><h1>Categories</h1><p>Manage product categories</p></div>
    <a href="{{ route('admin.categories.create') }}" class="primary-btn">Add Category</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr><th>Name</th><th>Products</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td>{{ $category->status ? 'Active' : 'Inactive' }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this category?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No categories found.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $categories->links() }}
</div>
@endsection
