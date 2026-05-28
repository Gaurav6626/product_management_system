@extends('layouts.app')

@section('content')
<section class="hero">
    <div>
        <h1>Our Products</h1>
    </div>
</section>

<div class="filter-bar">
    <a href="{{ route('home') }}" class="{{ !$selectedCategory ? 'active' : '' }}">All</a>
    @foreach($categories as $category)
        <a href="{{ route('home', ['category' => $category->slug]) }}" class="{{ $selectedCategory === $category->slug ? 'active' : '' }}">{{ $category->name }}</a>
    @endforeach
</div>

<div class="product-grid">
    @forelse($products as $product)
        <a href="{{ route('products.show', $product) }}" class="product-card">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            <div>
                <span>{{ $product->category?->name }}</span>
                <h2>{{ $product->name }}</h2>
                <strong>₹{{ number_format($product->price, 2) }}</strong>
            </div>
        </a>
    @empty
        <div class="card">No products found.</div>
    @endforelse
</div>

{{ $products->links() }}
@endsection
