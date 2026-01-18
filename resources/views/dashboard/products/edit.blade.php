@extends('layouts.dashboard')

@section('title', 'Edit Product')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Products</li>
    <li class="breadcrumb-item active">Edit Product</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Product</h5>
        </div>
        <div class="card-body">

         

<form action="{{ route('dashboard.products.update', $product->id) }}" 
      method="POST" 
      enctype="multipart/form-data">
                @csrf
                @method('PUT')

                
                @include('dashboard.products._form')
            </form>
        </div>
    </div>
</div>
@endsection