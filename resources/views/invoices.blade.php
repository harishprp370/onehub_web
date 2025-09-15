@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Statistics Dashboard -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Invoices</h5>
                            <h3 id="totalInvoices">{{ $statistics['total_invoices'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Paid</h5>
                            <h3 id="paidInvoices">{{ $statistics['paid_invoices'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
                            <h3 id="pendingInvoices">{{ $statistics['pending_invoices'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">Overdue</h5>
                            <h3 id="overdueInvoices">{{ $statistics['overdue_invoices'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Invoice Management</h4>
                    <div>
                        <button class="btn btn-light me-2" onclick="exportInvoices()">
                            <i class="fas fa-download"></i> Export
                        </button>
                        <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#createInvoiceModal">
                            <i class="fas fa-plus"></i> Generate Invoice
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search invoices..." value="{{ $filters['search'] }}">
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="draft" {{ $filters['status'] == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="sent" {{ $filters['status'] == 'sent' ? 'selected' : '' }}>Sent</option>
                                <option value="paid" {{ $filters['status'] == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="overdue" {{ $filters['status'] == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                <option value="cancelled" {{ $filters['status'] == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" class="form-control" id="fromDate" value="{{ $filters['from_date'] }}">
                        </div>
                        <div class="col-md-2">
                            <input type="date" class="form-control" id="toDate" value="{{ $filters['to_date'] }}">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-secondary me-2" onclick="applyFilters()">Apply Filters</button>
                            <button class="btn btn-outline-secondary" onclick="clearFilters()">Clear</button>
                        </div>
                    </div>

                    <!-- Loading Spinner -->
                    <div id="loadingSpinner" class="text-center d-none">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="invoicesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>ID</th>
                                    <th>Invoice Number</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Due Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="invoicesBody">
                                <!-- Invoices will be loaded here via AJAX -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <nav id="paginationNav" class="mt-3">
                        <!-- Pagination will be loaded here -->
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create/Edit Invoice Modal -->
<div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalLabel">Generate Invoice</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="invoiceForm">
                <div class="modal-body">
                    <input type="hidden" id="invoiceId" name="id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="customer_id" class="form-label">Customer *</label>
                            <select class="form-select" id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer['id'] }}">{{ $customer['name'] ?? $customer['phone'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="invoice_date" class="form-label">Invoice Date *</label>
                            <input type="date" class="form-control" id="invoice_date" name="invoice_date" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="due_date" class="form-label">Due Date *</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="reference_number" class="form-label">Reference Number</label>
                            <input type="text" class="form-control" id="reference_number" name="reference_number">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="invoice_type" class="form-label">Invoice Type *</label>
                            <select class="form-select" id="invoice_type" name="invoice_type" required>
                                <option value="tax_invoice">Tax Invoice</option>
                                <option value="general_invoice">General Invoice</option>
                                <option value="proforma_invoice">Proforma Invoice</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="currency" class="form-label">Currency *</label>
                            <input type="text" class="form-control" id="currency" name="currency" value="USD" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                            <input type="number" class="form-control" id="tax_rate" name="tax_rate" step="0.01" min="0" max="100">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="discount_type" class="form-label">Discount Type</label>
                            <select class="form-select" id="discount_type" name="discount_type">
                                <option value="">None</option>
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed Amount</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="discount_value" class="form-label">Discount Value</label>
                            <input type="number" class="form-control" id="discount_value" name="discount_value" step="0.01" min="0">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="shipping_cost" class="form-label">Shipping Cost</label>
                            <input type="number" class="form-control" id="shipping_cost" name="shipping_cost" step="0.01" min="0">
                        </div>
                        <div class="col-12 mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="terms_and_conditions" class="form-label">Terms & Conditions</label>
                            <textarea class="form-control" id="terms_and_conditions" name="terms_and_conditions" rows="2"></textarea>
                        </div>
                    </div>

                    <!-- Invoice Items -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Invoice Items</h6>
                        </div>
                        <div class="card-body">
                            <div id="itemsContainer">
                                <!-- Items will be added here -->
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addItem()">
                                <i class="fas fa-plus"></i> Add Item
                            </button>
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="row mt-3">
                        <div class="col-md-6 offset-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <strong>Subtotal:</strong>
                                        <span id="subtotalDisplay">$0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <strong>Tax:</strong>
                                        <span id="taxDisplay">$0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <strong>Discount:</strong>
                                        <span id="discountDisplay">$0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <strong>Shipping:</strong>
                                        <span id="shippingDisplay">$0.00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <strong>Total:</strong>
                                        <span id="totalDisplay">$0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Invoice</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Invoice Modal -->
<div class="modal fade" id="viewInvoiceModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewModalLabel">Invoice Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="invoiceDetails">
                <!-- Invoice details will be loaded here -->
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentPage = 1;
let selectedInvoices = [];

$(document).ready(function() {
    loadInvoices();
    initializeForm();
});

function initializeForm() {
    // Set default dates
    const today = new Date().toISOString().split('T')[0];
    const dueDate = new Date();
    dueDate.setDate(dueDate.getDate() + 30);
    const dueDateStr = dueDate.toISOString().split('T')[0];
    
    $('#invoice_date').val(today);
    $('#due_date').val(dueDateStr);
    
    addItem(); // Add first item
}

function loadInvoices(page = 1) {
    currentPage = page;
    $('#loadingSpinner').removeClass('d-none');
    
    const params = {
        page: page,
        per_page: 15,
        search: $('#searchInput').val(),
        status: $('#statusFilter').val(),
        from_date: $('#fromDate').val(),
        to_date: $('#toDate').val()
    };
    
    $.get('/api/invoices', params, function(data) {
        $('#loadingSpinner').addClass('d-none');
        renderInvoices(data.data || []);
        renderPagination(data);
    }).fail(function(xhr) {
        $('#loadingSpinner').addClass('d-none');
        showError('Failed to load invoices: ' + (xhr.responseJSON?.message || 'Unknown error'));
    });
}

function renderInvoices(invoices) {
    $('#invoicesBody').empty();
    invoices.forEach(function(invoice) {
        const statusBadge = getStatusBadge(invoice.status);
        const customerName = invoice.customer?.name || invoice.customer?.phone || 'N/A';
        $('#invoicesBody').append(`
            <tr>
                <td><input type="checkbox" class="invoice-checkbox" value="${invoice.id}"></td>
                <td>${invoice.id}</td>
                <td>${invoice.invoice_number}</td>
                <td>${customerName}</td>
                <td>$${parseFloat(invoice.total_amount).toFixed(2)}</td>
                <td>${statusBadge}</td>
                <td>${invoice.invoice_date}</td>
                <td>${invoice.due_date}</td>
                <td>
                    <button class="btn btn-sm btn-info me-1" onclick="viewInvoice(${invoice.id})">View</button>
                    <button class="btn btn-sm btn-warning me-1" onclick="editInvoice(${invoice.id})">Edit</button>
                    <button class="btn btn-sm btn-success me-1" onclick="markAsPaid(${invoice.id})">Mark Paid</button>
                    <button class="btn btn-sm btn-danger me-1" onclick="deleteInvoice(${invoice.id})">Delete</button>
                    <a href="/invoices/${invoice.id}/pdf" class="btn btn-sm btn-secondary" target="_blank">PDF</a>
                </td>
            </tr>
        `);
    });
}

function renderPagination(data) {
    // Implement pagination rendering similar to other modules
}

function getStatusBadge(status) {
    const badges = {
        'draft': '<span class="badge bg-secondary">Draft</span>',
        'sent': '<span class="badge bg-primary">Sent</span>',
        'paid': '<span class="badge bg-success">Paid</span>',
        'overdue': '<span class="badge bg-danger">Overdue</span>',
        'cancelled': '<span class="badge bg-dark">Cancelled</span>'
    };
    return badges[status] || '<span class="badge bg-light">Unknown</span>';
}

function applyFilters() {
    loadInvoices(1);
}

function clearFilters() {
    $('#searchInput, #statusFilter, #fromDate, #toDate').val('');
    loadInvoices(1);
}

function addItem() {
    const itemCount = $('#itemsContainer .item-row').length + 1;
    $('#itemsContainer').append(`
        <div class="item-row row mb-2">
            <div class="col-md-4">
                <select class="form-select product-select" name="items[${itemCount}][product_id]" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product['id'] }}" data-price="{{ $product['price'] ?? 0 }}">{{ $product['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control quantity-input" name="items[${itemCount}][quantity]" placeholder="Qty" step="0.01" min="0.01" required>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control unit-price-input" name="items[${itemCount}][unit_price]" placeholder="Price" step="0.01" min="0" required>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control discount-input" name="items[${itemCount}][discount_percentage]" placeholder="Discount %" step="0.01" min="0" max="100">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeItem(this)">×</button>
            </div>
        </div>
    `);
    
    // Bind events
    $('.product-select').last().change(updateItemPrice);
    $('.quantity-input, .unit-price-input, .discount-input').on('input', calculateTotals);
}

function updateItemPrice() {
    const row = $(this).closest('.item-row');
    const selectedOption = $(this).find('option:selected');
    const price = selectedOption.data('price') || 0;
    row.find('.unit-price-input').val(price);
    calculateTotals();
}

function removeItem(button) {
    $(button).closest('.item-row').remove();
    calculateTotals();
}

function calculateTotals() {
    let subtotal = 0;
    $('.item-row').each(function() {
        const qty = parseFloat($(this).find('.quantity-input').val()) || 0;
        const price = parseFloat($(this).find('.unit-price-input').val()) || 0;
        const discount = parseFloat($(this).find('.discount-input').val()) || 0;
        const lineTotal = qty * price * (1 - discount / 100);
        subtotal += lineTotal;
    });
    
    const taxRate = parseFloat($('#tax_rate').val()) || 0;
    const discountType = $('#discount_type').val();
    const discountValue = parseFloat($('#discount_value').val()) || 0;
    const shippingCost = parseFloat($('#shipping_cost').val()) || 0;
    
    let discountAmount = 0;
    if (discountType === 'percentage') {
        discountAmount = subtotal * (discountValue / 100);
    } else if (discountType === 'fixed') {
        discountAmount = discountValue;
    }
    
    const taxAmount = (subtotal - discountAmount) * (taxRate / 100);
    const total = subtotal - discountAmount + taxAmount + shippingCost;
    
    $('#subtotalDisplay').text('$' + subtotal.toFixed(2));
    $('#taxDisplay').text('$' + taxAmount.toFixed(2));
    $('#discountDisplay').text('$' + discountAmount.toFixed(2));
    $('#shippingDisplay').text('$' + shippingCost.toFixed(2));
    $('#totalDisplay').text('$' + total.toFixed(2));
}

$('#invoiceForm').on('submit', function(e) {
    e.preventDefault();
    const formData = $(this).serialize();
    const id = $('#invoiceId').val();
    const url = id ? `/api/invoices/${id}` : '/api/invoices';
    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        method: method,
        data: formData,
        success: function(response) {
            $('#createInvoiceModal').modal('hide');
            loadInvoices();
            showSuccess(response.message || 'Invoice saved successfully');
            $('#invoiceForm')[0].reset();
        },
        error: function(xhr) {
            const error = xhr.responseJSON?.message || 'Failed to save invoice';
            showError(error);
        }
    });
});

window.viewInvoice = function(id) {
    $.get(`/api/invoices/${id}`, function(invoice) {
        $('#invoiceDetails').html(`
            <p><strong>Invoice Number:</strong> ${invoice.invoice_number}</p>
            <p><strong>Customer:</strong> ${invoice.customer?.name || 'N/A'}</p>
            <p><strong>Amount:</strong> $${invoice.total_amount}</p>
            <p><strong>Status:</strong> ${getStatusBadge(invoice.status)}</p>
            <p><strong>Date:</strong> ${invoice.invoice_date}</p>
            <p><strong>Due Date:</strong> ${invoice.due_date}</p>
            <p><strong>Notes:</strong> ${invoice.notes || 'N/A'}</p>
        `);
        $('#viewInvoiceModal').modal('show');
    }).fail(function() {
        showError('Failed to load invoice details');
    });
};

window.editInvoice = function(id) {
    $.get(`/api/invoices/${id}`, function(invoice) {
        $('#invoiceId').val(invoice.id);
        $('#customer_id').val(invoice.customer_id);
        $('#invoice_date').val(invoice.invoice_date);
        $('#due_date').val(invoice.due_date);
        $('#reference_number').val(invoice.reference_number);
        $('#invoice_type').val(invoice.invoice_type);
        $('#currency').val(invoice.currency);
        $('#tax_rate').val(invoice.tax_rate);
        $('#discount_type').val(invoice.discount_type);
        $('#discount_value').val(invoice.discount_value);
        $('#shipping_cost').val(invoice.shipping_cost);
        $('#notes').val(invoice.notes);
        $('#terms_and_conditions').val(invoice.terms_and_conditions);
        
        // Load items
        $('#itemsContainer').empty();
        invoice.items.forEach(function(item, index) {
            addItem();
            const row = $('#itemsContainer .item-row').last();
            row.find('.product-select').val(item.product_id);
            row.find('.quantity-input').val(item.quantity);
            row.find('.unit-price-input').val(item.unit_price);
            row.find('.discount-input').val(item.discount_percentage);
        });
        
        calculateTotals();
        $('#modalLabel').text('Update Invoice');
        $('#createInvoiceModal').modal('show');
    }).fail(function() {
        showError('Failed to load invoice for editing');
    });
};

window.markAsPaid = function(id) {
    if (confirm('Mark this invoice as paid?')) {
        $.ajax({
            url: `/api/invoices/${id}/mark-as-paid`,
            method: 'PUT',
            success: function(response) {
                loadInvoices();
                showSuccess(response.message || 'Invoice marked as paid');
            },
            error: function(xhr) {
                showError(xhr.responseJSON?.message || 'Failed to mark as paid');
            }
        });
    }
};

window.deleteInvoice = function(id) {
    if (confirm('Are you sure you want to delete this invoice?')) {
        $.ajax({
            url: `/api/invoices/${id}`,
            method: 'DELETE',
            success: function(response) {
                loadInvoices();
                showSuccess(response.message || 'Invoice deleted successfully');
            },
            error: function(xhr) {
                showError(xhr.responseJSON?.message || 'Failed to delete invoice');
            }
        });
    }
};

function exportInvoices() {
    window.open('/api/invoices?export=pdf', '_blank');
}

function showSuccess(message) {
    // Implement toast or alert notification
    alert('Success: ' + message);
}

function showError(message) {
    // Implement toast or alert notification
    alert('Error: ' + message);
}

$('#createInvoiceModal').on('hidden.bs.modal', function() {
    $('#invoiceForm')[0].reset();
    $('#invoiceId').val('');
    $('#modalLabel').text('Generate Invoice');
    $('#itemsContainer').empty();
    addItem();
});

$('#selectAll').change(function() {
    $('.invoice-checkbox').prop('checked', $(this).prop('checked'));
});
</script>
@endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
.card { border-radius: 10px; }
.table th { font-weight: 600; }
.btn { border-radius: 5px; }
.item-row { align-items: center; }
.spinner-border { width: 3rem; height: 3rem; }
</style>
@endsection
