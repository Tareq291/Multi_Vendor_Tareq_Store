

@extends('layouts.dashboard')

@section('title', 'Edit Role')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Roles</li>
    <li class="breadcrumb-item active">Edit Role</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Role</h5>
        </div>
        <div class="card-body">

         

<form action="{{ url('admin/dashboard/roles/' . $role->id) }}" 
      method="POST" 
      enctype="multipart/form-data">
                @csrf
                @method('PUT')

                
                @include('dashboard.roles._form', ['button_label' => 'update'])
            </form>
        </div>
    </div>
</div>
@endsection