{{-- filepath: /Users/harishn/Work/Solarbee/onehub_web/resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid animate-fadeIn">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Dashboard</h1>
                <div>
                    <span class="text-muted">
                        <i class="far fa-calendar-alt me-1"></i> 
                        {{ date('l, F j, Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <div class="card-icon bg-primary text-white rounded-circle">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Products</h6>
                        <h3 class="mb-0">10</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <div class="card-icon bg-success text-white rounded-circle">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Warehouses</h6>
                        <h3 class="mb-0">8</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <div class="card-icon bg-warning text-white rounded-circle">
                        <i class="fas fa-barcode"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Inventory Items</h6>
                        <h3 class="mb-0">7</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <div class="card-icon bg-danger text-white rounded-circle">
                        <i class="fas fa-solar-panel"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Categories</h6>
                        <h3 class="mb-0">30</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Modules Access -->
    <div class="row mb-4">
        <div class="col-12">
            <h5 class="mb-3">System Modules</h5>
        </div>
        
        <!-- Module Cards -->
        @foreach($modules as $module)
            @if(in_array(($module['code'] ?? $module->code).'.view', $userPermissions))
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="dashboard-card h-100">
                    <div class="card-gradient-header {{ $module['code'] ?? $module->code }}-card text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $module['name'] ?? $module->name }}</h5>
                            <div class="card-icon">
                                <i class="fas fa-{{ getModuleIcon($module['code'] ?? $module->code) }}"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">{{ getModuleDescription($module['code'] ?? $module->code) }}</p>
                        <a href="/{{ $module['code'] ?? $module->code }}" class="btn btn-primary mt-2">
                            <i class="fas fa-arrow-circle-right me-1"></i> Access Module
                        </a>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
        


    <!-- Recent Activities / System Info -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Recent Activities</h5>
                    <div class="timeline">
                        <div class="timeline-item">
                            <span class="timeline-date">Today</span>
                            <div class="timeline-content">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-success me-2">New</span>
                                    <h6 class="mb-0">Inventory Update</h6>
                                </div>
                                <p class="text-muted mb-0">New panels received at California warehouse</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-date">Yesterday</span>
                            <div class="timeline-content">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-primary me-2">Update</span>
                                    <h6 class="mb-0">Product Created</h6>
                                </div>
                                <p class="text-muted mb-0">New product SunPower MaxGen 550W added</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-date">Jul 31</span>
                            <div class="timeline-content">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-warning me-2">Alert</span>
                                    <h6 class="mb-0">Low Stock Alert</h6>
                                </div>
                                <p class="text-muted mb-0">Inventory low for String Inverter 5kW</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-body">
                    <h5 class="card-title mb-4">System Information</h5>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-muted">Company</td>
                                <td>{{ $user['company']['name'] ?? 'OneHub Mother Company' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Company Type</td>
                                <td>{{ ucfirst($user['company']['type'] ?? 'Mother') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Your Role</td>
                                <td>{{ $user['role']['name'] ?? 'User' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Last Login</td>
                                <td>{{ date('M j, Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">System Version</td>
                                <td>OneHub v2.0</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 20px;
    }
    
    .timeline:before {
        content: '';
        position: absolute;
        left: 9px;
        top: 0;
        height: 100%;
        width: 2px;
        background: #e0e0e0;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 20px;
    }
    
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    
    .timeline-date {
        display: inline-block;
        padding: 4px 12px;
        background: #f0f0f0;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 10px;
    }
    
    .timeline-content {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        position: relative;
    }
    
    .timeline-content:before {
        content: '';
        position: absolute;
        left: -26px;
        top: 15px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #1e88e5;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #1e88e5;
    }
    
    /* Card gradient headers */
    .card-gradient-header {
        padding: 15px;
        border-radius: 8px 8px 0 0;
    }
    
    .users-card {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    }
    
    .products-card {
        background: linear-gradient(135deg, #f83600 0%, #f9d423 100%);
    }
    
    .inventory-card {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    
    .categories-card {
        background: linear-gradient(135deg, #fc5c7d 0%, #6a82fb 100%);
    }
    
    .warehouses-card {
        background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%);
    }
    
    .roles-card {
        background: linear-gradient(135deg, #ad5389 0%, #3c1053 100%);
    }
    
    /* Additional module card styles */
    .modules-card {
        background: linear-gradient(135deg, #8e44ad 0%, #3498db 100%);
    }
    
    .permissions-card {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    }
    
    .role-permissions-card {
        background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
    }
    
    /* Dashboard cards */
    .dashboard-card {
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: none;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }
    
    .card-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .rounded-circle {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
    
    .animate-fadeIn {
        animation: fadeIn 0.5s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .settings-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
</style>
@endsection

@section('scripts')
<script>
    function getModuleIcon(moduleCode) {
        const icons = {
            'products': 'box-open',
            'inventory': 'warehouse',
            'customers': 'users',
            'quotations': 'file-invoice-dollar',
            'invoices': 'file-invoice',
            'warehouses': 'building',
            'categories': 'tags',
            'companies': 'building',
            'roles': 'user-tag',
            'users': 'user-friends',
            'settings': 'cogs'
        };
        
        return icons[moduleCode] || 'puzzle-piece';
    }
    
    function getModuleDescription(moduleCode) {
        const descriptions = {
            'products': 'Manage product catalog including solar panels, inverters, and accessories.',
            'inventory': 'Track inventory levels, receive and dispatch items across warehouses.',
            'customers': 'Manage customer information and relationship data.',
            'quotations': 'Create and manage sales quotations for customers.',
            'invoices': 'Generate and track invoices for completed sales.',
            'warehouses': 'Manage warehouse locations and inventory distribution.',
            'categories': 'Organize products into categories with custom attributes.',
            'companies': 'Manage company information for mother company and franchises.',
            'roles': 'Define user roles and permission sets.',
            'users': 'Manage user accounts and access control.',
            'settings': 'Configure system settings and preferences.'
        };
        
        return descriptions[moduleCode] || 'Access and manage system functionality.';
    }
</script>
@endsection