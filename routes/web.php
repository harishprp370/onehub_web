<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;


Route::get('/', function () {
    return view('login');
});

// Login page
Route::get('/login', function () {
    return view('login');
})->name('login');

// Handle login POST
Route::post('/login', function (Request $request) {
    $credentials = [
        'email' => $request->input('username'), // login form uses 'username' field, map to 'email'
        'password' => $request->input('password')
    ];
    $response = Http::withHeaders([
        'Accept' => 'application/json',
        'Content-Type' => 'application/json'
    ])->post('http://127.0.0.1:8001/api/login', $credentials);

    if ($response->ok() && $response->json('token')) {
        // Store token and user info in session
        $request->session()->put('api_token', $response->json('token'));
        $request->session()->put('user', $response->json('user'));
        return redirect()->intended('/dashboard');
    }
    return back()->withErrors([
        'username' => $response->json('message') ?? 'Invalid credentials.',
    ]);
});

// Logout route
Route::get('/logout', function (Request $request) {
    // Call logout API endpoint if needed
    if ($token = $request->session()->get('api_token')) {
        Http::withToken($token)->post('http://127.0.0.1:8001/api/logout');
    }
    
    // Clear session
    $request->session()->forget(['api_token', 'user']);
    return redirect('/login');
})->name('logout');

// Profile route
Route::get('/dashboard/profile', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) {
        return redirect('/login');
    }
    return view('profile', ['user' => $user]);
})->name('profile');

// Dashboard (protected)
Route::get('/dashboard', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) {
        return redirect('/login');
    }

    // Default modules if API fails
    $defaultModules = [
        ['name'=>'Products','code'=>'products'],
        ['name'=>'Inventory','code'=>'inventory'],
        ['name'=>'Customers','code'=>'customers'],
        ['name'=>'Quotations','code'=>'quotations'],
        ['name'=>'Invoices','code'=>'invoices'],
        ['name'=>'Warehouses','code'=>'warehouses'],
        ['name'=>'Settings','code'=>'settings'],
        ['name'=>'Companies','code'=>'companies'],
        ['name'=>'Roles','code'=>'roles'],
        ['name'=>'Users','code'=>'users'],
    ];

    // Fetch modules using API token
    $response = Http::withToken($request->session()->get('api_token'))
        ->get('http://127.0.0.1:8001/api/modules');

    $modules = $response->successful() ? 
        ($response->json() ?? $defaultModules) : 
        $defaultModules;

    // Default permissions if API fails
    $defaultPermissions = array_map(function($module) {
        return $module['code'].'.view';
    }, $defaultModules);

    // Try to fetch user permissions
    $permissionsResponse = Http::withToken($request->session()->get('api_token'))
        ->get('http://127.0.0.1:8001/api/permissions');
    
    if ($permissionsResponse->successful()) {
    $userPermissions = collect($permissionsResponse->json())
        ->pluck('code')
        ->toArray();
} else {
    $userPermissions = $defaultPermissions;
}

    return view('dashboard', [
        'user' => $user,
        'modules' => $modules,
        'userPermissions' => $userPermissions
    ]);
})->name('dashboard');

// Warehouses page
Route::get('/warehouses', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    $userRole = $user['role']['name'] ?? 'user';
    $userCompanyId = $user['company_id'] ?? null;
    $userCompanyName = $user['company']['name'] ?? '';

    // Permissions (should fetch from API in real app)
    $userPermissions = [
        'warehouses.view','warehouses.create','warehouses.edit','warehouses.delete'
    ];

    // Fetch companies for admin
    $companies = [];
    if ($userRole == 'admin' || $userRole == 'Super Administrator') {
        $resp = Http::withToken($token)->get('http://127.0.0.1:8001/api/companies');
        $companies = $resp->successful() ? json_list($resp) : [];
    } else {
        $companies = [ ['id'=>$userCompanyId, 'name'=>$userCompanyName] ];
    }

    // Fetch warehouses
    $params = [];
    if ($userRole != 'admin' && $userRole != 'Super Administrator' && $userCompanyId) {
        $params['company_id'] = $userCompanyId;
    }
    $resp = Http::withToken($token)->get('http://127.0.0.1:8001/api/warehouses', $params);
    $warehouses = $resp->successful() ? json_list($resp) : [];

    // Add company name and inventory count for each warehouse
    foreach ($warehouses as &$wh) {
        $wh['company_name'] = $wh['company']['name'] ?? ($companies[0]['name'] ?? '');
        
        // Get inventory count for this warehouse
        $invResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/inventory', ['warehouse_id' => $wh['id']]);
        $wh['inventory_count'] = $invResp->successful() ? count($invResp->json('data') ?? []) : 0;
    }

    return view('warehouses', [
        'user' => $user,
        'userRole' => $userRole,
        'userPermissions' => $userPermissions,
        'warehouses' => $warehouses,
        'companies' => $companies,
        'userCompanyId' => $userCompanyId,
        'userCompanyName' => $userCompanyName,
    ]);
})->name('warehouses');

// Handle warehouse CRUD operations
Route::post('/warehouses', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'name' => 'required|string|max:100',
        'location' => 'nullable|string|max:255',
        'company_id' => 'required|numeric',
        'status' => 'required|in:active,inactive'
    ]);
    
    // Send to API
    $response = Http::withToken($token)->post('http://127.0.0.1:8001/api/warehouses', $request->all());
    
    if ($response->successful()) {
        return redirect('/warehouses')->with('success', 'Warehouse created successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to create warehouse'])->withInput();
});

Route::put('/warehouses/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'name' => 'required|string|max:100',
        'location' => 'nullable|string|max:255',
        'company_id' => 'required|numeric',
        'status' => 'required|in:active,inactive'
    ]);
    
    // Send to API
    $response = Http::withToken($token)->put('http://127.0.0.1:8001/api/warehouses/'.$id, $request->all());
    
    if ($response->successful()) {
        return redirect('/warehouses')->with('success', 'Warehouse updated successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to update warehouse'])->withInput();
});

Route::delete('/warehouses/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Check if warehouse has inventory before deleting
    $invResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/inventory', ['warehouse_id' => $id]);
    $inventoryItems = $invResp->successful() ? $invResp->json('data') : [];
    
    if (count($inventoryItems) > 0) {
        return back()->withErrors(['error' => 'Cannot delete warehouse with existing inventory items. Please move or remove inventory first.']);
    }
    
    // Send to API
    $response = Http::withToken($token)->delete('http://127.0.0.1:8001/api/warehouses/'.$id);
    
    if ($response->successful()) {
        return redirect('/warehouses')->with('success', 'Warehouse deleted successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to delete warehouse']);
});

// Products page
Route::get('/products', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    // Permissions (should fetch from API in real app)
    $userPermissions = [
        'products.view','products.create','products.edit','products.delete',
        'categories.view','categories.create','categories.edit','categories.delete'
    ];

    // Fetch products with error handling
    $resp = Http::withToken($token)->get('http://127.0.0.1:8001/api/products');
    $products = [];
    if ($resp->successful()) {
        $responseData = $resp->json();
        // Handle both paginated and direct array responses
        $products = $responseData['data'] ?? $responseData ?? [];
        if (!is_array($products)) {
            $products = [];
        }
    }

    // Fetch categories with error handling
    $catResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/categories');
    $categories = [];
    if ($catResp->successful()) {
        $responseData = $catResp->json();
        // Handle both paginated and direct array responses
        $categories = $responseData['data'] ?? $responseData ?? [];
        if (!is_array($categories)) {
            $categories = [];
        }
    }

    // Fetch detailed category attributes for each category
    foreach ($categories as &$cat) {
        $attrResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/categories/'.$cat['id']);
        if ($attrResp->successful()) {
            $catData = $attrResp->json();
            // Try different possible response structures
            $cat['category_attributes'] = $catData['data']['category_attributes'] ?? 
                                         $catData['category_attributes'] ?? 
                                         $catData['attributes'] ?? [];
        } else {
            $cat['category_attributes'] = [];
        }
    }

    // Process each product to add category name and attributes
    foreach ($products as &$product) {
        // Find and attach category information
        $categoryId = $product['category_id'] ?? null;
        $category = collect($categories)->firstWhere('id', $categoryId);
        
        $product['category_name'] = $category['name'] ?? 'Unknown Category';
        $product['category_attributes'] = $category['category_attributes'] ?? [];
        
        // Initialize attributes array
        $product['attributes'] = [];
        
        // Fetch detailed product data including attributes
        if (isset($product['id'])) {
            $productResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/products/'.$product['id']);
            if ($productResp->successful()) {
                $productData = $productResp->json();
                
                // Handle different response structures
                $detailedProduct = $productData['data'] ?? $productData ?? [];
                
                // Get product attributes
                $productAttributes = $detailedProduct['attributes'] ?? [];
                if (is_array($productAttributes)) {
                    foreach ($productAttributes as $attr) {
                        $attrId = $attr['attribute_id'] ?? $attr['id'] ?? null;
                        if ($attrId) {
                            $product['attributes'][$attrId] = $attr;
                        }
                    }
                }
                
                // Update product with any additional details
                $product = array_merge($product, $detailedProduct);
            }
        }

        // Fetch inventory for this product
        $invResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/inventory', ['product_id' => $product['id'] ?? null]);
        if ($invResp->successful()) {
            $invData = $invResp->json();
            $product['inventory'] = $invData['data'] ?? $invData ?? [];
        } else {
            $product['inventory'] = [];
        }
    }

    return view('products', [
        'user' => $user,
        'userPermissions' => $userPermissions,
        'products' => $products,
        'categories' => $categories,
    ]);
})->name('products');

// Handle product CRUD operations
Route::post('/products', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|numeric',
        'brand' => 'nullable|string|max:100',
        'model' => 'nullable|string|max:100',
        'attributes' => 'nullable|array'
    ]);
    
    // Prepare data for API
    $data = [
        'name' => $request->name,
        'category_id' => $request->category_id,
        'brand' => $request->brand,
        'model' => $request->model,
    ];
    
    // Add attributes if provided
    if ($request->has('attributes') && is_array($request->attributes)) {
        $attributes = [];
        foreach ($request->attributes as $attrId => $value) {
            if (!empty($value)) {
                $attributes[] = [
                    'attribute_id' => $attrId,
                    'value' => $value
                ];
            }
        }
        $data['attributes'] = $attributes;
    }
    
    // Send to API
    $response = Http::withToken($token)->post('http://127.0.0.1:8001/api/products', $data);
    
    if ($response->successful()) {
        return redirect('/products')->with('success', 'Product created successfully');
    }
    
    $errorMessage = 'Failed to create product';
    if ($response->status() === 422) {
        $errors = $response->json('errors');
        if ($errors) {
            $errorMessage = 'Validation failed: ' . collect($errors)->flatten()->first();
        }
    } else {
        $errorMessage = $response->json('message') ?? $errorMessage;
    }
    
    return back()->withErrors(['error' => $errorMessage])->withInput();
});

Route::put('/products/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|numeric',
        'brand' => 'nullable|string|max:100',
        'model' => 'nullable|string|max:100',
        'attributes' => 'nullable|array'
    ]);
    
    // Prepare data for API
    $data = [
        'name' => $request->name,
        'category_id' => $request->category_id,
        'brand' => $request->brand,
        'model' => $request->model,
    ];
    
    // Add attributes if provided
    if ($request->has('attributes') && is_array($request->attributes)) {
        $attributes = [];
        foreach ($request->attributes as $attrId => $value) {
            $attributes[] = [
                'attribute_id' => $attrId,
                'value' => $value ?? ''
            ];
        }
        $data['attributes'] = $attributes;
    }
    
    // Send to API
    $response = Http::withToken($token)->put('http://127.0.0.1:8001/api/products/'.$id, $data);
    
    if ($response->successful()) {
        return redirect('/products')->with('success', 'Product updated successfully');
    }
    
    $errorMessage = 'Failed to update product';
    if ($response->status() === 422) {
        $errors = $response->json('errors');
        if ($errors) {
            $errorMessage = 'Validation failed: ' . collect($errors)->flatten()->first();
        }
    } else {
        $errorMessage = $response->json('message') ?? $errorMessage;
    }
    
    return back()->withErrors(['error' => $errorMessage])->withInput();
});

Route::delete('/products/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Check if product has inventory before deleting
    $invResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/inventory', ['product_id' => $id]);
    if ($invResp->successful()) {
        $inventoryData = $invResp->json();
        $inventoryItems = $inventoryData['data'] ?? $inventoryData ?? [];
        
        if (count($inventoryItems) > 0) {
            return back()->withErrors(['error' => 'Cannot delete product with existing inventory. Please remove inventory first.']);
        }
    }
    
    // Send to API
    $response = Http::withToken($token)->delete('http://127.0.0.1:8001/api/products/'.$id);
    
    if ($response->successful()) {
        return redirect('/products')->with('success', 'Product deleted successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to delete product']);
});

// Handle category CRUD operations
Route::post('/categories', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'name' => 'required|string|max:100',
        'description' => 'nullable|string|max:500',
        'attributes' => 'nullable|array',
        'attributes.*.name' => 'required|string|max:100',
        'attributes.*.input_type' => 'required|in:text,number,dropdown'
    ]);
    
    // Prepare data for API
    $data = [
        'name' => $request->name,
        'description' => $request->description,
    ];
    
    // Add attributes if provided
    if ($request->has('attributes') && is_array($request->attributes)) {
        $attributes = [];
        foreach ($request->attributes as $attr) {
            if (!empty($attr['name'])) {
                $attributes[] = [
                    'name' => $attr['name'],
                    'input_type' => $attr['input_type'] ?? 'text'
                ];
            }
        }
        $data['attributes'] = $attributes;
    }
    
    // Send to API
    $response = Http::withToken($token)->post('http://127.0.0.1:8001/api/categories', $data);
    
    if ($response->successful()) {
        return redirect('/products')->with('success', 'Category created successfully');
    }
    
    $errorMessage = 'Failed to create category';
    if ($response->status() === 422) {
        $errors = $response->json('errors');
        if ($errors) {
            $errorMessage = 'Validation failed: ' . collect($errors)->flatten()->first();
        }
    } else {
        $errorMessage = $response->json('message') ?? $errorMessage;
    }
    
    return back()->withErrors(['error' => $errorMessage])->withInput();
});

Route::put('/categories/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'name' => 'required|string|max:100',
        'description' => 'nullable|string|max:500',
        'attributes' => 'nullable|array'
    ]);
    
    // Prepare data for API
    $data = [
        'name' => $request->name,
        'description' => $request->description,
    ];
    
    // Handle attributes update
    if ($request->has('attributes') && is_array($request->attributes)) {
        $attributes = [];
        foreach ($request->attributes as $attrKey => $attr) {
            if (!empty($attr['name'])) {
                $attributeData = [
                    'name' => $attr['name'],
                    'input_type' => $attr['input_type'] ?? 'text'
                ];
                
                // If attribute key is numeric, it's an existing attribute
                if (is_numeric($attrKey)) {
                    $attributeData['id'] = $attrKey;
                }
                
                $attributes[] = $attributeData;
            }
        }
        $data['attributes'] = $attributes;
    }
    
    // Send to API
    $response = Http::withToken($token)->put('http://127.0.0.1:8001/api/categories/'.$id, $data);
    
    if ($response->successful()) {
        return redirect('/products')->with('success', 'Category updated successfully');
    }
    
    $errorMessage = 'Failed to update category';
    if ($response->status() === 422) {
        $errors = $response->json('errors');
        if ($errors) {
            $errorMessage = 'Validation failed: ' . collect($errors)->flatten()->first();
        }
    } else {
        $errorMessage = $response->json('message') ?? $errorMessage;
    }
    
    return back()->withErrors(['error' => $errorMessage])->withInput();
});

Route::delete('/categories/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Check if category has products before deleting
    $prodResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/products');
    if ($prodResp->successful()) {
        $productsData = $prodResp->json();
        $products = $productsData['data'] ?? $productsData ?? [];
        
        $categoryProducts = collect($products)->where('category_id', $id);
        if ($categoryProducts->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete category with existing products. Please move or delete products first.']);
        }
    }
    
    // Send to API
    $response = Http::withToken($token)->delete('http://127.0.0.1:8001/api/categories/'.$id);
    
    if ($response->successful()) {
        return redirect('/products')->with('success', 'Category deleted successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to delete category']);
});

// Customers Management page
Route::get('/customers', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    // Fetch permissions for visibility of company filter and actions
    $defaultPermissions = ['customers.view','customers.create','customers.edit','customers.delete','customers.create.all','customers.view.all','customers.edit.all','customers.delete.all'];
    $permResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/user/permissions');
    $userPermissions = $permResp->successful() ? ($permResp->json('data') ?? $defaultPermissions) : $defaultPermissions;

    $isMotherAdmin = ($user['role']['name'] ?? '') === 'Super Administrator' || ($user['role']['type'] ?? '') === 'mother';
    $canViewAll = in_array('customers.view.all', $userPermissions) || $isMotherAdmin;

    // Build filters
    $filters = [
        'company_id' => $request->query('company_id', ($canViewAll ? '' : ($user['company_id'] ?? ''))),
        'source'     => $request->query('source', ''),
        'status'     => $request->query('status', ''),
        'search'     => $request->query('search', ''),
        'per_page'   => (int) $request->query('per_page', 15),
        'page'       => (int) $request->query('page', 1),
    ];
    $apiParams = array_filter($filters, fn($v) => $v !== '' && $v !== null);

    // Fetch list
    $resp = Http::withToken($token)->get('http://127.0.0.1:8001/api/customers', $apiParams);
    $data = $resp->successful() ? $resp->json() : ['data' => []];

    $customers = $data['data'] ?? [];
    $pagination = [
        'current_page' => $data['current_page'] ?? 1,
        'last_page'    => $data['last_page'] ?? 1,
        'per_page'     => $data['per_page'] ?? $filters['per_page'],
        'total'        => $data['total'] ?? count($customers),
        'path'         => $data['path'] ?? url('/customers'),
    ];

    // Companies for filter/form
    $companies = [];
    if ($canViewAll) {
        $cResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/companies');
        $companies = $cResp->successful() ? json_list($cResp) : [];
    } else {
        $companies = [ ['id' => $user['company_id'] ?? null, 'name' => $user['company']['name'] ?? ''] ];
    }

    return view('customers', [
        'user'            => $user,
        'userPermissions' => $userPermissions,
        'customers'       => $customers,
        'companies'       => $companies,
        'filters'         => $filters,
        'pagination'      => $pagination,
    ]);
})->name('customers');

// Create Customer
Route::post('/customers', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'company_id' => 'required|numeric',
        'phone'      => 'required|string|max:15',
        'name'       => 'nullable|string|max:255',
        'email'      => 'nullable|email|max:255',
        'address'    => 'nullable|string',
        'state'      => 'nullable|string|max:50',
        'city'       => 'nullable|string|max:50',
        'pincode'    => 'nullable|string|max:10',
        'lead_source'=> 'nullable|string|max:50',
        'status'     => 'nullable|string|max:50',
        'notes'      => 'nullable|string',
        'system_requirements' => 'nullable|array',
        'system_requirements.*.type' => 'required_with:system_requirements|string',
        'system_requirements.*.size' => 'nullable|string',
        'system_requirements.*.details' => 'nullable|string',
    ]);

    // Forward to API
    $payload = $validated;
    $resp = Http::withToken($token)->post('http://127.0.0.1:8001/api/customers', $payload);

    if ($resp->successful()) {
        return redirect()->route('customers')->with('success', 'Customer created successfully');
    }
    $message = extractApiError($resp) ?? 'Failed to create customer';
    return back()->withErrors(['error' => $message])->withInput();
});

// Update Customer
Route::put('/customers/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'company_id' => 'nullable|numeric',
        'phone'      => 'nullable|string|max:15',
        'name'       => 'nullable|string|max:255',
        'email'      => 'nullable|email|max:255',
        'address'    => 'nullable|string',
        'state'      => 'nullable|string|max:50',
        'city'       => 'nullable|string|max:50',
        'pincode'    => 'nullable|string|max:10',
        'lead_source' => 'nullable|string|max:50',
        'status'     => 'nullable|string|max:50',
        'notes'      => 'nullable|string',
        'system_requirements' => 'nullable|array',
        'system_requirements.*.type' => 'required_with:system_requirements|string',
        'system_requirements.*.size' => 'nullable|string',
        'system_requirements.*.details' => 'nullable|string',
    ]);

    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/customers/{$id}", $validated);

    if ($resp->successful()) {
        return redirect()->route('customers')->with('success', 'Customer updated successfully');
    }
    $message = extractApiError($resp) ?? 'Failed to update customer';
    return back()->withErrors(['error' => $message])->withInput();
});

// Delete Customer
Route::delete('/customers/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->delete("http://127.0.0.1:8001/api/customers/{$id}");
    if ($resp->successful()) {
        return redirect()->route('customers')->with('success', 'Customer deleted successfully');
    }
    $message = extractApiError($resp) ?? 'Failed to delete customer';
    return back()->withErrors(['error' => $message]);
});

// Bulk-import Customers
Route::post('/customers/bulk-import', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $request->validate([
        'company_id' => 'required|numeric',
        'file'       => 'required|file|mimes:xlsx,xls,csv,txt',
    ]);

    $file = $request->file('file');
    $resp = Http::withToken($token)
        ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
        ->post('http://127.0.0.1:8001/api/customers/bulk-import', [
            'company_id' => $request->input('company_id'),
        ]);

    if ($resp->successful()) {
        $body = $resp->json();
        $msg = ($body['message'] ?? 'Imported') . " Imported: " . ($body['imported'] ?? 0) . " Failed: " . ($body['failed'] ?? 0);
        return redirect()->route('customers')->with('success', $msg);
    }
    $message = extractApiError($resp) ?? 'Bulk import failed';
    return back()->withErrors(['error' => $message]);
});

// User CRUD handlers
Route::post('/users', function (Request $request) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'password' => 'required|string|min:6',
        'role_id' => 'required|integer',
        'company_id' => 'required|integer',
    ]);

    $resp = Http::withToken($token)->post('http://127.0.0.1:8001/api/users', $validated);
    if ($resp->successful()) return redirect()->route('user-management')->with('success','User created successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to create user'])->withInput();
});



Route::put('/users/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'role_id' => 'required|integer',
        'company_id' => 'required|integer',
        'password' => 'nullable|string|min:6',
    ]);

    if (empty($validated['password'])) unset($validated['password']);

    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/users/{$id}", $validated);
    if ($resp->successful()) return redirect()->route('user-management')->with('success','User updated successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update user'])->withInput();
});

Route::delete('/users/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    $resp = Http::withToken($token)->delete("http://127.0.0.1:8001/api/users/{$id}");
    if ($resp->successful()) return redirect()->route('user-management')->with('success','User deleted successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to delete user']);
});

// User Management page
Route::get('/user-management', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    // Permissions for the page
    $userPermissions = ['users.view','users.create','users.edit','users.delete', 'roles.view', 'roles.create', 'roles.edit', 'roles.delete', 'modules.view', 'modules.create', 'modules.edit', 'modules.delete', 'permissions.view', 'permissions.create', 'permissions.edit', 'permissions.delete', 'roles.assign_permissions'];

    // Fetch users list
    $uResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/users', [
        'per_page' => $request->query('per_page', 25),
        'page' => $request->query('page', 1),
        'search' => $request->query('search', ''),
    ]);
    $usersData = $uResp->successful() ? $uResp->json() : [];
    $users = $usersData['data'] ?? ($usersData ?: []);

    // Fetch roles and companies for forms
    $rResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/roles');
    $roles = $rResp->successful() ? ($rResp->json('data') ?? $rResp->json() ?? []) : [];

    $cResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/companies');
    $companies = $cResp->successful() ? json_list($cResp) : [];

    // Fetch modules
    $mResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/modules');
    $modules = $mResp->successful() ? ($mResp->json('data') ?? $mResp->json() ?? []) : [];

    // Fetch permissions
    $pResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/permissions');
    $permissions = $pResp->successful() ? ($pResp->json('data') ?? $pResp->json() ?? []) : [];

    // Fetch role-module-permissions for the selected role
    $selectedRoleId = $request->query('role_id');
    $assignments = [];
    if ($selectedRoleId) {
        $assignResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/role-module-permissions', ['role_id' => $selectedRoleId]);
        $assignments = $assignResp->successful() ? ($assignResp->json('data') ?? $assignResp->json() ?? []) : [];
    }

    // Process assignments into a lookup array for the view
    $roleModulePermissions = [];
    foreach ($assignments as $assignment) {
        if (isset($assignment['module_id']) && isset($assignment['permission_id'])) {
            $roleModulePermissions[$assignment['module_id']][$assignment['permission_id']] = true;
        }
    }

    return view('user-management', [
        'user' => $user,
        'userPermissions' => $userPermissions,
        'users' => $users,
        'roles' => $roles,
        'companies' => $companies, 'modules' => $modules,
        'permissions' => $permissions,
        'roleModulePermissions' => $roleModulePermissions,
        'selectedRoleId' => $selectedRoleId,
        'search' => $request->query('search', ''),
    ]);
})->name('user-management');

// Roles page (fixed route)
Route::get('/roles', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $userPermissions = ['roles.view','roles.create','roles.edit','roles.delete'];

    $resp = Http::withToken($token)->get('http://127.0.0.1:8001/api/roles');
    $roles = $resp->successful() ? ($resp->json('data') ?? $resp->json() ?? []) : [];

    return view('roles', [
        'user' => $user,
        'userPermissions' => $userPermissions,
        'roles' => $roles,
        'search' => $request->query('search', ''), // Fix for undefined variable
    ]);
})->name('roles');

// Roles CRUD handlers
Route::post('/roles', function (Request $request) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $request->validate([
        'name' => 'required|string|max:100',
        'type' => 'required|in:mother,franchise,any',
    ]);

    $resp = Http::withToken($token)->post('http://127.0.0.1:8001/api/roles', $request->only('name','type'));
    if ($resp->successful()) return redirect()->route('roles')->with('success','Role created successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to create role'])->withInput();
});

Route::put('/roles/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $request->validate([
        'name' => 'required|string|max:100',
        'type' => 'required|in:mother,franchise,any',
    ]);

    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/roles/{$id}", $request->only('name','type'));
    if ($resp->successful()) return redirect()->route('roles')->with('success','Role updated successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update role'])->withInput();
});

Route::delete('/roles/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->delete("http://127.0.0.1:8001/api/roles/{$id}");
    if ($resp->successful()) return redirect()->route('roles')->with('success','Role deleted successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to delete role']);
});

// Modules management page
Route::get('/modules', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $userPermissions = ['modules.view', 'modules.create', 'modules.edit', 'modules.delete'];

    $resp = Http::withToken($token)->get('http://127.0.0.1:8001/api/modules');
    $modules = $resp->successful() ? ($resp->json('data') ?? $resp->json() ?? []) : [];

    return view('modules', [
        'user' => $user,
        'userPermissions' => $userPermissions,
        'modules' => $modules,
        'search' => $request->query('search', ''),
    ]);
})->name('modules');

// Modules CRUD handlers
Route::post('/modules', function (Request $request) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $request->validate([
        'name' => 'required|string|max:100',
        'code' => 'required|string|max:50|alpha_dash',
    ]);

    $resp = Http::withToken($token)->post('http://127.0.0.1:8001/api/modules', $request->only('name','code'));
    if ($resp->successful()) return redirect()->route('modules')->with('success','Module created successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to create module'])->withInput();
});

Route::put('/modules/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $request->validate([
        'name' => 'required|string|max:100',
        'code' => 'required|string|max:50|alpha_dash',
    ]);

    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/modules/{$id}", $request->only('name','code'));
    if ($resp->successful()) return redirect()->route('modules')->with('success','Module updated successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update module'])->withInput();
});

Route::delete('/modules/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->delete("http://127.0.0.1:8001/api/modules/{$id}");
    if ($resp->successful()) return redirect()->route('modules')->with('success','Module deleted successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to delete module']);
});

// Permissions management page
Route::get('/permissions', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $userPermissions = ['permissions.view', 'permissions.create', 'permissions.edit', 'permissions.delete'];

    $resp = Http::withToken($token)->get('http://127.0.0.1:8001/api/permissions');
    $permissions = $resp->successful() ? ($resp->json('data') ?? $resp->json() ?? []) : [];

    return view('permissions', [
        'user' => $user,
        'userPermissions' => $userPermissions,
        'permissions' => $permissions,
        'search' => $request->query('search', ''),
    ]);
})->name('permissions');

// Permissions CRUD handlers
Route::post('/permissions', function (Request $request) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $request->validate([
        'name' => 'required|string|max:100',
        'code' => 'required|string|max:50|alpha_dash',
    ]);

    $resp = Http::withToken($token)->post('http://127.0.0.1:8001/api/permissions', $request->only('name','code'));
    if ($resp->successful()) return redirect()->route('permissions')->with('success','Permission created successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to create permission'])->withInput();
});

Route::put('/permissions/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $request->validate([
        'name' => 'required|string|max:100',
        'code' => 'required|string|max:50|alpha_dash',
    ]);

    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/permissions/{$id}", $request->only('name','code'));
    if ($resp->successful()) return redirect()->route('permissions')->with('success','Permission updated successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update permission'])->withInput();
});

Route::delete('/permissions/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->delete("http://127.0.0.1:8001/api/permissions/{$id}");
    if ($resp->successful()) return redirect()->route('permissions')->with('success','Permission deleted successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to delete permission']);
});

// Role-Module-Permissions management page
Route::get('/role-permissions', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $userPermissions = ['roles.edit', 'modules.view', 'permissions.view'];

    // Fetch roles
    $roleResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/roles');
    $roles = $roleResp->successful() ? ($roleResp->json('data') ?? $roleResp->json() ?? []) : [];

    // Fetch modules
    $moduleResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/modules');
    $modules = $moduleResp->successful() ? ($moduleResp->json('data') ?? $moduleResp->json() ?? []) : [];

    // Fetch permissions
    $permResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/permissions');
    $permissions = $permResp->successful() ? ($permResp->json('data') ?? $permResp->json() ?? []) : [];

    // Fetch existing role-module-permissions assignments
    $selectedRoleId = $request->query('role_id', null);
    $queryParams = [];
    
    if ($selectedRoleId) {
        $queryParams['role_id'] = $selectedRoleId;
    }

    $assignResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/role-module-permissions', $queryParams);
    $assignments = $assignResp->successful() ? ($assignResp->json('data') ?? $assignResp->json() ?? []) : [];

    return view('role-permissions', [
        'user' => $user,
        'userPermissions' => $userPermissions,
        'roles' => $roles,
        'modules' => $modules,
        'permissions' => $permissions,
        'assignments' => $assignments,
        'selectedRoleId' => $selectedRoleId,
    ]);
})->name('role-permissions');

// Role-Module-Permissions CRUD handlers
Route::post('/role-permissions', function (Request $request) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $request->validate([
        'role_id' => 'required|integer',
        'module_id' => 'required|integer',
        'permission_id' => 'required|integer',
    ]);

    $resp = Http::withToken($token)->post('http://127.0.0.1:8001/api/role-module-permissions', 
        $request->only('role_id', 'module_id', 'permission_id'));
        
    if ($resp->successful()) {
        return redirect()->route('role-permissions', ['role_id' => $request->role_id])->with('success', 'Permission assigned successfully');
    }
    
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to assign permission'])->withInput();
});

Route::delete('/role-permissions/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $roleId = $request->query('role_id');
    $resp = Http::withToken($token)->delete("http://127.0.0.1:8001/api/role-module-permissions/{$id}");
    
    if ($resp->successful()) {
        return redirect()->route('role-permissions', ['role_id' => $roleId])->with('success', 'Permission removed successfully');
    }
    
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to remove permission']);
});

Route::post('/role-permissions/bulk-update', function (Request $request) {
    $user = $request->session()->get('user'); if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'role_id' => 'required|integer',
        'assignments' => 'nullable|array',
    ]);

    $payload = [
        'role_id' => $validated['role_id'],
        'assignments' => $validated['assignments'] ?? [],
    ];

    $resp = Http::withToken($token)->post("http://127.0.0.1:8001/api/role-module-permissions/bulk-update", $payload);

    if ($resp->successful()) return redirect()->route('user-management', ['role_id' => $validated['role_id']])->with('success', 'Permissions updated successfully');
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update permissions'])->withInput();
});
// Inventory Management page - Extended with CRUD operations
Route::get('/inventory', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    $userRole = $user['role']['name'] ?? 'user';
    $userCompanyId = $user['company_id'] ?? null;
    $userCompanyName = $user['company']['name'] ?? '';

    // Debug session and token
Log::info('Inventory page accessed', [
    'user_id' => $user['id'] ?? 'unknown',
    'token_exists' => !empty($token),
    'token_length' => $token ? strlen($token) : 0,
    'user_role' => $userRole,
]);


    // Permissions (should fetch from API in real app)
    $userPermissions = [
        'inventory.view','inventory.create','inventory.edit','inventory.delete',
        'inventory.add', 'inventory.update', 'inventory.receive', 'inventory.dispatch'
    ];

    // Fetch companies for admin
    $companies = [];
    if ($userRole == 'admin' || $userRole == 'Super Administrator' || (($user['role']['type'] ?? '') === 'mother')) {
        $resp = Http::withToken($token)->get('http://127.0.0.1:8001/api/companies');
        $companies = $resp->successful() ? json_list($resp) : [];
    } else {
        $companies = [ ['id'=>$userCompanyId, 'name'=>$userCompanyName] ];
    }

    // Build inventory filter params from request
    $filters = [
        'category_id' => $request->query('category_id', ''),
        'warehouse_id' => $request->query('warehouse_id', ''),
        'search' => $request->query('search', ''),
        'per_page' => $request->query('per_page', 25),
        'page' => $request->query('page', 1),
    ];
    
    // Add company_id filter if not admin
    $apiParams = array_filter($filters, function($value) {
        return $value !== '';
    });
    
    if ($userRole != 'admin' && $userCompanyId) {
        $apiParams['company_id'] = $userCompanyId;
    }
    
    // Debug the API request URL
    $apiUrl = 'http://127.0.0.1:8001/api/inventory';
    
    Log::info('Making inventory API request', [
        'url' => $apiUrl,
        'params' => $apiParams,
        'token' => $token ? 'exists' : 'missing'
    ]);
    
    // Fetch inventory items with filters
    $inventoryResp = Http::withToken($token)->get($apiUrl, $apiParams);
    
    // Store API response for debugging
    $rawApiResponse = $inventoryResp->body();
    $statusCode = $inventoryResp->status();
    
    Log::info('Inventory API response', [
        'status' => $statusCode,
        'success' => $inventoryResp->successful(),
        'response_length' => strlen($rawApiResponse)
    ]);
    
    $inventoryData = $inventoryResp->successful() ? $inventoryResp->json() : ['data' => []];
    
    // Extract inventory items and pagination data
    $inventory = $inventoryData['data'] ?? [];
    $pagination = [
        'current_page' => $inventoryData['current_page'] ?? 1,
        'last_page' => $inventoryData['last_page'] ?? 1,
        'per_page' => $inventoryData['per_page'] ?? 25,
        'total' => $inventoryData['total'] ?? count($inventory)
    ];
    
    // Fetch categories and warehouses for filters
    $catResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/categories');
    $categories = $catResp->successful() ? json_list($catResp) : [];
    
    $whResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/warehouses');
    $warehouses = $whResp->successful() ? json_list($whResp) : [];

    Log::info('Inventory page data loaded', [
        'inventory_count' => count($inventory),
        'categories_count' => count($categories),
        'warehouses_count' => count($warehouses)
    ]);

    return view('inventory', [
        'user' => $user,
        'userRole' => $userRole,
        'userPermissions' => $userPermissions,
        'inventory' => $inventory,
        'pagination' => $pagination,
        'companies' => $companies,
        'categories' => $categories,
        'warehouses' => $warehouses,
        'filters' => $filters,
        'userCompanyId' => $userCompanyId,
        'userCompanyName' => $userCompanyName,
        'debugInfo' => [
            'apiUrl' => $apiUrl,
            'apiParams' => $apiParams,
            'statusCode' => $statusCode,
            'rawResponse' => substr($rawApiResponse, 0, 1000) // First 1000 chars for debugging
        ]
    ]);
})->name('inventory');

// Handle inventory item CRUD operations
Route::post('/inventory', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'product_id' => 'required|numeric',
        'warehouse_id' => 'required|numeric',
        'barcode_type' => 'required|in:manufacturer,generated'
    ]);
    
    // Send to API
    $response = Http::withToken($token)->post('http://127.0.0.1:8001/api/inventory', $request->all());
    
    if ($response->successful()) {
        return redirect('/inventory')->with('success', 'Inventory item created successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to create inventory item'])->withInput();
});

Route::put('/inventory/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Send to API
    $response = Http::withToken($token)->put('http://127.0.0.1:8001/api/inventory/'.$id, $request->all());
    
    if ($response->successful()) {
        return redirect('/inventory')->with('success', 'Inventory item updated successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to update inventory item'])->withInput();
});

Route::delete('/inventory/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Send to API
    $response = Http::withToken($token)->delete('http://127.0.0.1:8001/api/inventory/'.$id);
    
    if ($response->successful()) {
        return redirect('/inventory')->with('success', 'Inventory item deleted successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to delete inventory item']);
});

// Handle inventory receive operation
Route::post('/inventory/receive', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'inventory_id' => 'required|numeric',
        'quantity' => 'required|numeric|min:1',
        'barcodes' => 'nullable|array',
        'common_barcode' => 'nullable|string'
    ]);
    
    // Send to API
    $response = Http::withToken($token)->post('http://127.0.0.1:8001/api/inventory/receive', $request->all());
    
    if ($response->successful()) {
        return redirect('/inventory')->with('success', 'Stock received successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to receive stock'])->withInput();
});

// Handle inventory dispatch operation
Route::post('/inventory/dispatch', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'inventory_id' => 'required|numeric',
        'quantity' => 'required|numeric|min:1',
        'notes' => 'nullable|string'
    ]);
    
    // Send to API
    $response = Http::withToken($token)->post('http://127.0.0.1:8001/api/inventory/dispatch', $request->all());
    
    if ($response->successful()) {
        return redirect('/inventory')->with('success', 'Stock dispatched successfully');
    }
    
    return back()->withErrors(['error' => $response->json('message') ?? 'Failed to dispatch stock'])->withInput();
});

// Handle inventory scan operation
Route::post('/inventory/scan', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Validate
    $request->validate([
        'inventory_id' => 'required|numeric',
        'barcode_value' => 'required|string'
    ]);
    
    // For now, just return back with success (since we're handling this client-side)
    return back()->with('success', 'Barcode scanned successfully');
});

// Settings Management Routes
Route::get('/settings', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    
    return view('settings.index', [
        'user' => $user,
        'userPermissions' => ['settings.view', 'settings.edit']
    ]);
})->name('settings');

// Company Settings
Route::get('/settings/company', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Fetch company data
    $companyId = $user['company_id'] ?? null;
    $company = [];
    
    if ($companyId) {
        $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/companies/{$companyId}");
        $company = $resp->successful() ? ($resp->json('data') ?? $resp->json() ?? []) : [];
    }
    
    return view('settings.company', [
        'user' => $user,
        'company' => $company,
        'userPermissions' => ['settings.view', 'settings.edit', 'company.edit']
    ]);
})->name('settings.company');

Route::put('/settings/company/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:mother,franchise',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
        'city' => 'nullable|string|max:100',
        'state' => 'nullable|string|max:100',
        'country' => 'nullable|string|max:100',
        'pincode' => 'nullable|string|max:10',
        'website' => 'nullable|url|max:255',
        'registration_number' => 'nullable|string|max:100',
        'tax_number' => 'nullable|string|max:100',
    ]);
    
    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/companies/{$id}", $validated);
    
    if ($resp->successful()) {
        return redirect()->route('settings.company')->with('success', 'Company settings updated successfully');
    }
    
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update company settings'])->withInput();
});

// User Preferences
Route::get('/settings/preferences', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Fetch user preferences
    $preferences = [];
    $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/user/preferences");
    if ($resp->successful()) {
        $preferences = $resp->json('data') ?? $resp->json() ?? [];
    }
    
    return view('settings.preferences', [
        'user' => $user,
        'preferences' => $preferences,
        'userPermissions' => ['settings.view', 'settings.edit']
    ]);
})->name('settings.preferences');

Route::post('/settings/preferences', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $validated = $request->validate([
        'theme' => 'nullable|in:light,dark,auto',
        'language' => 'nullable|string|max:10',
        'timezone' => 'nullable|string|max:50',
        'date_format' => 'nullable|string|max:20',
        'currency' => 'nullable|string|max:10',
        'notifications_email' => 'nullable|boolean',
        'notifications_sms' => 'nullable|boolean',
        'notifications_push' => 'nullable|boolean',
    ]);
    
    $resp = Http::withToken($token)->post("http://127.0.0.1:8001/api/user/preferences", $validated);
    
    if ($resp->successful()) {
        return redirect()->route('settings.preferences')->with('success', 'Preferences updated successfully');
    }
    
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update preferences'])->withInput();
});

// System Settings (Admin only)
Route::get('/settings/system', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $userRole = $user['role']['name'] ?? 'user';
    $isSuperAdmin = $userRole === 'Super Administrator' || ($user['role']['type'] ?? '') === 'mother';
    
    if (!$isSuperAdmin) {
        return redirect('/settings')->withErrors(['error' => 'Access denied. Admin privileges required.']);
    }
    
    // Fetch system settings
    $settings = [];
    $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/system/settings");
    if ($resp->successful()) {
        $settings = $resp->json('data') ?? $resp->json() ?? [];
    }
    
    return view('settings.system', [
        'user' => $user,
        'settings' => $settings,
        'userPermissions' => ['settings.view', 'settings.edit', 'system.admin']
    ]);
})->name('settings.system');

Route::post('/settings/system', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $userRole = $user['role']['name'] ?? 'user';
    $isSuperAdmin = $userRole === 'Super Administrator' || ($user['role']['type'] ?? '') === 'mother';
    
    if (!$isSuperAdmin) {
        return response()->json(['error' => 'Access denied'], 403);
    }
    
    $validated = $request->validate([
        'app_name' => 'nullable|string|max:255',
        'app_version' => 'nullable|string|max:50',
        'maintenance_mode' => 'nullable|boolean',
        'backup_frequency' => 'nullable|in:daily,weekly,monthly',
        'max_file_size' => 'nullable|integer|min:1',
        'session_timeout' => 'nullable|integer|min:5',
        'password_policy' => 'nullable|array',
        'email_settings' => 'nullable|array',
        'sms_settings' => 'nullable|array',
    ]);
    
    $resp = Http::withToken($token)->post("http://127.0.0.1:8001/api/system/settings", $validated);
    
    if ($resp->successful()) {
        return redirect()->route('settings.system')->with('success', 'System settings updated successfully');
    }
    
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update system settings'])->withInput();
});

// Security Settings
Route::get('/settings/security', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    // Fetch security logs and settings
    $securityData = [];
    $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/user/security");
    if ($resp->successful()) {
        $securityData = $resp->json('data') ?? $resp->json() ?? [];
    }
    
    return view('settings.security', [
        'user' => $user,
        'securityData' => $securityData,
        'userPermissions' => ['settings.view', 'settings.edit', 'security.manage']
    ]);
})->name('settings.security');

Route::post('/settings/security/password', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $validated = $request->validate([
        'current_password' => 'required|string',
        'new_password' => 'required|string|min:8|confirmed',
        'new_password_confirmation' => 'required|string',
    ]);
    
    $resp = Http::withToken($token)->post("http://127.0.0.1:8001/api/user/change-password", [
        'current_password' => $validated['current_password'],
        'new_password' => $validated['new_password'],
        'new_password_confirmation' => $validated['new_password_confirmation'],
    ]);
    
    if ($resp->successful()) {
        return redirect()->route('settings.security')->with('success', 'Password changed successfully');
    }
    
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to change password'])->withInput();
});

Route::post('/settings/security/2fa', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $action = $request->input('action'); // enable, disable, verify
    
    $resp = Http::withToken($token)->post("http://127.0.0.1:8001/api/user/2fa", [
        'action' => $action,
        'code' => $request->input('code'),
    ]);
    
    if ($resp->successful()) {
        $message = $action === 'enable' ? 'Two-factor authentication enabled' : 
                  ($action === 'disable' ? 'Two-factor authentication disabled' : 'Code verified');
        return redirect()->route('settings.security')->with('success', $message);
    }
    
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to update 2FA settings']);
});

// Backup & Export
Route::get('/settings/backup', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $userRole = $user['role']['name'] ?? 'user';
    $isSuperAdmin = $userRole === 'Super Administrator' || ($user['role']['type'] ?? '') === 'mother';
    
    // Fetch backup history
    $backups = [];
    if ($isSuperAdmin) {
        $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/system/backups");
        $backups = $resp->successful() ? ($resp->json('data') ?? $resp->json() ?? []) : [];
    }
    
    return view('settings.backup', [
        'user' => $user,
        'backups' => $backups,
        'isSuperAdmin' => $isSuperAdmin,
        'userPermissions' => ['settings.view', 'backup.create', 'backup.download']
    ]);
})->name('settings.backup');

Route::post('/settings/backup/create', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $userRole = $user['role']['name'] ?? 'user';
    $isSuperAdmin = $userRole === 'Super Administrator' || ($user['role']['type'] ?? '') === 'mother';
    
    if (!$isSuperAdmin) {
        return response()->json(['error' => 'Access denied'], 403);
    }
    
    $validated = $request->validate([
        'type' => 'required|in:full,data,structure',
        'include_files' => 'nullable|boolean',
    ]);
    
    $resp = Http::withToken($token)->post("http://127.0.0.1:8001/api/system/backups", $validated);
    
    if ($resp->successful()) {
        return redirect()->route('settings.backup')->with('success', 'Backup created successfully');
    }
    
    return back()->withErrors(['error' => extractApiError($resp) ?? 'Failed to create backup']);
});

Route::get('/settings/backup/{id}/download', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    
    $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/system/backups/{$id}/download");
    
    if ($resp->successful()) {
        $filename = "backup_{$id}_" . date('Y-m-d') . ".sql";
        return response($resp->body())
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
    
    return back()->withErrors(['error' => 'Failed to download backup']);
});

// Helper functions available to routes and views
if (!function_exists('getModuleIcon')) {
    function getModuleIcon($moduleCode) {
        $icons = [
            'products' => 'box-open',
            'inventory' => 'warehouse',
            'customers' => 'users',
            'quotations' => 'file-invoice-dollar',
            'invoices' => 'file-invoice',
            'warehouses' => 'building',
            'categories' => 'tags',
            'companies' => 'building',
            'roles' => 'user-tag',
            'users' => 'user-friends',
            'hrm' => 'user-tie',
            'site_inspection' => 'search-location',
            'transportation' => 'truck',
            'subscriptions' => 'credit-card',
            'billing' => 'receipt',
            'reports' => 'chart-bar',
            'settings' => 'cog'
        ];
        
        return $icons[$moduleCode] ?? 'puzzle-piece';
    }
}

if (!function_exists('getModuleDescription')) {
    function getModuleDescription($moduleCode) {
        $descriptions = [
            'products' => 'Manage product catalog including solar panels, inverters, and accessories.',
            'inventory' => 'Track inventory levels, receive and dispatch items across warehouses.',
            'customers' => 'Manage customer information and relationship data.',
            'quotations' => 'Create and manage sales quotations for customers.',
            'invoices' => 'Generate and track invoices for completed sales.',
            'warehouses' => 'Manage warehouse locations and inventory distribution.',
            'categories' => 'Organize products into categories with custom attributes.',
            'companies' => 'Manage company information for mother company and franchises.',
            'roles' => 'Define user roles and permission sets.',
            'users' => 'Manage user accounts and access control.',
            'hrm' => 'Human resource management including employee records and payroll.',
            'site_inspection' => 'Manage site surveys and technical assessments.',
            'transportation' => 'Track deliveries and logistics operations.',
            'subscriptions' => 'Manage software subscriptions and licensing.',
            'billing' => 'Handle software billing and payment processing.',
            'reports' => 'Generate business intelligence and analytics reports.',
            'settings' => 'Configure system settings and preferences.'
        ];
        
        return $descriptions[$moduleCode] ?? 'Access and manage system functionality.';
    }
}

if (!function_exists('getUserAccessibleModules')) {
    function getUserAccessibleModules($userPermissions, $modules) {
        $accessibleModules = [];
        
        foreach ($modules as $module) {
            $moduleCode = $module['code'] ?? $module->code ?? '';
            if (in_array($moduleCode . '.view', $userPermissions)) {
                $accessibleModules[] = $module;
            }
        }
        
        return $accessibleModules;
    }
}

// Small helper to extract a readable API error
if (!function_exists('extractApiError')) {
    function extractApiError($response) {
        try {
            if (method_exists($response, 'json')) {
                $j = $response->json();
                if (isset($j['message']) && is_string($j['message'])) return $j['message'];
                if (isset($j['errors']) && is_array($j['errors'])) return collect($j['errors'])->flatten()->first();
            }
            return null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}

// Normalize API list responses (handles both paginated and plain arrays)
if (!function_exists('json_list')) {
    function json_list($response) {
        try {
            $json = method_exists($response, 'json') ? $response->json() : [];
            // Prefer paginated 'data' if present
            $list = $json['data'] ?? $json ?? [];
            // Sometimes nested again (rare), fallback
            if (is_array($list) && isset($list['data']) && is_array($list['data'])) {
                $list = $list['data'];
            }
            return is_array($list) ? $list : [];
        } catch (\Throwable $e) {
            return [];
        }
    }
}

// Quotations Management page
Route::get('/quotations', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    $userRole = $user['role']['name'] ?? 'user';
    $userCompanyId = $user['company_id'] ?? null;

    // Permissions
    $userPermissions = [
        'quotations.view','quotations.create','quotations.edit','quotations.delete',
        'quotations.send','quotations.convert','quotations.export'
    ];

    // Build filters for API
    $filters = [
        'status' => $request->query('status', ''),
        'customer_name' => $request->query('customer_name', ''),
        'date_from' => $request->query('date_from', ''),
        'date_to' => $request->query('date_to', ''),
        'search' => $request->query('search', ''),
        'sort_by' => $request->query('sort_by', 'date'),
        'sort_dir' => $request->query('sort_dir', 'desc'),
        'per_page' => $request->query('per_page', 15),
        'page' => $request->query('page', 1),
    ];

    $apiParams = array_filter($filters, fn($v) => $v !== '' && $v !== null);

    // Fetch quotations
    $quotationsResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/quotations', $apiParams);
    
    Log::info('Quotations API Response', [
        'status' => $quotationsResp->status(),
        'success' => $quotationsResp->successful(),
        'url' => 'http://127.0.0.1:8001/api/quotations',
        'params' => $apiParams
    ]);

    $quotationsData = $quotationsResp->successful() ? $quotationsResp->json() : ['data' => []];
    $quotations = $quotationsData['data'] ?? [];
    
    $pagination = [
        'current_page' => $quotationsData['current_page'] ?? 1,
        'last_page' => $quotationsData['last_page'] ?? 1,
        'per_page' => $quotationsData['per_page'] ?? 15,
        'total' => $quotationsData['total'] ?? count($quotations),
        'from' => $quotationsData['from'] ?? 0,
        'to' => $quotationsData['to'] ?? count($quotations)
    ];

    // Fetch customers for dropdown
    $customersResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/customers', ['per_page' => 100]);
    $customers = $customersResp->successful() ? json_list($customersResp) : [];

    // Fetch products for quotation items
    $productsResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/products', ['per_page' => 100]);
    $products = $productsResp->successful() ? json_list($productsResp) : [];

    return view('quotations', [
        'user' => $user,
        'userRole' => $userRole,
        'userPermissions' => $userPermissions,
        'quotations' => $quotations,
        'pagination' => $pagination,
        'customers' => $customers,
        'products' => $products,
        'filters' => $filters,
        'userCompanyId' => $userCompanyId,
    ]);
})->name('quotations');

// Create Quotation
Route::post('/quotations', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'customer_id' => 'nullable|integer',
        'customer_name' => 'required|string|max:255',
        'date' => 'required|date',
        'valid_till' => 'required|date|after:date',
        'notes' => 'nullable|string',
        'status' => 'required|in:draft,sent,accepted,rejected,cancelled',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'nullable|integer',
        'items.*.name' => 'required|string',
        'items.*.sku' => 'nullable|string',
        'items.*.qty' => 'required|numeric|min:0.01',
        'items.*.unit_price' => 'required|numeric|min:0',
        'items.*.tax' => 'nullable|numeric|min:0',
        'items.*.discount' => 'nullable|numeric|min:0',
        'items.*.total' => 'required|numeric|min:0',
    ]);

    // Calculate totals
    $subtotal = collect($validated['items'])->sum(fn($item) => $item['qty'] * $item['unit_price']);
    $totalTax = collect($validated['items'])->sum('tax');
    $totalDiscount = collect($validated['items'])->sum('discount');
    $total = collect($validated['items'])->sum('total');

    $payload = array_merge($validated, [
        'subtotal' => $subtotal,
        'tax' => $totalTax,
        'discount' => $totalDiscount,
        'total' => $total,
    ]);

    $resp = Http::withToken($token)->post('http://127.0.0.1:8001/api/quotations', $payload);

    if ($resp->successful()) {
        return redirect()->route('quotations')->with('success', 'Quotation created successfully');
    }

    $message = extractApiError($resp) ?? 'Failed to create quotation';
    return back()->withErrors(['error' => $message])->withInput();
});

// Update Quotation
Route::put('/quotations/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'customer_id' => 'nullable|integer',
        'customer_name' => 'required|string|max:255',
        'date' => 'required|date',
        'valid_till' => 'required|date|after:date',
        'notes' => 'nullable|string',
        'status' => 'required|in:draft,sent,accepted,rejected,cancelled',
        'items' => 'required|array|min:1',
        'items.*.id' => 'nullable|integer',
        'items.*.product_id' => 'nullable|integer',
        'items.*.name' => 'required|string',
        'items.*.sku' => 'nullable|string',
        'items.*.qty' => 'required|numeric|min:0.01',
        'items.*.unit_price' => 'required|numeric|min:0',
        'items.*.tax' => 'nullable|numeric|min:0',
        'items.*.discount' => 'nullable|numeric|min:0',
        'items.*.total' => 'required|numeric|min:0',
    ]);

    // Calculate totals
    $subtotal = collect($validated['items'])->sum(fn($item) => $item['qty'] * $item['unit_price']);
    $totalTax = collect($validated['items'])->sum('tax');
    $totalDiscount = collect($validated['items'])->sum('discount');
    $total = collect($validated['items'])->sum('total');

    $payload = array_merge($validated, [
        'subtotal' => $subtotal,
        'tax' => $totalTax,
        'discount' => $totalDiscount,
        'total' => $total,
    ]);

    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/quotations/{$id}", $payload);

    if ($resp->successful()) {
        return redirect()->route('quotations')->with('success', 'Quotation updated successfully');
    }

    $message = extractApiError($resp) ?? 'Failed to update quotation';
    return back()->withErrors(['error' => $message])->withInput();
});

// Delete/Hide Quotation
Route::delete('/quotations/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $action = $request->query('action', 'soft'); // soft, hide, force
    $queryParams = [];
    
    if ($action === 'hide') {
        $queryParams['hide'] = 'true';
    } elseif ($action === 'force') {
        $queryParams['force'] = 'true';
    }

    $resp = Http::withToken($token)->delete("http://127.0.0.1:8001/api/quotations/{$id}", $queryParams);

    if ($resp->successful()) {
        $actionText = $action === 'hide' ? 'hidden' : ($action === 'force' ? 'permanently deleted' : 'deleted');
        return redirect()->route('quotations')->with('success', "Quotation {$actionText} successfully");
    }

    $message = extractApiError($resp) ?? 'Failed to delete quotation';
    return back()->withErrors(['error' => $message]);
});

// Export Quotation as PDF
Route::get('/quotations/{id}/pdf', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $stream = $request->query('stream', '0');
    $queryParams = $stream === '1' ? ['stream' => '1'] : [];

    $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/quotations/{$id}/pdf", $queryParams);

    if ($resp->successful()) {
        $filename = "quotation_{$id}.pdf";
        $disposition = $stream === '1' ? 'inline' : 'attachment';
        
        return response($resp->body())
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "{$disposition}; filename=\"{$filename}\"");
    }

    return back()->withErrors(['error' => 'Failed to generate PDF']);
});

// Get Quotation details for editing
Route::get('/quotations/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/quotations/{$id}");

    if ($resp->successful()) {
        return response()->json($resp->json());
    }

    return response()->json(['error' => 'Quotation not found'], 404);
});

// Invoices Management page
Route::get('/invoices', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');
    $userRole = $user['role']['name'] ?? 'user';
    $userCompanyId = $user['company_id'] ?? null;

    // Permissions
    $userPermissions = [
        'invoices.view','invoices.create','invoices.edit','invoices.delete',
        'invoices.export','invoices.mark_paid'
    ];

    // Build filters for API
    $filters = [
        'search' => $request->query('search', ''),
        'status' => $request->query('status', ''),
        'from_date' => $request->query('from_date', ''),
        'to_date' => $request->query('to_date', ''),
        'customer_id' => $request->query('customer_id', ''),
        'sort_by' => $request->query('sort_by', 'created_at'),
        'sort_order' => $request->query('sort_order', 'desc'),
        'per_page' => $request->query('per_page', 15),
        'page' => $request->query('page', 1),
    ];

    $apiParams = array_filter($filters, fn($v) => $v !== '' && $v !== null);

    // Fetch invoices
    $invoicesResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/invoices', $apiParams);
    
    Log::info('Invoices API Response', [
        'status' => $invoicesResp->status(),
        'success' => $invoicesResp->successful(),
        'url' => 'http://127.0.0.1:8001/api/invoices',
        'params' => $apiParams
    ]);

    $invoicesData = $invoicesResp->successful() ? $invoicesResp->json() : ['data' => []];
    $invoices = $invoicesData['data'] ?? [];
    
    $pagination = [
        'current_page' => $invoicesData['current_page'] ?? 1,
        'last_page' => $invoicesData['last_page'] ?? 1,
        'per_page' => $invoicesData['per_page'] ?? 15,
        'total' => $invoicesData['total'] ?? count($invoices),
        'from' => $invoicesData['from'] ?? 0,
        'to' => $invoicesData['to'] ?? count($invoices)
    ];

    // Fetch customers for dropdown
    $customersResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/customers', ['per_page' => 100]);
    $customers = $customersResp->successful() ? json_list($customersResp) : [];

    // Fetch products for invoice items
    $productsResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/products', ['per_page' => 100]);
    $products = $productsResp->successful() ? json_list($productsResp) : [];

    // Fetch invoice statistics
    $statsResp = Http::withToken($token)->get('http://127.0.0.1:8001/api/invoices/statistics');
    $statistics = $statsResp->successful() ? $statsResp->json('data') ?? [] : [];

    return view('invoices', [
        'user' => $user,
        'userRole' => $userRole,
        'userPermissions' => $userPermissions,
        'invoices' => $invoices,
        'pagination' => $pagination,
        'customers' => $customers,
        'products' => $products,
        'filters' => $filters,
        'statistics' => $statistics,
        'userCompanyId' => $userCompanyId,
    ]);
})->name('invoices');

// Handle invoice CRUD operations
Route::post('/invoices', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'customer_id' => 'required|integer',
        'invoice_date' => 'required|date',
        'due_date' => 'required|date|after_or_equal:invoice_date',
        'reference_number' => 'nullable|string|max:255',
        'invoice_type' => 'required|in:tax_invoice,general_invoice,proforma_invoice',
        'currency' => 'required|string|size:3',
        'tax_rate' => 'nullable|numeric|min:0|max:100',
        'discount_type' => 'nullable|in:percentage,fixed',
        'discount_value' => 'nullable|numeric|min:0',
        'shipping_cost' => 'nullable|numeric|min:0',
        'notes' => 'nullable|string',
        'terms_and_conditions' => 'nullable|string',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|integer',
        'items.*.quantity' => 'required|numeric|min:0.01',
        'items.*.unit_price' => 'required|numeric|min:0',
        'items.*.discount_percentage' => 'nullable|numeric|min:0|max:100',
        'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
    ]);

    // Forward to API
    $resp = Http::withToken($token)->post('http://127.0.0.1:8001/api/invoices', $validated);

    if ($resp->successful()) {
        return redirect()->route('invoices')->with('success', 'Invoice created successfully');
    }

    $message = extractApiError($resp) ?? 'Failed to create invoice';
    return back()->withErrors(['error' => $message])->withInput();
});

Route::put('/invoices/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $validated = $request->validate([
        'customer_id' => 'required|integer',
        'invoice_date' => 'required|date',
        'due_date' => 'required|date|after_or_equal:invoice_date',
        'reference_number' => 'nullable|string|max:255',
        'invoice_type' => 'required|in:tax_invoice,general_invoice,proforma_invoice',
        'status' => 'required|in:draft,sent,paid,overdue,cancelled',
        'currency' => 'required|string|size:3',
        'tax_rate' => 'nullable|numeric|min:0|max:100',
        'discount_type' => 'nullable|in:percentage,fixed',
        'discount_value' => 'nullable|numeric|min:0',
        'shipping_cost' => 'nullable|numeric|min:0',
        'notes' => 'nullable|string',
        'terms_and_conditions' => 'nullable|string',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|integer',
        'items.*.quantity' => 'required|numeric|min:0.01',
        'items.*.unit_price' => 'required|numeric|min:0',
        'items.*.discount_percentage' => 'nullable|numeric|min:0|max:100',
        'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
    ]);

    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/invoices/{$id}", $validated);

    if ($resp->successful()) {
        return redirect()->route('invoices')->with('success', 'Invoice updated successfully');
    }

    $message = extractApiError($resp) ?? 'Failed to update invoice';
    return back()->withErrors(['error' => $message])->withInput();
});

Route::delete('/invoices/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->delete("http://127.0.0.1:8001/api/invoices/{$id}");

    if ($resp->successful()) {
        return redirect()->route('invoices')->with('success', 'Invoice deleted successfully');
    }

    $message = extractApiError($resp) ?? 'Failed to delete invoice';
    return back()->withErrors(['error' => $message]);
});

Route::put('/invoices/{id}/mark-as-paid', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->put("http://127.0.0.1:8001/api/invoices/{$id}/mark-as-paid");

    if ($resp->successful()) {
        return redirect()->route('invoices')->with('success', 'Invoice marked as paid successfully');
    }

    $message = extractApiError($resp) ?? 'Failed to mark as paid';
    return back()->withErrors(['error' => $message]);
});

Route::get('/invoices/{id}/pdf', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $stream = $request->query('stream', '0');
    $queryParams = $stream === '1' ? ['stream' => '1'] : [];

    $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/invoices/{$id}/pdf", $queryParams);

    if ($resp->successful()) {
        $filename = "invoice_{$id}.pdf";
        $disposition = $stream === '1' ? 'inline' : 'attachment';
        
        return response($resp->body())
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "{$disposition}; filename=\"{$filename}\"");
    }

    return back()->withErrors(['error' => 'Failed to generate PDF']);
});

Route::get('/invoices/{id}', function (Request $request, $id) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->get("http://127.0.0.1:8001/api/invoices/{$id}");

    if ($resp->successful()) {
        return response()->json($resp->json());
    }

    return response()->json(['error' => 'Invoice not found'], 404);
});

Route::delete('/invoices/force-delete', function (Request $request) {
    $user = $request->session()->get('user');
    if (!$user) return redirect('/login');
    $token = $request->session()->get('api_token');

    $resp = Http::withToken($token)->delete('http://127.0.0.1:8001/api/invoices/force-delete');

    if ($resp->successful()) {
        $body = $resp->json();
        return redirect()->route('invoices')->with('success', $body['message'] ?? 'Old invoices deleted successfully');
    }

    $message = extractApiError($resp) ?? 'Failed to delete old invoices';
    return back()->withErrors(['error' => $message]);
});