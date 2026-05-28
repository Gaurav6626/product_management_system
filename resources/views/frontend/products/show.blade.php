@extends('layouts.app')

@section('content')
<div class="product-detail">
    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
    <div>
        <span>{{ $product->category?->name }}</span>
        <h1>{{ $product->name }}</h1>
        <strong>₹{{ number_format($product->price, 2) }}</strong>
        <p>{{ $product->description }}</p>
        <a href="{{ route('home') }}" class="secondary-btn">Back to Products</a>
    </div>
</div>

@if($relatedProducts->count())
    <div class="section-header"><div><h2>Related Products</h2></div></div>
    <div class="product-grid small-grid">
        @foreach($relatedProducts as $relatedProduct)
            <a href="{{ route('products.show', $relatedProduct) }}" class="product-card">
                <img src="{{ $relatedProduct->image_url }}" alt="{{ $relatedProduct->name }}">
                <div>
                    <span>{{ $relatedProduct->category?->name }}</span>
                    <h2>{{ $relatedProduct->name }}</h2>
                    <strong>₹{{ number_format($relatedProduct->price, 2) }}</strong>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
