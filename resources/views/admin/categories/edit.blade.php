@extends('layouts.admin')

@section('admin_content')
<div class="section-header"><div><h1>Edit Category</h1><p>Update category details</p></div></div>
@include('components.errors')
@include('admin.categories.form', ['category' => $category, 'action' => route('admin.categories.update', $category), 'method' => 'PUT'])
@endsection
