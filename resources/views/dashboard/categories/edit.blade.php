@extends('layouts.dashboard')

@section('title', 'Edit Category')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Categories</li>
    <li class="breadcrumb-item active">Edit Category</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Category</h5>
        </div>
        <div class="card-body">

         

<form action="{{ url('dashboard/categories/' . $category->id) }}" 
      method="POST" 
      enctype="multipart/form-data">
                @csrf
                @method('PUT')

                
                @include('dashboard.categories._form')
            </form>
        </div>
    </div>
</div>
@endsection