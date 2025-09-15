@extends('layouts.app')

@section('content')
<div class="container-fluid animate-fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Permissions</h2>
        @if(in_array('permissions.create', $userPermissions))
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
                <i class="fas fa-plus"></i> Add Permission
            </button>
        @endif
    </div>
    <form class="mb-3" method="GET">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search permissions..." value="{{ $search }}">
            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $perm)
                    <tr>
                        <td>{{ $perm['name'] }}</td>
                        <td>{{ $perm['code'] }}</td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewPermissionModal{{ $perm['id'] }}"><i class="fas fa-eye"></i></button>
                            @if(in_array('permissions.edit', $userPermissions))
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editPermissionModal{{ $perm['id'] }}"><i class="fas fa-edit"></i></button>
                            @endif
                            @if(in_array('permissions.delete', $userPermissions))
                                <form action="/permissions/{{ $perm['id'] }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this permission?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    {{-- View Permission Modal --}}
                    <div class="modal fade" id="viewPermissionModal{{ $perm['id'] }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Permission Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Name:</strong> {{ $perm['name'] }}</p>
                                    <p><strong>Code:</strong> {{ $perm['code'] }}</p>
                                    <p><strong>ID:</strong> {{ $perm['id'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Edit Permission Modal --}}
                    @if(in_array('permissions.edit', $userPermissions))
                    <div class="modal fade" id="editPermissionModal{{ $perm['id'] }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form class="modal-content" method="POST" action="/permissions/{{ $perm['id'] }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Permission</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $perm['name'] }}" required>
                                    </div>
                                    <div class="mb-2">
                                        <label>Code</label>
                                        <input type="text" name="code" class="form-control" value="{{ $perm['code'] }}" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">No permissions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            {{-- Debug: Show raw permissions data if empty --}}
            @if(empty($permissions))
                <div class="alert alert-warning mt-3">
                    <strong>Debug:</strong> No permissions data received.<br>
                    <pre>{{ json_encode($permissions, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif
        </div>
    </div>
    {{-- Add Permission Modal --}}
    @if(in_array('permissions.create', $userPermissions))
    <div class="modal fade" id="addPermissionModal" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="/permissions">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Code</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Add</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
