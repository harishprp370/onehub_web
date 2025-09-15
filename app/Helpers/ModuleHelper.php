<?php

namespace App\Helpers;

class ModuleHelper
{
    public static function getModuleIcon($module)
    {
        $icons = [
            'products' => 'package-variant',
            'inventory' => 'warehouse',
            'categories' => 'shape',
            'customers' => 'account-group',
            'quotations' => 'file-document-outline',
            'invoices' => 'receipt',
            'warehouses' => 'store',
            'companies' => 'domain',
            'roles' => 'shield-account',
            'users' => 'account-circle',
            'permissions' => 'key',
        ];

        return $icons[$module] ?? 'view-grid';
    }

    public static function getModuleDescription($module)
    {
        $descriptions = [
            'products' => 'Manage products, categories, and attributes',
            'inventory' => 'Track stock levels and warehouse operations',
            'categories' => 'Organize products into categories',
            'customers' => 'Manage customer information and history',
            'quotations' => 'Create and manage price quotes',
            'invoices' => 'Generate and track invoices',
            'warehouses' => 'Manage multiple warehouse locations',
            'companies' => 'Handle company and franchise operations',
            'roles' => 'Define user roles and access levels',
            'users' => 'Manage system users and accounts',
            'permissions' => 'Control access permissions',
        ];

        return $descriptions[$module] ?? 'Module description not available';
    }

    public static function getModuleEndpoint($module)
    {
        return "https://developer.a2zdigitalone.com/api/{$module}";
    }

    public static function fetchModules($token)
    {
        $response = Http::withToken($token)
            ->get('https://developer.a2zdigitalone.com/api/modules');
        return $response->json();
    }
}
