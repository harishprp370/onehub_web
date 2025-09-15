<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - OneHub</title>
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@6.x/css/materialdesignicons.min.css" rel="stylesheet">
    <style>
        /* Use same styles as dashboard.blade.php */
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="main-content">
            <div class="header-bar">
                <h1>Profile</h1>
                <a href="/dashboard" class="back-btn">
                    <i class="mdi mdi-arrow-left"></i> Back to Dashboard
                </a>
            </div>
            
            <div class="profile-details">
                <h2>{{ $user['name'] }}</h2>
                <p>Email: {{ $user['email'] }}</p>
                <p>Role: {{ $user['role_id'] }}</p>
                <p>Company ID: {{ $user['company_id'] }}</p>
            </div>
        </div>
    </div>

    @extends('layouts.app')

    @section('content')
    <div class="container animate-fadeIn">
        <div class="row mb-4">
            <div class="col-12">
                <h1>My Profile</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Profile</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="dashboard-card mb-4">
                    <div class="card-body text-center py-5">
                        <div class="profile-pic mx-auto mb-4" style="width:100px;height:100px;">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name'] ?? 'User') }}&background=1E88E5&color=fff&size=100" alt="Profile" class="img-fluid rounded-circle border-3 border-white shadow">
                        </div>
                        <h4>{{ $user['name'] ?? 'User' }}</h4>
                        <p class="text-muted mb-2">{{ $user['email'] ?? '' }}</p>
                        <span class="badge bg-primary">{{ $user['role']['name'] ?? 'User' }}</span>
                    </div>
                </div>

                <div class="dashboard-card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Company Information</h5>
                        <hr>
                        <div class="mb-3">
                            <label class="text-muted small">Company Name</label>
                            <p class="mb-0">{{ $user['company']['name'] ?? 'N/A' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small">Type</label>
                            <p class="mb-0">{{ ucfirst($user['company']['type'] ?? 'N/A') }}</p>
                        </div>
                        <div class="mb-0">
                            <label class="text-muted small">Status</label>
                            <p class="mb-0">
                                @if(($user['company']['status'] ?? '') == 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="dashboard-card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">Account Details</h5>
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-pencil-alt me-1"></i> Edit
                            </button>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Full Name</label>
                                <p class="mb-0">{{ $user['name'] ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Email</label>
                                <p class="mb-0">{{ $user['email'] ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Role</label>
                                <p class="mb-0">{{ $user['role']['name'] ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Status</label>
                                <p class="mb-0">
                                    @if(($user['status'] ?? '') == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Created At</label>
                                <p class="mb-0">{{ $user['created_at'] ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Last Login</label>
                                <p class="mb-0">{{ date('M j, Y H:i:s') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">Security</h5>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Change Password</h6>
                                    <p class="text-muted small mb-0">Update your password regularly for security</p>
                                </div>
                                <button class="btn btn-outline-primary">
                                    <i class="fas fa-key me-1"></i> Update
                                </button>
                            </div>
                        </div>
                        
                        <div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Two-Factor Authentication</h6>
                                    <p class="text-muted small mb-0">Add an extra layer of security to your account</p>
                                </div>
                                <button class="btn btn-outline-secondary">
                                    <i class="fas fa-shield-alt me-1"></i> Setup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">User Permissions</h5>
                        
                        <div class="row">
                            @foreach(['products', 'inventory', 'warehouses', 'customers', 'quotations', 'invoices'] as $module)
                                <div class="col-md-4 mb-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body py-3">
                                            <h6 class="mb-2">
                                                <i class="fas fa-{{ getModuleIcon($module) }} text-primary me-2"></i>
                                                {{ ucfirst($module) }}
                                            </h6>
                                            <div class="small">
                                                <div class="mb-1">
                                                    @if(in_array($module.'.view', $userPermissions ?? []))
                                                        <i class="fas fa-check-circle text-success me-1"></i>
                                                    @else
                                                        <i class="fas fa-times-circle text-muted me-1"></i>
                                                    @endif
                                                    View
                                                </div>
                                                <div class="mb-1">
                                                    @if(in_array($module.'.create', $userPermissions ?? []))
                                                        <i class="fas fa-check-circle text-success me-1"></i>
                                                    @else
                                                        <i class="fas fa-times-circle text-muted me-1"></i>
                                                    @endif
                                                    Create
                                                </div>
                                                <div class="mb-1">
                                                    @if(in_array($module.'.edit', $userPermissions ?? []))
                                                        <i class="fas fa-check-circle text-success me-1"></i>
                                                    @else
                                                        <i class="fas fa-times-circle text-muted me-1"></i>
                                                    @endif
                                                    Edit
                                                </div>
                                                <div>
                                                    @if(in_array($module.'.delete', $userPermissions ?? []))
                                                        <i class="fas fa-check-circle text-success me-1"></i>
                                                    @else
                                                        <i class="fas fa-times-circle text-muted me-1"></i>
                                                    @endif
                                                    Delete
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
</body>
</html>
