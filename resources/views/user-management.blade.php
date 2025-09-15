@extends('layouts.app')

@section('content')
<h2>User Management</h2>
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Users</div>
            <div class="card-body">
                {{-- Loading spinner if users not loaded --}}
                @if(!isset($users))
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                        <div>Loading users...</div>
                    </div>
                @else
                    @if(in_array('users.create', $userPermissions))
                        <button class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>
                    @endif
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Company</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if((is_array($users) || is_object($users)) && count($users))
                                @foreach($users as $u)
                                <tr>
                                    <td>{{ $u['name'] }}</td>
                                    <td>{{ $u['email'] }}</td>
                                    <td>{{ $u['role']['name'] ?? '' }}</td>
                                    <td>{{ $u['company']['name'] ?? '' }}</td>
                                    <td>
                                        @if(in_array('users.edit', $userPermissions))
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $u['id'] }}">Edit</button>
                                        @endif
                                        @if(in_array('users.delete', $userPermissions))
                                            <form action="/users/{{ $u['id'] }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                {{-- Edit User Modal --}}
                                @if(in_array('users.edit', $userPermissions))
                                <div class="modal fade" id="editUserModal{{ $u['id'] }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form class="modal-content" method="POST" action="/users/{{ $u['id'] }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-2">
                                                    <label>Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $u['name'] }}" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label>Email</label>
                                                    <input type="email" name="email" class="form-control" value="{{ $u['email'] }}" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label>Role</label>
                                                    <select name="role_id" class="form-control" required>
                                                        @foreach($roles as $role)
                                                            <option value="{{ $role['id'] }}" @if($role['id'] == ($u['role']['id'] ?? null)) selected @endif>{{ $role['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label>Company</label>
                                                    <select name="company_id" class="form-control" required>
                                                        @foreach($companies as $company)
                                                            <option value="{{ $company['id'] }}" @if($company['id'] == ($u['company_id'] ?? null)) selected @endif>{{ $company['name'] }}</option>
                                                        @endforeach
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
                                @endforeach
                            @else
                            <tr>
                                <td colspan="5" class="text-center">No users found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    {{-- Debug: Show raw users data if empty --}}
                    @if(empty($users))
                        <div class="alert alert-warning mt-3">
                            <strong>Debug:</strong> No users data received.<br>
                            <pre>{{ json_encode($users, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    @endif
                @endif
            </div>
        </div>
        {{-- Add User Modal --}}
        @if(in_array('users.create', $userPermissions))
        <div class="modal fade" id="addUserModal" tabindex="-1">
            <div class="modal-dialog">
                <form class="modal-content" method="POST" action="/users">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Role</label>
                            <select name="role_id" class="form-control" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role['id'] }}">{{ $role['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Company</label>
                            <select name="company_id" class="form-control" required>
                                @foreach($companies as $company)
                                    <option value="{{ $company['id'] }}">{{ $company['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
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
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Roles</div>
            <div class="card-body">
                @if(!isset($roles))
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                        <div>Loading roles...</div>
                    </div>
                @else
                    @if(in_array('roles.create', $userPermissions))
                        <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#addRoleModal">Add Role</button>
                    @endif
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if((is_array($roles) || is_object($roles)) && count($roles))
                                @foreach($roles as $role)
                                <tr>
                                    <td>{{ $role['name'] }}</td>
                                    <td>{{ $role['type'] }}</td>
                                    <td>
                                        @if(in_array('roles.edit', $userPermissions))
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editRoleModal{{ $role['id'] }}">Edit</button>
                                        @endif
                                        @if(in_array('roles.delete', $userPermissions))
                                            <form action="/roles/{{ $role['id'] }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this role?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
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
                                @endforeach
                            @else
                            <tr>
                                <td colspan="3" class="text-center">No roles found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    {{-- Debug: Show raw roles data if empty --}}
                    @if(empty($roles))
                        <div class="alert alert-warning mt-3">
                            <strong>Debug:</strong> No roles data received.<br>
                            <pre>{{ json_encode($roles, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    @endif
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
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Modules</div>
            <div class="card-body">
                @if(!isset($modules))
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                        <div>Loading modules...</div>
                    </div>
                @else
                    @if(in_array('modules.create', $userPermissions))
                        <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#addModuleModal">Add Module</button>
                    @endif
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if((is_array($modules) || is_object($modules)) && count($modules))
                                @foreach($modules as $mod)
                                <tr>
                                    <td>{{ $mod['name'] }}</td>
                                    <td>{{ $mod['code'] }}</td>
                                    <td>
                                        @if(in_array('modules.edit', $userPermissions))
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModuleModal{{ $mod['id'] }}">Edit</button>
                                        @endif
                                        @if(in_array('modules.delete', $userPermissions))
                                            <form action="/modules/{{ $mod['id'] }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this module?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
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
                                @endforeach
                            @else
                            <tr>
                                <td colspan="3" class="text-center">No modules found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    {{-- Debug: Show raw modules data if empty --}}
                    @if(empty($modules))
                        <div class="alert alert-warning mt-3">
                            <strong>Debug:</strong> No modules data received.<br>
                            <pre>{{ json_encode($modules, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    @endif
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
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Permissions</div>
            <div class="card-body">
                @if(!isset($permissions))
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                        <div>Loading permissions...</div>
                    </div>
                @else
                    @if(in_array('permissions.create', $userPermissions))
                        <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#addPermissionModal">Add Permission</button>
                    @endif
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if((is_array($permissions) || is_object($permissions)) && count($permissions))
                                @foreach($permissions as $perm)
                                <tr>
                                    <td>{{ $perm['name'] }}</td>
                                    <td>{{ $perm['code'] }}</td>
                                    <td>
                                        @if(in_array('permissions.edit', $userPermissions))
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editPermissionModal{{ $perm['id'] }}">Edit</button>
                                        @endif
                                        @if(in_array('permissions.delete', $userPermissions))
                                            <form action="/permissions/{{ $perm['id'] }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this permission?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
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
                                @endforeach
                            @else
                            <tr>
                                <td colspan="3" class="text-center">No permissions found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    {{-- Debug: Show raw permissions data if empty --}}
                    @if(empty($permissions))
                        <div class="alert alert-warning mt-3">
                            <strong>Debug:</strong> No permissions data received.<br>
                            <pre>{{ json_encode($permissions, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    @endif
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
</div>
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Map Role-Module-Permission (Map RMP)</span>
                <span class="text-muted" style="font-size: 0.95em;">Assign permissions for each module to a role</span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="rmpRoleSelect" class="form-label">Select Role</label>
                    <select id="rmpRoleSelect" class="form-select" onchange="if (this.value) { window.location.href = '{{ route('user-management') }}?role_id=' + this.value; } else { window.location.href = '{{ route('user-management') }}'; }">
                        <option value="">-- Select Role --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role['id'] }}" @if($selectedRoleId == $role['id']) selected @endif>{{ $role['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                @if($selectedRoleId)
                <form id="mapRmpForm" method="POST" action="/role-permissions/bulk-update">
                    @csrf
                    <input type="hidden" name="role_id" value="{{ $selectedRoleId }}">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Module</th>
                                    @foreach($permissions as $perm)
                                        <th class="text-center" style="min-width:120px">{{ $perm['name'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($modules as $mod)
                                <tr>
                                    <td><strong>{{ $mod['name'] }}</strong></td>
                                    @foreach($permissions as $perm)
                                    <td class="text-center">
                                        <input type="checkbox"
                                            name="assignments[{{ $mod['id'] }}][{{ $perm['id'] }}]"
                                            value="1"
                                            @if(isset($roleModulePermissions[$mod['id']][$perm['id']]) && $roleModulePermissions[$mod['id']][$perm['id']]) checked @endif
                                        >
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-1"></i> Save Mapping
                        </button>
                    </div>
                </form>
                @else
                <div class="alert alert-info mt-3">Select a role to map permissions.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
