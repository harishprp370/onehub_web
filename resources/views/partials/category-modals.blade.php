{{-- /resources/views/partials/category-modals.blade.php --}}
@if(in_array('categories.create', $userPermissions))
<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Add New Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/categories" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control" id="addCategoryName" required>
                                <label for="addCategoryName">Category Name *</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating">
                                <textarea name="description" class="form-control" id="addCategoryDescription" style="height: 80px;"></textarea>
                                <label for="addCategoryDescription">Description</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Category Attributes</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addCategoryAttributeField('add')">
                                <i class="fas fa-plus me-1"></i>Add Attribute
                            </button>
                        </div>
                        <div id="add-attributes-container">
                            <!-- Dynamic attributes will be added here -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i>Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- Edit Category Modals --}}
@foreach($categories as $category)
@if(in_array('categories.edit', $userPermissions))
<div class="modal fade" id="editCategoryModal{{ $category['id'] }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Category: {{ $category['name'] }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/categories/{{ $category['id'] }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control" value="{{ $category['name'] }}" required>
                                <label>Category Name *</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating">
                                <textarea name="description" class="form-control" style="height: 80px;">{{ $category['description'] }}</textarea>
                                <label>Description</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Category Attributes</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addCategoryAttributeField('edit-{{ $category['id'] }}')">
                                <i class="fas fa-plus me-1"></i>Add Attribute
                            </button>
                        </div>
                        <div id="edit-{{ $category['id'] }}-attributes-container">
                            @foreach($category['category_attributes'] as $attr)
                            <div class="row g-2 mb-2 align-items-center attribute-row">
                                <div class="col-md-5">
                                    <input type="hidden" name="attributes[{{ $attr['id'] }}][id]" value="{{ $attr['id'] }}">
                                    <input type="text" name="attributes[{{ $attr['id'] }}][name]" class="form-control" value="{{ $attr['name'] }}" placeholder="Attribute Name" required>
                                </div>
                                <div class="col-md-5">
                                    <select name="attributes[{{ $attr['id'] }}][input_type]" class="form-select">
                                        <option value="text" {{ $attr['input_type'] == 'text' ? 'selected' : '' }}>Text</option>
                                        <option value="number" {{ $attr['input_type'] == 'number' ? 'selected' : '' }}>Number</option>
                                        <option value="dropdown" {{ $attr['input_type'] == 'dropdown' ? 'selected' : '' }}>Dropdown</option>
                                    </select>
                                </div>
                                <div class="col-md-2 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.attribute-row').remove()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach