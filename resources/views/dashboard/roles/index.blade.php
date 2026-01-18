@extends('layouts.dashboard')

@section('title','Roles')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active">Roles</li>
@endsection

@section('content')
<div class="mb-5">
    <a href="{{ route('roles.create') }}" class="btn btn-sm btn-outline-primary mr-2">Create</a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<x-alert type="success" />
<x-alert type="info" />

<table class="table">
    <thead>
        <tr>
            <th></th>
            <th>ID</th>
            <th>Name</th>
            <th>Created At</th>
            <th colspan="2"></th>
        </tr>
    </thead>
    <tbody>

        @forelse($roles as $role)
        <tr>
            <td>
                @if($role->image)
                <img src="{{ asset('storage/' . $role->image) }}" alt="" height="50">
                @endif
            </td>
            <td>{{ $role->id }}</td>
            <td><a href="{{ route('roles.show', $role) }}">{{ $role->name }}</a></td>
            <td>{{ $role->created_at }}</td>
            <td>
                @can('Roles.update')
                <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-outline-success">
                    Edit
                </a>
                @endcan
            </td>
            <td>
                @can('Roles.delete')
                <form action="{{ route('roles.destroy', $role) }}" method="post" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
                @endcan
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4">No Roles defined.</td>
        </tr>
        @endforelse

    </tbody>
</table>

{{ $roles->withQueryString()->links() }}

@endsection