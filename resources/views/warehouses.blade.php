{{-- filepath: /Users/harishn/Work/Solarbee/onehub_web/resources/views/warehouses.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-warehouse text-primary me-2"></i>Warehouse Management
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Warehouses</li>
                </ol>
            </nav>
        </div>
        @if(in_array('warehouses.create', $userPermissions))
        <button class="btn btn-primary btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#addWarehouseModal">
            <i class="fas fa-plus-circle me-2"></i>Add New Warehouse
        </button>
        @endif
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Warehouses Grid -->
    <div class="row">
        @forelse($warehouses as $warehouse)
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
            <div class="card warehouse-card h-100 shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-building me-2"></i>{{ $warehouse['name'] }}
                        </h5>
                        <span class="badge {{ $warehouse['status'] == 'active' ? 'bg-success' : 'bg-warning' }}">
                            {{ ucfirst($warehouse['status'] ?: 'active') }}
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="warehouse-info">
                        <div class="info-item mb-3">
                            <i class="fas fa-map-marker-alt text-muted me-2"></i>
                            <span class="text-muted">Location:</span>
                            <span class="fw-medium">{{ $warehouse['location'] ?: 'Not specified' }}</span>
                        </div>
                        
                        <div class="info-item mb-3">
                            <i class="fas fa-building text-muted me-2"></i>
                            <span class="text-muted">Company:</span>
                            <span class="fw-medium">{{ $warehouse['company_name'] }}</span>
                        </div>
                        
                        <div class="info-item mb-3">
                            <i class="fas fa-boxes text-muted me-2"></i>
                            <span class="text-muted">Inventory Items:</span>
                            <span class="fw-bold text-primary">{{ $warehouse['inventory_count'] ?? 0 }}</span>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-calendar text-muted me-2"></i>
                            <span class="text-muted">Created:</span>
                            <span class="fw-medium">{{ date('M j, Y', strtotime($warehouse['created_at'])) }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light border-0">
                    <div class="btn-group w-100" role="group">
                        @if(in_array('warehouses.view', $userPermissions))
                        <button class="btn btn-outline-info btn-sm" onclick="viewWarehouse({{ $warehouse['id'] }})">
                            <i class="fas fa-eye me-1"></i>View
                        </button>
                        @endif
                        
                        @if(in_array('warehouses.edit', $userPermissions))
                        <button class="btn btn-outline-warning btn-sm" onclick="editWarehouse({{ json_encode($warehouse) }})">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        @endif
                        
                        @if(in_array('warehouses.delete', $userPermissions))
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteWarehouse({{ $warehouse['id'] }}, '{{ $warehouse['name'] }}')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-warehouse text-muted" style="font-size: 4rem;"></i>
                <h4 class="text-muted mt-3">No warehouses found</h4>
                <p class="text-muted">Start by creating your first warehouse to manage inventory.</p>
                @if(in_array('warehouses.create', $userPermissions))
                <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addWarehouseModal">
                    <i class="fas fa-plus-circle me-2"></i>Create First Warehouse
                </button>
                @endif
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Add Warehouse Modal -->
@if(in_array('warehouses.create', $userPermissions))
<div class="modal fade" id="addWarehouseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="addWarehouseForm" method="POST" action="/warehouses">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle me-2"></i>Add New Warehouse
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="add_name" class="form-label">
                                <i class="fas fa-building me-1"></i>Warehouse Name *
                            </label>
                            <input type="text" id="add_name" name="name" class="form-control" required 
                                   placeholder="Enter warehouse name">
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="add_location" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>Location
                            </label>
                            <input type="text" id="add_location" name="location" class="form-control" 
                                   placeholder="Enter warehouse location">
                        </div>
                    </div>
                    
                    <div class="row">
                        @if($userRole == 'Super Administrator' || $userRole == 'admin')
                        <div class="col-md-6 mb-3">
                            <label for="add_company_id" class="form-label">
                                <i class="fas fa-building me-1"></i>Company *
                            </label>
                            <select id="add_company_id" name="company_id" class="form-select" required>
                                <option value="">Select Company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company['id'] }}">{{ $company['name'] }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        @else
                        <input type="hidden" name="company_id" value="{{ $userCompanyId }}">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-building me-1"></i>Company
                            </label>
                            <input type="text" class="form-control" value="{{ $userCompanyName }}" readonly>
                        </div>
                        @endif
                        
                        <div class="col-md-6 mb-3">
                            <label for="add_status" class="form-label">
                                <i class="fas fa-toggle-on me-1"></i>Status
                            </label>
                            <select id="add_status" name="status" class="form-select">
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Create Warehouse
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Edit Warehouse Modal -->
@if(in_array('warehouses.edit', $userPermissions))
<div class="modal fade" id="editWarehouseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editWarehouseForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Edit Warehouse
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_name" class="form-label">
                                <i class="fas fa-building me-1"></i>Warehouse Name *
                            </label>
                            <input type="text" id="edit_name" name="name" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="edit_location" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>Location
                            </label>
                            <input type="text" id="edit_location" name="location" class="form-control">
                        </div>
                    </div>
                    
                    <div class="row">
                        @if($userRole == 'admin' || $userRole == 'Super Administrator')
                        <div class="col-md-6 mb-3">
                            <label for="edit_company_id" class="form-label">
                                <i class="fas fa-building me-1"></i>Company *
                            </label>
                            <select id="edit_company_id" name="company_id" class="form-select" required>
                                @foreach($companies as $company)
                                    <option value="{{ $company['id'] }}">{{ $company['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <input type="hidden" id="edit_company_id_hidden" name="company_id">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="fas fa-building me-1"></i>Company
                            </label>
                            <input type="text" id="edit_company_name" class="form-control" readonly>
                        </div>
                        @endif
                        
                        <div class="col-md-6 mb-3">
                            <label for="edit_status" class="form-label">
                                <i class="fas fa-toggle-on me-1"></i>Status
                            </label>
                            <select id="edit_status" name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>Update Warehouse
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- View Warehouse Modal -->
@if(in_array('warehouses.view', $userPermissions))
<div class="modal fade" id="viewWarehouseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>Warehouse Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="text-muted">Name:</td>
                                        <td class="fw-bold" id="view_name"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Location:</td>
                                        <td id="view_location"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Company:</td>
                                        <td id="view_company"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Status:</td>
                                        <td><span id="view_status" class="badge"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Created:</td>
                                        <td id="view_created"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-boxes me-2"></i>Inventory Summary</h6>
                            </div>
                            <div class="card-body">
                                <div id="inventory_summary">
                                    <div class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Loading inventory data...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>
@endif

<style>
.warehouse-card {
    transition: all 0.3s ease;
    border-radius: 15px;
    overflow: hidden;
}

.warehouse-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.info-item {
    display: flex;
    align-items: center;
    font-size: 0.9rem;
}

.info-item i {
    width: 20px;
}

.btn-group .btn {
    flex: 1;
}

.modal-header {
    border-radius: 0;
}

.form-label {
    font-weight: 600;
    color: #495057;
}

.alert {
    border-radius: 10px;
    border: none;
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: #6c757d;
}
</style>

<script>
// View warehouse function
function viewWarehouse(warehouseId) {
    // Find warehouse data from the current page data
    const warehouses = @json($warehouses);
    const warehouse = warehouses.find(w => w.id === warehouseId);
    
    if (warehouse) {
        // Populate basic info
        document.getElementById('view_name').textContent = warehouse.name;
        document.getElementById('view_location').textContent = warehouse.location || 'Not specified';
        document.getElementById('view_company').textContent = warehouse.company_name;
        
        const statusBadge = document.getElementById('view_status');
        statusBadge.textContent = warehouse.status || 'active';
        statusBadge.className = `badge ${(warehouse.status === 'active' || !warehouse.status) ? 'bg-success' : 'bg-warning'}`;
        
        document.getElementById('view_created').textContent = new Date(warehouse.created_at).toLocaleDateString();
        
        // Load inventory summary
        loadInventorySummary(warehouseId);
        
        // Show modal
        new bootstrap.Modal(document.getElementById('viewWarehouseModal')).show();
    }
}

// Load inventory summary for warehouse
function loadInventorySummary(warehouseId) {
    const summaryDiv = document.getElementById('inventory_summary');
    
    fetch(`/api/inventory?warehouse_id=${warehouseId}`, {
        headers: {
            'Authorization': 'Bearer {{ session("api_token") }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        const inventory = data.data || [];
        let totalItems = 0;
        let totalQuantity = 0;
        
        inventory.forEach(item => {
            totalItems++;
            totalQuantity += item.total_quantity || 0;
        });
        
        summaryDiv.innerHTML = `
            <div class="row text-center">
                <div class="col-6">
                    <div class="border-end">
                        <h3 class="text-primary mb-0">${totalItems}</h3>
                        <small class="text-muted">Product Types</small>
                    </div>
                </div>
                <div class="col-6">
                    <h3 class="text-success mb-0">${totalQuantity}</h3>
                    <small class="text-muted">Total Units</small>
                </div>
            </div>
            <hr>
            <div class="inventory-list" style="max-height: 200px; overflow-y: auto;">
                ${inventory.length > 0 ? inventory.map(item => `
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-medium">${item.product?.name || 'Unknown Product'}</div>
                            <small class="text-muted">${item.product?.brand || ''}</small>
                        </div>
                        <span class="badge bg-primary">${item.total_quantity || 0} units</span>
                    </div>
                `).join('') : '<p class="text-muted text-center">No inventory items found</p>'}
            </div>
        `;
    })
    .catch(error => {
        summaryDiv.innerHTML = `
            <div class="text-center text-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <p class="mt-2">Failed to load inventory data</p>
            </div>
        `;
    });
}

// Edit warehouse function
function editWarehouse(warehouse) {
    document.getElementById('edit_name').value = warehouse.name;
    document.getElementById('edit_location').value = warehouse.location || '';
    document.getElementById('edit_status').value = warehouse.status || 'active';
    
    @if($userRole == 'admin' || $userRole == 'Super Administrator')
        document.getElementById('edit_company_id').value = warehouse.company_id;
    @else
        document.getElementById('edit_company_id_hidden').value = warehouse.company_id;
        document.getElementById('edit_company_name').value = warehouse.company_name;
    @endif
    
    // Set form action
    document.getElementById('editWarehouseForm').action = `/warehouses/${warehouse.id}`;
    
    // Show modal
    new bootstrap.Modal(document.getElementById('editWarehouseModal')).show();
}

// Delete warehouse function
function deleteWarehouse(warehouseId, warehouseName) {
    Swal.fire({
        title: 'Delete Warehouse?',
        text: `Are you sure you want to delete "${warehouseName}"? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create and submit form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/warehouses/${warehouseId}`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    // Add form validation
    const forms = document.querySelectorAll('form[id$="Form"]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear previous validation
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            
            let isValid = true;
            
            // Check required fields
            form.querySelectorAll('[required]').forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    const feedback = field.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = 'This field is required.';
                    }
                    isValid = false;
                }
            });
            
            if (isValid) {
                form.submit();
            }
        });
    });
});
</script>

<!-- Include SweetAlert2 for better alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection