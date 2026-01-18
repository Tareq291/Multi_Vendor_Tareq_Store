@extends('layouts.dashboard')

@section('title', 'Products')

@section('breadcrumb')

    @parent
    <li class="breadcrumb-item active">Products</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Add New product</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.Products.create') }}" method="post" enctype="multipart/form-data">
                @csrf
                  @include('dashboard.Products._form')

            </form>
        </div>
    </div>
</div>
@endsection