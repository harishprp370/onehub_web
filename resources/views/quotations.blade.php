{{-- filepath: /Users/harishn/Work/Solarbee/onehub_web/resources/views/quotations.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotations Management - OneHub Solar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] { display: none !important; }
        .animate-fadeIn { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .glass-effect { backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.9); }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .shadow-custom { box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
    </style>
</head>

<body class="bg-gray-50 font-sans" x-data="quotationManager()">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Quotations Management</h1>
                        <p class="text-sm text-gray-600">Manage sales quotations and proposals</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-600">Welcome, {{ $user['name'] ?? 'User' }}</span>
                    <a href="{{ route('logout') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg animate-fadeIn">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg animate-fadeIn">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Action Bar -->
        <div class="bg-white rounded-xl shadow-custom p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                    @if(in_array('quotations.create', $userPermissions))
                        <button @click="openQuotationModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                            <i class="fas fa-plus mr-2"></i>New Quotation
                        </button>
                    @endif
                    
                    <button @click="refreshQuotations()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                    
                    <button @click="exportData()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-file-export mr-2"></i>Export
                    </button>
                </div>

                <!-- Search and Filters -->
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                    <div class="relative">
                        <input type="text" x-model="searchTerm" @input="debounceSearch()" 
                               placeholder="Search quotations..." 
                               class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent w-full sm:w-64">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    
                    <button @click="showFilters = !showFilters" 
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-filter mr-2"></i>Filters
                        <i class="fas fa-chevron-down ml-2" :class="{'rotate-180': showFilters}"></i>
                    </button>
                </div>
            </div>

            <!-- Filters Panel -->
            <div x-show="showFilters" x-collapse class="mt-4 pt-4 border-t border-gray-200">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="">All Statuses</option>
                            <option value="draft" {{ $filters['status'] == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="sent" {{ $filters['status'] == 'sent' ? 'selected' : '' }}>Sent</option>
                            <option value="accepted" {{ $filters['status'] == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ $filters['status'] == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="cancelled" {{ $filters['status'] == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
                        <input type="text" name="customer_name" value="{{ $filters['customer_name'] }}" 
                               placeholder="Customer name" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] }}" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] }}" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>
                    
                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Apply Filters
                        </button>
                        <a href="{{ route('quotations') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                            Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quotations Table -->
        <div class="bg-white rounded-xl shadow-custom overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Quotations ({{ $pagination['total'] ?? 0 }} total)
                    </h2>
                    <div class="flex items-center space-x-2">
                        <label class="text-sm text-gray-600">Show:</label>
                        <select onchange="window.location.href = updateURLParameter(window.location.href, 'per_page', this.value)" 
                                class="border border-gray-300 rounded px-2 py-1 text-sm">
                            <option value="15" {{ $filters['per_page'] == 15 ? 'selected' : '' }}>15</option>
                            <option value="25" {{ $filters['per_page'] == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $filters['per_page'] == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $filters['per_page'] == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>
            </div>

            @if(count($quotations) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quotation #
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Customer
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Valid Till
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($quotations as $quotation)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-blue-600">
                                            {{ $quotation['number'] ?? '#Q-' . $quotation['id'] }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $quotation['customer_name'] ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ date('M d, Y', strtotime($quotation['date'] ?? now())) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ isset($quotation['valid_till']) ? date('M d, Y', strtotime($quotation['valid_till'])) : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            ${{ number_format($quotation['total'] ?? 0, 2) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $status = $quotation['status'] ?? 'draft';
                                            $statusColors = [
                                                'draft' => 'bg-gray-100 text-gray-800',
                                                'sent' => 'bg-blue-100 text-blue-800',
                                                'accepted' => 'bg-green-100 text-green-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                'cancelled' => 'bg-yellow-100 text-yellow-800'
                                            ];
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-2">
                                            @if(in_array('quotations.view', $userPermissions))
                                                <button @click="viewQuotation({{ json_encode($quotation) }})" 
                                                        class="text-blue-600 hover:text-blue-900 transition-colors">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            @endif
                                            
                                            @if(in_array('quotations.edit', $userPermissions))
                                                <button @click="editQuotation({{ $quotation['id'] }})" 
                                                        class="text-indigo-600 hover:text-indigo-900 transition-colors">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            @endif
                                            
                                            @if(in_array('quotations.export', $userPermissions))
                                                <a href="{{ url('/quotations/' . $quotation['id'] . '/pdf') }}" 
                                                   target="_blank"
                                                   class="text-green-600 hover:text-green-900 transition-colors">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            @endif
                                            
                                            @if(in_array('quotations.delete', $userPermissions))
                                                <button @click="deleteQuotation({{ $quotation['id'] }}, '{{ $quotation['number'] ?? '#Q-' . $quotation['id'] }}')" 
                                                        class="text-red-600 hover:text-red-900 transition-colors">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($pagination['last_page'] > 1)
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1 flex justify-between sm:hidden">
                                @if($pagination['current_page'] > 1)
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['current_page'] - 1]) }}" 
                                       class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        Previous
                                    </a>
                                @endif
                                @if($pagination['current_page'] < $pagination['last_page'])
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['current_page'] + 1]) }}" 
                                       class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        Next
                                    </a>
                                @endif
                            </div>
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700">
                                        Showing <span class="font-medium">{{ $pagination['from'] }}</span> to 
                                        <span class="font-medium">{{ $pagination['to'] }}</span> of 
                                        <span class="font-medium">{{ $pagination['total'] }}</span> results
                                    </p>
                                </div>
                                <div>
                                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                        @for($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['last_page'], $pagination['current_page'] + 2); $i++)
                                            <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" 
                                               class="relative inline-flex items-center px-4 py-2 border text-sm font-medium 
                                                      {{ $i == $pagination['current_page'] 
                                                         ? 'z-10 bg-blue-50 border-blue-500 text-blue-600' 
                                                         : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50' }}">
                                                {{ $i }}
                                            </a>
                                        @endfor
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-12">
                    <i class="fas fa-file-invoice-dollar text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No quotations found</h3>
                    <p class="text-gray-500 mb-4">Get started by creating your first quotation.</p>
                    @if(in_array('quotations.create', $userPermissions))
                        <button @click="openQuotationModal()" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                            <i class="fas fa-plus mr-2"></i>Create Quotation
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Quotation Modal -->
    <div x-show="showQuotationModal" x-cloak class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold" x-text="editingQuotation ? 'Edit Quotation' : 'New Quotation'"></h3>
                    <button @click="closeQuotationModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <form @submit.prevent="submitQuotation()" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Customer *</label>
                        <div class="relative">
                            <select x-model="quotationForm.customer_id" 
                                    @change="updateCustomerName()"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer['id'] }}">{{ $customer['name'] ?? $customer['phone'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="text" x-model="quotationForm.customer_name" 
                               placeholder="Or enter customer name" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-2 focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                        <select x-model="quotationForm.status" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
                            <option value="draft">Draft</option>
                            <option value="sent">Sent</option>
                            <option value="accepted">Accepted</option>
                            <option value="rejected">Rejected</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                        <input type="date" x-model="quotationForm.date" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Valid Till *</label>
                        <input type="date" x-model="quotationForm.valid_till" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
                    </div>
                </div>

                <!-- Quotation Items -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-md font-medium text-gray-900">Quotation Items</h4>
                        <button type="button" @click="addQuotationItem()" 
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                            <i class="fas fa-plus mr-2"></i>Add Item
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-200 rounded-lg">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tax</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Discount</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(item, index) in quotationForm.items" :key="index">
                                    <tr class="border-t border-gray-200">
                                        <td class="px-4 py-2">
                                            <select x-model="item.product_id" @change="updateItemFromProduct(index)" 
                                                    class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                                <option value="">Select Product</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product['id'] }}">{{ $product['name'] }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" x-model="item.name" placeholder="Item name" 
                                                   class="w-full border border-gray-300 rounded px-2 py-1 mt-1 text-sm" required>
                                            <input type="text" x-model="item.sku" placeholder="SKU" 
                                                   class="w-full border border-gray-300 rounded px-2 py-1 mt-1 text-sm">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="number" x-model.number="item.qty" @input="calculateItemTotal(index)" 
                                                   min="0.01" step="0.01" 
                                                   class="w-full border border-gray-300 rounded px-2 py-1 text-sm" required>
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="number" x-model.number="item.unit_price" @input="calculateItemTotal(index)" 
                                                   min="0" step="0.01" 
                                                   class="w-full border border-gray-300 rounded px-2 py-1 text-sm" required>
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="number" x-model.number="item.tax" @input="calculateItemTotal(index)" 
                                                   min="0" step="0.01" 
                                                   class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="number" x-model.number="item.discount" @input="calculateItemTotal(index)" 
                                                   min="0" step="0.01" 
                                                   class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="number" x-model.number="item.total" readonly 
                                                   class="w-full border border-gray-300 rounded px-2 py-1 text-sm bg-gray-50">
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <button type="button" @click="removeQuotationItem(index)" 
                                                    class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea x-model="quotationForm.notes" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                              placeholder="Additional notes or terms..."></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" @click="closeQuotationModal()" 
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
                            :disabled="isSubmitting">
                        <span x-show="!isSubmitting" x-text="editingQuotation ? 'Update Quotation' : 'Create Quotation'"></span>
                        <span x-show="isSubmitting">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Saving...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Quotation Modal -->
    <div x-show="showViewModal" x-cloak class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Quotation Details</h3>
                    <button @click="showViewModal = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6" x-show="viewingQuotation">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h4 class="font-medium text-gray-900">Quotation Number</h4>
                        <p class="text-gray-600" x-text="viewingQuotation?.number || 'N/A'"></p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Customer</h4>
                        <p class="text-gray-600" x-text="viewingQuotation?.customer_name || 'N/A'"></p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Date</h4>
                        <p class="text-gray-600" x-text="formatDate(viewingQuotation?.date)"></p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Valid Till</h4>
                        <p class="text-gray-600" x-text="formatDate(viewingQuotation?.valid_till)"></p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Status</h4>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full"
                              :class="getStatusClass(viewingQuotation?.status)"
                              x-text="viewingQuotation?.status ? viewingQuotation.status.charAt(0).toUpperCase() + viewingQuotation.status.slice(1) : 'N/A'"></span>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Total Amount</h4>
                        <p class="text-gray-600 text-lg font-semibold" x-text="'$' + (parseFloat(viewingQuotation?.total || 0)).toFixed(2)"></p>
                    </div>
                </div>
                
                <div x-show="viewingQuotation?.items && viewingQuotation.items.length > 0">
                    <h4 class="font-medium text-gray-900 mb-4">Items</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-200 rounded-lg">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="item in viewingQuotation?.items || []" :key="item.id">
                                    <tr class="border-t border-gray-200">
                                        <td class="px-4 py-2" x-text="item.name || 'N/A'"></td>
                                        <td class="px-4 py-2" x-text="item.sku || 'N/A'"></td>
                                        <td class="px-4 py-2" x-text="item.qty || 0"></td>
                                        <td class="px-4 py-2" x-text="'$' + (parseFloat(item.unit_price || 0)).toFixed(2)"></td>
                                        <td class="px-4 py-2" x-text="'$' + (parseFloat(item.total || 0)).toFixed(2)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div x-show="viewingQuotation?.notes" class="mt-6">
                    <h4 class="font-medium text-gray-900 mb-2">Notes</h4>
                    <p class="text-gray-600" x-text="viewingQuotation?.notes || 'No notes'"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function quotationManager() {
            return {
                showQuotationModal: false,
                showViewModal: false,
                showFilters: false,
                editingQuotation: false,
                isSubmitting: false,
                searchTerm: '',
                searchTimeout: null,
                viewingQuotation: null,
                quotationForm: {
                    id: null,
                    customer_id: '',
                    customer_name: '',
                    date: new Date().toISOString().split('T')[0],
                    valid_till: '',
                    notes: '',
                    status: 'draft',
                    items: []
                },
                
                init() {
                    // Set default valid_till to 30 days from now
                    const validTill = new Date();
                    validTill.setDate(validTill.getDate() + 30);
                    this.quotationForm.valid_till = validTill.toISOString().split('T')[0];
                },
                
                openQuotationModal() {
                    this.resetForm();
                    this.editingQuotation = false;
                    this.showQuotationModal = true;
                    this.addQuotationItem(); // Add one item by default
                },
                
                closeQuotationModal() {
                    this.showQuotationModal = false;
                    this.resetForm();
                },
                
                resetForm() {
                    this.quotationForm = {
                        id: null,
                        customer_id: '',
                        customer_name: '',
                        date: new Date().toISOString().split('T')[0],
                        valid_till: '',
                        notes: '',
                        status: 'draft',
                        items: []
                    };
                    // Set valid_till to 30 days from now
                    const validTill = new Date();
                    validTill.setDate(validTill.getDate() + 30);
                    this.quotationForm.valid_till = validTill.toISOString().split('T')[0];
                },
                
                addQuotationItem() {
                    this.quotationForm.items.push({
                        id: null,
                        product_id: '',
                        name: '',
                        sku: '',
                        qty: 1,
                        unit_price: 0,
                        tax: 0,
                        discount: 0,
                        total: 0
                    });
                },
                
                removeQuotationItem(index) {
                    this.quotationForm.items.splice(index, 1);
                },
                
                calculateItemTotal(index) {
                    const item = this.quotationForm.items[index];
                    const subtotal = (item.qty || 0) * (item.unit_price || 0);
                    item.total = subtotal + (item.tax || 0) - (item.discount || 0);
                },
                
                updateItemFromProduct(index) {
                    const item = this.quotationForm.items[index];
                    if (item.product_id) {
                        const products = @json($products);
                        const product = products.find(p => p.id == item.product_id);
                        if (product) {
                            item.name = product.name;
                            item.sku = product.brand + ' ' + product.model;
                        }
                    }
                },
                
                updateCustomerName() {
                    if (this.quotationForm.customer_id) {
                        const customers = @json($customers);
                        const customer = customers.find(c => c.id == this.quotationForm.customer_id);
                        if (customer) {
                            this.quotationForm.customer_name = customer.name || customer.phone;
                        }
                    }
                },
                
                async editQuotation(id) {
                    try {
                        const response = await fetch(`/quotations/${id}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        
                        if (response.ok) {
                            const quotation = await response.json();
                            this.quotationForm = {
                                id: quotation.id,
                                customer_id: quotation.customer_id || '',
                                customer_name: quotation.customer_name || '',
                                date: quotation.date || '',
                                valid_till: quotation.valid_till || '',
                                notes: quotation.notes || '',
                                status: quotation.status || 'draft',
                                items: quotation.items || []
                            };
                            this.editingQuotation = true;
                            this.showQuotationModal = true;
                        } else {
                            alert('Failed to load quotation details');
                        }
                    } catch (error) {
                        console.error('Error loading quotation:', error);
                        alert('Error loading quotation details');
                    }
                },
                
                viewQuotation(quotation) {
                    this.viewingQuotation = quotation;
                    this.showViewModal = true;
                },
                
                async submitQuotation() {
                    if (this.quotationForm.items.length === 0) {
                        alert('Please add at least one item to the quotation');
                        return;
                    }
                    
                    this.isSubmitting = true;
                    
                    try {
                        const url = this.editingQuotation ? `/quotations/${this.quotationForm.id}` : '/quotations';
                        const method = this.editingQuotation ? 'PUT' : 'POST';
                        
                        const formData = new FormData();
                        formData.append('_token', '{{ csrf_token() }}');
                        if (this.editingQuotation) {
                            formData.append('_method', 'PUT');
                        }
                        
                        // Add form fields
                        Object.keys(this.quotationForm).forEach(key => {
                            if (key !== 'items' && this.quotationForm[key] !== null) {
                                formData.append(key, this.quotationForm[key]);
                            }
                        });
                        
                        // Add items
                        this.quotationForm.items.forEach((item, index) => {
                            Object.keys(item).forEach(key => {
                                if (item[key] !== null) {
                                    formData.append(`items[${index}][${key}]`, item[key]);
                                }
                            });
                        });
                        
                        const response = await fetch(url, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            const errorData = await response.text();
                            console.error('Error response:', errorData);
                            alert('Failed to save quotation. Please check the form and try again.');
                        }
                    } catch (error) {
                        console.error('Error submitting quotation:', error);
                        alert('Error submitting quotation. Please try again.');
                    } finally {
                        this.isSubmitting = false;
                    }
                },
                
                deleteQuotation(id, number) {
                    if (confirm(`Are you sure you want to delete quotation ${number}?`)) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/quotations/${id}`;
                        form.innerHTML = `
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                        `;
                        document.body.appendChild(form);
                        form.submit();
                    }
                },
                
                debounceSearch() {
                    clearTimeout(this.searchTimeout);
                    this.searchTimeout = setTimeout(() => {
                        this.performSearch();
                    }, 500);
                },
                
                performSearch() {
                    const url = new URL(window.location);
                    if (this.searchTerm) {
                        url.searchParams.set('search', this.searchTerm);
                    } else {
                        url.searchParams.delete('search');
                    }
                    url.searchParams.set('page', '1');
                    window.location.href = url.toString();
                },
                
                refreshQuotations() {
                    window.location.reload();
                },
                
                exportData() {
                    // Implement export functionality
                    alert('Export functionality coming soon!');
                },
                
                formatDate(dateString) {
                    if (!dateString) return 'N/A';
                    return new Date(dateString).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                },
                
                getStatusClass(status) {
                    const statusClasses = {
                        'draft': 'bg-gray-100 text-gray-800',
                        'sent': 'bg-blue-100 text-blue-800',
                        'accepted': 'bg-green-100 text-green-800',
                        'rejected': 'bg-red-100 text-red-800',
                        'cancelled': 'bg-yellow-100 text-yellow-800'
                    };
                    return statusClasses[status] || 'bg-gray-100 text-gray-800';
                }
            }
        }
        
        function updateURLParameter(url, param, paramVal) {
            const newAdditionalURL = [];
            const tempArray = url.split("?");
            const baseURL = tempArray[0];
            const additionalURL = tempArray[1];
            let temp = "";
            
            if (additionalURL) {
                tempArray = additionalURL.split("&");
                for (let i = 0; i < tempArray.length; i++) {
                    if (tempArray[i].split('=')[0] != param) {
                        newAdditionalURL.push(tempArray[i]);
                    }
                }
            }
            
            if (paramVal) {
                newAdditionalURL.push(param + "=" + paramVal);
            }
            
            return baseURL + (newAdditionalURL.length > 0 ? "?" + newAdditionalURL.join("&") : "");
        }
    </script>
</body>
</html>