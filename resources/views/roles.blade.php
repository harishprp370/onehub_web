@extends('layouts.app')

@section('content')
<div class="container-fluid animate-fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Roles</h2>
        @if(in_array('roles.create', $userPermissions))
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoleModal">
                <i class="fas fa-plus"></i> Add Role
            </button>
        @endif
    </div>
    <form class="mb-3" method="GET">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search roles..." value="{{ $search }}">
            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                    <tr>
                        <td>{{ $role['name'] }}</td>
                        <td>{{ ucfirst($role['type']) }}</td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewRoleModal{{ $role['id'] }}"><i class="fas fa-eye"></i></button>
                            @if(in_array('roles.edit', $userPermissions))
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editRoleModal{{ $role['id'] }}"><i class="fas fa-edit"></i></button>
                            @endif
                            @if(in_array('roles.delete', $userPermissions))
                                <form action="/roles/{{ $role['id'] }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this role?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    {{-- View Role Modal --}}
                    <div class="modal fade" id="viewRoleModal{{ $role['id'] }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Role Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Name:</strong> {{ $role['name'] }}</p>
                                    <p><strong>Type:</strong> {{ ucfirst($role['type']) }}</p>
                                    <p><strong>ID:</strong> {{ $role['id'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Edit Role Modal --}}
                    @if(in_array('roles.edit', $userPermissions))
                    <div class="modal fade" id="editRoleModal{{ $role['id'] }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form class="modal-content" method="POST" action="/roles/{{ $role['id'] }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Role</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $role['name'] }}" required>
                                    </div>
                                    <div class="mb-2">
                                        <label>Type</label>
                                        <select name="type" class="form-control" required>
                                            <option value="mother" @if($role['type']=='mother') selected @endif>Mother</option>
                                            <option value="franchise" @if($role['type']=='franchise') selected @endif>Franchise</option>
                                            <option value="any" @if($role['type']=='any') selected @endif>Any</option>
                                        </select>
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
                        <td colspan="3" class="text-center">No roles found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            {{-- Debug: Show raw roles data if empty --}}
            @if(empty($roles))
                <div class="alert alert-warning mt-3">
                    <strong>Debug:</strong> No roles data received.<br>
                    <pre>{{ json_encode($roles, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif
        </div>
    </div>
    {{-- Add Role Modal --}}
    @if(in_array('roles.create', $userPermissions))
    <div class="modal fade" id="addRoleModal" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="/roles">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Type</label>
                        <select name="type" class="form-control" required>
                            <option value="mother">Mother</option>
                            <option value="franchise">Franchise</option>
                            <option value="any">Any</option>
                        </select>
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
