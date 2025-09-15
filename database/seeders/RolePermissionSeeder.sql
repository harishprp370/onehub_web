-- Clear existing data
DELETE FROM role_module_permissions;
DELETE FROM permissions;
DELETE FROM modules;
DELETE FROM roles;

-- Reset auto increment
ALTER TABLE roles AUTO_INCREMENT = 1;
ALTER TABLE modules AUTO_INCREMENT = 1;
ALTER TABLE permissions AUTO_INCREMENT = 1;
ALTER TABLE role_module_permissions AUTO_INCREMENT = 1;

-- Insert Modules
INSERT INTO modules (name, code, created_at) VALUES
('Product Management', 'products', NOW()),
('Inventory Management', 'inventory', NOW()),
('Customer Management', 'customers', NOW()),
('Quotation Management', 'quotations', NOW()),
('Invoice Management', 'invoices', NOW()),
('Human Resource Management', 'hrm', NOW()),
('Site Inspection', 'site_inspection', NOW()),
('Transportation', 'transportation', NOW()),
('Company Management', 'companies', NOW()),
('User Management', 'users', NOW()),
('Role Management', 'roles', NOW()),
('Warehouse Management', 'warehouses', NOW()),
('Category Management', 'categories', NOW()),
('Subscription Management', 'subscriptions', NOW()),
('Billing Management', 'billing', NOW()),
('Reports & Analytics', 'reports', NOW()),
('Settings', 'settings', NOW());

-- Insert Permissions
INSERT INTO permissions (name, code) VALUES
-- CRUD Operations
('View', 'view'),
('Create', 'create'),
('Edit', 'edit'),
('Delete', 'delete'),
('Export', 'export'),
('Import', 'import'),

-- Special Permissions
('Approve', 'approve'),
('Reject', 'reject'),
('Assign', 'assign'),
('Transfer', 'transfer'),
('Receive', 'receive'),
('Dispatch', 'dispatch'),
('Convert', 'convert'),
('Send', 'send'),
('Print', 'print'),
('Download', 'download'),
('Upload', 'upload'),
('Share', 'share'),
('Archive', 'archive'),
('Restore', 'restore'),
('Manage', 'manage'),
('Configure', 'configure'),
('Activate', 'activate'),
('Deactivate', 'deactivate'),
('Reset', 'reset'),
('Backup', 'backup');

-- Insert Roles
INSERT INTO roles (name, type, created_at) VALUES
-- Mother Company Roles
('Super Administrator', 'mother', NOW()),
('Manager', 'mother', NOW()),
('BDM (Business Development Manager)', 'mother', NOW()),
('Sales Executive', 'mother', NOW()),
('Inventory Manager', 'mother', NOW()),
('Finance Manager', 'mother', NOW()),
('HR Manager', 'mother', NOW()),
('Technical Lead', 'mother', NOW()),

-- Franchise Roles
('Franchise Administrator', 'franchise', NOW()),
('Franchise Manager', 'franchise', NOW()),
('Franchise Sales Manager', 'franchise', NOW()),
('Franchise Technician', 'franchise', NOW()),

-- Universal Roles (can be used by any company type)
('Telecaller', 'any', NOW()),
('Sales Representative', 'any', NOW()),
('Site Inspector', 'any', NOW()),
('Installation Technician', 'any', NOW()),
('Delivery Executive', 'any', NOW()),
('Customer Support', 'any', NOW()),
('Accountant', 'any', NOW()),
('Data Entry Operator', 'any', NOW());

-- Insert Role-Module-Permissions

-- 1. Super Administrator (Mother Company) - Full Access to Everything
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 1, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p;

-- 2. Manager (Mother Company) - All access except billing and some company management
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 2, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE m.code NOT IN ('billing', 'subscriptions') 
   OR (m.code = 'companies' AND p.code IN ('view', 'edit'));

-- 3. BDM (Business Development Manager) - Focus on sales and customer management
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 3, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code = 'inventory' AND p.code IN ('view', 'export'))
   OR (m.code IN ('quotations', 'invoices', 'customers') AND p.code IN ('view', 'create', 'edit', 'delete', 'export', 'convert', 'send', 'print', 'download'))
   OR (m.code IN ('products', 'categories') AND p.code IN ('view', 'export'))
   OR (m.code = 'reports' AND p.code IN ('view', 'export'));

-- 4. Sales Executive (Mother Company)
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 4, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('customers', 'quotations') AND p.code IN ('view', 'create', 'edit', 'export', 'print'))
   OR (m.code IN ('products', 'inventory') AND p.code IN ('view', 'export'))
   OR (m.code = 'site_inspection' AND p.code IN ('view', 'create', 'edit'));

-- 5. Inventory Manager (Mother Company)
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 5, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('inventory', 'warehouses') AND p.code IN ('view', 'create', 'edit', 'delete', 'export', 'receive', 'dispatch', 'transfer'))
   OR (m.code IN ('products', 'categories') AND p.code IN ('view', 'create', 'edit', 'export'))
   OR (m.code = 'transportation' AND p.code IN ('view', 'create', 'edit', 'assign'));

-- 6. Finance Manager (Mother Company)
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 6, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('invoices', 'billing', 'subscriptions') AND p.code IN ('view', 'create', 'edit', 'delete', 'export', 'approve', 'send', 'print'))
   OR (m.code IN ('customers', 'companies') AND p.code IN ('view', 'export'))
   OR (m.code = 'reports' AND p.code IN ('view', 'export'));

-- 7. HR Manager (Mother Company)
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 7, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('hrm', 'users', 'roles') AND p.code IN ('view', 'create', 'edit', 'delete', 'export', 'assign', 'activate', 'deactivate'))
   OR (m.code = 'companies' AND p.code IN ('view', 'edit'));

-- 8. Technical Lead (Mother Company)
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 8, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('site_inspection', 'installation', 'products', 'categories') AND p.code IN ('view', 'create', 'edit', 'delete', 'export'))
   OR (m.code IN ('customers', 'quotations') AND p.code IN ('view', 'edit'))
   OR (m.code = 'transportation' AND p.code IN ('view', 'assign'));

-- 9. Franchise Administrator - Full access to their company data
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 9, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE m.code NOT IN ('billing', 'subscriptions', 'companies');

-- 10. Franchise Manager - Similar to mother company manager but limited scope
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 10, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE m.code NOT IN ('billing', 'subscriptions', 'companies', 'users', 'roles')
   OR (m.code IN ('users', 'roles') AND p.code IN ('view', 'edit'));

-- 11. Franchise Sales Manager
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 11, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('customers', 'quotations', 'invoices') AND p.code IN ('view', 'create', 'edit', 'delete', 'export', 'convert', 'send', 'print'))
   OR (m.code IN ('products', 'inventory') AND p.code IN ('view', 'export'))
   OR (m.code = 'site_inspection' AND p.code IN ('view', 'create', 'edit', 'assign'));

-- 12. Franchise Technician
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 12, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code = 'site_inspection' AND p.code IN ('view', 'create', 'edit', 'upload'))
   OR (m.code IN ('products', 'inventory') AND p.code IN ('view'))
   OR (m.code = 'customers' AND p.code IN ('view', 'edit'));

-- 13. Telecaller
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 13, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code = 'customers' AND p.code IN ('view', 'create', 'edit', 'export'))
   OR (m.code = 'quotations' AND p.code IN ('view', 'create'))
   OR (m.code = 'products' AND p.code IN ('view'));

-- 14. Sales Representative
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 14, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('customers', 'quotations') AND p.code IN ('view', 'create', 'edit', 'export', 'print'))
   OR (m.code IN ('products', 'inventory') AND p.code IN ('view'))
   OR (m.code = 'site_inspection' AND p.code IN ('view', 'create'));

-- 15. Site Inspector
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 15, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code = 'site_inspection' AND p.code IN ('view', 'create', 'edit', 'upload', 'download'))
   OR (m.code = 'customers' AND p.code IN ('view', 'edit'))
   OR (m.code IN ('products', 'quotations') AND p.code IN ('view'));

-- 16. Installation Technician
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 16, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('site_inspection', 'inventory') AND p.code IN ('view', 'edit', 'receive'))
   OR (m.code = 'customers' AND p.code IN ('view'))
   OR (m.code = 'products' AND p.code IN ('view'));

-- 17. Delivery Executive
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 17, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code = 'transportation' AND p.code IN ('view', 'edit', 'dispatch', 'receive'))
   OR (m.code = 'inventory' AND p.code IN ('view', 'dispatch', 'receive'))
   OR (m.code = 'customers' AND p.code IN ('view'));

-- 18. Customer Support
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 18, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('customers', 'quotations', 'invoices') AND p.code IN ('view', 'edit', 'export'))
   OR (m.code = 'products' AND p.code IN ('view'))
   OR (m.code = 'site_inspection' AND p.code IN ('view'));

-- 19. Accountant
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 19, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('invoices', 'customers') AND p.code IN ('view', 'create', 'edit', 'export', 'send', 'print'))
   OR (m.code IN ('quotations', 'products') AND p.code IN ('view', 'export'))
   OR (m.code = 'reports' AND p.code IN ('view', 'export'));

-- 20. Data Entry Operator
INSERT INTO role_module_permissions (role_id, module_id, permission_id, created_at)
SELECT 20, m.id, p.id, NOW()
FROM modules m
CROSS JOIN permissions p
WHERE (m.code IN ('customers', 'products', 'inventory') AND p.code IN ('view', 'create', 'edit', 'import'))
   OR (m.code = 'categories' AND p.code IN ('view', 'create', 'edit'));
