@extends('layouts.admin')

@section('admin_content')
<div class="section-header"><div><h1>Add Category</h1><p>Create a new category</p></div></div>
@include('components.errors')
@include('admin.categories.form', ['category' => null, 'action' => route('admin.categories.store'), 'method' => 'POST'])
@endsection
