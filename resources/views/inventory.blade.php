<?php
// NOTE: All $categories, $products, $warehouses, $inventory data should be loaded from API/database in the controller, not hardcoded here.

// Helper function to get icon based on category ID
function getCategoryIcon($categoryId) {
    $icons = [
        1 => 'solar-panel', // Solar Panels
        2 => 'plug', // Inverters
        3 => 'car-battery', // Batteries
        4 => 'tools', // Mounting Systems
        29 => 'solar-panel', // Panels123
        30 => 'wrench', // Mounting Clamps
    ];
    
    return $icons[$categoryId] ?? 'box';
}

// Helper function to build pagination URLs
function buildPaginationUrl($filters, $updates) {
    $url = url()->current();
    $queryParams = request()->query();
    
    // Preserve existing filters
    foreach ($filters as $key => $value) {
        if (!empty($value) && $key !== 'page') {
            $queryParams[$key] = $value;
        }
    }
    
    // Apply updates
    foreach ($updates as $key => $value) {
        $queryParams[$key] = $value;
    }
    
    return $url . '?' . http_build_query($queryParams);
}

// Fix undefined $filters error
if (!isset($filters) || !is_array($filters)) {
    $filters = [
        'category_id' => '',
        'warehouse_id' => '',
        'search' => '',
        'per_page' => 25,
    ];
}

// Fix undefined $categories error
$categories = $categories ?? [];
if (is_array($categories) && isset($categories['data'])) {
    $categories = $categories['data'];
}

// Fix undefined $warehouses error
$warehouses = $warehouses ?? [];
if (is_array($warehouses) && isset($warehouses['data'])) {
    $warehouses = $warehouses['data'];
}
if (!is_array($warehouses)) {
    $warehouses = [];
}

// Fix undefined $inventory error
$inventory = $inventory ?? [];
if (is_array($inventory) && isset($inventory['data'])) {
    $inventory = $inventory['data'];
}
if (!is_array($inventory)) {
    $inventory = [];
}

// Ensure pagination data exists
$pagination = $pagination ?? [
    'current_page' => 1,
    'last_page' => 1,
    'per_page' => 25,
    'total' => count($inventory)
];

?>

@extends('layouts.app')

@section('content')
<div class="container-fluid animate-fadeIn">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-0 fw-bold text-gradient">Inventory Management</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb stylish-breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Inventory</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex">
                    @if(in_array('inventory.add', $userPermissions))
                    <button type="button" class="btn btn-lg btn-gradient me-2 shadow" 
                            data-bs-toggle="modal" data-bs-target="#createInventoryModal">
                        <i class="fas fa-plus-circle me-1"></i> Add Inventory
                    </button>
                    @endif
                    <button class="btn btn-outline-secondary shadow" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                        <i class="fas fa-filter me-1"></i> Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Filters -->
    <div class="collapse mb-4 
        {{ (is_array($filters) && count(array_filter($filters, fn($value) => !empty($value) && $value !== 'per_page')) > 0) ? 'show' : '' }}" 
        id="filterCollapse">
        <div class="card dashboard-card stylish-card">
            <div class="card-body">
                <form action="/inventory" method="GET" class="row g-3">
                    <!-- Category Filter -->
                    <div class="col-md-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category['id'] }}" {{ $filters['category_id'] == $category['id'] ? 'selected' : '' }}>
                                    {{ $category['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Warehouse Filter -->
                    <div class="col-md-3">
                        <label for="warehouse_id" class="form-label">Warehouse</label>
                        <select class="form-select" id="warehouse_id" name="warehouse_id">
                            <option value="">All Warehouses</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse['id'] }}" {{ $filters['warehouse_id'] == $warehouse['id'] ? 'selected' : '' }}>
                                    {{ $warehouse['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Search Filter -->
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" placeholder="Product name, brand, model..." value="{{ $filters['search'] ?? '' }}">
                    </div>
                    
                    <!-- Items Per Page -->
                    <div class="col-md-2">
                        <label for="per_page" class="form-label">Items Per Page</label>
                        <select class="form-select" id="per_page" name="per_page">
                            @foreach([10, 25, 50, 100] as $perPageOption)
                                <option value="{{ $perPageOption }}" {{ $filters['per_page'] == $perPageOption ? 'selected' : '' }}>
                                    {{ $perPageOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Filter Actions -->
                    <div class="col-12 text-end">
                        <a href="/inventory" class="btn btn-secondary me-2">Reset</a>
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Inventory Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="dashboard-card stylish-card">
                <div class="card-body d-flex align-items-center">
                    <div class="card-icon bg-primary text-white rounded-circle shadow">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Inventory Items</h6>
                        <h3 class="mb-0 stylish-number">{{ $pagination['total'] ?? count($inventory) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="dashboard-card stylish-card">
                <div class="card-body d-flex align-items-center">
                    <div class="card-icon bg-success text-white rounded-circle shadow">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Warehouses</h6>
                        <h3 class="mb-0">{{ count($warehouses) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="dashboard-card stylish-card">
                <div class="card-body d-flex align-items-center">
                    <div class="card-icon bg-info text-white rounded-circle shadow">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Categories</h6>
                        <h3 class="mb-0">{{ count($categories) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="dashboard-card stylish-card">
                <div class="card-body d-flex align-items-center">
                    <div class="card-icon bg-warning text-white rounded-circle shadow">
                        <i class="fas fa-barcode"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Stock Value</h6>
                        <h3 class="mb-0">₹ <span id="totalStockValue"><span class="spinner-border spinner-border-sm text-warning" role="status"></span></span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="dashboard-card mb-4 stylish-card">
        <div class="table-responsive">
            <table class="table table-hover stylish-table">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 50px">#</th>
                        <th scope="col">Product</th>
                        <th scope="col">Category</th>
                        <th scope="col">Warehouse</th>
                        <th scope="col">Barcode Type</th>
                        <th scope="col" class="text-center">Quantity</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($inventory) > 0)
                        @foreach($inventory as $index => $item)
                        <tr>
                            <td>{{ ($pagination['current_page'] - 1) * $pagination['per_page'] + $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="product-icon me-2 stylish-product-icon">
                                        <i class="fas fa-{{ getCategoryIcon($item['product']['category_id'] ?? 0) }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold stylish-product-name">{{ $item['product']['name'] ?? 'Unknown Product' }}</div>
                                        <div class="text-muted small">
                                            @if(!empty($item['product']['brand']) || !empty($item['product']['model']))
                                                {{ $item['product']['brand'] ?? '' }} {{ $item['product']['model'] ?? '' }}
                                            @else
                                                ID: {{ $item['product_id'] ?? 'N/A' }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $categoryId = $item['product']['category_id'] ?? 0;
                                    $category = collect($categories)->firstWhere('id', $categoryId);
                                @endphp
                                <span class="badge bg-gradient">{{ $category['name'] ?? 'Unknown Category' }}</span>
                            </td>
                            <td>
                                @php
                                    $warehouseId = $item['warehouse_id'] ?? 0;
                                    $warehouse = collect($warehouses)->firstWhere('id', $warehouseId);
                                @endphp
                                <span class="badge bg-gradient">{{ $warehouse['name'] ?? 'Unknown Warehouse' }}</span>
                            </td>
                            <td>
                                @if(($item['barcode_type'] ?? '') == 'manufacturer')
                                    <span class="badge bg-primary">Manufacturer</span>
                                @else
                                    <span class="badge bg-info">Generated</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="fw-bold stylish-quantity">{{ $item['total_quantity'] ?? 0 }}</span>
                                @if(($item['total_quantity'] ?? 0) < 10)
                                    <span class="ms-2 badge bg-danger">Low Stock</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-end">
                                    <!-- View Details -->
                                    <button type="button" class="btn btn-sm btn-outline-primary me-2 shadow" 
                                            data-bs-toggle="modal" data-bs-target="#inventoryDetailsModal{{ $item['id'] }}" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <!-- Barcode Scan -->
                                    <button type="button" class="btn btn-sm btn-outline-info me-2 shadow"
                                            data-bs-toggle="modal" data-bs-target="#barcodeScanModal{{ $item['id'] }}" title="Scan Barcode">
                                        <i class="fas fa-barcode"></i>
                                    </button>
                                    <!-- Edit Inventory -->
                                    @if(in_array('inventory.update', $userPermissions))
                                    <button type="button" class="btn btn-sm btn-outline-warning me-2 shadow"
                                            data-bs-toggle="modal" data-bs-target="#editInventoryModal{{ $item['id'] }}" title="Edit Inventory">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @endif
                                    <!-- Receive -->
                                    @if(in_array('inventory.receive', $userPermissions))
                                    <button type="button" class="btn btn-sm btn-success me-2 shadow" 
                                            data-bs-toggle="modal" data-bs-target="#receiveInventoryModal{{ $item['id'] }}" title="Receive Stock">
                                        <i class="fas fa-arrow-down"></i>
                                    </button>
                                    @endif
                                    <!-- Dispatch -->
                                    @if(in_array('inventory.dispatch', $userPermissions))
                                    <button type="button" class="btn btn-sm btn-warning me-2 shadow" 
                                            data-bs-toggle="modal" data-bs-target="#dispatchInventoryModal{{ $item['id'] }}" title="Dispatch Stock">
                                        <i class="fas fa-arrow-up"></i>
                                    </button>
                                    @endif
                                    <!-- Delete -->
                                    @if(in_array('inventory.delete', $userPermissions))
                                    <button type="button" class="btn btn-sm btn-danger shadow" 
                                            data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item['id'] }}" title="Delete Inventory">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <h5>No inventory items found</h5>
                                    <p class="text-muted">Try clearing filters or create a new inventory link</p>
                                    @if(in_array('inventory.add', $userPermissions))
                                    <button type="button" class="btn btn-primary mt-2" 
                                            data-bs-toggle="modal" data-bs-target="#createInventoryModal">
                                        <i class="fas fa-plus-circle me-1"></i> New Inventory Link
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Debug info to troubleshoot API responses - Remove in production -->
    @if(app()->environment('local'))
    <div class="card mb-4 bg-light">
        <div class="card-header">Debug Info</div>
        <div class="card-body">
            <div class="alert alert-info">
                <h5>API Request:</h5>
                <pre>{{ $debugInfo['apiUrl'] ?? 'No API URL' }}
{{ json_encode($debugInfo['apiParams'] ?? [], JSON_PRETTY_PRINT) }}</pre>
                
                <h5>API Response Status: {{ $debugInfo['statusCode'] ?? 'Unknown' }}</h5>
                <pre class="text-wrap small">{{ $debugInfo['rawResponse'] ?? 'No response data' }}</pre>
            </div>
            
            <pre class="small">Inventory Count: {{ count($inventory) }}
API Pagination: {{ json_encode($pagination) }}
</pre>
        </div>
    </div>
    @endif

    <!-- Pagination -->
    @if(count($inventory) > 0 && isset($pagination) && isset($pagination['last_page']) && $pagination['last_page'] > 1)
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted">
            Showing {{ ($pagination['current_page'] - 1) * $pagination['per_page'] + 1 }} to 
            {{ min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) }} of 
            {{ $pagination['total'] }} entries
        </div>
        <nav aria-label="Inventory pagination">
            <ul class="pagination">
                <!-- Previous Page Link -->
                <li class="page-item {{ $pagination['current_page'] == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ buildPaginationUrl($filters, ['page' => $pagination['current_page'] - 1]) }}">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                
                <!-- Page Links -->
                @for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['last_page'], $pagination['current_page'] + 2); $i++)
                    <li class="page-item {{ $pagination['current_page'] == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ buildPaginationUrl($filters, ['page' => $i]) }}">{{ $i }}</a>
                    </li>
                @endfor
                
                <!-- Next Page Link -->
                <li class="page-item {{ $pagination['current_page'] == $pagination['last_page'] ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ buildPaginationUrl($filters, ['page' => $pagination['current_page'] + 1]) }}">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    @endif
</div>

<!-- Create Inventory Modal -->
<div class="modal fade stylish-modal" id="createInventoryModal" tabindex="-1" aria-labelledby="createInventoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title" id="createInventoryModalLabel">
                    <i class="fas fa-plus-circle me-2"></i> Create Inventory Record
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createInventoryForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="create_product_id" class="form-label">Product</label>
                        <select class="form-select stylish-input" id="create_product_id" name="product_id" required>
                            <option value="">Loading products...</option>
                        </select>
                        <div class="form-text">If you don't see your product, please create it first in the Products section</div>
                    </div>
                    <div class="mb-3">
                        <label for="create_warehouse_id" class="form-label">Warehouse</label>
                        <select class="form-select stylish-input" id="create_warehouse_id" name="warehouse_id" required>
                            <option value="">Select Warehouse</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse['id'] }}">{{ $warehouse['name'] }} - {{ $warehouse['location'] ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="create_barcode_type" class="form-label">Barcode Type</label>
                        <select class="form-select stylish-input" id="create_barcode_type" name="barcode_type" required>
                            <option value="">Select Barcode Type</option>
                            <option value="manufacturer">Manufacturer Barcode (Each item has unique barcode)</option>
                            <option value="generated">Generated Barcode (All items share common barcode)</option>
                        </select>
                        <div class="form-text">
                            <strong>Manufacturer:</strong> Use when each product has its own unique barcode (like solar panels)<br>
                            <strong>Generated:</strong> Use for bulk items that share a barcode (like mounting clamps)
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient" id="createInventoryBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        Create Inventory
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Receive Inventory Modals -->
@foreach($inventory as $item)
@if(in_array('inventory.receive', $userPermissions))
<div class="modal fade stylish-modal" id="receiveInventoryModal{{ $item['id'] }}" tabindex="-1" aria-labelledby="receiveInventoryModalLabel{{ $item['id'] }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title" id="receiveInventoryModalLabel{{ $item['id'] }}">
                    <i class="fas fa-arrow-down me-2"></i> Receive Stock
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="receive-inventory-form" data-inventory-id="{{ $item['id'] }}">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Product:</strong> {{ $item['product']['name'] ?? 'Unknown Product' }}<br>
                        <strong>Warehouse:</strong> 
                        @php
                            $warehouseId = $item['warehouse_id'] ?? 0;
                            $warehouse = collect($warehouses)->firstWhere('id', $warehouseId);
                        @endphp
                        {{ $warehouse['name'] ?? 'Unknown Warehouse' }}<br>
                        <strong>Current Stock:</strong> {{ $item['total_quantity'] ?? 0 }} units
                    </div>
                    
                    <div class="mb-3">
                        <label for="receive_quantity{{ $item['id'] }}" class="form-label">Quantity to Receive</label>
                        <input type="number" class="form-control stylish-input" id="receive_quantity{{ $item['id'] }}" name="quantity" min="1" required>
                    </div>
                    
                    @if(($item['barcode_type'] ?? '') == 'manufacturer')
                    <div class="mb-3">
                        <label for="receive_barcodes{{ $item['id'] }}" class="form-label">Barcodes (one per line)</label>
                        <textarea class="form-control stylish-input" id="receive_barcodes{{ $item['id'] }}" name="barcodes" rows="5" 
                                  placeholder="Enter each barcode on a new line...&#10;SP-MAX5-SN001&#10;SP-MAX5-SN002&#10;SP-MAX5-SN003"></textarea>
                        <div class="form-text">Each line should contain one unique barcode</div>
                    </div>
                    @else
                    <div class="mb-3">
                        <label for="receive_common_barcode{{ $item['id'] }}" class="form-label">Common Barcode</label>
                        <input type="text" class="form-control stylish-input" id="receive_common_barcode{{ $item['id'] }}" name="common_barcode" 
                               placeholder="IR-EC40-BATCH001">
                        <div class="form-text">All items will share this barcode</div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Receive Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

<!-- Dispatch Inventory Modals -->
@foreach($inventory as $item)
@if(in_array('inventory.dispatch', $userPermissions))
<div class="modal fade stylish-modal" id="dispatchInventoryModal{{ $item['id'] }}" tabindex="-1" aria-labelledby="dispatchInventoryModalLabel{{ $item['id'] }}" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title" id="dispatchInventoryModalLabel{{ $item['id'] }}">
                    <i class="fas fa-arrow-up me-2"></i> Dispatch Stock
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="dispatch-inventory-form" data-inventory-id="{{ $item['id'] }}">
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Product:</strong> {{ $item['product']['name'] ?? 'Unknown Product' }}<br>
                        <strong>Available Stock:</strong> {{ $item['total_quantity'] ?? 0 }} units
                    </div>
                    
                    <div class="mb-3">
                        <label for="dispatch_quantity{{ $item['id'] }}" class="form-label">Quantity to Dispatch</label>
                        <input type="number" class="form-control stylish-input" id="dispatch_quantity{{ $item['id'] }}" 
                               name="quantity" min="1" max="{{ $item['total_quantity'] ?? 0 }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="dispatch_notes{{ $item['id'] }}" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control stylish-input" id="dispatch_notes{{ $item['id'] }}" 
                                  name="notes" rows="3" placeholder="Dispatch notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Dispatch Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

<!-- Barcode Scan Modals -->
@foreach($inventory as $item)
<div class="modal fade stylish-modal" id="barcodeScanModal{{ $item['id'] }}" tabindex="-1" aria-labelledby="barcodeScanModalLabel{{ $item['id'] }}" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title" id="barcodeScanModalLabel{{ $item['id'] }}">
                    <i class="fas fa-barcode me-2"></i> Scan Barcode
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Scan or enter barcode for <strong>{{ $item['product']['name'] ?? 'Unknown Product' }}</strong>.</p>
                <form class="barcode-scan-form" data-inventory-id="{{ $item['id'] }}">
                    <div class="mb-3">
                        <label for="barcode_value{{ $item['id'] }}" class="form-label">Barcode Value</label>
                        <input type="text" class="form-control stylish-input" id="barcode_value{{ $item['id'] }}" 
                               name="barcode_value" placeholder="Scan or enter barcode..." required>
                    </div>
                    <button type="submit" class="btn btn-gradient w-100">
                        <i class="fas fa-search me-1"></i> Scan
                    </button>
                </form>
                
                <div id="scan_result{{ $item['id'] }}" class="mt-3" style="display: none;">
                    <!-- Scan results will be displayed here -->
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Edit Inventory Modals -->
@foreach($inventory as $item)
@if(in_array('inventory.update', $userPermissions))
<div class="modal fade stylish-modal" id="editInventoryModal{{ $item['id'] }}" tabindex="-1" aria-labelledby="editInventoryModalLabel{{ $item['id'] }}" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title" id="editInventoryModalLabel{{ $item['id'] }}">
                    <i class="fas fa-edit me-2"></i> Edit Inventory
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="edit-inventory-form" data-inventory-id="{{ $item['id'] }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <input type="text" class="form-control stylish-input" value="{{ $item['product']['name'] ?? '' }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Warehouse</label>
                        <input type="text" class="form-control stylish-input" value="{{ $warehouse['name'] ?? '' }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control stylish-input" name="total_quantity" 
                               value="{{ $item['total_quantity'] ?? 0 }}" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Barcode Type</label>
                        <select class="form-select stylish-input" name="barcode_type" required>
                            <option value="manufacturer" {{ ($item['barcode_type'] ?? '') == 'manufacturer' ? 'selected' : '' }}>Manufacturer</option>
                            <option value="generated" {{ ($item['barcode_type'] ?? '') == 'generated' ? 'selected' : '' }}>Generated</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

<!-- Delete Confirmation Modals -->
@foreach($inventory as $item)
<div class="modal fade stylish-modal" id="deleteModal{{ $item['id'] }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $item['id'] }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel{{ $item['id'] }}">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this inventory link?</p>
                <p class="text-danger"><strong>This action cannot be undone.</strong></p>
                <div class="alert alert-warning">
                    <div class="d-flex">
                        <div class="me-3">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                        <div>
                            <p class="mb-1"><strong>Warning:</strong> Deleting this inventory link will:</p>
                            <ul class="mb-0">
                                <li>Remove all associated barcodes</li>
                                <li>Delete all stock information for this product in this warehouse</li>
                                <li>Cannot be reversed</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="mb-1"><strong>Inventory Details:</strong></p>
                    <ul>
                        <li>Product: <strong>{{ $item['product']['name'] ?? 'Unknown Product' }}</strong></li>
                        <li>Warehouse: 
                            @php
                                $warehouseId = $item['warehouse_id'] ?? 0;
                                $warehouse = collect($warehouses)->firstWhere('id', $warehouseId);
                            @endphp
                            <strong>{{ $warehouse['name'] ?? 'Unknown Warehouse' }}</strong>
                        </li>
                        <li>Current Quantity: <strong>{{ $item['total_quantity'] ?? 0 }} units</strong></li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="/inventory/delete" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="inventory_id" value="{{ $item['id'] }}">
                    <button type="submit" class="btn btn-danger">Delete Permanently</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Inventory Details Modals -->
@foreach($inventory as $item)
<div class="modal fade stylish-modal" id="inventoryDetailsModal{{ $item['id'] }}" tabindex="-1" aria-labelledby="inventoryDetailsModalLabel{{ $item['id'] }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient">
                <h5 class="modal-title" id="inventoryDetailsModalLabel{{ $item['id'] }}">
                    <i class="fas fa-eye me-2"></i> Inventory Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-primary">Product Information</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td><strong>Name:</strong></td>
                                        <td>{{ $item['product']['name'] ?? 'Unknown Product' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Brand:</strong></td>
                                        <td>{{ $item['product']['brand'] ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Model:</strong></td>
                                        <td>{{ $item['product']['model'] ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Category:</strong></td>
                                        <td>
                                            @php
                                                $categoryId = $item['product']['category_id'] ?? 0;
                                                $category = collect($categories)->firstWhere('id', $categoryId);
                                            @endphp
                                            {{ $category['name'] ?? 'Unknown Category' }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-success">Warehouse Information</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td><strong>Warehouse:</strong></td>
                                        <td>
                                            @php
                                                $warehouseId = $item['warehouse_id'] ?? 0;
                                                $warehouse = collect($warehouses)->firstWhere('id', $warehouseId);
                                            @endphp
                                            {{ $warehouse['name'] ?? 'Unknown Warehouse' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Location:</strong></td>
                                        <td>{{ $warehouse['location'] ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Quantity:</strong></td>
                                        <td><span class="badge bg-primary">{{ $item['total_quantity'] ?? 0 }} units</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Barcode Type:</strong></td>
                                        <td>
                                            @if(($item['barcode_type'] ?? '') == 'manufacturer')
                                                <span class="badge bg-primary">Manufacturer</span>
                                            @else
                                                <span class="badge bg-info">Generated</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if(!empty($item['barcodes']) && is_array($item['barcodes']))
                <div class="mt-4">
                    <h6 class="text-warning">Barcodes ({{ count($item['barcodes']) }} items)</h6>
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Barcode</th>
                                    <th>Quantity</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($item['barcodes'] as $barcode)
                                <tr>
                                    <td><code>{{ $barcode['barcode_value'] ?? 'N/A' }}</code></td>
                                    <td>{{ $barcode['quantity'] ?? 0 }}</td>
                                    <td>{{ isset($barcode['created_at']) ? \Carbon\Carbon::parse($barcode['created_at'])->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                <div class="mt-4">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No barcodes found for this inventory item. Use "Receive Stock" to add barcodes.
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('styles')
<style>
    .btn-gradient {
        background: linear-gradient(90deg,#0072ff 0,#00c6ff 100%);
        color: #fff;
        border: none;
        font-weight: 600;
        transition: box-shadow .2s;
    }
    .btn-gradient:hover, .btn-gradient:focus {
        box-shadow: 0 0 10px #00c6ff55;
        color: #e90303ff;
    }
    .stylish-card {
        border-radius: 1rem;
        box-shadow: 0 2px 16px #0072ff22;
        border: none;
    }
    .stylish-table th, .stylish-table td {
        vertical-align: middle;
        font-size: 1rem;
    }
    .stylish-product-icon {
        font-size: 1.5rem;
        color: #0072ff;
    }
    .stylish-product-name {
        font-size: 1.1rem;
        color: #222;
    }
    .stylish-number {
        font-size: 2rem;
        font-weight: 700;
        color: #0072ff;
    }
    .stylish-quantity {
        font-size: 1.2rem;
        color: #00c6ff;
    }
    .bg-gradient {
        background: linear-gradient(90deg,#0072ff 0,#00c6ff 100%) !important;
        color: #fff !important;
    }
    .stylish-modal .modal-content {
        border-radius: 1rem;
        box-shadow: 0 2px 24px #0072ff33;
    }
    .stylish-input {
        border-radius: .5rem;
        border: 1px solid #0072ff33;
    }
    .stylish-breadcrumb .breadcrumb-item a {
        color: #0072ff;
        font-weight: 500;
    }
    .stylish-breadcrumb .breadcrumb-item.active {
        color: #00c6ff;
        font-weight: 600;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get API base URL and token - fix the token retrieval
        const API_BASE = '{{ env("API_BASE", "http://127.0.0.1:8001") }}';
        const token = '{{ session("api_token") }}';
        
        console.log('=== INVENTORY PAGE DEBUG ===');
        console.log('API_BASE:', API_BASE);
        console.log('Token available:', token ? 'Yes' : 'No');
        console.log('Token length:', token ? token.length : 0);
        
        // Debug session data
        console.log('User session data:', @json(session('user')));
        console.log('All session data available:', {
            user: @json(session('user')),
            token: token ? 'Token exists' : 'No token'
        });
        
        // Helper function for API calls with better error handling
        async function apiCall(endpoint, method = 'GET', data = null) {
            const url = `${API_BASE}${endpoint}`;
            console.log(`🚀 Making ${method} request to:`, url);
            
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            };
            
            // Add authorization header if token exists
            if (token) {
                options.headers['Authorization'] = `Bearer ${token}`;
            } else {
                console.error('❌ No API token available for request');
                throw new Error('No authentication token available. Please login again.');
            }
            
            if (data && (method === 'POST' || method === 'PUT')) {
                options.body = JSON.stringify(data);
                console.log('📤 Request body:', data);
            }
            
            try {
                console.log('🔧 Request options:', options);
                const response = await fetch(url, options);
                console.log('📡 Response status:', response.status);
                console.log('📡 Response headers:', Object.fromEntries(response.headers.entries()));
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('❌ API Error Response:', errorText);
                    
                    // Try to parse as JSON for better error message
                    try {
                        const errorJson = JSON.parse(errorText);
                        throw new Error(errorJson.message || `HTTP ${response.status}: ${response.statusText}`);
                    } catch(parseError) {
                        throw new Error(`HTTP ${response.status}: ${errorText || response.statusText}`);
                    }
                }
                
                const result = await response.json();
                console.log('✅ Response data:', result);
                return result;
            } catch (error) {
                console.error('💥 API Error:', error);
                throw error;
            }
        }
        
        // Show alert messages
        function showAlert(message, type = 'success') {
            // Remove existing alerts first
            const existingAlerts = document.querySelectorAll('.alert-dismissible');
            existingAlerts.forEach(alert => alert.remove());
            
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-1"></i> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            
            const container = document.querySelector('.container-fluid');
            container.insertAdjacentHTML('afterbegin', alertHtml);
            
            // Auto-dismiss after 5 seconds
            setTimeout(() => {
                const alert = container.querySelector('.alert');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }
        
        // Load products when modal opens - IMPROVED
        const createModal = document.getElementById('createInventoryModal');
        if (createModal) {
            createModal.addEventListener('show.bs.modal', async function(event) {
                console.log('🎬 Modal opening, loading products...');
                const productSelect = document.getElementById('create_product_id');
                
                if (!productSelect) {
                    console.error('❌ Product select element not found');
                    return;
                }
                
                try {
                    productSelect.innerHTML = '<option value="">Loading products...</option>';
                    productSelect.disabled = true;
                    
                    // Test token first
                    if (!token) {
                        throw new Error('No authentication token found. Please login again.');
                    }
                    
                    console.log('📞 Calling products API...');
                    
                    // Test API connection first
                    const testResponse = await fetch(`${API_BASE}/api/products`, {
                        method: 'GET',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    });
                    
                    console.log('🧪 Test response status:', testResponse.status);
                    console.log('🧪 Test response headers:', Object.fromEntries(testResponse.headers.entries()));
                    
                    if (!testResponse.ok) {
                        const errorText = await testResponse.text();
                        console.error('🧪 Test response error:', errorText);
                        throw new Error(`API test failed: ${testResponse.status} - ${errorText}`);
                    }
                    
                    const testResult = await testResponse.json();
                    console.log('🧪 Test result:', testResult);
                    
                    // Use the test result as our products response
                    const response = testResult;
                    console.log('📦 Products API response:', response);
                    
                    // Handle different response structures
                    let products = [];
                    if (response && response.data && Array.isArray(response.data)) {
                        products = response.data;
                    } else if (response && Array.isArray(response)) {
                        products = response;
                    } else {
                        console.warn('⚠️ Unexpected response structure:', response);
                    }
                    
                    console.log('📋 Processed products:', products);
                    
                    if (products.length > 0) {
                        productSelect.innerHTML = '<option value="">Select Product</option>';
                        products.forEach(product => {
                            const option = document.createElement('option');
                            option.value = product.id;
                            const brandModel = [product.brand, product.model].filter(x => x).join(' ');
                            option.textContent = `${product.name}${brandModel ? ' - ' + brandModel : ''}`;
                            productSelect.appendChild(option);
                        });
                        console.log(`✅ Loaded ${products.length} products successfully`);
                        productSelect.disabled = false;
                    } else {
                        productSelect.innerHTML = '<option value="">No products found</option>';
                        showAlert('No products found. Please create products first in the Products section.', 'warning');
                        productSelect.disabled = false;
                        console.warn('⚠️ No products available');
                    }
                } catch (error) {
                    console.error('💥 Error loading products:', error);
                    productSelect.innerHTML = '<option value="">Error loading products</option>';
                    productSelect.disabled = false;
                    
                    // Show detailed error to user
                    let errorMessage = 'Failed to load products';
                    if (error.message.includes('401')) {
                        errorMessage = 'Authentication failed. Please login again.';
                    } else if (error.message.includes('403')) {
                        errorMessage = 'You do not have permission to view products.';
                    } else if (error.message.includes('500')) {
                        errorMessage = 'Server error. Please try again later.';
                    } else {
                        errorMessage = `Error: ${error.message}`;
                    }
                    
                    showAlert(errorMessage, 'danger');
                }
            });
        }
        
        // Create Inventory
        const createForm = document.getElementById('createInventoryForm');
        if (createForm) {
            createForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Creating inventory...');
                
                const submitBtn = document.getElementById('createInventoryBtn');
                const originalText = submitBtn.innerHTML;
                
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Creating...';
                
                const formData = new FormData(this);
                const data = {
                    product_id: parseInt(formData.get('product_id')),
                    warehouse_id: parseInt(formData.get('warehouse_id')),
                    barcode_type: formData.get('barcode_type')
                };
                
                console.log('Create inventory data:', data);
                
                // Validate data
                if (!data.product_id || !data.warehouse_id || !data.barcode_type) {
                    showAlert('Please fill in all required fields', 'danger');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    return;
                }
                
                try {
                    const result = await apiCall('/api/inventory', 'POST', data);
                    console.log('Create inventory result:', result);
                    
                    showAlert('Inventory record created successfully! You can now receive stock for this product.');
                    
                    // Close modal properly
                    const modalInstance = bootstrap.Modal.getInstance(createModal);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    
                    // Reset form
                    this.reset();
                    
                    // Reload page after short delay
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                    
                } catch (error) {
                    console.error('Create inventory error:', error);
                    showAlert(`Failed to create inventory: ${error.message}`, 'danger');
                } finally {
                    // Reset button state
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
        }
        
        // Receive Inventory - Fix form submission handling
        document.querySelectorAll('.receive-inventory-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Receiving inventory...');
                
                const inventoryId = this.dataset.inventoryId;
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Receiving...';
                
                const formData = new FormData(this);
                const receiveQuantity = parseInt(formData.get('quantity'));
                
                console.log('Inventory ID:', inventoryId);
                console.log('Quantity:', receiveQuantity);
                
                if (!receiveQuantity || receiveQuantity < 1) {
                    showAlert('Please enter a valid quantity (minimum 1)', 'danger');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    return;
                }
                
                const data = {
                    inventory_id: parseInt(inventoryId),
                    quantity: receiveQuantity
                };
                
                // Handle barcodes based on type
                const barcodesTextarea = this.querySelector('textarea[name="barcodes"]');
                const commonBarcodeInput = this.querySelector('input[name="common_barcode"]');
                
                if (barcodesTextarea) {
                    // Manufacturer barcodes - each item needs unique barcode
                    const barcodeText = barcodesTextarea.value.trim();
                    if (!barcodeText) {
                        showAlert('Please enter barcodes for manufacturer barcode type', 'danger');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        return;
                    }
                    
                    const barcodes = barcodeText.split('\n')
                        .map(b => b.trim())
                        .filter(b => b.length > 0);
                    
                    if (barcodes.length !== receiveQuantity) {
                        showAlert(`Please enter exactly ${receiveQuantity} barcodes (one per line). You entered ${barcodes.length} barcodes.`, 'danger');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        return;
                    }
                    
                    // Check for duplicate barcodes
                    const uniqueBarcodes = [...new Set(barcodes)];
                    if (uniqueBarcodes.length !== barcodes.length) {
                        showAlert('Duplicate barcodes found. Each barcode must be unique.', 'danger');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        return;
                    }
                    
                    data.barcodes = barcodes;
                    console.log('Manufacturer barcodes:', barcodes);
                    
                } else if (commonBarcodeInput) {
                    // Generated/common barcode - optional for generated type
                    const commonBarcode = commonBarcodeInput.value.trim();
                    if (commonBarcode) {
                        data.common_barcode = commonBarcode;
                        console.log('Common barcode:', commonBarcode);
                    }
                }
                
                console.log('Receive inventory data:', data);
                
                try {
                    const result = await apiCall('/api/inventory/receive', 'POST', data);
                    console.log('Receive inventory result:', result);
                    
                    showAlert(`Successfully received ${receiveQuantity} units into inventory!`);
                    
                    // Close modal properly
                    const modal = this.closest('.modal');
                    const modalInstance = bootstrap.Modal.getInstance(modal);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    
                    // Reset form
                    this.reset();
                    
                    setTimeout(() => location.reload(), 1500);
                } catch (error) {
                    console.error('Receive inventory error:', error);
                    showAlert(`Failed to receive stock: ${error.message}`, 'danger');
                } finally {
                    // Reset button state
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
        });
        
        // Dispatch Inventory - Fix form submission
        document.querySelectorAll('.dispatch-inventory-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const inventoryId = this.dataset.inventoryId;
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Dispatching...';
                
                const formData = new FormData(this);
                
                const data = {
                    inventory_id: parseInt(inventoryId),
                    quantity: parseInt(formData.get('quantity')),
                    notes: formData.get('notes') || ''
                };
                
                try {
                    await apiCall('/api/inventory/dispatch', 'POST', data);
                    showAlert('Stock dispatched successfully!');
                    
                    const modal = this.closest('.modal');
                    const modalInstance = bootstrap.Modal.getInstance(modal);
                    if (modalInstance) modalInstance.hide();
                    
                    setTimeout(() => location.reload(), 1500);
                } catch (error) {
                    showAlert(`Failed to dispatch stock: ${error.message}`, 'danger');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
        });
        
        // Barcode Scanning - Fix form submission
        document.querySelectorAll('.barcode-scan-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const inventoryId = this.dataset.inventoryId;
                const formData = new FormData(this);
                const barcodeValue = formData.get('barcode_value');
                const resultDiv = document.getElementById(`scan_result${inventoryId}`);
                
                try {
                    // Search for barcode in current inventory
                    const inventory = @json($inventory);
                    const currentItem = inventory.find(item => item.id == inventoryId);
                    
                    if (currentItem && currentItem.barcodes) {
                        const foundBarcode = currentItem.barcodes.find(b => b.barcode_value === barcodeValue);
                        
                        if (foundBarcode) {
                            resultDiv.innerHTML = `
                                <div class="alert alert-success">
                                    <h6><i class="fas fa-check-circle"></i> Barcode Found!</h6>
                                    <p><strong>Barcode:</strong> ${foundBarcode.barcode_value}</p>
                                    <p><strong>Quantity:</strong> ${foundBarcode.quantity}</p>
                                    <p><strong>Created:</strong> ${new Date(foundBarcode.created_at).toLocaleDateString()}</p>
                                </div>
                            `;
                        } else {
                            resultDiv.innerHTML = `
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle"></i> Barcode Not Found</h6>
                                    <p>Barcode "${barcodeValue}" not found in this inventory.</p>
                                </div>
                            `;
                        }
                    } else {
                        resultDiv.innerHTML = `
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> No Barcodes</h6>
                                <p>No barcodes found for this inventory item.</p>
                            </div>
                        `;
                    }
                    
                    resultDiv.style.display = 'block';
                } catch (error) {
                    resultDiv.innerHTML = `
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-times-circle"></i> Error</h6>
                            <p>${error.message}</p>
                        </div>
                    `;
                    resultDiv.style.display = 'block';
                }
            });
        });
        
        // Edit Inventory - Fix form submission
        document.querySelectorAll('.edit-inventory-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const inventoryId = this.dataset.inventoryId;
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Saving...';
                
                const formData = new FormData(this);
                
                const data = {
                    total_quantity: parseInt(formData.get('total_quantity')),
                    barcode_type: formData.get('barcode_type')
                };
                
                try {
                    await apiCall(`/api/inventory/${inventoryId}`, 'PUT', data);
                    showAlert('Inventory updated successfully!');
                    
                    const modal = this.closest('.modal');
                    const modalInstance = bootstrap.Modal.getInstance(modal);
                    if (modalInstance) modalInstance.hide();
                    
                    setTimeout(() => location.reload(), 1500);
                } catch (error) {
                    showAlert(`Failed to update inventory: ${error.message}`, 'danger');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
        });
        
        // Calculate total stock value
        let totalValue = 0;
        setTimeout(function() {
            @foreach($inventory as $item)
                const itemQuantity = {{ $item['total_quantity'] ?? 0 }};
                const pricePerUnit = Math.floor(Math.random() * 10000) + 1000;
                totalValue += itemQuantity * pricePerUnit;
            @endforeach
            const totalElement = document.getElementById('totalStockValue');
            if (totalElement) {
                totalElement.innerHTML = '<span>' + new Intl.NumberFormat('en-IN').format(totalValue) + '</span>';
            }
        }, 800);

        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        console.log('🎯 Inventory page JavaScript initialized successfully');
    });
</script>
@endsection
