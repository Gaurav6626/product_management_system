@extends('layouts.admin')

@section('admin_content')
<div class="section-header"><div><h1>Add Product</h1><p>Create a new product</p></div></div>
@include('components.errors')
@include('admin.products.form', ['product' => null, 'action' => route('admin.products.store'), 'method' => 'POST'])
@endsection
