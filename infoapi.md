# KTofOnehubAPI.md

## Overview
This document provides a reference for all main API endpoints in the Onehub Laravel project. It includes details on URLs, request methods, required parameters, body content, authentication, and permissions. Use this as a guide for integrating or testing the API.

---

## Authentication

### Login
- **URL:** `/api/login`
- **Method:** POST
- **Body:**
  - `email` (string, required)
  - `password` (string, required)
- **Response:** Returns `token`, `user` info
- **Notes:** Use token for authenticated requests (Sanctum)

### Register
- **URL:** `/api/register`
- **Method:** POST
- **Body:**
  - `name` (string, required)
  - `email` (string, required, unique)
  - `password` (string, required, min:8, confirmed)
  - `company_id` (integer, required)
  - `role_id` (integer, required)
- **Response:** User info

### Logout
- **URL:** `/api/logout`
- **Method:** POST
- **Auth:** Bearer token required

---

## Settings

### User Profile Settings
- **Get User Profile**
  - **URL:** `/api/settings/profile`
  - **Method:** GET
  - **Auth:** Bearer token required
  - **Response:** Current user profile data (name, username, email, phone, role, company)

- **Update User Profile**
  - **URL:** `/api/settings/profile`
  - **Method:** PUT
  - **Auth:** Bearer token required
  - **Body:**
    - `name` (string, required)
    - `username` (string, required, unique)
    - `email` (string, required, unique)
    - `phone` (string, optional)

- **Update Password**
  - **URL:** `/api/settings/profile/password`
  - **Method:** PUT
  - **Auth:** Bearer token required
  - **Body:**
    - `current_password` (string, required)
    - `new_password` (string, required, min:8, confirmed)
    - `new_password_confirmation` (string, required)

### Company Profile Settings
- **Get Company Profile**
  - **URL:** `/api/settings/company`
  - **Method:** GET
  - **Auth:** Bearer token, permission: `settings.company.view`
  - **Response:** Complete company profile with all fields

- **Update Company Profile**
  - **URL:** `/api/settings/company`
  - **Method:** PUT
  - **Auth:** Bearer token, permission: `settings.company.edit`
  - **Body:**
    - `name` (string, required)
    - `type` (string, required)
    - `address` (string, optional)
    - `gst_number` (string, optional)
    - `contact_person` (string, optional)
    - `email` (email, optional)
    - `phone` (string, optional)
    - `bank_name` (string, optional)
    - `bank_account_number` (string, optional)
    - `bank_ifsc_code` (string, optional)
    - `bank_branch` (string, optional)
    - `upi_id` (string, optional)
    - `status` (boolean, optional)

- **Upload Company Logo**
  - **URL:** `/api/settings/company/logo`
  - **Method:** POST
  - **Auth:** Bearer token, permission: `settings.company.edit`
  - **Body:** (multipart/form-data)
    - `logo` (file, required) - Image file (jpeg, png, jpg, gif, max: 2MB)

- **Delete Company Logo**
  - **URL:** `/api/settings/company/logo`
  - **Method:** DELETE
  - **Auth:** Bearer token, permission: `settings.company.edit`

### Currency Settings
- **Get Available Currencies**
  - **URL:** `/api/settings/currencies/available`
  - **Method:** GET
  - **Auth:** Bearer token required
  - **Response:** List of supported currencies (INR, USD, EUR, GBP, AUD, CAD)

- **Get Currency Settings**
  - **URL:** `/api/settings/currency`
  - **Method:** GET
  - **Auth:** Bearer token, permission: `settings.currency.view`
  - **Response:** Current currency configuration and formatting options

- **Update Currency Settings**
  - **URL:** `/api/settings/currency`
  - **Method:** PUT
  - **Auth:** Bearer token, permission: `settings.currency.edit`
  - **Body:**
    - `currency_code` (string, required, size:3) - Currency code (INR, USD, etc.)
    - `decimal_places` (integer, optional) - Number of decimal places (0-4)
    - `thousand_separator` (string, optional) - Thousands separator character
    - `decimal_separator` (string, optional) - Decimal separator character

### General Settings
- **Get General Settings**
  - **URL:** `/api/settings/general`
  - **Method:** GET
  - **Auth:** Bearer token, permission: `settings.general.view`
  - **Response:** General application settings (timezone, date format, etc.)

- **Update General Settings**
  - **URL:** `/api/settings/general`
  - **Method:** PUT
  - **Auth:** Bearer token, permission: `settings.general.edit`
  - **Body:**
    - `timezone` (string, optional) - Timezone identifier
    - `date_format` (string, optional) - Date format (DD/MM/YYYY, MM/DD/YYYY, etc.)
    - `time_format` (string, optional) - Time format (12 or 24)
    - `fiscal_year_start` (string, optional) - Fiscal year start (MM-DD format)
    - `default_warehouse_id` (integer, optional) - Default warehouse ID
    - `auto_backup` (boolean, optional) - Enable automatic backups
    - `backup_frequency` (string, optional) - Backup frequency (daily, weekly, monthly)

### Template Settings
- **Get Template Settings**
  - **URL:** `/api/settings/templates`
  - **Method:** GET
  - **Auth:** Bearer token, permission: `settings.templates.view`
  - **Response:** Document template settings for quotations and invoices

- **Update Template Settings**
  - **URL:** `/api/settings/templates`
  - **Method:** PUT
  - **Auth:** Bearer token, permission: `settings.templates.edit`
  - **Body:**
    - `quotation_template` (string, optional) - Quotation template name
    - `invoice_template` (string, optional) - Invoice template name
    - `quotation_terms` (string, optional) - Default quotation terms and conditions
    - `invoice_terms` (string, optional) - Default invoice terms and conditions
    - `quotation_footer` (string, optional) - Quotation footer text
    - `invoice_footer` (string, optional) - Invoice footer text
    - `show_company_logo` (boolean, optional) - Show logo in documents
    - `show_bank_details` (boolean, optional) - Show bank details in documents

### All Settings
- **Get All Settings**
  - **URL:** `/api/settings/all`
  - **Method:** GET
  - **Auth:** Bearer token required
  - **Response:** Combined response with all setting categories

### Example Settings Workflows

#### 1. Update User Profile
```bash
# Get current profile
GET /api/settings/profile

# Update profile information
PUT /api/settings/profile
{
    "name": "John Doe",
    "username": "johndoe",
    "email": "john.doe@company.com",
    "phone": "+1234567890"
}

# Change password
PUT /api/settings/profile/password
{
    "current_password": "oldpassword123",
    "new_password": "newpassword456",
    "new_password_confirmation": "newpassword456"
}
```

#### 2. Configure Company Settings
```bash
# Update company profile
PUT /api/settings/company
{
    "name": "Solar Energy Solutions",
    "type": "franchise",
    "address": "123 Solar Street, Energy City",
    "gst_number": "22AAAAA0000A1Z5",
    "contact_person": "Jane Manager",
    "email": "contact@solarenergy.com",
    "phone": "+1234567890",
    "bank_name": "Energy Bank",
    "bank_account_number": "1234567890",
    "bank_ifsc_code": "ENERGY0001",
    "bank_branch": "Main Branch",
    "upi_id": "solarenergy@upi"
}

# Upload company logo
POST /api/settings/company/logo
{
    "logo": [image file]
}
```

#### 3. Set Currency and Formatting
```bash
# Get available currencies
GET /api/settings/currencies/available

# Set currency to USD with custom formatting
PUT /api/settings/currency
{
    "currency_code": "USD",
    "decimal_places": 2,
    "thousand_separator": ",",
    "decimal_separator": "."
}
```

#### 4. Configure Document Templates
```bash
# Set quotation and invoice templates
PUT /api/settings/templates
{
    "quotation_template": "modern",
    "invoice_template": "professional",
    "quotation_terms": "This quotation is valid for 30 days from the date of issue.",
    "invoice_terms": "Payment due within 30 days of invoice date.",
    "show_company_logo": true,
    "show_bank_details": true
}
```

---

## Products
- **List Products**
  - **URL:** `/api/products`
  - **Method:** GET
  - **Auth:** Bearer token, permission: `products.view`
  - **Query:** `per_page` (optional)
- **Create Product**
  - **URL:** `/api/products`
  - **Method:** POST
  - **Auth:** Bearer token, permission: `products.create`
  - **Body:**
    - `category_id` (integer, required) 
    - `name` (string, required)
    - `brand`, `model` (string, optional)
    - `attributes` (array, optional)
      - `attribute_id` (integer, required)
      - `value` (string/number, required)
- **Show Product**
  - **URL:** `/api/products/{id}`
  - **Method:** GET
  - **Auth:** Bearer token, permission: `products.view`
- **Update Product**
  - **URL:** `/api/products/{id}`
  - **Method:** PUT
  - **Auth:** Bearer token, permission: `products.edit`
- **Delete Product**
  - **URL:** `/api/products/{id}`
  - **Method:** DELETE
  - **Auth:** Bearer token, permission: `products.delete`

---

## Categories
- **URL:** `/api/categories`
- **Method:** GET/POST/PUT/DELETE
- **Auth:** Bearer token, permission: `categories.*`
- **Body (POST/PUT):**
  - `name` (string, required)
  - `description` (string, optional)
  - `attributes` (array, optional)
    - `name` (string, required)
    - `input_type` (text/number/dropdown, required)

---

## Inventory Management
- **List Inventory**
  - **URL:** `/api/inventory`
  - **Method:** GET
  - **Auth:** Bearer token
  - **Query:** 
    - `product_id` (optional)
    - `warehouse_id` (optional)
    - `per_page` (optional)

- **Create Inventory Record**
  - **URL:** `/api/inventory`
  - **Method:** POST
  - **Auth:** Bearer token
  - **Body:**
    - `product_id` (integer, required)
    - `warehouse_id` (integer, required)
    - `barcode_type` (string, required: 'manufacturer'/'generated')

- **Receive Inventory**
  - **URL:** `/api/inventory/receive`
  - **Method:** POST
  - **Auth:** Bearer token
  - **Body:**
    - `inventory_id` (integer, required)
    - `quantity` (integer, required)
    - For Manufacturer Barcodes:
      ```json
      {
        "barcodes": ["SP-MAX5-SN001", "SP-MAX5-SN002", ...]
      }
      ```
    - For Common Barcodes:
      ```json
      {
        "common_barcode": "IR-EC40-BATCH001"
      }
      ```

### Example Workflows

#### 1. Adding Solar Panels (Unique Barcodes)
```bash
# 1. Create Category
POST /api/categories
{
    "name": "Solar Panels",
    "description": "High-efficiency solar panels",
    "attributes": [
        {
            "name": "Wattage",
            "input_type": "number"
        }
    ]
}

# 2. Create Product
POST /api/products
{
    "category_id": 1,
    "name": "SunPower MaxGen 550W",
    "brand": "SunPower",
    "model": "SPR-MAX5-550",
    "attributes": [
        {
            "attribute_id": 1,
            "value": "550"
        }
    ]
}

# 3. Create Inventory Record
POST /api/inventory
{
    "product_id": 1,
    "warehouse_id": 1,
    "barcode_type": "manufacturer"
}

# 4. Receive Inventory with Unique Barcodes
POST /api/inventory/receive
{
    "inventory_id": 1,
    "quantity": 3,
    "barcodes": [
        "SP-MAX5-SN001",
        "SP-MAX5-SN002",
        "SP-MAX5-SN003"
    ]
}
```

#### 2. Adding Mounting Clamps (Common Barcode)
```bash
# 1. Create Category
POST /api/categories
{
    "name": "Mounting Systems",
    "description": "Panel mounting accessories",
    "attributes": [
        {
            "name": "Material",
            "input_type": "text"
        }
    ]
}

# 2. Create Product
POST /api/products
{
    "category_id": 2,
    "name": "End Clamp Kit",
    "brand": "IronRidge",
    "model": "EC-KIT-40MM",
    "attributes": [
        {
            "attribute_id": 1,
            "value": "Aluminum"
        }
    ]
}

# 3. Create Inventory Record
POST /api/inventory
{
    "product_id": 2,
    "warehouse_id": 1,
    "barcode_type": "generated"
}

# 4. Receive Inventory with Common Barcode
POST /api/inventory/receive
{
    "inventory_id": 2,
    "quantity": 50,
    "common_barcode": "IR-EC40-BATCH001"
}
```

---

## Warehouses
- **URL:** `/api/warehouses`
- **Method:** GET/POST/PUT/DELETE
- **Auth:** Bearer token, permission: `warehouses.*`
- **Body (POST/PUT):**
  - `name` (string, required)
  - `location` (string, optional)
  - `company_id` (integer, required)

---

## Companies
- **URL:** `/api/companies`
- **Method:** GET/POST/PUT/DELETE
- **Auth:** Bearer token, permission: `companies.*`
- **Body (POST/PUT):**
  - `name` (string, required)
  - `type` (mother/franchise/independent, required)
  - `address`, `gst_number`, `contact_person`, `email`, `phone`, `bank_name`, `bank_account_number`, `bank_ifsc_code`, `bank_branch`, `status` (optional)

---

## Customers
- **List Customers**
  - **URL:** `/api/customers`
  - **Method:** GET
  - **Auth:** Bearer token, permission: `customers.view`
  - **Query Parameters:**
    - `company_id` (integer, optional) - Only for users with `customers.view.all` permission
    - `source` (string, optional) - Filter by lead source
    - `status` (string, optional) - Filter by status
    - `search` (string, optional) - Search by name, phone, email
    - `per_page` (integer, optional) - Default: 15

    Example Response
    {
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "company_id": 1,
            "phone": "9876543210",
            "name": null,
            "email": null,
            "address": null,
            "state": null,
            "city": null,
            "pincode": null,
            "lead_source": "facebook",
            "status": "new",
            "system_requirements": null,
            "notes": "Responded to our solar panel discount ad",
            "created_at": "2025-08-21T13:14:18.000000Z",
            "updated_at": "2025-08-21T13:14:18.000000Z"
        },
        {
            "id": 2,
            "company_id": 1,
            "phone": "8765432109",
            "name": "Rajesh Sharma",
            "email": "rajesh.sharma@example.com",
            "address": "123 Green Energy Lane, Sector 18",
            "state": "Uttar Pradesh",
            "city": "Noida",
            "pincode": "201301",
            "lead_source": "walk_in",
            "status": "qualified",
            "system_requirements": [
                {
                    "size": "5KW",
                    "type": "on_grid",
                    "details": "Wants battery backup for critical loads"
                },
                {
                    "size": "2HP",
                    "type": "solar_pump",
                    "details": "For agricultural use on farm property"
                }
            ],
            "notes": "Customer has a 3000 sq ft home with south-facing roof. Interested in financing options. Has monthly electricity bill of approx ₹8000.",
            "created_at": "2025-08-21T13:14:46.000000Z",
            "updated_at": "2025-08-21T13:14:46.000000Z"
        }
    ],
    "first_page_url": "http://127.0.0.1:8001/api/customers?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://127.0.0.1:8001/api/customers?page=1",
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "active": false
        },
        {
            "url": "http://127.0.0.1:8001/api/customers?page=1",
            "label": "1",
            "active": true
        },
        {
            "url": null,
            "label": "Next &raquo;",
            "active": false
        }
    ],
    "next_page_url": null,
    "path": "http://127.0.0.1:8001/api/customers",
    "per_page": 15,
    "prev_page_url": null,
    "to": 2,
    "total": 2
}

- **Create Customer**
  - **URL:** `/api/customers`
  - **Method:** POST
  - **Auth:** Bearer token, permission: `customers.create` or `customers.create.all`
  - **Body:**
    - `company_id` (integer, required) - Company to assign the customer to
    - `phone` (string, required) - Customer phone number
    - `name` (string, optional) - Customer name
    - `email` (string, optional) - Customer email address
    - `address` (string, optional) - Customer address
    - `state` (string, optional) - Customer state
    - `city` (string, optional) - Customer city
    - `pincode` (string, optional) - Customer postal code
    - `lead_source` (string, optional) - How the customer was acquired (facebook, walk-in, etc.)
    - `status` (string, optional) - Customer status (new, contacted, qualified, etc.)
    - `system_requirements` (array, optional) - Solar system requirements:
      ```json
      [
        {
          "type": "on_grid", // on_grid, off_grid, hybrid, solar_pump, other
          "size": "5KW",
          "details": "Additional requirements notes"
        }
      ]
      ```
    - `notes` (string, optional) - Additional notes about the customer

- **View Customer**
  - **URL:** `/api/customers/{id}`
  - **Method:** GET
  - **Auth:** Bearer token, permission: `customers.view` or `customers.view.all`
  - **Response:** Customer details including system requirements

- **Update Customer**
  - **URL:** `/api/customers/{id}`
  - **Method:** PUT
  - **Auth:** Bearer token, permission: `customers.edit` or `customers.edit.all`
  - **Body:** Same fields as create customer, all optional

- **Delete Customer**
  - **URL:** `/api/customers/{id}`
  - **Method:** DELETE
  - **Auth:** Bearer token, permission: `customers.delete` or `customers.delete.all`

- **Bulk Import Customers**
  - **URL:** `/api/customers/bulk-import`
  - **Method:** POST
  - **Auth:** Bearer token, permission: `customers.create`
  - **Body:**
    - `file` (file, required) - Excel/CSV file with customer data
    - `company_id` (integer, required) - Company to assign imported customers to
  - **Expected File Format:**
    - A header row with column names
    - Must contain at least a 'phone' column
    - Other optional columns: name, email, address, state, city, pincode, lead_source, status, notes
  - **Response:**
    ```json
    {
      "message": "Customers imported successfully",
      "total": 100,
      "imported": 95,
      "failed": 5,
      "failures": [
        {
          "row": 5,
          "errors": ["Phone number is required"]
        }
      ]
    }
    ```

### Example Customer Workflows

#### 1. Adding a New Lead from Facebook
```bash
# Create a basic lead with just phone number
POST /api/customers
{
    "company_id": 1,
    "phone": "9876543210",
    "lead_source": "facebook",
    "status": "new"
}

# Later, update with more details after contacting
PUT /api/customers/1
{
    "name": "John Smith",
    "email": "john@example.com",
    "address": "123 Solar Street",
    "city": "Sun City",
    "state": "Solar State",
    "pincode": "123456",
    "status": "contacted",
    "system_requirements": [
        {
            "type": "on_grid",
            "size": "5KW",
            "details": "Requires battery backup"
        }
    ],
    "notes": "Customer interested in financing options"
}
```

#### 2. Bulk Import from Excel Sheet
```bash
# Upload Excel file with customer data
POST /api/customers/bulk-import
{
    "company_id": 1,
    "file": [Excel file]
}
```

---

## Roles
- **List Roles**
  - **URL:** `/api/roles`
  - **Method:** GET
  - **Auth:** Bearer token
- **Create Role**
  - **URL:** `/api/roles`
  - **Method:** POST
  - **Auth:** Bearer token
  - **Body:**
    - `name` (string, required)
    - `type` (mother/franchise/any, required)
- **Show Role**
  - **URL:** `/api/roles/{id}`
  - **Method:** GET
  - **Auth:** Bearer token
- **Update Role**
  - **URL:** `/api/roles/{id}`
  - **Method:** PUT
  - **Auth:** Bearer token
- **Delete Role**
  - **URL:** `/api/roles/{id}`
  - **Method:** DELETE
  - **Auth:** Bearer token

---

## Modules
- **List Modules**
  - **URL:** `/api/modules`
  - **Method:** GET
  - **Auth:** Bearer token
- **Create Module**
  - **URL:** `/api/modules`
  - **Method:** POST
  - **Auth:** Bearer token
  - **Body:**
    - `name` (string, required)
    - `code` (string, required)
- **Show Module**
  - **URL:** `/api/modules/{id}`
  - **Method:** GET
  - **Auth:** Bearer token
- **Update Module**
  - **URL:** `/api/modules/{id}`
  - **Method:** PUT
  - **Auth:** Bearer token
- **Delete Module**
  - **URL:** `/api/modules/{id}`
  - **Method:** DELETE
  - **Auth:** Bearer token

---

## Permissions
- **List Permissions**
  - **URL:** `/api/permissions`
  - **Method:** GET
  - **Auth:** Bearer token
- **Create Permission**
  - **URL:** `/api/permissions`
  - **Method:** POST
  - **Auth:** Bearer token
  - **Body:**
    - `name` (string, required)
    - `code` (string, required)
- **Show Permission**
  - **URL:** `/api/permissions/{id}`
  - **Method:** GET
  - **Auth:** Bearer token
- **Update Permission**
  - **URL:** `/api/permissions/{id}`
  - **Method:** PUT
  - **Auth:** Bearer token
- **Delete Permission**
  - **URL:** `/api/permissions/{id}`
  - **Method:** DELETE
  - **Auth:** Bearer token

---

## Role-Module-Permissions
- **List Assignments**
  - **URL:** `/api/role-module-permissions`
  - **Method:** GET
  - **Auth:** Bearer token
  - **Query:** `role_id`, `module_id` (optional)
- **Assign Permission to Role/Module**
  - **URL:** `/api/role-module-permissions`
  - **Method:** POST
  - **Auth:** Bearer token
  - **Body:**
    - `role_id` (integer, required)
    - `module_id` (integer, required)
    - `permission_id` (integer, required)
- **Remove Assignment**
  - **URL:** `/api/role-module-permissions/{id}`
  - **Method:** DELETE
  - **Auth:** Bearer token

---

## Quotations

Overview
- Manage sales quotations: create, list, view single, update (upsert items), hide, soft-delete, force-delete, export to PDF.
- Items in a quotation can reference an existing product (product_id) or be ad-hoc (product_id = null, provide name/sku).

Authentication
- All endpoints require Bearer token (Sanctum / your auth system).
- Permission examples: `quotations.view`, `quotations.create`, `quotations.edit`, `quotations.delete`.

Endpoints

1. List quotations
- URL: `/api/quotations`
- Method: GET
- Auth: Bearer token
- Query parameters:
  - per_page (int) — default 15
  - page (int)
  - status (string) — e.g. draft, sent, accepted, cancelled
  - customer_name (string)
  - date_from (YYYY-MM-DD)
  - date_to (YYYY-MM-DD)
  - search (string) — searches number, customer_name, notes
  - sort_by (string) — default `date`
  - sort_dir (asc|desc) — default `desc`
- Response: Paginated list with nested `items` array.

2. Create quotation
- URL: `/api/quotations`
- Method: POST
- Auth: Bearer token
- Body (JSON):
  - customer_id (nullable integer)
  - customer_name (string, required)
  - date (YYYY-MM-DD)
  - valid_till (YYYY-MM-DD)
  - subtotal, tax, discount, total (numeric)
  - status (string) — e.g. draft/sent
  - notes (string)
  - items (array) — each item:
    - product_id (nullable integer) — optional if ad-hoc item
    - name (string, required_with:items)
    - sku (string)
    - qty (numeric)
    - unit_price (numeric)
    - tax, discount, total (numeric)
- Behavior: server generates a unique `number` (e.g. Q-YYYYMM-0001). Use transactions; items saved with quotation.

3. View single quotation
- URL: `/api/quotations/{id}`
- Method: GET
- Auth: Bearer token
- Response: Quotation object with `items` array.

4. Update quotation
- URL: `/api/quotations/{id}`
- Method: PUT
- Auth: Bearer token
- Body: similar to Create. Items supports upsert:
  - items.*.id — when present and matches existing item, item is updated
  - items without id are created
  - items removed from request are deleted
- Behavior: performed inside DB transaction.

5. Hide / Soft-delete / Force-delete
- URL: `/api/quotations/{id}`
- Method: DELETE
- Auth: Bearer token
- Query:
  - hide=true — sets is_hidden flag (keeps record)
  - force=true — permanently deletes (forceDelete)
  - default — soft delete (deleted_at set)
- Response: simple JSON message.

6. Export as PDF
- URL: `/api/quotations/{id}/pdf`
- Method: GET
- Auth: Bearer token
- Query:
  - stream=1 — streams PDF inline
  - default — returns PDF download
- Response: `application/pdf`. Use blade view `quotations.pdf` for layout.

Examples (minimal)

- Create (POST /api/quotations)
  {
    "customer_id": null,
    "customer_name": "Acme Industries",
    "date": "2025-08-01",
    "valid_till": "2025-08-31",
    "notes": "Please review",
    "subtotal": 100000,
    "tax": 18000,
    "discount": 5000,
    "total": 113000,
    "status": "sent",
    "items": [
      {"product_id":12,"name":"Solar Inverter Model X","sku":"INV-X-1000","qty":2,"unit_price":40000,"tax":7200,"discount":0,"total":87200},
      {"product_id":null,"name":"Custom Installation (onsite)","sku":"INST-ONSITE","qty":1,"unit_price":12800,"tax":2880,"discount":5000,"total":10680}
    ]
  }

- List (GET /api/quotations?per_page=10&search=Acme)
- Export (GET /api/quotations/{id}/pdf?stream=1)

Notes
- Server-side calculation: either send totals from client or extend server to calculate subtotal/totals from items before save.
- Use transactional operations to ensure items and quotation stay consistent.
- Attach policies/middleware to restrict access per role.

---

## Invoices

### Overview
- Manage invoices: create, list, view, update, delete, export to PDF, mark as paid
- Generate unique invoice numbers automatically
- Support for multiple invoice types, currencies, taxes, and discounts
- Track invoice status from draft to paid

### Authentication
- All endpoints require Bearer token
- Permission examples: `invoices.view`, `invoices.create`, `invoices.edit`, `invoices.delete`, `invoices.export`

### Endpoints

#### 1. List Invoices
- **URL:** `/api/invoices`
- **Method:** GET
- **Auth:** Bearer token, permission: `invoices.view`
- **Query Parameters:**
  - `search` (string, optional) - Search by invoice number, reference number, customer name/email
  - `status` (string, optional) - Filter by status (draft, sent, paid, overdue, cancelled)
  - `from_date` (YYYY-MM-DD, optional) - Filter invoices from this date
  - `to_date` (YYYY-MM-DD, optional) - Filter invoices to this date
  - `customer_id` (integer, optional) - Filter by specific customer
  - `sort_by` (string, optional) - Sort field (default: created_at)
  - `sort_order` (asc|desc, optional) - Sort direction (default: desc)
  - `per_page` (integer, optional) - Items per page (default: 15)
- **Response:** Paginated list with nested customer, company, and items

#### 2. Create Invoice
- **URL:** `/api/invoices`
- **Method:** POST
- **Auth:** Bearer token, permission: `invoices.create`
- **Body:**
  - `customer_id` (integer, required) - Must exist in customers table
  - `invoice_date` (YYYY-MM-DD, required)
  - `due_date` (YYYY-MM-DD, required) - Must be >= invoice_date
  - `reference_number` (string, optional, max:255)
  - `invoice_type` (string, required) - tax_invoice, general_invoice, proforma_invoice
  - `currency` (string, required, size:3) - Currency code (USD, INR, etc.)
  - `tax_rate` (numeric, optional, 0-100) - Global tax rate
  - `discount_type` (string, optional) - percentage or fixed
  - `discount_value` (numeric, optional, min:0) - Discount amount
  - `shipping_cost` (numeric, optional, min:0) - Shipping charges
  - `notes` (string, optional) - Additional notes
  - `terms_and_conditions` (string, optional) - Terms and conditions
  - `items` (array, required, min:1) - Invoice line items:
    - `product_id` (integer, required) - Must exist in products table
    - `quantity` (numeric, required, min:0.01) - Item quantity
    - `unit_price` (numeric, required, min:0) - Price per unit
    - `discount_percentage` (numeric, optional, 0-100) - Line item discount
    - `tax_rate` (numeric, optional, 0-100) - Line item tax rate
- **Response:** Created invoice with auto-generated invoice number

#### 3. View Invoice
- **URL:** `/api/invoices/{id}`
- **Method:** GET
- **Auth:** Bearer token, permission: `invoices.view`
- **Response:** Complete invoice details with customer, company, and items

#### 4. Update Invoice
- **URL:** `/api/invoices/{id}`
- **Method:** PUT
- **Auth:** Bearer token, permission: `invoices.edit`
- **Body:** Same as create invoice, plus:
  - `status` (string, required) - draft, sent, paid, overdue, cancelled
- **Notes:** Cannot update paid invoices. Items are replaced completely.

#### 5. Delete Invoice
- **URL:** `/api/invoices/{id}`
- **Method:** DELETE
- **Auth:** Bearer token, permission: `invoices.delete`
- **Notes:** Soft delete only. Cannot delete paid invoices.

#### 6. Force Delete Old Invoices
- **URL:** `/api/invoices/force-delete`
- **Method:** DELETE
- **Auth:** Bearer token, permission: `invoices.delete`
- **Notes:** Permanently deletes invoices soft-deleted over 24 hours ago

#### 7. Export Invoice PDF
- **URL:** `/api/invoices/{id}/pdf`
- **Method:** GET
- **Auth:** Bearer token, permission: `invoices.export`
- **Response:** PDF file download

#### 8. Mark Invoice as Paid
- **URL:** `/api/invoices/{id}/mark-as-paid`
- **Method:** PUT
- **Auth:** Bearer token, permission: `invoices.edit`
- **Response:** Updated invoice with paid status and timestamp

#### 9. Get Invoice Statistics
- **URL:** `/api/invoices/statistics`
- **Method:** GET
- **Auth:** Bearer token, permission: `invoices.view`
- **Response:** Dashboard statistics (totals, counts by status)

### Example Workflows

#### 1. Create Tax Invoice
```bash
POST /api/invoices
{
    "customer_id": 1,
    "invoice_date": "2025-01-15",
    "due_date": "2025-02-14",
    "reference_number": "PO-2025-001",
    "invoice_type": "tax_invoice",
    "currency": "USD",
    "tax_rate": 18,
    "discount_type": "percentage",
    "discount_value": 5,
    "shipping_cost": 100,
    "notes": "Thanks for your business",
    "terms_and_conditions": "Payment due within 30 days",
    "items": [
        {
            "product_id": 1,
            "quantity": 10,
            "unit_price": 500,
            "discount_percentage": 2,
            "tax_rate": 18
        },
        {
            "product_id": 2,
            "quantity": 5,
            "unit_price": 1000,
            "tax_rate": 18
        }
    ]
}
```

#### 2. Update Invoice Status
```bash
PUT /api/invoices/1
{
    "customer_id": 1,
    "invoice_date": "2025-01-15",
    "due_date": "2025-02-14",
    "invoice_type": "tax_invoice",
    "status": "sent",
    "currency": "USD",
    "items": [
        {
            "product_id": 1,
            "quantity": 10,
            "unit_price": 500
        }
    ]
}
```

#### 3. Mark as Paid
```bash
PUT /api/invoices/1/mark-as-paid
```

#### 4. Export and Download
```bash
GET /api/invoices/1/pdf
```

### Business Rules
- Invoice numbers are auto-generated: INV-YYYYMM-XXXX
- Paid invoices cannot be modified or deleted
- Soft-deleted invoices are permanently removed after 24 hours
- Tax and discount calculations are performed server-side
- All monetary calculations maintain precision for business accuracy

---

## General Notes
- All authenticated routes require Bearer token (Sanctum)
- Permission middleware restricts access to certain endpoints
- Use `per_page` for pagination where supported
- Error responses include validation errors and status codes
- Settings endpoints support granular permissions for different setting categories
- Company logo uploads support common image formats (JPEG, PNG, JPG, GIF)
- Currency settings affect how monetary values are displayed throughout the application

---

## To Do for Android Team
- Use the above endpoints for CRUD operations
- Always pass the Bearer token in the `Authorization` header
- Check required permissions for each endpoint
- Refer to controller validation rules for required/optional fields
- For custom logic (search, filter, etc.), refer to controller methods
- Implement settings screens for user profile, company profile, and system configuration
- Handle file uploads for company logo with proper multipart/form-data headers

---

For more details, refer to the controller files and models for validation and business logic.

