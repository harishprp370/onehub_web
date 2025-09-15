{{-- /resources/views/partials/product-modals.blade.php --}}
@if(in_array('products.view', $userPermissions))
<!-- View Product Modal -->
<div class="modal fade" id="viewProductModal{{ $product['id'] }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>Product Details: {{ $product['name'] }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Basic Information</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td class="fw-medium">Name:</td>
                                        <td>{{ $product['name'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Brand:</td>
                                        <td>{{ $product['brand'] ?: 'Not specified' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Model:</td>
                                        <td>{{ $product['model'] ?: 'Not specified' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Category:</td>
                                        <td>{{ $product['category']['name'] ?? 'Uncategorized' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Base Price:</td>
                                        <td class="fw-bold text-success">₹{{ number_format($product['base_price'] ?? 0, 2) }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Product Attributes</h6>
                            </div>
                            <div class="card-body">
                                @if(!empty($product['product_attributes']))
                                    <table class="table table-borderless table-sm">
                                        @foreach($product['product_attributes'] as $attr)
                                        <tr>
                                            <td class="fw-medium">{{ $attr['category_attribute']['name'] ?? 'Unknown' }}:</td>
                                            <td>{{ $attr['value'] ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <p class="text-muted mb-0">No attributes defined for this product.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                @if(in_array('products.edit', $userPermissions))
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product['id'] }}">
                    <i class="fas fa-edit me-1"></i>Edit Product
                </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

@if(in_array('products.edit', $userPermissions))
<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal{{ $product['id'] }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Product: {{ $product['name'] }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/products/{{ $product['id'] }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select name="category_id" class="form-select edit-product-category-select" data-product-id="{{ $product['id'] }}" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category['id'] }}" {{ $product['category_id'] == $category['id'] ? 'selected' : '' }}>
                                            {{ $category['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                <label>Category *</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control" value="{{ $product['name'] }}" required>
                                <label>Product Name *</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="brand" class="form-control" value="{{ $product['brand'] }}">
                                <label>Brand</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="model" class="form-control" value="{{ $product['model'] }}">
                                <label>Model</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" name="base_price" class="form-control" value="{{ $product['base_price'] ?? 0 }}" step="0.01" min="0" required>
                                <label>Base Price (₹) *</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h6 class="mb-3">Product Attributes</h6>
                        <div id="editProductAttributesArea{{ $product['id'] }}">
                            <!-- Attributes will be populated dynamically -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif