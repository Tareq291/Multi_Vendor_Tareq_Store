

@extends('layouts.dashboard')

@section('title', 'Roles')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Roles</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Add New Role</h5>
        </div>
        <div class="card-body">
        
            <form action="{{ route('roles.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                  @include('dashboard.roles._form')

            </form>
        </div>
    </div>
</div>
@endsection