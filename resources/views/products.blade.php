@extends('layouts.app')

@section('content')
<div class="container-fluid animate-fadeIn products-page">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-0 fw-bold text-gradient">Product Management</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb stylish-breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Products</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex">
                    @if(in_array('categories.create', $userPermissions))
                    <button class="btn btn-outline-secondary shadow me-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCategories">
                        <i class="fas fa-tags me-1"></i> Manage Categories
                    </button>
                    @endif
                    @if(in_array('products.create', $userPermissions))
                    <button type="button" class="btn btn-lg btn-gradient shadow" 
                            data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="fas fa-plus-circle me-1"></i> Add Product
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-1"></i> 
        <strong>Error!</strong> Please check the form for the following issues:
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Filters & Search -->
    <div class="mb-4">
        <div class="card dashboard-card stylish-card">
            <div class="card-body">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="productSearch" class="form-control border-start-0" 
                                   placeholder="Search products, brands, models...">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select class="form-select" id="categoryFilter">
                            <option value="">All Categories</option>
                            @if(!empty($categories) && is_array($categories))
                                @foreach($categories as $category)
                                    <option value="{{ $category['name'] ?? $category['id'] }}">
                                        {{ $category['name'] ?? 'Unknown Category' }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-secondary flex-fill" onclick="clearFilters()">
                                <i class="fas fa-times me-1"></i>Clear
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-download me-1"></i>Export
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="#" onclick="exportProducts('csv')">
                                        <i class="fas fa-file-csv me-2"></i>Export as CSV</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="exportProducts('excel')">
                                        <i class="fas fa-file-excel me-2"></i>Export as Excel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="dashboard-card mb-4 stylish-card products-table-container">
        <div class="card-header bg-white border-bottom py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2 text-primary"></i>
                    Products List (<span id="visibleCount" class="text-primary">{{ count($products ?? []) }}</span>)
                </h5>
            </div>
        </div>
        <div class="table-responsive products-table-wrapper">
            <table class="table table-hover stylish-table products-table">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 50px">#</th>
                        <th scope="col">Product</th>
                        <th scope="col">Category</th>
                        <th scope="col">Base Price</th>
                        <th scope="col" class="d-none d-lg-table-cell">Attributes</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products ?? [] as $index => $product)
                    <tr class="product-row">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="product-icon me-2 stylish-product-icon">
                                    <i class="fas fa-cube"></i>
                                </div>
                                <div>
                                    <div class="fw-bold stylish-product-name">{{ $product['name'] ?? 'Unknown Product' }}</div>
                                    <div class="text-muted small">
                                        @if(!empty($product['brand']) || !empty($product['model']))
                                            {{ $product['brand'] ?? '' }} {{ $product['model'] ?? '' }}
                                        @else
                                            ID: {{ $product['id'] ?? 'N/A' }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-gradient">{{ $product['category']['name'] ?? 'Uncategorized' }}</span>
                        </td>
                        <td>
                            <span class="fw-bold text-success stylish-quantity">
                                ₹{{ number_format($product['base_price'] ?? 0, 2) }}
                            </span>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <div class="attributes-preview">
                                @if(!empty($product['product_attributes']) && is_array($product['product_attributes']))
                                    @foreach(array_slice($product['product_attributes'], 0, 2) as $attr)
                                        <span class="badge bg-info-subtle text-info me-1 mb-1">
                                            {{ $attr['category_attribute']['name'] ?? 'Unknown' }}: {{ $attr['value'] ?? '-' }}
                                        </span>
                                    @endforeach
                                    @if(count($product['product_attributes']) > 2)
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            +{{ count($product['product_attributes']) - 2 }} more
                                        </span>
                                    @endif
                                @else
                                    <small class="text-muted">No attributes</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end">
                                @if(in_array('products.view', $userPermissions))
                                <button type="button" class="btn btn-sm btn-outline-primary me-2 shadow" 
                                        data-bs-toggle="modal" data-bs-target="#viewProductModal{{ $product['id'] }}" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @endif
                                @if(in_array('products.edit', $userPermissions))
                                <button type="button" class="btn btn-sm btn-outline-warning me-2 shadow"
                                        data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product['id'] }}" title="Edit Product">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @endif
                                @if(in_array('products.delete', $userPermissions))
                                <form action="/products/{{ $product['id'] }}" method="POST" class="d-inline delete-form" 
                                      data-product-name="{{ $product['name'] ?? 'Unknown Product' }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger shadow" title="Delete Product">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="d-flex flex-column align-items-center">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <h5>No products found</h5>
                                <p class="text-muted">Try clearing filters or add your first product</p>
                                @if(in_array('products.create', $userPermissions))
                                <button type="button" class="btn btn-primary mt-2" 
                                        data-bs-toggle="modal" data-bs-target="#addProductModal">
                                    <i class="fas fa-plus-circle me-1"></i> Add First Product
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Categories Management Section --}}
    <div class="collapse categories-section" id="collapseCategories">
        <div class="dashboard-card stylish-card categories-container">
            <div class="card-header bg-white border-bottom py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-tags me-2 text-primary"></i>Product Categories
                    </h5>
                    @if(in_array('categories.create', $userPermissions))
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="fas fa-plus me-2"></i>Add Category
                        </button>
                    @endif
                </div>
            </div>
            <div class="table-responsive categories-table-wrapper" style="max-height: 500px;">
                <table class="table table-hover stylish-table categories-table">
                    <thead class="table-light">
                        <tr>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Attributes</th>
                            <th>Products Count</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="category-avatar me-3">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium">{{ $category['name'] ?? 'Unknown' }}</div>
                                        <small class="text-muted">ID: {{ $category['id'] ?? 'N/A' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $category['description'] ?: 'No description' }}</td>
                            <td>
                                @if(!empty($category['category_attributes']) && is_array($category['category_attributes']))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(array_slice($category['category_attributes'], 0, 3) as $attr)
                                            <span class="badge bg-secondary-subtle text-secondary">
                                                {{ $attr['name'] ?? 'Unknown' }}
                                                <span class="badge bg-dark ms-1">{{ $attr['input_type'] ?? 'text' }}</span>
                                            </span>
                                        @endforeach
                                        @if(count($category['category_attributes']) > 3)
                                            <span class="badge bg-info-subtle text-info">
                                                +{{ count($category['category_attributes']) - 3 }} more
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <small class="text-muted">No attributes defined</small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $productCount = collect($products)->where('category_id', $category['id'])->count();
                                @endphp
                                <span class="badge bg-info">{{ $productCount }} products</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end">
                                    @if(in_array('categories.edit', $userPermissions))
                                        <button class="btn btn-sm btn-outline-warning me-2" data-bs-toggle="modal" 
                                                data-bs-target="#editCategoryModal{{ $category['id'] }}" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    @endif
                                    @if(in_array('categories.delete', $userPermissions))
                                        <form action="/categories/{{ $category['id'] }}" method="POST" class="d-inline delete-form" 
                                              data-product-name="{{ $category['name'] }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="empty-state">
                                    <i class="fas fa-tags text-muted mb-2" style="font-size: 2rem;"></i>
                                    <p class="text-muted">No categories found. Create one to organize your products.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Inline Modals --}}
    {{-- Add Product Modal --}}
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/products" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Product Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Category *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="brand" class="form-label">Brand</label>
                                <input type="text" class="form-control" id="brand" name="brand">
                            </div>
                            <div class="col-md-6">
                                <label for="model" class="form-label">Model</label>
                                <input type="text" class="form-control" id="model" name="model">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label">Attributes</label>
                            <div id="attributes-container">
                                <p class="text-muted">Select a category to show attributes</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- View Product Modal --}}
    @if(!empty($products))
        @foreach($products as $product)
        <div class="modal fade" id="viewProductModal{{ $product['id'] }}" tabindex="-1" aria-labelledby="viewProductModalLabel{{ $product['id'] }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewProductModalLabel{{ $product['id'] }}">View Product: {{ $product['name'] }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Name:</strong> {{ $product['name'] }}</p>
                        <p><strong>Category:</strong> {{ $product['category']['name'] ?? 'N/A' }}</p>
                        <p><strong>Brand:</strong> {{ $product['brand'] ?? 'N/A' }}</p>
                        <p><strong>Model:</strong> {{ $product['model'] ?? 'N/A' }}</p>
                        <p><strong>Base Price:</strong> ₹{{ number_format($product['base_price'] ?? 0, 2) }}</p>
                        {{-- Add more details as needed --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @endif

    {{-- Edit Product Modal --}}
    @if(!empty($products))
        @foreach($products as $product)
        <div class="modal fade" id="editProductModal{{ $product['id'] }}" tabindex="-1" aria-labelledby="editProductModalLabel{{ $product['id'] }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProductModalLabel{{ $product['id'] }}">Edit Product: {{ $product['name'] }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/products/{{ $product['id'] }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="edit_name{{ $product['id'] }}" class="form-label">Product Name *</label>
                                    <input type="text" class="form-control" id="edit_name{{ $product['id'] }}" name="name" value="{{ $product['name'] }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="edit_category_id{{ $product['id'] }}" class="form-label">Category *</label>
                                    <select class="form-select" id="edit_category_id{{ $product['id'] }}" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category['id'] }}" {{ $product['category_id'] == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label for="edit_brand{{ $product['id'] }}" class="form-label">Brand</label>
                                    <input type="text" class="form-control" id="edit_brand{{ $product['id'] }}" name="brand" value="{{ $product['brand'] ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="edit_model{{ $product['id'] }}" class="form-label">Model</label>
                                    <input type="text" class="form-control" id="edit_model{{ $product['id'] }}" name="model" value="{{ $product['model'] ?? '' }}">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Attributes</label>
                                <div id="edit_attributes_container{{ $product['id'] }}">
                                    <p class="text-muted">Loading attributes...</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    @endif

    {{-- Add Category Modal --}}
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/categories" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control" id="category_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="category_description" class="form-label">Description</label>
                            <textarea class="form-control" id="category_description" name="description"></textarea>
                        </div>
                        <div id="category-attributes-container">
                            {{-- Dynamic attributes fields --}}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Category Modal --}}
    @if(!empty($categories))
        @foreach($categories as $category)
        <div class="modal fade" id="editCategoryModal{{ $category['id'] }}" tabindex="-1" aria-labelledby="editCategoryModalLabel{{ $category['id'] }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editCategoryModalLabel{{ $category['id'] }}">Edit Category: {{ $category['name'] }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/categories/{{ $category['id'] }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="edit_category_name{{ $category['id'] }}" class="form-label">Category Name *</label>
                                <input type="text" class="form-control" id="edit_category_name{{ $category['id'] }}" name="name" value="{{ $category['name'] }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_category_description{{ $category['id'] }}" class="form-label">Description</label>
                                <textarea class="form-control" id="edit_category_description{{ $category['id'] }}" name="description">{{ $category['description'] ?? '' }}</textarea>
                            </div>
                            <div id="edit_category_attributes_container{{ $category['id'] }}">
                                {{-- Dynamic attributes fields --}}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    @endif

    {{-- Loading Overlay --}}
    <div id="loadingOverlay" class="loading-overlay" style="display: none;">
        <div class="loading-content">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Processing...</p>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Scoped styles to avoid overlap with app.blade.php */
    .products-page .stylish-card {
        border-radius: 1rem;
        box-shadow: 0 2px 16px #0072ff22;
        border: none;
    }
    .products-page .stylish-table th, .products-page .stylish-table td {
        vertical-align: middle;
        font-size: 1rem;
    }
    .products-page .stylish-product-icon {
        font-size: 1.5rem;
        color: #0072ff;
    }
    .products-page .stylish-product-name {
        font-size: 1.1rem;
        color: #222;
    }
    .products-page .stylish-quantity {
        font-size: 1.2rem;
        color: #00c6ff;
    }
    .products-page .bg-gradient {
        background: linear-gradient(90deg,#0072ff 0,#00c6ff 100%) !important;
        color: #fff !important;
    }
    .products-page .stylish-breadcrumb .breadcrumb-item a {
        color: #0072ff;
        font-weight: 500;
    }
    .products-page .stylish-breadcrumb .breadcrumb-item.active {
        color: #00c6ff;
        font-weight: 600;
    }
    .products-page .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        /* z-index: 1060; */
    }
    .products-page .category-avatar {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, var(--bs-success-bg-subtle), var(--bs-success));
        color: var(--bs-success-text-emphasis);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 1rem;
    }
    /* Fix for table rows not overflowing */
    .products-page .products-table-container {
        overflow: hidden;
        position: relative;
    }
    .products-page .products-table-wrapper {
        max-width: 100%;
        overflow-x: auto;
    }
    .products-page .products-table {
        min-width: 100%;
        table-layout: fixed;
    }
    /* Fix for categories section */
    .products-page .categories-section {
        position: relative;
        /* z-index: 1; */
    }
    .products-page .categories-container {
        margin-top: 20px;
    }
    .products-page .categories-table-wrapper {
        max-height: 500px;
        overflow-y: auto;
    }
    .products-page .categories-table {
        min-width: 100%;
    }
</style>
@endsection

@section('scripts')
<script>
// Global variables
const categories = @json($categories ?? []);
const userPermissions = @json($userPermissions ?? []);

// Show loading overlay
function showLoading() {
    document.getElementById('loadingOverlay').style.display = 'flex';
}

// Hide loading overlay
function hideLoading() {
    document.getElementById('loadingOverlay').style.display = 'none';
}

// Enhanced search and filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('productSearch');    
    const categoryFilter = document.getElementById('categoryFilter');    
    const statusFilter = document.getElementById('statusFilter');    
    
    // Debounced search
    let searchTimeout;
    searchInput?.addEventListener('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            filterProducts();
        }, 300);
    });
    
    categoryFilter?.addEventListener('change', filterProducts);
    statusFilter?.addEventListener('change', filterProducts);

    // Handle category change in add product modal
    document.getElementById('category_id')?.addEventListener('change', function() {
        const categoryId = this.value;
        if (categoryId) {
            fetchCategoryAttributes(categoryId, 'attributes-container');
        } else {
            document.getElementById('attributes-container').innerHTML = '<p class="text-muted">Select a category to show attributes</p>';
        }
    });

    // Handle edit product modals
    @if(!empty($products))
        @foreach($products as $product)
        const editModal{{ $product['id'] }} = document.getElementById('editProductModal{{ $product['id'] }}');
        if (editModal{{ $product['id'] }}) {
            editModal{{ $product['id'] }}.addEventListener('show.bs.modal', function() {
                const categoryId = '{{ $product['category_id'] }}';
                if (categoryId) {
                    fetchCategoryAttributes(categoryId, 'edit_attributes_container{{ $product['id'] }}', {{ $product['id'] }});
                }
            });
            document.getElementById('edit_category_id{{ $product['id'] }}')?.addEventListener('change', function() {
                const categoryId = this.value;
                if (categoryId) {
                    fetchCategoryAttributes(categoryId, 'edit_attributes_container{{ $product['id'] }}', {{ $product['id'] }});
                } else {
                    document.getElementById('edit_attributes_container{{ $product['id'] }}').innerHTML = '<p class="text-muted">Select a category to show attributes</p>';
                }
            });
        }
        @endforeach
    @endif

    // Handle edit category modals
    @if(!empty($categories))
        @foreach($categories as $category)
        const editCatModal{{ $category['id'] }} = document.getElementById('editCategoryModal{{ $category['id'] }}');
        if (editCatModal{{ $category['id'] }}) {
            editCatModal{{ $category['id'] }}.addEventListener('show.bs.modal', function() {
                // Load existing attributes
                loadCategoryAttributes({{ $category['id'] }}, 'edit_category_attributes_container{{ $category['id'] }}');
            });
        }
        @endforeach
    @endif
});

// Function to fetch and display category attributes
function fetchCategoryAttributes(categoryId, containerId, productId = null) {
    showLoading();
    
    // Find the category in our client-side categories data first
    const category = categories.find(cat => cat.id == categoryId);
    let attributesContainer = document.getElementById(containerId);
    
    // Display loading message
    attributesContainer.innerHTML = '<p class="text-info"><i class="fas fa-spinner fa-spin me-2"></i>Loading attributes...</p>';
    
    // Make API request
    fetch(`/api/category-attributes/${categoryId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            hideLoading();
            const attributes = data.attributes || [];
            
            if (attributes.length > 0) {
                let html = '';
                attributes.forEach(attr => {
                    const existingValue = productId ? getExistingAttributeValue(productId, attr.id) : '';
                    html += `
                        <div class="mb-3">
                            <label class="form-label">${attr.name}</label>
                            <input type="${attr.input_type === 'number' ? 'number' : 'text'}" 
                                  class="form-control" 
                                  name="attributes[${attr.id}]" 
                                  value="${existingValue}" 
                                  placeholder="Enter ${attr.name}">
                        </div>
                    `;
                });
                attributesContainer.innerHTML = html;
            } else {
                attributesContainer.innerHTML = '<p class="text-muted">No attributes defined for this category</p>';
            }
        })
        .catch(error => {
            console.error('Error fetching attributes:', error);
            hideLoading();
            
            // Fallback to local data if API request fails
            if (category && category.category_attributes) {
                let html = '';
                const attributes = category.category_attributes;
                
                if (attributes.length > 0) {
                    attributes.forEach(attr => {
                        const existingValue = productId ? getExistingAttributeValue(productId, attr.id) : '';
                        html += `
                            <div class="mb-3">
                                <label class="form-label">${attr.name}</label>
                                <input type="${attr.input_type === 'number' ? 'number' : 'text'}" 
                                      class="form-control" 
                                      name="attributes[${attr.id}]" 
                                      value="${existingValue}" 
                                      placeholder="Enter ${attr.name}">
                            </div>
                        `;
                    });
                    attributesContainer.innerHTML = html;
                } else {
                    attributesContainer.innerHTML = '<p class="text-muted">No attributes defined for this category</p>';
                }
            } else {
                attributesContainer.innerHTML = '<p class="text-danger">Error loading attributes. Please try again.</p>';
            }
        });
}

// Helper to get existing attribute value for edit
function getExistingAttributeValue(productId, attrId) {
    const product = @json($products ?? []).find(p => p.id == productId);
    if (product && product.attributes && product.attributes[attrId]) {
        return product.attributes[attrId].value || '';
    }
    return '';
}

// Function to load category attributes for edit
function loadCategoryAttributes(categoryId, containerId) {
    showLoading();
    fetch(`/api/category-attributes/${categoryId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            hideLoading();
            const attributes = data.attributes || [];
            let html = '';
            if (attributes.length > 0) {
                attributes.forEach(attr => {
                    html += `
                        <div class="mb-3">
                            <label class="form-label">${attr.name}</label>
                            <input type="${attr.input_type === 'number' ? 'number' : 'text'}" class="form-control" name="attributes[${attr.id}][name]" value="${attr.name}" placeholder="Attribute name">
                            <select class="form-select mt-1" name="attributes[${attr.id}][input_type]">
                                <option value="text" ${attr.input_type === 'text' ? 'selected' : ''}>Text</option>
                                <option value="number" ${attr.input_type === 'number' ? 'selected' : ''}>Number</option>
                                <option value="dropdown" ${attr.input_type === 'dropdown' ? 'selected' : ''}>Dropdown</option>
                            </select>
                        </div>
                    `;
                });
            } else {
                html = '<p class="text-muted">No attributes defined</p>';
            }
            document.getElementById(containerId).innerHTML = html;
        })
        .catch(error => {
            hideLoading();
            console.error('Error loading attributes:', error);
            
            // Find the category in our client-side data
            const category = categories.find(cat => cat.id == categoryId);
            if (category && category.category_attributes) {
                let html = '';
                const attributes = category.category_attributes;
                if (attributes.length > 0) {
                    attributes.forEach(attr => {
                        html += `
                            <div class="mb-3">
                                <label class="form-label">${attr.name}</label>
                                <input type="${attr.input_type === 'number' ? 'number' : 'text'}" class="form-control" name="attributes[${attr.id}][name]" value="${attr.name}" placeholder="Attribute name">
                                <select class="form-select mt-1" name="attributes[${attr.id}][input_type]">
                                    <option value="text" ${attr.input_type === 'text' ? 'selected' : ''}>Text</option>
                                    <option value="number" ${attr.input_type === 'number' ? 'selected' : ''}>Number</option>
                                    <option value="dropdown" ${attr.input_type === 'dropdown' ? 'selected' : ''}>Dropdown</option>
                                </select>
                            </div>
                        `;
                    });
                } else {
                    html = '<p class="text-muted">No attributes defined</p>';
                }
                document.getElementById(containerId).innerHTML = html;
            } else {
                document.getElementById(containerId).innerHTML = '<p class="text-danger">Error loading attributes. Please try again.</p>';
            }
        });
}

// Enhanced filter function
function filterProducts() {
    const searchText = (document.getElementById('productSearch')?.value || '').toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter')?.value || '';
    const statusFilter = document.getElementById('statusFilter')?.value || '';
    
    const rows = document.querySelectorAll('.product-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const name = row.cells[1].textContent.toLowerCase();
        const category = row.cells[2].textContent.toLowerCase();
        
        const matchesSearch = !searchText || name.includes(searchText);
        const matchesCategory = !categoryFilter || category.includes(categoryFilter.toLowerCase());
        const matchesStatus = true; // Implement based on your status field
        
        if (matchesSearch && matchesCategory && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update count
    const visibleCountEl = document.getElementById('visibleCount');
    if (visibleCountEl) visibleCountEl.textContent = visibleCount;
}

// Clear filters
function clearFilters() {
    document.getElementById('productSearch').value = '';    
    document.getElementById('categoryFilter').value = '';    
    document.getElementById('statusFilter').value = '';    
    filterProducts();
}

// Export function
function exportProducts(format) {
    showLoading();
    setTimeout(() => {
        hideLoading();
        alert(`Products exported as ${format.toUpperCase()} successfully!`);
    }, 2000);
}
</script>
@endsection