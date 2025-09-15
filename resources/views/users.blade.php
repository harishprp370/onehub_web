@extends('layouts.app')

@section('content')
<div class="container-fluid animate-fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users me-2"></i>User Management</h2>
        @if(in_array('users.create', $userPermissions))
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-user-plus me-1"></i> Add User
            </button>
        @endif
    </div>
    
    <!-- Search and Filters Row -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search users..." value="{{ $search }}">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="per_page" class="form-select" onchange="this.form.submit()">
                        <option value="10" {{ request()->get('per_page') == 10 ? 'selected' : '' }}>10 entries</option>
                        <option value="25" {{ request()->get('per_page', 25) == 25 ? 'selected' : '' }}>25 entries</option>
                        <option value="50" {{ request()->get('per_page') == 50 ? 'selected' : '' }}>50 entries</option>
                        <option value="100" {{ request()->get('per_page') == 100 ? 'selected' : '' }}>100 entries</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <a href="{{ url('/users') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Users Table Card -->
    <div class="card border-0 shadow">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary">Users</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Company</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $userData)
                        <tr>
                            <td class="ps-3">{{ $pagination['current_page'] + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar bg-light rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:38px;height:38px;">
                                        <span class="fw-bold text-primary">{{ strtoupper(substr($userData['name'] ?? 'U', 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <p class="fw-bold mb-0">{{ $userData['name'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $userData['email'] }}</td>
                            <td>
                                @if(isset($userData['role']['name']))
                                    <span class="badge bg-info text-dark">{{ $userData['role']['name'] }}</span>
                                @else
                                    <span class="badge bg-secondary">No Role</span>
                                @endif
                            </td>
                            <td>{{ $userData['company']['name'] ?? 'N/A' }}</td>
                            <td>
                                @if(isset($userData['status']) && $userData['status'] === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewUserModal{{ $userData['id'] }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if(in_array('users.edit', $userPermissions))
                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $userData['id'] }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    @endif
                                    @if(in_array('users.delete', $userPermissions))
                                        <form action="/users/{{ $userData['id'] }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        
                        {{-- View User Modal --}}
                        <div class="modal fade" id="viewUserModal{{ $userData['id'] }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title">User Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center mb-4">
                                            <div class="user-avatar bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width:80px;height:80px;">
                                                <span class="fw-bold text-primary fs-1">{{ strtoupper(substr($userData['name'] ?? 'U', 0, 1)) }}</span>
                                            </div>
                                            <h4 class="mt-2">{{ $userData['name'] }}</h4>
                                            <p class="text-muted">{{ $userData['email'] }}</p>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-5 fw-bold">Role:</div>
                                            <div class="col-7">{{ $userData['role']['name'] ?? 'N/A' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-5 fw-bold">Company:</div>
                                            <div class="col-7">{{ $userData['company']['name'] ?? 'N/A' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-5 fw-bold">Status:</div>
                                            <div class="col-7">
                                                @if(isset($userData['status']) && $userData['status'] === 'active')
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-5 fw-bold">Created:</div>
                                            <div class="col-7">{{ $userData['created_at'] ?? 'N/A' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-5 fw-bold">Last Updated:</div>
                                            <div class="col-7">{{ $userData['updated_at'] ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Edit User Modal --}}
                        @if(in_array('users.edit', $userPermissions))
                        <div class="modal fade" id="editUserModal{{ $userData['id'] }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <form class="modal-content" method="POST" action="/users/{{ $userData['id'] }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title">Edit User</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ $userData['name'] }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" value="{{ $userData['email'] }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Role</label>
                                            <select name="role_id" class="form-select" required>
                                                <option value="">Select Role</option>
                                                @foreach($roles as $role)
                                                    <option value="{{ $role['id'] }}" {{ ($userData['role']['id'] ?? '') == $role['id'] ? 'selected' : '' }}>
                                                        {{ $role['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Company</label>
                                            <select name="company_id" class="form-select" required>
                                                <option value="">Select Company</option>
                                                @foreach($companies as $company)
                                                    <option value="{{ $company['id'] }}" {{ ($userData['company_id'] ?? '') == $company['id'] ? 'selected' : '' }}>
                                                        {{ $company['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Password (leave blank to keep unchanged)</label>
                                            <input type="password" name="password" class="form-control" placeholder="New password">
                                            <div class="form-text">Minimum 6 characters</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update User</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No users found</h5>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    Showing {{ $pagination['current_page'] }} to {{ $pagination['last_page'] }} of {{ $pagination['total'] }} entries
                </div>
                <div>
                    <nav>
                        <ul class="pagination mb-0">
                            {{-- First Page --}}
                            <li class="page-item {{ $pagination['current_page'] <= 1 ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ url('/users?page=1&search='.$search.'&per_page='.$pagination['per_page']) }}">
                                    <i class="fas fa-angle-double-left"></i>
                                </a>
                            </li>
                            {{-- Previous Page --}}
                            <li class="page-item {{ $pagination['current_page'] <= 1 ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ url('/users?page='.($pagination['current_page']-1).'&search='.$search.'&per_page='.$pagination['per_page']) }}">
                                    <i class="fas fa-angle-left"></i>
                                </a>
                            </li>
                            
                            {{-- Page Numbers --}}
                            @php
                                $start = max(1, $pagination['current_page'] - 2);
                                $end = min($pagination['last_page'], $pagination['current_page'] + 2);
                            @endphp
                            
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $pagination['current_page'] == $i ? 'active' : '' }}">
                                    <a class="page-link" href="{{ url('/users?page='.$i.'&search='.$search.'&per_page='.$pagination['per_page']) }}">{{ $i }}</a>
                                </li>
                            @endfor
                            
                            {{-- Next Page --}}
                            <li class="page-item {{ $pagination['current_page'] >= $pagination['last_page'] ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ url('/users?page='.($pagination['current_page']+1).'&search='.$search.'&per_page='.$pagination['per_page']) }}">
                                    <i class="fas fa-angle-right"></i>
                                </a>
                            </li>
                            {{-- Last Page --}}
                            <li class="page-item {{ $pagination['current_page'] >= $pagination['last_page'] ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ url('/users?page='.$pagination['last_page'].'&search='.$search.'&per_page='.$pagination['per_page']) }}">
                                    <i class="fas fa-angle-double-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Add User Modal --}}
    @if(in_array('users.create', $userPermissions))
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="/users">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role_id" class="form-select" required>
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role['id'] }}">{{ $role['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Company</label>
                        <select name="company_id" class="form-select" required>
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company['id'] }}">{{ $company['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                        <div class="form-text">Minimum 6 characters</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Create User</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection