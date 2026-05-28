@extends('layouts.admin')

@section('admin_content')
<div class="section-header"><div><h1>Edit Product</h1><p>Update product details</p></div></div>
@include('components.errors')
@include('admin.products.form', ['product' => $product, 'action' => route('admin.products.update', $product), 'method' => 'PUT'])
@endsection
