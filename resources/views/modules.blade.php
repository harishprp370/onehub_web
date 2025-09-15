@extends('layouts.app')

@section('content')
<div class="container-fluid animate-fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Modules</h2>
        @if(in_array('modules.create', $userPermissions))
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModuleModal">
                <i class="fas fa-plus"></i> Add Module
            </button>
        @endif
    </div>
    <form class="mb-3" method="GET">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search modules..." value="{{ $search }}">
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
                    @forelse($modules as $mod)
                    <tr>
                        <td>{{ $mod['name'] }}</td>
                        <td>{{ $mod['code'] }}</td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModuleModal{{ $mod['id'] }}"><i class="fas fa-eye"></i></button>
                            @if(in_array('modules.edit', $userPermissions))
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModuleModal{{ $mod['id'] }}"><i class="fas fa-edit"></i></button>
                            @endif
                            @if(in_array('modules.delete', $userPermissions))
                                <form action="/modules/{{ $mod['id'] }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this module?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    {{-- View Module Modal --}}
                    <div class="modal fade" id="viewModuleModal{{ $mod['id'] }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Module Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Name:</strong> {{ $mod['name'] }}</p>
                                    <p><strong>Code:</strong> {{ $mod['code'] }}</p>
                                    <p><strong>ID:</strong> {{ $mod['id'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Edit Module Modal --}}
                    @if(in_array('modules.edit', $userPermissions))
                    <div class="modal fade" id="editModuleModal{{ $mod['id'] }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form class="modal-content" method="POST" action="/modules/{{ $mod['id'] }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Module</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $mod['name'] }}" required>
                                    </div>
                                    <div class="mb-2">
                                        <label>Code</label>
                                        <input type="text" name="code" class="form-control" value="{{ $mod['code'] }}" required>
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
                        <td colspan="3" class="text-center">No modules found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            {{-- Debug: Show raw modules data if empty --}}
            @if(empty($modules))
                <div class="alert alert-warning mt-3">
                    <strong>Debug:</strong> No modules data received.<br>
                    <pre>{{ json_encode($modules, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif
        </div>
    </div>
    {{-- Add Module Modal --}}
    @if(in_array('modules.create', $userPermissions))
    <div class="modal fade" id="addModuleModal" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="/modules">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Module</h5>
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
