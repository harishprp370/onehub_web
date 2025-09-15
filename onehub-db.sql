-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Sep 01, 2025 at 06:05 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onehub-db`
--

-- --------------------------------------------------------

--
-- Table structure for table `barcodes`
--

CREATE TABLE `barcodes` (
  `id` bigint NOT NULL,
  `inventory_id` bigint NOT NULL,
  `barcode_value` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `quantity` int DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barcodes`
--

INSERT INTO `barcodes` (`id`, `inventory_id`, `barcode_value`, `quantity`, `created_at`) VALUES
(1, 1, 'SPMAX5-SN001', 1, '2025-06-16 08:38:44'),
(2, 1, 'SPMAX5-SN002', 1, '2025-06-16 08:38:44'),
(3, 1, 'SPMAX5-SN003', 1, '2025-06-16 08:38:44'),
(4, 2, 'GEN-CS3K-TXWH-001', 1, '2025-06-16 08:38:44'),
(5, 2, 'GEN-CS3K-TXWH-002', 1, '2025-06-16 08:38:44'),
(6, 3, 'SMA-SB5-SN101', 1, '2025-06-16 08:38:44'),
(7, 3, 'SMA-SB5-SN102', 1, '2025-06-16 08:38:44'),
(8, 4, 'SMA-SB5-SN201', 1, '2025-06-16 08:38:44'),
(9, 5, 'LGC-RESU10H-PALLET01', 10, '2025-06-16 08:38:44'),
(10, 5, 'LGC-RESU10H-PALLET02', 10, '2025-06-16 08:38:44'),
(11, 6, 'GEN-IRXR100-CAWH-BATCH001', 50, '2025-06-16 08:38:44'),
(12, 8, 'GEN-IQ7P-NJWH-001', 1, '2025-06-16 08:38:44'),
(13, 8, 'GEN-IQ7P-NJWH-002', 1, '2025-06-16 08:38:44'),
(14, 8, 'GEN-IQ7P-NJWH-003', 1, '2025-06-16 08:38:44'),
(15, 8, 'TEST-PANEL-001', 1, '2025-08-25 07:43:29'),
(16, 8, 'TEST-PANEL-002', 1, '2025-08-25 07:43:29'),
(17, 8, 'TEST-PANEL-003', 1, '2025-08-25 07:43:29');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_by` bigint DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Solar Panels', 'Updated description of the category.', 1, '2025-06-16 08:38:44', '2025-07-24 09:44:18'),
(2, 'Inverters', 'Devices to convert DC power from solar panels to AC power.', 1, '2025-06-16 08:38:44', '2025-07-19 13:03:18'),
(3, 'Batteries', 'Energy storage solutions for solar power systems.', 1, '2025-06-16 08:38:44', '2025-07-22 13:41:14'),
(4, 'Mounting System', 'Structures for installing solar panels on roofs or ground.', 1, '2025-06-16 08:38:44', '2025-07-24 09:34:17'),
(35, 'Cate1', 'No description', 1, '2025-07-26 05:12:20', '2025-07-26 05:12:20');

-- --------------------------------------------------------

--
-- Table structure for table `category_attributes`
--

CREATE TABLE `category_attributes` (
  `id` bigint NOT NULL,
  `category_id` bigint NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `input_type` enum('text','number','dropdown') COLLATE utf8mb4_general_ci DEFAULT 'text',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_attributes`
--

INSERT INTO `category_attributes` (`id`, `category_id`, `name`, `input_type`, `created_at`) VALUES
(1, 1, 'Wattage', 'number', '2025-06-16 08:38:44'),
(2, 1, 'Panel Type', 'text', '2025-06-16 08:38:44'),
(3, 1, 'Efficiency (%)', 'number', '2025-06-16 08:38:44'),
(4, 1, 'Dimensions (mm)', 'text', '2025-06-16 08:38:44'),
(5, 2, 'Power Output (W)', 'number', '2025-06-16 08:38:44'),
(6, 2, 'Inverter Type', 'dropdown', '2025-06-16 08:38:44'),
(7, 2, 'Warranty (Years)', 'text', '2025-06-16 08:38:44'),
(8, 3, 'Capacity (kWh)', 'number', '2025-06-16 08:38:44'),
(9, 3, 'Nominal Voltage (V)', 'number', '2025-06-16 08:38:44'),
(10, 3, 'Chemistry', 'dropdown', '2025-06-16 08:38:44'),
(11, 4, 'Material', 'dropdown', '2025-06-16 08:38:44'),
(12, 4, 'Mounting Type', 'dropdown', '2025-06-16 08:38:44'),
(25, 35, 'k1', 'text', '2025-07-26 05:12:20');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('mother','franchise','independent') COLLATE utf8mb4_general_ci NOT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `gst_number` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_account_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_ifsc_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_branch` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `upi_id` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `logo` varchar(200) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `type`, `address`, `gst_number`, `contact_person`, `email`, `phone`, `bank_name`, `bank_account_number`, `bank_ifsc_code`, `bank_branch`, `status`, `created_at`, `updated_at`, `upi_id`, `logo`) VALUES
(1, 'OneHub Mother Company', 'mother', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-06-16 15:00:51', '2025-06-16 15:00:51', '', ''),
(2, 'Solaris Franchise TX', 'franchise', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-06-16 15:00:51', '2025-06-16 15:00:51', '', ''),
(3, 'GreenEnergy Independent Solutions', 'independent', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-06-16 15:00:51', '2025-06-16 15:00:51', '', ''),
(4, 'A2Z SOLAR', 'franchise', 'Vidyaranya pura, Mysore', 'GSTAPEX123456', 'Harish', 'conctact@solarbee.in', '80157693311', 'HDFC Bank', '9876543210', 'HDFB0001234', 'Mysore', 'active', '2025-07-07 12:51:53', '2025-07-07 12:51:53', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint UNSIGNED NOT NULL,
  `company_id` bigint NOT NULL,
  `phone` varchar(15) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text,
  `state` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `lead_source` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `system_requirements` json DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `company_id`, `phone`, `name`, `email`, `address`, `state`, `city`, `pincode`, `lead_source`, `status`, `system_requirements`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '09019940788', 'HARISH N', 'harishprp370@gmail.com', 'GURUKRUPA VALMIKI CIRCLE', 'Karnataka', 'Chitradurga', '577501', 'other', NULL, '[{\"size\": \"10\", \"type\": \"on_grid\", \"details\": null}]', 'Responded to our solar panel discount ad', '2025-08-21 07:44:18', '2025-08-21 23:44:54'),
(2, 1, '8765432109', 'Rajesh Sharma', 'rajesh.sharma@example.com', '123 Green Energy Lane, Sector 18', 'Uttar Pradesh', 'Noida', '201301', 'walk_in', 'qualified', '[{\"size\": \"5KW\", \"type\": \"on_grid\", \"details\": \"Wants battery backup for critical loads\"}, {\"size\": \"2HP\", \"type\": \"solar_pump\", \"details\": \"For agricultural use on farm property\"}]', 'Customer has a 3000 sq ft home with south-facing roof. Interested in financing options. Has monthly electricity bill of approx ₹8000.', '2025-08-21 07:44:46', '2025-08-21 07:44:46');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` bigint NOT NULL,
  `product_id` bigint NOT NULL,
  `warehouse_id` bigint NOT NULL,
  `total_quantity` int NOT NULL DEFAULT '0',
  `barcode_type` enum('manufacturer','generated') COLLATE utf8mb4_general_ci NOT NULL,
  `sale_price` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_id`, `warehouse_id`, `total_quantity`, `barcode_type`, `sale_price`, `created_at`) VALUES
(1, 1, 1, 100, 'manufacturer', 0.00, '2025-06-16 08:38:44'),
(2, 2, 2, 150, 'generated', 0.00, '2025-06-16 08:38:44'),
(3, 3, 1, 30, 'manufacturer', 0.00, '2025-06-16 08:38:44'),
(4, 3, 3, 20, 'manufacturer', 0.00, '2025-06-16 08:38:44'),
(5, 5, 2, 20, 'manufacturer', 0.00, '2025-06-16 08:38:44'),
(6, 6, 1, 500, 'generated', 0.00, '2025-06-16 08:38:44'),
(7, 4, 3, 75, 'generated', 0.00, '2025-06-16 08:38:44'),
(8, 7, 1, 3, 'manufacturer', 0.00, '2025-08-25 07:10:04');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint UNSIGNED NOT NULL,
  `company_id` bigint NOT NULL,
  `customer_id` bigint UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `reference_number` varchar(255) DEFAULT NULL,
  `invoice_date` date NOT NULL,
  `due_date` date NOT NULL,
  `invoice_type` enum('tax_invoice','general_invoice','proforma_invoice') NOT NULL,
  `status` enum('draft','sent','paid','overdue','cancelled') DEFAULT 'draft',
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_type` enum('percentage','fixed') DEFAULT NULL,
  `discount_value` decimal(15,2) DEFAULT '0.00',
  `total_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax_rate` decimal(5,2) DEFAULT '0.00',
  `total_tax` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text,
  `terms_and_conditions` text,
  `created_by` bigint UNSIGNED NOT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `company_id`, `customer_id`, `invoice_number`, `reference_number`, `invoice_date`, `due_date`, `invoice_type`, `status`, `currency`, `subtotal`, `discount_type`, `discount_value`, `total_discount`, `tax_rate`, `total_tax`, `shipping_cost`, `total_amount`, `paid_at`, `notes`, `terms_and_conditions`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'INV-202508-0001', 'REF-001-2025', '2025-08-28', '2025-09-15', 'tax_invoice', 'draft', 'INR', 1800.00, 'percentage', 5.00, 215.00, 18.00, 301.50, 50.00, 1936.50, NULL, 'Please process payment within 15 days', '1. Payment due within 15 days\n2. Late payment charges applicable\n3. Goods once sold cannot be returned', 1, NULL, '2025-08-28 04:45:41', '2025-08-28 10:16:02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint DEFAULT NULL,
  `quantity` decimal(10,3) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `discount_percentage` decimal(5,2) DEFAULT '0.00',
  `tax_rate` decimal(5,2) DEFAULT '0.00',
  `line_total` decimal(15,2) NOT NULL,
  `line_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `line_tax` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `product_id`, `quantity`, `unit_price`, `discount_percentage`, `tax_rate`, `line_total`, `line_discount`, `line_tax`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2.000, 500.00, 10.00, 18.00, 1000.00, 100.00, 162.00, 1062.00, '2025-08-28 04:45:41', '2025-08-28 04:45:41'),
(2, 1, 2, 1.000, 300.00, 0.00, 18.00, 300.00, 0.00, 54.00, 354.00, '2025-08-28 04:45:41', '2025-08-28 04:45:41'),
(3, 1, 3, 5.000, 100.00, 5.00, 18.00, 500.00, 25.00, 85.50, 560.50, '2025-08-28 04:45:41', '2025-08-28 04:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_06_13_142645_create_personal_access_tokens_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` bigint NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `name`, `code`, `created_at`) VALUES
(1, 'User Management', 'users', '2025-06-16 09:30:51'),
(2, 'Role Management', 'roles', '2025-06-16 09:30:51'),
(3, 'Company Management', 'companies', '2025-06-16 09:30:51'),
(4, 'Product Catalog', 'products', '2025-06-16 09:30:51'),
(5, 'Category Management', 'categories', '2025-06-16 09:30:51'),
(6, 'Inventory Management', 'inventory', '2025-06-16 09:30:51'),
(7, 'Warehouse Management', 'warehouses', '2025-06-16 09:30:51'),
(8, 'Customer Management', 'customers', '2025-06-16 09:30:51'),
(9, 'Quotation Management', 'quotations', '2025-06-16 09:30:51'),
(10, 'Invoice Management', 'invoices', '2025-06-16 09:30:51'),
(11, 'Company Setting', 'settings', '2025-08-26 06:56:40');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `code`) VALUES
(1, 'View Users', 'users.view'),
(2, 'Create Users', 'users.create'),
(3, 'Edit Users', 'users.edit'),
(4, 'Delete Users', 'users.delete'),
(5, 'View Roles', 'roles.view'),
(6, 'Create Roles', 'roles.create'),
(7, 'Edit Roles', 'roles.edit'),
(8, 'Delete Roles', 'roles.delete'),
(9, 'Assign Permissions', 'roles.assign_permissions'),
(10, 'View Products', 'products.view'),
(11, 'Create Products', 'products.create'),
(12, 'Edit Products', 'products.edit'),
(13, 'Delete Products', 'products.delete'),
(14, 'View Categories', 'categories.view'),
(15, 'Create Categories', 'categories.create'),
(16, 'Edit Categories', 'categories.edit'),
(17, 'Delete Categories', 'categories.delete'),
(18, 'View Inventory', 'inventory.view'),
(19, 'Add Inventory Link', 'inventory.add'),
(20, 'Update Inventory Link', 'inventory.update'),
(21, 'Delete Inventory Link', 'inventory.delete'),
(22, 'Dispatch Inventory', 'inventory.dispatch'),
(23, 'Receive Inventory', 'inventory.receive'),
(24, 'View Warehouses', 'warehouses.view'),
(25, 'Create Warehouses', 'warehouses.create'),
(26, 'Edit Warehouses', 'warehouses.edit'),
(27, 'Delete Warehouses', 'warehouses.delete'),
(28, 'View Companies', 'companies.view'),
(29, 'Create Companies', 'companies.create'),
(30, 'Edit Companies', 'companies.edit'),
(31, 'Delete Companies', 'companies.delete'),
(32, 'View Quotation', 'quotations.view'),
(33, 'Create Quotation', 'quotations.create'),
(34, 'Export Quotation', 'quotations.export'),
(35, 'View Invoices', 'invoices.view');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, 'api-token', '1098ef73f764145b0b6a52e8b5bd8993baf160c7d8c14b3c39e721f49ce34373', '[\"*\"]', NULL, NULL, '2025-06-13 08:58:57', '2025-06-13 08:58:57'),
(2, 'App\\Models\\User', 1, 'api-token', '16f57f7aec674281cfd537b5d2b5002277b1c51644cfdaf1f0301d41727ddded', '[\"*\"]', '2025-06-16 03:35:24', NULL, '2025-06-16 01:38:19', '2025-06-16 03:35:24'),
(4, 'App\\Models\\User', 1, 'api-token', '6e660daa661300784cfafb72006a40c373e550336231e5440c7bc0b84474e7a8', '[\"*\"]', '2025-06-16 11:16:56', NULL, '2025-06-16 11:10:21', '2025-06-16 11:16:56'),
(5, 'App\\Models\\User', 2, 'api-token', 'b85058ef786e83d47c9ea5e0d39f9aadcb887a6afef24442d472209b7e6da988', '[\"*\"]', '2025-06-18 04:30:25', NULL, '2025-06-18 00:50:34', '2025-06-18 04:30:25'),
(6, 'App\\Models\\User', 2, 'api-token', '49e6ad1f9f56eb37ea1de5cf57d0cabe11f9df86d29ca7b7f77fa3c4e2c5d091', '[\"*\"]', '2025-07-07 13:23:47', NULL, '2025-06-18 04:33:17', '2025-07-07 13:23:47'),
(7, 'App\\Models\\User', 1, 'api-token', '98aa9ccb3d52e4f697d4347f5e44329725dd069dba08b0cede673f77e2d40bc7', '[\"*\"]', NULL, NULL, '2025-06-19 13:45:29', '2025-06-19 13:45:29'),
(8, 'App\\Models\\User', 1, 'api-token', 'f4b0995f1390f50f3d02b14ea2b2d80763744736a103aa710e6a76558a591141', '[\"*\"]', NULL, NULL, '2025-06-19 13:49:11', '2025-06-19 13:49:11'),
(9, 'App\\Models\\User', 1, 'api-token', 'c1e4858f61735590e22c1d2211052b921288cf182b1e275fe3db6d9e6e52c42a', '[\"*\"]', '2025-06-26 07:41:34', NULL, '2025-06-26 07:39:46', '2025-06-26 07:41:34'),
(10, 'App\\Models\\User', 3, 'api-token', '34500c174614917b4c9323d44d5b7574d01bf9f6ca22c0abff8f8d81af1f3bf4', '[\"*\"]', NULL, NULL, '2025-06-26 08:07:33', '2025-06-26 08:07:33'),
(11, 'App\\Models\\User', 3, 'api-token', '62f20e811a7f9bca51ef8afbd510f2e600d94192f229a46878eb41c3b671fa37', '[\"*\"]', NULL, NULL, '2025-06-26 08:10:58', '2025-06-26 08:10:58'),
(12, 'App\\Models\\User', 3, 'api-token', '3364b2e721859f2b0101dbb74bdfdd02d53c8184f3c22f362913e6589dc636cc', '[\"*\"]', NULL, NULL, '2025-06-26 08:11:03', '2025-06-26 08:11:03'),
(13, 'App\\Models\\User', 3, 'api-token', 'c4a5f35e0acdd8fe26e65bfc5c04d83f4103a09ce0c676103670a01933effdf9', '[\"*\"]', NULL, NULL, '2025-06-26 08:11:05', '2025-06-26 08:11:05'),
(14, 'App\\Models\\User', 3, 'api-token', '43d2c24b8eba9da65b924761960229fcf163ca0b54dd63efc40f6f1df25912ff', '[\"*\"]', NULL, NULL, '2025-06-26 08:12:58', '2025-06-26 08:12:58'),
(15, 'App\\Models\\User', 1, 'api-token', 'c3b131e3ad09ec282c79944d5e4dc8c15cfe9f2331d46ec2b32b0859ce85887a', '[\"*\"]', NULL, NULL, '2025-06-26 08:31:33', '2025-06-26 08:31:33'),
(16, 'App\\Models\\User', 1, 'api-token', 'fa0a609de26d56b0719cb43f632641bd2a8170a705083e31079f93c736d4c9ee', '[\"*\"]', NULL, NULL, '2025-06-26 08:36:38', '2025-06-26 08:36:38'),
(17, 'App\\Models\\User', 1, 'api-token', '7f8d8e2668e4b6061227e5f826456f24c16721eabcef02908460908d7491cd78', '[\"*\"]', NULL, NULL, '2025-06-26 08:38:33', '2025-06-26 08:38:33'),
(18, 'App\\Models\\User', 3, 'api-token', '58e2e48c501e578167d69a39327a5562b35183827fa7a1a4e6b2f77d86d266b3', '[\"*\"]', NULL, NULL, '2025-06-26 08:40:12', '2025-06-26 08:40:12'),
(19, 'App\\Models\\User', 3, 'api-token', '6ae9007d9b73cecae925c78be26f93475ec984a47ca61fe9fdc2b5078a182e78', '[\"*\"]', NULL, NULL, '2025-06-28 06:32:38', '2025-06-28 06:32:38'),
(20, 'App\\Models\\User', 3, 'api-token', '82773d94d3c1d1d2cbc5576f3478505f6452402716387452d606562321b36096', '[\"*\"]', NULL, NULL, '2025-06-28 06:33:40', '2025-06-28 06:33:40'),
(21, 'App\\Models\\User', 3, 'api-token', '59c5db620fa631de28fc6fdcad9f5e9b350607bfaae067e6f52374db35ca5878', '[\"*\"]', NULL, NULL, '2025-06-29 17:04:47', '2025-06-29 17:04:47'),
(22, 'App\\Models\\User', 1, 'api-token', 'f9e8d31749955c695458b8e6bf245838ab4ced77f840133c73b10d3ab73f15d5', '[\"*\"]', NULL, NULL, '2025-06-29 17:59:36', '2025-06-29 17:59:36'),
(23, 'App\\Models\\User', 1, 'api-token', '9eefad729bcf6273764de348c665909cf487f2c3439f6a409950b0598a33910a', '[\"*\"]', NULL, NULL, '2025-06-29 18:08:42', '2025-06-29 18:08:42'),
(24, 'App\\Models\\User', 3, 'api-token', '0e73d158d926712af4f57889425303720ad2d85ccda47b9d13474825eee529fc', '[\"*\"]', NULL, NULL, '2025-06-29 18:10:48', '2025-06-29 18:10:48'),
(25, 'App\\Models\\User', 3, 'api-token', 'ede1fce26e95557677ca5465f302563e96c9453245ff420a59e200cf7947ea95', '[\"*\"]', NULL, NULL, '2025-06-29 18:35:06', '2025-06-29 18:35:06'),
(26, 'App\\Models\\User', 1, 'api-token', 'fb5b334a10886e28434bd8c35c1c0158cbdee1a685780fe11a3314f60d7f4f7b', '[\"*\"]', NULL, NULL, '2025-06-29 18:35:46', '2025-06-29 18:35:46'),
(27, 'App\\Models\\User', 1, 'api-token', 'a84b5b4e7c0440a37e51342ce872594fc7fb1735897e6c8137ec8dc4a8328e84', '[\"*\"]', NULL, NULL, '2025-06-29 18:35:47', '2025-06-29 18:35:47'),
(28, 'App\\Models\\User', 1, 'api-token', '5b67b179f21c9b5d824838d9fe563012e6874dd26b9d3d64f1310a29c4d3a783', '[\"*\"]', NULL, NULL, '2025-06-29 18:53:44', '2025-06-29 18:53:44'),
(29, 'App\\Models\\User', 1, 'api-token', '59e1f7239386c6763a8c3c72ad689f633a072c9855d588e76d24f5333e880987', '[\"*\"]', NULL, NULL, '2025-06-29 18:55:08', '2025-06-29 18:55:08'),
(30, 'App\\Models\\User', 1, 'api-token', 'e89358a7efeaf37ab8ee21a094290f3dafba8c5b35176c0dd96fd29d2f977474', '[\"*\"]', NULL, NULL, '2025-06-29 19:04:03', '2025-06-29 19:04:03'),
(31, 'App\\Models\\User', 1, 'api-token', '83e186592a15c5fb5452e1b9f497b02566223aa0466bd6da24543c63606a471c', '[\"*\"]', NULL, NULL, '2025-06-29 19:08:03', '2025-06-29 19:08:03'),
(32, 'App\\Models\\User', 3, 'api-token', '6423b0dedb7391d9b04ca381c322590b87e9fab576ad0ed89e6ffc4feb23b93e', '[\"*\"]', NULL, NULL, '2025-06-29 19:08:35', '2025-06-29 19:08:35'),
(33, 'App\\Models\\User', 3, 'api-token', '3e4287a1516ce54c0ac12a871ea4f3fec344059a82d345e593ae08f24b05cd3d', '[\"*\"]', NULL, NULL, '2025-06-29 19:10:13', '2025-06-29 19:10:13'),
(34, 'App\\Models\\User', 1, 'api-token', '0773bb7a97ba50b8722d5afd55bc6e52a11b1c6012afdc1b2b59461dc8ee4721', '[\"*\"]', NULL, NULL, '2025-06-29 19:10:42', '2025-06-29 19:10:42'),
(35, 'App\\Models\\User', 1, 'api-token', 'e0eab358bc7806b66e5413af4402d6e225dfee2092b5ee15ad4aa080a2acab78', '[\"*\"]', NULL, NULL, '2025-06-30 07:47:54', '2025-06-30 07:47:54'),
(36, 'App\\Models\\User', 1, 'api-token', '05429dae193b217320a305851f2a405b5d15ad0b13a3aeb75045479aee594954', '[\"*\"]', NULL, NULL, '2025-06-30 10:09:03', '2025-06-30 10:09:03'),
(37, 'App\\Models\\User', 1, 'api-token', '4db1cf04caa3c783b666d81ea2af0509e778bf14f529555e7464641de672074c', '[\"*\"]', NULL, NULL, '2025-06-30 10:28:57', '2025-06-30 10:28:57'),
(38, 'App\\Models\\User', 1, 'api-token', '59e9621ca640b4e541da0ff940c26985bfd58256782b97ca5c486b12bece8d63', '[\"*\"]', NULL, NULL, '2025-06-30 10:34:04', '2025-06-30 10:34:04'),
(39, 'App\\Models\\User', 1, 'api-token', '494781f2e8988ce9077e2f9b927b48428f77e7e65d5750203f98a7232a622905', '[\"*\"]', NULL, NULL, '2025-06-30 10:35:55', '2025-06-30 10:35:55'),
(40, 'App\\Models\\User', 1, 'api-token', '77d19021f8ec6ab051108519d25000f0ae469e7d98cde43d59d8b8e795c79443', '[\"*\"]', NULL, NULL, '2025-06-30 10:42:24', '2025-06-30 10:42:24'),
(41, 'App\\Models\\User', 1, 'api-token', '1e0393b5b358ba3034802d05a88de3044d90a07e04fb29923761e378d4f023b4', '[\"*\"]', NULL, NULL, '2025-06-30 10:43:25', '2025-06-30 10:43:25'),
(42, 'App\\Models\\User', 1, 'api-token', '4e01f30eb7e936c03566a9d157cc45fdcda0cb329362da2b6aaf4fe9ec278b14', '[\"*\"]', NULL, NULL, '2025-06-30 10:52:44', '2025-06-30 10:52:44'),
(43, 'App\\Models\\User', 1, 'api-token', '16b4171c3f61e29e91f32b54276e630ef05a7adf2a2193d60ca2ef3a9db4693a', '[\"*\"]', NULL, NULL, '2025-06-30 10:53:01', '2025-06-30 10:53:01'),
(44, 'App\\Models\\User', 1, 'api-token', '98fb75efba2d6e3a99a1b9ee0624817dc76f7dca878bd1a4919c20c9896049eb', '[\"*\"]', NULL, NULL, '2025-06-30 10:54:27', '2025-06-30 10:54:27'),
(45, 'App\\Models\\User', 1, 'api-token', '5bed11f0613c77ab50baa69a25260a895c0f9340af6fae76a267208ae9727f75', '[\"*\"]', '2025-06-30 12:01:37', NULL, '2025-06-30 12:01:31', '2025-06-30 12:01:37'),
(46, 'App\\Models\\User', 1, 'api-token', 'd82112db10c75b92d198409ef6d15cf34ca5db94b97ca5f41ba1bfb986f40f04', '[\"*\"]', '2025-06-30 12:16:09', NULL, '2025-06-30 12:16:06', '2025-06-30 12:16:09'),
(47, 'App\\Models\\User', 1, 'api-token', 'ee72b9001d65559890b31e893c78cd7ab4389ff9d5f59002ec441f737312a076', '[\"*\"]', NULL, NULL, '2025-06-30 12:17:02', '2025-06-30 12:17:02'),
(48, 'App\\Models\\User', 1, 'api-token', '8edd8b5f9fbf834a45d960ca4ef9758861effb2a7c0901f8ee7d2c103b79a77a', '[\"*\"]', '2025-06-30 12:17:31', NULL, '2025-06-30 12:17:29', '2025-06-30 12:17:31'),
(49, 'App\\Models\\User', 1, 'api-token', '4f0c91d1a3eebcaeff81fc3a87e8c770fd7030abaddd2c1fa81cf3eb259d719c', '[\"*\"]', '2025-06-30 13:31:58', NULL, '2025-06-30 13:31:52', '2025-06-30 13:31:58'),
(50, 'App\\Models\\User', 1, 'api-token', 'cf6916a2645230a131f4adf7ff708681db996e85d0cbdaaef64712e957512c43', '[\"*\"]', '2025-06-30 13:37:39', NULL, '2025-06-30 13:34:47', '2025-06-30 13:37:39'),
(51, 'App\\Models\\User', 1, 'api-token', '1259e7330bb12e7103931d8ed1495fa96c93043a9cfdccf2f7509a6d3defd6fe', '[\"*\"]', '2025-06-30 13:55:24', NULL, '2025-06-30 13:55:18', '2025-06-30 13:55:24'),
(52, 'App\\Models\\User', 1, 'api-token', '1d565eb47f40fe7803a03780d6b119defc5934a950d54ea56c058a930474ecc0', '[\"*\"]', '2025-06-30 14:01:06', NULL, '2025-06-30 14:00:56', '2025-06-30 14:01:06'),
(53, 'App\\Models\\User', 1, 'api-token', '14ac1f0f483eab7fb73fd84414fa75dd167814aea73e47aec639affee7dfe715', '[\"*\"]', '2025-06-30 14:17:33', NULL, '2025-06-30 14:17:05', '2025-06-30 14:17:33'),
(54, 'App\\Models\\User', 1, 'api-token', '9173eb726c956d6124f95a9c3cb8c173e15ed12019c34b99822fd1ae3da6bf6b', '[\"*\"]', '2025-06-30 14:22:39', NULL, '2025-06-30 14:22:28', '2025-06-30 14:22:39'),
(55, 'App\\Models\\User', 1, 'api-token', '9134ac3d869a91d40bd651ec2f519c4cea5b0c0cc3cc0029832c13060887fb81', '[\"*\"]', '2025-06-30 14:23:09', NULL, '2025-06-30 14:22:57', '2025-06-30 14:23:09'),
(56, 'App\\Models\\User', 1, 'api-token', '4eb915a97e312d73cb050a23a6a8f0089475939c7933ac8fa297353f399007d7', '[\"*\"]', '2025-06-30 14:53:12', NULL, '2025-06-30 14:52:22', '2025-06-30 14:53:12'),
(57, 'App\\Models\\User', 1, 'api-token', 'c8d006845b051bc485132d32448d286820cb2ac538b396ca70820f15c33b71fb', '[\"*\"]', '2025-06-30 14:59:52', NULL, '2025-06-30 14:59:45', '2025-06-30 14:59:52'),
(58, 'App\\Models\\User', 1, 'api-token', 'f1783e079c77fecb1ed87be5280403a73c0536336ae928ec0c0e032d34577907', '[\"*\"]', '2025-06-30 15:08:04', NULL, '2025-06-30 15:07:55', '2025-06-30 15:08:04'),
(59, 'App\\Models\\User', 1, 'api-token', 'fae1ae9e0aab62a34cc03e6456fd4b8cd1f380c7d51bae466bb9eb459cd02cb3', '[\"*\"]', '2025-06-30 15:10:38', NULL, '2025-06-30 15:10:26', '2025-06-30 15:10:38'),
(60, 'App\\Models\\User', 1, 'api-token', '628c6fd1e19fe7a570fb7a52d253ea380027ba7d6640be93764f9684832a1412', '[\"*\"]', '2025-06-30 15:28:32', NULL, '2025-06-30 15:27:35', '2025-06-30 15:28:32'),
(61, 'App\\Models\\User', 1, 'api-token', '25123108a8ad8269f8de2f375c7d449b67e422d65ce4235335a2a4a7adfb7a8e', '[\"*\"]', '2025-06-30 15:44:19', NULL, '2025-06-30 15:44:05', '2025-06-30 15:44:19'),
(62, 'App\\Models\\User', 1, 'api-token', '1182f2661269f2ae4534042e20ebc34424c14f1f6895d39f0a5a3a43bdbc02ba', '[\"*\"]', '2025-06-30 15:54:33', NULL, '2025-06-30 15:54:27', '2025-06-30 15:54:33'),
(63, 'App\\Models\\User', 1, 'api-token', '13681818d949664a4f268160f41e0c1e05f8b3e717158add98c6019a56c22236', '[\"*\"]', '2025-06-30 16:28:16', NULL, '2025-06-30 16:27:43', '2025-06-30 16:28:16'),
(64, 'App\\Models\\User', 1, 'api-token', '9080d3324b8d40ce35b7f6a5c872ba5c6cb9e2bf3187b5b977b0422f2843ad41', '[\"*\"]', '2025-06-30 16:31:41', NULL, '2025-06-30 16:29:25', '2025-06-30 16:31:41'),
(65, 'App\\Models\\User', 1, 'api-token', '49d83c419d7f63771770a8c441e6fbf05768d653b2c2f98847f8f337b56e3195', '[\"*\"]', '2025-06-30 16:41:30', NULL, '2025-06-30 16:40:11', '2025-06-30 16:41:30'),
(66, 'App\\Models\\User', 1, 'api-token', '6edf5313ce76fe5a27060b6f6ff17a114d81826ccc1dd042bd0084298307c1f3', '[\"*\"]', '2025-06-30 16:56:21', NULL, '2025-06-30 16:55:03', '2025-06-30 16:56:21'),
(67, 'App\\Models\\User', 1, 'api-token', '16893d8603acbe3f3c686b3eea751b477837627829facfc85c804ca0233d1d82', '[\"*\"]', '2025-06-30 17:18:57', NULL, '2025-06-30 17:18:24', '2025-06-30 17:18:57'),
(68, 'App\\Models\\User', 1, 'api-token', '9b36a214ea7b223843196933a294185d1fbf82a6cb2866ad8bd34e47df739801', '[\"*\"]', '2025-06-30 17:24:45', NULL, '2025-06-30 17:24:06', '2025-06-30 17:24:45'),
(69, 'App\\Models\\User', 1, 'api-token', '586c3ca448b3b45ae2ff7d85f0d398914bf1b2960ccc64670b02ed94adf0f9cc', '[\"*\"]', '2025-06-30 17:27:38', NULL, '2025-06-30 17:27:25', '2025-06-30 17:27:38'),
(70, 'App\\Models\\User', 1, 'api-token', 'fc42daff309603228322ee18841e883d6c42984fb1a9e9f9c12665a27ef216cc', '[\"*\"]', '2025-06-30 17:29:06', NULL, '2025-06-30 17:28:42', '2025-06-30 17:29:06'),
(71, 'App\\Models\\User', 1, 'api-token', 'e5be12ca8718cd052282bfaca9792a79b7ff77bc3623680481c0d243539df05a', '[\"*\"]', '2025-06-30 17:33:58', NULL, '2025-06-30 17:30:01', '2025-06-30 17:33:58'),
(72, 'App\\Models\\User', 1, 'api-token', '4ab46dbb05f8cbff28f61fe7db4fbdddf176d1cee48f64274161da8fd78b37ac', '[\"*\"]', '2025-06-30 17:35:38', NULL, '2025-06-30 17:34:59', '2025-06-30 17:35:38'),
(73, 'App\\Models\\User', 1, 'api-token', '3c905bfe849e621d712f0235484bc97ff68099797543d4aad3e43ec1f899e309', '[\"*\"]', '2025-06-30 17:39:01', NULL, '2025-06-30 17:38:36', '2025-06-30 17:39:01'),
(74, 'App\\Models\\User', 1, 'api-token', '1b4185dc74189c6a3967712563e4778cc5d9575d802a050bb7927b98d9f6e859', '[\"*\"]', NULL, NULL, '2025-07-01 02:36:58', '2025-07-01 02:36:58'),
(75, 'App\\Models\\User', 1, 'api-token', 'ac65d16c3a785be36ad1c0c8c57d2a380f2433f80ddf838e33dba54f1a38c8b0', '[\"*\"]', '2025-07-01 02:56:17', NULL, '2025-07-01 02:54:52', '2025-07-01 02:56:17'),
(76, 'App\\Models\\User', 1, 'api-token', 'f647e43333e9bbb6dbf1e79a6e63615500e034350716f12f0dfef93bf3ebd039', '[\"*\"]', '2025-07-01 11:58:32', NULL, '2025-07-01 11:58:18', '2025-07-01 11:58:32'),
(77, 'App\\Models\\User', 1, 'api-token', '998638cd80c390b4ef7c25022e163458601a613cec2864602b773698340a7680', '[\"*\"]', '2025-07-01 12:00:21', NULL, '2025-07-01 11:59:51', '2025-07-01 12:00:21'),
(78, 'App\\Models\\User', 1, 'api-token', 'b86b4272c34214a2c81c087eda9ae52a8dcb7a8cd2d794b0967af6d74a5f4ee7', '[\"*\"]', '2025-07-01 12:08:20', NULL, '2025-07-01 12:08:15', '2025-07-01 12:08:20'),
(79, 'App\\Models\\User', 1, 'api-token', '0424d0a17df05ec14810d4f8b4fcba3d823a7a9e465ced7f688afbe84ab8faba', '[\"*\"]', '2025-07-01 12:10:29', NULL, '2025-07-01 12:09:38', '2025-07-01 12:10:29'),
(80, 'App\\Models\\User', 1, 'api-token', '634359eb234e95863fa254e002574c21bd973fe57952f71a9c07e9e53b79c607', '[\"*\"]', '2025-07-02 16:54:40', NULL, '2025-07-02 16:53:49', '2025-07-02 16:54:40'),
(81, 'App\\Models\\User', 1, 'api-token', '70339eb9a2875dc49084f6fa66066e4686ecb3270908e5c9e902125f293034a3', '[\"*\"]', '2025-07-03 03:22:24', NULL, '2025-07-03 03:22:18', '2025-07-03 03:22:24'),
(82, 'App\\Models\\User', 1, 'api-token', '30ea7ce6f613b4423d68d863dcb2d54e3c803fb84dc7fcfdb5d1790fd67f7bdb', '[\"*\"]', '2025-07-03 04:04:28', NULL, '2025-07-03 04:02:09', '2025-07-03 04:04:28'),
(83, 'App\\Models\\User', 1, 'api-token', '0792cd4389bea72742bd0a7bf0b491c36927bb6be040f171933eb321ad897973', '[\"*\"]', '2025-07-04 03:34:35', NULL, '2025-07-04 03:34:29', '2025-07-04 03:34:35'),
(84, 'App\\Models\\User', 1, 'api-token', 'd56694947d6521b7bd178c4aca1e823639479107735c271a17aa3042e7a7f324', '[\"*\"]', '2025-07-04 03:38:19', NULL, '2025-07-04 03:38:15', '2025-07-04 03:38:19'),
(85, 'App\\Models\\User', 1, 'api-token', '4b31cbe372c993be9ce853061d228f2690d8b327771f4982db5f38d28624e6bc', '[\"*\"]', '2025-07-04 03:47:01', NULL, '2025-07-04 03:46:56', '2025-07-04 03:47:01'),
(86, 'App\\Models\\User', 1, 'api-token', 'e82586a5eaadd7d59607eaa80219a3c644c455b807ff587635fbd28afd6979da', '[\"*\"]', '2025-07-04 03:50:18', NULL, '2025-07-04 03:49:46', '2025-07-04 03:50:18'),
(87, 'App\\Models\\User', 1, 'api-token', '6ce250928d18b43f8aa873dc1e94b39e98b04286383892715af997125cd85ed9', '[\"*\"]', NULL, NULL, '2025-07-04 04:28:28', '2025-07-04 04:28:28'),
(88, 'App\\Models\\User', 1, 'api-token', 'fce11322098c70eb19a47039a4614e3de92258a6b30f30916e9713d006cca6d0', '[\"*\"]', '2025-07-04 04:44:29', NULL, '2025-07-04 04:36:35', '2025-07-04 04:44:29'),
(89, 'App\\Models\\User', 1, 'api-token', 'ff7917ca7677bdec38230d7b10f55c6cbb6c4da6bfb2f58082c093dbb98c0d02', '[\"*\"]', NULL, NULL, '2025-07-04 06:06:41', '2025-07-04 06:06:41'),
(90, 'App\\Models\\User', 1, 'api-token', 'c1d2b0fa6043d99919b8612ca223df88513f6dc755538a04abb08f6734c52b48', '[\"*\"]', NULL, NULL, '2025-07-04 06:13:42', '2025-07-04 06:13:42'),
(91, 'App\\Models\\User', 1, 'api-token', '017e513b3e0427b4442af4f1658628f2fff8471bb7ee7011402eb3ea33b00a4a', '[\"*\"]', NULL, NULL, '2025-07-04 06:14:40', '2025-07-04 06:14:40'),
(92, 'App\\Models\\User', 1, 'api-token', 'bdfda2d97528db0f0bdc586315c4653d9c6cf369810f540fc8c0c67426aad607', '[\"*\"]', NULL, NULL, '2025-07-04 06:15:38', '2025-07-04 06:15:38'),
(93, 'App\\Models\\User', 1, 'api-token', '1371d43ec8ae29a850182a2b108bd550b0d6203c762e16e3770f82dc0941a1ed', '[\"*\"]', '2025-07-04 06:32:23', NULL, '2025-07-04 06:18:58', '2025-07-04 06:32:23'),
(94, 'App\\Models\\User', 1, 'api-token', '3ba1a57c90e03f4b781708d2187b88bc3a609213f92558f17f421a82de834fe5', '[\"*\"]', '2025-07-04 06:25:08', NULL, '2025-07-04 06:25:04', '2025-07-04 06:25:08'),
(95, 'App\\Models\\User', 1, 'api-token', '155f3f51dc2203301d87254b92a15337776058a2e83e3021397141f356ff044d', '[\"*\"]', '2025-07-04 06:26:39', NULL, '2025-07-04 06:26:21', '2025-07-04 06:26:39'),
(96, 'App\\Models\\User', 1, 'api-token', 'e22a62092de12d7c1a606588192dca1de1e278f52e9b4acfdfbc23fa60ad17eb', '[\"*\"]', '2025-07-04 06:29:22', NULL, '2025-07-04 06:29:01', '2025-07-04 06:29:22'),
(97, 'App\\Models\\User', 1, 'api-token', '4846c4e6ea3a56fbff1bae9f327eb05f36696cb1eb29956a4959f279d87035a6', '[\"*\"]', '2025-07-04 06:36:10', NULL, '2025-07-04 06:36:05', '2025-07-04 06:36:10'),
(98, 'App\\Models\\User', 1, 'api-token', '0f19cff9efe7cc59c4bcd74898586c51078c3e6865dcbfc4e046a5ea93262e65', '[\"*\"]', '2025-07-04 06:36:49', NULL, '2025-07-04 06:36:44', '2025-07-04 06:36:49'),
(99, 'App\\Models\\User', 1, 'api-token', '7039c5df648e839df3413ee713477131fd5dca9e6ef786f87d153410e24ad65e', '[\"*\"]', '2025-07-04 06:39:29', NULL, '2025-07-04 06:39:21', '2025-07-04 06:39:29'),
(100, 'App\\Models\\User', 1, 'api-token', '57dc30c9eb35b4d9b5504cc1fcc15be1cc95e05f27e2e196a55f84b1de5f8ad1', '[\"*\"]', '2025-07-04 06:40:08', NULL, '2025-07-04 06:39:58', '2025-07-04 06:40:08'),
(101, 'App\\Models\\User', 1, 'api-token', '90d819c38d2228fbe3ff0e48f099a14c2c77da9dcef234a912696ca9c63c4d85', '[\"*\"]', '2025-07-04 06:44:34', NULL, '2025-07-04 06:41:13', '2025-07-04 06:44:34'),
(102, 'App\\Models\\User', 1, 'api-token', 'd5098977d9ed9181ad7539d9c587b2f2f2f2dbc7f2909dc9f29fbb0f72037010', '[\"*\"]', '2025-07-04 06:51:44', NULL, '2025-07-04 06:50:40', '2025-07-04 06:51:44'),
(103, 'App\\Models\\User', 1, 'api-token', 'e42f7889202e2d51d9e11f1472f29001ab42015ba6d42e66d8517085b12e72d0', '[\"*\"]', '2025-07-04 06:52:26', NULL, '2025-07-04 06:52:19', '2025-07-04 06:52:26'),
(104, 'App\\Models\\User', 1, 'api-token', 'abbaa1aa5e157890be3ed36028f95f64a439f21ebd81b270ce1fe79846d0c7eb', '[\"*\"]', '2025-07-04 06:53:15', NULL, '2025-07-04 06:53:07', '2025-07-04 06:53:15'),
(105, 'App\\Models\\User', 1, 'api-token', 'e380adf0b7d9dd67c135420f4917fdc918775665991ab8517d081e8263aa31c2', '[\"*\"]', '2025-07-04 06:54:01', NULL, '2025-07-04 06:53:51', '2025-07-04 06:54:01'),
(106, 'App\\Models\\User', 1, 'api-token', '74c5249d59892bb2f957eb2d43076757737349407d9c701256cf8554fcdcafa4', '[\"*\"]', '2025-07-04 06:54:24', NULL, '2025-07-04 06:54:18', '2025-07-04 06:54:24'),
(107, 'App\\Models\\User', 1, 'api-token', 'd92054574d0e45483b9bac86a27e597b93fe632a507c6812ebdc92778a6e2608', '[\"*\"]', '2025-07-04 06:55:26', NULL, '2025-07-04 06:55:19', '2025-07-04 06:55:26'),
(108, 'App\\Models\\User', 1, 'api-token', 'd0f47b5e63678ea1acb75b499e814fcad6b4ebb11fd12963230a12b2227030aa', '[\"*\"]', '2025-07-04 06:55:57', NULL, '2025-07-04 06:55:51', '2025-07-04 06:55:57'),
(109, 'App\\Models\\User', 1, 'api-token', 'ee24b3e8c9a42fe34893fbecd0f55a9d23da24f356a97f2d98aa8a414178c3a4', '[\"*\"]', '2025-07-04 06:56:33', NULL, '2025-07-04 06:56:27', '2025-07-04 06:56:33'),
(110, 'App\\Models\\User', 1, 'api-token', '874b70115a62119a95cb743261a82610e0940e4faeac2165a1f1cdb320add745', '[\"*\"]', '2025-07-04 06:56:56', NULL, '2025-07-04 06:56:50', '2025-07-04 06:56:56'),
(111, 'App\\Models\\User', 1, 'api-token', 'a12d3b63d67ad019818a2de9fba6608340a441ac424b15b622b1024fea954a6d', '[\"*\"]', '2025-07-04 06:57:28', NULL, '2025-07-04 06:57:20', '2025-07-04 06:57:28'),
(112, 'App\\Models\\User', 1, 'api-token', '1f43acf67f78824ca29c54430d6f1b16fc65b5c1912b49536daa881d85c9eee0', '[\"*\"]', '2025-07-04 06:57:57', NULL, '2025-07-04 06:57:51', '2025-07-04 06:57:57'),
(113, 'App\\Models\\User', 1, 'api-token', '34a62c7ef6e528c947af230f9b9094e2d7a8c2d6b7816535296e422ca766060c', '[\"*\"]', '2025-07-04 07:03:19', NULL, '2025-07-04 07:03:06', '2025-07-04 07:03:19'),
(114, 'App\\Models\\User', 1, 'api-token', '9f850c086a4eb5ba3e60397b2686923d45bd0db198d5327c2cb070ef80ea0151', '[\"*\"]', '2025-07-04 07:05:12', NULL, '2025-07-04 07:05:02', '2025-07-04 07:05:12'),
(115, 'App\\Models\\User', 1, 'api-token', 'ff7a9e7d1111becf896937335cc7584890469c27bb60a3023011b2ba18b2073a', '[\"*\"]', '2025-07-04 07:07:20', NULL, '2025-07-04 07:06:44', '2025-07-04 07:07:20'),
(116, 'App\\Models\\User', 1, 'api-token', '35e160832c17983b90d96cc567bfd98b781cc228252a16c438e2858f57e9324b', '[\"*\"]', '2025-07-04 07:17:42', NULL, '2025-07-04 07:16:58', '2025-07-04 07:17:42'),
(117, 'App\\Models\\User', 1, 'api-token', '99d36bf77239405b0061274a8ae60606194117494291521c28fd631ec30df45a', '[\"*\"]', '2025-07-06 06:46:17', NULL, '2025-07-06 06:42:51', '2025-07-06 06:46:17'),
(118, 'App\\Models\\User', 1, 'api-token', '78b676aefa5697c354e58d1e03e60ec76735ebfff01ee0d8dc2e69b4f1ad5bb7', '[\"*\"]', '2025-07-06 13:20:36', NULL, '2025-07-06 13:19:29', '2025-07-06 13:20:36'),
(119, 'App\\Models\\User', 1, 'api-token', '67a16ea8c77faef7ad0518f73f98ca308fdeba50dd07f740c91f9739b936df06', '[\"*\"]', NULL, NULL, '2025-07-06 14:48:15', '2025-07-06 14:48:15'),
(120, 'App\\Models\\User', 1, 'api-token', '25d7b7389c9e248cf58c248960a183e5173ba6e6babb4f3d0584fddd66dced9e', '[\"*\"]', '2025-07-06 14:53:20', NULL, '2025-07-06 14:50:49', '2025-07-06 14:53:20'),
(121, 'App\\Models\\User', 1, 'api-token', 'a18b0cee97fc2c69bb8ec6fbf98cadbaeca5411aa7c81fd2b7e97a4f305fe402', '[\"*\"]', NULL, NULL, '2025-07-06 14:57:46', '2025-07-06 14:57:46'),
(122, 'App\\Models\\User', 1, 'api-token', '3f1391bb9034bf4b400a0455853a84060879fdd570142818e9a80c09e91e095e', '[\"*\"]', '2025-07-06 15:05:32', NULL, '2025-07-06 15:05:17', '2025-07-06 15:05:32'),
(123, 'App\\Models\\User', 1, 'api-token', '9d714f5fef547c8f033a3891172914e6ac9e5d214442f9bd7c15ba5d003e3bdd', '[\"*\"]', '2025-07-06 16:22:38', NULL, '2025-07-06 16:22:22', '2025-07-06 16:22:38'),
(124, 'App\\Models\\User', 3, 'api-token', '8b06838f1d2b77557d5ca2fed622b9dfb9edeeeabed257a38fba0397062d0831', '[\"*\"]', NULL, NULL, '2025-07-06 17:18:16', '2025-07-06 17:18:16'),
(125, 'App\\Models\\User', 1, 'api-token', '002b020b7e5b4f8dfc531724d1b274e46add24d50da985be495a8c3a7be016a8', '[\"*\"]', '2025-07-07 04:05:03', NULL, '2025-07-07 04:04:30', '2025-07-07 04:05:03'),
(126, 'App\\Models\\User', 1, 'api-token', '6cbeaedf6c5e58dbedcc6f3779a1d55d7c5d4ef4c192ef7932c780f3882f2170', '[\"*\"]', '2025-07-07 04:18:42', NULL, '2025-07-07 04:13:15', '2025-07-07 04:18:42'),
(127, 'App\\Models\\User', 1, 'api-token', 'c55a3ea3758d7255250a80db0c55097723eaba3981217ca045d4023da88e28b0', '[\"*\"]', NULL, NULL, '2025-07-07 04:32:33', '2025-07-07 04:32:33'),
(128, 'App\\Models\\User', 1, 'api-token', '62c46737cd6b4a744a7428c5900bd778e7af5c09e0e33913f0669c107b7c5f4f', '[\"*\"]', '2025-07-07 04:46:26', NULL, '2025-07-07 04:46:22', '2025-07-07 04:46:26'),
(129, 'App\\Models\\User', 1, 'api-token', 'dda8b896bdbca84f3afbeac1729ae2e8cb09cb298b53d04fd1c543288be55e7a', '[\"*\"]', '2025-07-07 04:47:29', NULL, '2025-07-07 04:47:07', '2025-07-07 04:47:29'),
(130, 'App\\Models\\User', 1, 'api-token', '798209356e2c961980d61be479a739f2616fceccd1348f9814a76dc326c6f264', '[\"*\"]', '2025-07-07 05:42:44', NULL, '2025-07-07 05:42:40', '2025-07-07 05:42:44'),
(131, 'App\\Models\\User', 1, 'api-token', '0f3a9b5819831d1397327f6486a2c39193f35abdd9a7723cb41e5f7a8a25e221', '[\"*\"]', '2025-07-07 12:30:47', NULL, '2025-07-07 12:30:43', '2025-07-07 12:30:47'),
(132, 'App\\Models\\User', 1, 'api-token', '47fa232a757c87e0619763f66f742daa28f47c69a0fc886cca0e6e7757c01333', '[\"*\"]', '2025-07-07 12:51:53', NULL, '2025-07-07 12:47:28', '2025-07-07 12:51:53'),
(133, 'App\\Models\\User', 1, 'api-token', '91377f98bd2d1aacc7b63bbf3ecc704b3a62614b84facba216a01dd8683da840', '[\"*\"]', NULL, NULL, '2025-07-07 13:02:37', '2025-07-07 13:02:37'),
(134, 'App\\Models\\User', 3, 'api-token', 'ef4ea685aa6de20bcfd5aa1a32aa78c92dff5711664b46c6c620bcf7012fd7c7', '[\"*\"]', NULL, NULL, '2025-07-07 13:03:18', '2025-07-07 13:03:18'),
(135, 'App\\Models\\User', 1, 'api-token', 'f37767b71f36f827a2927fed47b963c2e24d965656424e1dd4508f2e017147f8', '[\"*\"]', '2025-07-07 13:09:38', NULL, '2025-07-07 13:03:53', '2025-07-07 13:09:38'),
(136, 'App\\Models\\User', 1, 'api-token', 'd8043ba445996667a82ec5d251f81ecbdb2a7ed7ad8eab8c92e52e348c1918cc', '[\"*\"]', '2025-07-07 13:58:41', NULL, '2025-07-07 13:11:57', '2025-07-07 13:58:41'),
(137, 'App\\Models\\User', 1, 'api-token', '16599916ba96745196ddb047d88651299c02e12599720142b1c3b3a04e96676e', '[\"*\"]', '2025-07-23 05:46:07', NULL, '2025-07-07 13:25:28', '2025-07-23 05:46:07'),
(138, 'App\\Models\\User', 1, 'api-token', '71038e7dcce9fc775daede834efe82471808f001d6d3e1c4434dcbc4ef2984c3', '[\"*\"]', '2025-07-08 04:13:10', NULL, '2025-07-08 04:12:09', '2025-07-08 04:13:10'),
(139, 'App\\Models\\User', 1, 'api-token', '48dd61930bde2eb026380b80be4bb6857f8378f89c4a789d6dd5714555adece7', '[\"*\"]', '2025-07-08 06:43:38', NULL, '2025-07-08 06:42:53', '2025-07-08 06:43:38'),
(140, 'App\\Models\\User', 1, 'api-token', 'e6952d264b98222f8fd587aa94daf0acf11f63accfda7bf8e21aaebe0c19bdf5', '[\"*\"]', NULL, NULL, '2025-07-09 16:11:35', '2025-07-09 16:11:35'),
(141, 'App\\Models\\User', 1, 'api-token', '2135300644d65b993e1f52a2104df74e665809dfb4b5aa44ffe0282836410b39', '[\"*\"]', '2025-07-09 16:22:19', NULL, '2025-07-09 16:19:36', '2025-07-09 16:22:19'),
(142, 'App\\Models\\User', 1, 'api-token', '17c53ef1b41394e79b2a32d14e3002fe1cee8a33930aad361849f513cc32f5f6', '[\"*\"]', '2025-07-09 17:41:05', NULL, '2025-07-09 17:41:00', '2025-07-09 17:41:05'),
(143, 'App\\Models\\User', 1, 'api-token', '398b973f853f69a0acc5a3a50cc1a00778ee833ef81c1ff337e20a5e6b9b4bd5', '[\"*\"]', '2025-07-09 17:44:35', NULL, '2025-07-09 17:44:30', '2025-07-09 17:44:35'),
(144, 'App\\Models\\User', 1, 'api-token', '1d99c26d94d8e7f9650c744aa83c73ce5f477f01bed18480fb612a8134ee3f2b', '[\"*\"]', '2025-07-09 17:48:00', NULL, '2025-07-09 17:47:38', '2025-07-09 17:48:00'),
(145, 'App\\Models\\User', 1, 'api-token', '04ba8913bff7df80c2cf1128c234953aa9360ef9c6010dca35adf3984632af09', '[\"*\"]', '2025-07-09 18:16:37', NULL, '2025-07-09 18:14:53', '2025-07-09 18:16:37'),
(146, 'App\\Models\\User', 1, 'api-token', 'dc28c3cfb0d9d894e8eef4efd27e54e9a148ea00b94732fa2b3d1e612b24bb81', '[\"*\"]', '2025-07-09 18:23:26', NULL, '2025-07-09 18:23:09', '2025-07-09 18:23:26'),
(147, 'App\\Models\\User', 1, 'api-token', '5ff8b4682f54c053a51afc6d349311981e9e5fa3156061f626e9b61dcdc2500e', '[\"*\"]', '2025-07-09 18:35:01', NULL, '2025-07-09 18:33:46', '2025-07-09 18:35:01'),
(148, 'App\\Models\\User', 1, 'api-token', '45ad10637439e1509c9446cc702e998847c857b8a0321da647e2a49fdf0c0d1e', '[\"*\"]', '2025-07-09 18:57:24', NULL, '2025-07-09 18:56:42', '2025-07-09 18:57:24'),
(149, 'App\\Models\\User', 1, 'api-token', '2a20160492551a446c440061b37f071a361881e3c20cca8b3e82109befae309d', '[\"*\"]', '2025-07-10 03:13:59', NULL, '2025-07-10 03:13:53', '2025-07-10 03:13:59'),
(150, 'App\\Models\\User', 1, 'api-token', 'edae205158b397cead6ebe65f0778d82e541bfda6aed35cdb4ce4f288eb21da6', '[\"*\"]', '2025-07-10 03:46:27', NULL, '2025-07-10 03:46:23', '2025-07-10 03:46:27'),
(151, 'App\\Models\\User', 1, 'api-token', '303a95f250a4a14373899cb2a951dcb97b7d8bbbd053804a865f6e6ece2d54be', '[\"*\"]', '2025-07-10 03:47:41', NULL, '2025-07-10 03:47:01', '2025-07-10 03:47:41'),
(152, 'App\\Models\\User', 1, 'api-token', '89c9055e2a259336c41f93558399af33ccf399e578c2bb94a1137bf1e3175266', '[\"*\"]', '2025-07-10 03:49:58', NULL, '2025-07-10 03:49:16', '2025-07-10 03:49:58'),
(153, 'App\\Models\\User', 1, 'api-token', 'dba127dd0e2ce04b19b1581a3cc2edfa69ab89f5d27805ee1e8aee0163917063', '[\"*\"]', '2025-07-10 04:09:53', NULL, '2025-07-10 04:09:21', '2025-07-10 04:09:53'),
(154, 'App\\Models\\User', 1, 'api-token', 'caeaaf25027154481de832aa3081b58b8402b58a0e87ef545af77f61b9822a7a', '[\"*\"]', '2025-07-10 04:15:04', NULL, '2025-07-10 04:14:45', '2025-07-10 04:15:04'),
(155, 'App\\Models\\User', 1, 'api-token', '77ca0870800eede833892b83a6e2e3e88540728f7b8d426bcf0e78837017832d', '[\"*\"]', '2025-07-10 04:17:41', NULL, '2025-07-10 04:17:35', '2025-07-10 04:17:41'),
(156, 'App\\Models\\User', 1, 'api-token', '0b39a960a56c2e8246863ee7d600095ffb6a48d21eb7ea3d5401b1381454a230', '[\"*\"]', '2025-07-10 04:21:09', NULL, '2025-07-10 04:20:02', '2025-07-10 04:21:09'),
(157, 'App\\Models\\User', 1, 'api-token', 'c3b0ad4ba74697802715d2f37e4aec71790f2069e939a8057bbcaf88939de8b6', '[\"*\"]', '2025-07-10 04:24:04', NULL, '2025-07-10 04:23:58', '2025-07-10 04:24:04'),
(158, 'App\\Models\\User', 1, 'api-token', '22a1fd4cce61aed8904fd203f9679f34e394ff2a5b8195d9b36cd2c587a53d2f', '[\"*\"]', '2025-07-10 04:27:40', NULL, '2025-07-10 04:24:43', '2025-07-10 04:27:40'),
(159, 'App\\Models\\User', 1, 'api-token', '28e515a1ba5df884e62537eb0cc254dc31cf1eb568984fce9583af9b92fc0097', '[\"*\"]', '2025-07-10 04:31:11', NULL, '2025-07-10 04:28:08', '2025-07-10 04:31:11'),
(160, 'App\\Models\\User', 1, 'api-token', '93783623c16a3d5704d8a2ca30ccdb75c2fe81b296557dbc6d3a730848980025', '[\"*\"]', '2025-07-10 04:33:25', NULL, '2025-07-10 04:33:06', '2025-07-10 04:33:25'),
(161, 'App\\Models\\User', 1, 'api-token', '93e7b1287919bced937d7bc47e761c62ced687dfb193e765c0fce0f803a532a3', '[\"*\"]', '2025-07-18 11:32:48', NULL, '2025-07-10 04:51:53', '2025-07-18 11:32:48'),
(162, 'App\\Models\\User', 1, 'api-token', 'f2a725b709daba8d1adf46b1e81c8dbaea274a54496cc3edba902a009f455d16', '[\"*\"]', '2025-07-10 05:44:58', NULL, '2025-07-10 05:29:37', '2025-07-10 05:44:58'),
(163, 'App\\Models\\User', 1, 'api-token', '75eb61316f3e7fc5d0f327885c58bba759dbb66687d474ffd2be204170e1fd69', '[\"*\"]', '2025-07-10 05:39:39', NULL, '2025-07-10 05:39:33', '2025-07-10 05:39:39'),
(164, 'App\\Models\\User', 1, 'api-token', '218a337359c02fc51bd1cae7f36c134cc19cb765f3c6e3a02fafd92e051c31d8', '[\"*\"]', '2025-07-10 05:45:25', NULL, '2025-07-10 05:45:16', '2025-07-10 05:45:25'),
(165, 'App\\Models\\User', 1, 'api-token', '5bff02e7a74ac4a3a1adda68d29cfde3e351bda79c8d2ab04e99c093570ca143', '[\"*\"]', '2025-07-10 07:01:22', NULL, '2025-07-10 07:01:17', '2025-07-10 07:01:22'),
(166, 'App\\Models\\User', 1, 'api-token', 'b9327fd99321a1e6edd8e48dfd81592d1550baafac7decba23d0cfceb8869ff3', '[\"*\"]', '2025-07-10 07:10:24', NULL, '2025-07-10 07:10:22', '2025-07-10 07:10:24'),
(167, 'App\\Models\\User', 1, 'api-token', '8bc490df284fbe3df24838aff43c1a90eaf71fcdca62ec0151ba160805ebce71', '[\"*\"]', NULL, NULL, '2025-07-10 08:17:17', '2025-07-10 08:17:17'),
(168, 'App\\Models\\User', 1, 'api-token', '1239741bae1e20994848660a61e7a2a7dc731d26ce665d17af223becb4d07cb7', '[\"*\"]', '2025-07-10 08:55:51', NULL, '2025-07-10 08:54:49', '2025-07-10 08:55:51'),
(169, 'App\\Models\\User', 1, 'api-token', 'dd9cd426c97e4882df0425365188cf890ab874400ef5d14636715baa04c6d51a', '[\"*\"]', '2025-07-10 09:35:17', NULL, '2025-07-10 09:35:11', '2025-07-10 09:35:17'),
(170, 'App\\Models\\User', 1, 'api-token', 'f420842f2928fef8131e3c258ae60613c287701ba11bfb9e080abe57dfda9b27', '[\"*\"]', '2025-07-10 10:21:59', NULL, '2025-07-10 09:39:13', '2025-07-10 10:21:59'),
(171, 'App\\Models\\User', 1, 'api-token', 'cfa7157beea6600b3e3741c10def67543b508681ed95fa67f0e6dd196c8e7702', '[\"*\"]', '2025-07-10 10:52:38', NULL, '2025-07-10 10:37:52', '2025-07-10 10:52:38'),
(172, 'App\\Models\\User', 1, 'api-token', '2e2b7492c0ae9ef752de33cb0fc5a390618fddbbb31140eb83e3319f607621c6', '[\"*\"]', '2025-07-10 10:57:21', NULL, '2025-07-10 10:56:25', '2025-07-10 10:57:21'),
(173, 'App\\Models\\User', 1, 'api-token', 'e34c27d12926ce88925db55dd8a422adc5f563a24472c5b066fb5f35d74d6c9d', '[\"*\"]', '2025-07-10 11:01:13', NULL, '2025-07-10 11:00:10', '2025-07-10 11:01:13'),
(174, 'App\\Models\\User', 1, 'api-token', '2d98a8f6d8eacb34fe01bac201cd18bd51b912b2d0946a8d3cacd250ba7da25d', '[\"*\"]', '2025-07-10 11:11:54', NULL, '2025-07-10 11:11:47', '2025-07-10 11:11:54'),
(175, 'App\\Models\\User', 1, 'api-token', 'fd03b6efcebedb987136d5e40dccf3126a070c5ef0e937449863fa800d9509cc', '[\"*\"]', '2025-07-10 11:55:08', NULL, '2025-07-10 11:53:49', '2025-07-10 11:55:08'),
(176, 'App\\Models\\User', 1, 'api-token', '66ac6c46e2648ccc0fd834c0e22a5804c4554c96f7048eed0c6e25cdb25be1e5', '[\"*\"]', '2025-07-10 12:00:13', NULL, '2025-07-10 12:00:05', '2025-07-10 12:00:13'),
(177, 'App\\Models\\User', 1, 'api-token', 'a5986873d174f71f3e6057e46913e32131eefdd9b95b4892ccb9f783cd5c92c8', '[\"*\"]', '2025-07-10 12:07:49', NULL, '2025-07-10 12:07:42', '2025-07-10 12:07:49'),
(178, 'App\\Models\\User', 1, 'api-token', 'eec2a2aa67709641fcbb776a3e74fdc7b35308c26ac2bbd8c02775fdb93ccd06', '[\"*\"]', '2025-07-10 12:24:48', NULL, '2025-07-10 12:24:46', '2025-07-10 12:24:48'),
(179, 'App\\Models\\User', 1, 'api-token', '40f5f7061124a26d5de4e6ac950dd39bc914d0c61e86a3cc67ffe59773cd1018', '[\"*\"]', NULL, NULL, '2025-07-10 12:25:33', '2025-07-10 12:25:33'),
(180, 'App\\Models\\User', 1, 'api-token', '98cbd73d46cf169755db08be76fd535ed8285f546248dd210ba754097265c4b1', '[\"*\"]', '2025-07-10 12:26:11', NULL, '2025-07-10 12:26:01', '2025-07-10 12:26:11'),
(181, 'App\\Models\\User', 1, 'api-token', 'b9eba5d0970324b1215221b2bbfe4246cb363fa06dd1e9277193543285208632', '[\"*\"]', '2025-07-10 12:28:56', NULL, '2025-07-10 12:28:54', '2025-07-10 12:28:56'),
(182, 'App\\Models\\User', 1, 'api-token', '0938b3ff74e042aa316dce73934361e1e074b03a1b02348f58bf7ffd5fe7023f', '[\"*\"]', '2025-07-10 12:29:20', NULL, '2025-07-10 12:29:18', '2025-07-10 12:29:20'),
(183, 'App\\Models\\User', 1, 'api-token', '9be8ddbcb5cde49ea7e939ace9e46dcf7b0b263e04cd610d5235bf6a92c8423e', '[\"*\"]', '2025-07-10 12:30:53', NULL, '2025-07-10 12:30:50', '2025-07-10 12:30:53'),
(184, 'App\\Models\\User', 1, 'api-token', 'cb42c029604049d1f98e1a7ed519f1b1c5c350138c081cf116616ab4d338f9cd', '[\"*\"]', '2025-07-10 12:40:21', NULL, '2025-07-10 12:40:18', '2025-07-10 12:40:21'),
(185, 'App\\Models\\User', 1, 'api-token', '6abdceb044c523da3e44fc07459141ddcb54b5c82fed40da573abac0075df87a', '[\"*\"]', '2025-07-10 12:47:00', NULL, '2025-07-10 12:46:46', '2025-07-10 12:47:00'),
(186, 'App\\Models\\User', 1, 'api-token', '5ffeea335ded768849df7d7dd06a8eccb3d134d208608bbf0961b9d1361b061f', '[\"*\"]', '2025-07-10 12:51:38', NULL, '2025-07-10 12:51:18', '2025-07-10 12:51:38'),
(187, 'App\\Models\\User', 1, 'api-token', '6f316b66d3a350057850022793fc9ca7e732f30a08a1919d0641f786a4a0a8c4', '[\"*\"]', '2025-07-10 13:01:28', NULL, '2025-07-10 12:53:50', '2025-07-10 13:01:28'),
(188, 'App\\Models\\User', 1, 'api-token', '2ffe556c5d392e8d3540ac7158f12c93fa6b0fc6fb7f3827d3f40e75297e85b9', '[\"*\"]', '2025-07-10 13:13:46', NULL, '2025-07-10 13:13:35', '2025-07-10 13:13:46'),
(189, 'App\\Models\\User', 1, 'api-token', '809b91cc0d178b10acdeeabfce2679271782c074108ed8a87609e9fa22453afe', '[\"*\"]', '2025-07-10 13:21:27', NULL, '2025-07-10 13:20:21', '2025-07-10 13:21:27'),
(190, 'App\\Models\\User', 1, 'api-token', '053c237bd01b33b683dbb1ce2cf5eab386ed400be41aab47855ee2f862de3410', '[\"*\"]', '2025-07-10 13:23:46', NULL, '2025-07-10 13:23:44', '2025-07-10 13:23:46'),
(191, 'App\\Models\\User', 1, 'api-token', '56907e1404020284309f68cef5232ea15362fd3209000ffc23de5e1c9c1bc8e5', '[\"*\"]', NULL, NULL, '2025-07-10 13:37:19', '2025-07-10 13:37:19'),
(192, 'App\\Models\\User', 1, 'api-token', '6902eaa4328264533dfb0228ddf58274c1bc0918eab3f392eb1aa71d2bc9358e', '[\"*\"]', NULL, NULL, '2025-07-10 13:38:26', '2025-07-10 13:38:26'),
(193, 'App\\Models\\User', 1, 'api-token', '10b6ab6b65e3e8139f46ea51238a10a4cf22e5d5ec5b38301bcdcc6b08d442e2', '[\"*\"]', NULL, NULL, '2025-07-10 13:40:41', '2025-07-10 13:40:41'),
(194, 'App\\Models\\User', 1, 'api-token', 'ac2ca2994e9d649211d6bba14f1e3bd6c6507248580a27331704361dbf53cb3e', '[\"*\"]', NULL, NULL, '2025-07-10 13:42:08', '2025-07-10 13:42:08'),
(195, 'App\\Models\\User', 1, 'api-token', 'b892953ad676c778f79b1bdc3701042f2c18cfa180419f4bd2063779b117f397', '[\"*\"]', NULL, NULL, '2025-07-10 13:46:14', '2025-07-10 13:46:14'),
(196, 'App\\Models\\User', 1, 'api-token', '68a328fb3a3d6987f1149c1695b09df5caf28cff6d5dddc0d1ddba34edee1c12', '[\"*\"]', '2025-07-10 13:47:28', NULL, '2025-07-10 13:46:16', '2025-07-10 13:47:28'),
(197, 'App\\Models\\User', 1, 'api-token', '7c3a1ae662c21a89229b181533942fb9275262a9a6635a6025474365322d51ca', '[\"*\"]', NULL, NULL, '2025-07-10 13:52:35', '2025-07-10 13:52:35'),
(198, 'App\\Models\\User', 1, 'api-token', '5e1056f34d2dcc6fb426d48e03ac6ec9be644be2240d6e05df7d4ae81edcb5d3', '[\"*\"]', NULL, NULL, '2025-07-10 16:20:25', '2025-07-10 16:20:25'),
(199, 'App\\Models\\User', 1, 'api-token', 'dc1469aa62e323d620f8de223b12bed8340f0705028dccb9a292455b27eba714', '[\"*\"]', '2025-07-11 05:10:40', NULL, '2025-07-11 05:09:30', '2025-07-11 05:10:40'),
(200, 'App\\Models\\User', 1, 'api-token', 'df0f470a83500045daf4f734ade8ebffc810b11753bbdf649b4ec147c85b894e', '[\"*\"]', '2025-07-11 05:44:34', NULL, '2025-07-11 05:44:24', '2025-07-11 05:44:34'),
(201, 'App\\Models\\User', 1, 'api-token', 'ec27cef29df05cccd88e821a6cfe8ecf05b683341cce57be1f138602cb7fa4e4', '[\"*\"]', '2025-07-11 05:45:07', NULL, '2025-07-11 05:45:04', '2025-07-11 05:45:07'),
(202, 'App\\Models\\User', 1, 'api-token', '41dc81a3f439d4114aaf436ccb55e944fbc7d9cf3c62394b3107cddb72269486', '[\"*\"]', '2025-07-11 05:45:48', NULL, '2025-07-11 05:45:45', '2025-07-11 05:45:48'),
(203, 'App\\Models\\User', 1, 'api-token', 'c46fa4489847a107acd99acd0b48859a314f874ee4c2eef6dc4b096ad33df127', '[\"*\"]', '2025-07-11 05:46:59', NULL, '2025-07-11 05:46:56', '2025-07-11 05:46:59'),
(204, 'App\\Models\\User', 1, 'api-token', '695b90aa7dde2e40ad1af93dee78591fdf73c7f1a14c490a4fcd6c2aa43eb6fb', '[\"*\"]', '2025-07-11 05:49:48', NULL, '2025-07-11 05:49:37', '2025-07-11 05:49:48'),
(205, 'App\\Models\\User', 1, 'api-token', 'be25e17acd1c2dd1cfd772651cfff76d1fe9aee74f3b8f67d88c8f9469170767', '[\"*\"]', '2025-07-11 05:50:18', NULL, '2025-07-11 05:50:16', '2025-07-11 05:50:18'),
(206, 'App\\Models\\User', 1, 'api-token', 'bc19f2fba8ef9a5b12905e4ec6a15ad71afff57569b1fc5bfd793998d7c94cb3', '[\"*\"]', '2025-07-11 06:13:48', NULL, '2025-07-11 06:12:25', '2025-07-11 06:13:48'),
(207, 'App\\Models\\User', 1, 'api-token', 'a717b622c8f55583ffc2268420f06e6244b78ba8f536375d1530872b8178be08', '[\"*\"]', '2025-07-11 06:22:22', NULL, '2025-07-11 06:20:27', '2025-07-11 06:22:22'),
(208, 'App\\Models\\User', 1, 'api-token', '7a330220f78f91657be3fd78e78562ed39eb1fe4d918e9de5abf6446dbae1137', '[\"*\"]', '2025-07-11 10:56:53', NULL, '2025-07-11 10:48:48', '2025-07-11 10:56:53'),
(209, 'App\\Models\\User', 1, 'api-token', '260dde25c798a1b47c976ecf26df9c29111501e72817d8d48098c2bcadbf29cc', '[\"*\"]', '2025-07-11 11:35:29', NULL, '2025-07-11 11:28:41', '2025-07-11 11:35:29'),
(210, 'App\\Models\\User', 1, 'api-token', '422b804080b63f583e447b577fa8a7b7a9dc5080cc70cc0ceb8dd6405f722a84', '[\"*\"]', '2025-07-11 11:43:23', NULL, '2025-07-11 11:42:30', '2025-07-11 11:43:23'),
(211, 'App\\Models\\User', 1, 'api-token', 'fb1ff49e9cc8dc370b8cdf3eb9b7d17565f010a6ee7dd0b814896634dac0beb7', '[\"*\"]', '2025-07-13 09:38:34', NULL, '2025-07-13 09:37:48', '2025-07-13 09:38:34'),
(212, 'App\\Models\\User', 1, 'api-token', '0d3590f68614e8df2ba8438bb045429a2ff9182996b9f2640013b387cda286ec', '[\"*\"]', '2025-07-13 15:23:21', NULL, '2025-07-13 15:23:14', '2025-07-13 15:23:21'),
(213, 'App\\Models\\User', 1, 'api-token', '6c8c8206ba24b3373ffcae08b32f3f9ec7f6fff9a7ec3b895bc36f7fcceb2cd5', '[\"*\"]', NULL, NULL, '2025-07-13 16:31:38', '2025-07-13 16:31:38'),
(214, 'App\\Models\\User', 1, 'api-token', '501e28f4a79012313e6e773f7a380cfb196afcb8690c85dae0330c920f20a398', '[\"*\"]', '2025-07-13 16:38:09', NULL, '2025-07-13 16:38:04', '2025-07-13 16:38:09'),
(215, 'App\\Models\\User', 1, 'api-token', '7a5c27b2fce952187653abbfa8f95cc25cac5aaec21f063a9d62913692af2cbe', '[\"*\"]', '2025-07-14 18:35:35', NULL, '2025-07-14 18:26:32', '2025-07-14 18:35:35'),
(216, 'App\\Models\\User', 1, 'api-token', '49474275354a4c83754d7d39a3feb01e666f0105c1594828c345612e23616c86', '[\"*\"]', '2025-07-15 11:39:06', NULL, '2025-07-15 11:35:39', '2025-07-15 11:39:06'),
(217, 'App\\Models\\User', 1, 'api-token', '7645391a0e7e3d964fd79e37e832b28545be55fe073261e9bb4d4eae661b24f8', '[\"*\"]', '2025-07-15 11:48:42', NULL, '2025-07-15 11:48:25', '2025-07-15 11:48:42'),
(218, 'App\\Models\\User', 1, 'api-token', 'c7308f5f262f8203da4e7efca07db232f7a4e9b30467685cd038886e26710405', '[\"*\"]', '2025-07-15 13:42:42', NULL, '2025-07-15 13:42:09', '2025-07-15 13:42:42'),
(219, 'App\\Models\\User', 1, 'api-token', 'ae751ad9163a07d6fa8ffdb5d81501c4226376995dcb6cd0938cc01b979dd12c', '[\"*\"]', '2025-07-15 16:36:08', NULL, '2025-07-15 16:35:52', '2025-07-15 16:36:08'),
(220, 'App\\Models\\User', 1, 'api-token', 'c584d888867fa5e65f814f8c17b8d1d1ca1227767b1de06be2e546af1d668963', '[\"*\"]', '2025-07-15 16:52:38', NULL, '2025-07-15 16:52:17', '2025-07-15 16:52:38'),
(221, 'App\\Models\\User', 1, 'api-token', '642c5d49757c8771a3dd3336f5afb503cea63088c6e1faa41d8075959170b9e9', '[\"*\"]', '2025-07-15 16:54:42', NULL, '2025-07-15 16:54:11', '2025-07-15 16:54:42'),
(222, 'App\\Models\\User', 1, 'api-token', '3e6aedc752665ccdd0a3891a5257b9ef5cc4d245e7d6e76402dccb6f5d641d5d', '[\"*\"]', '2025-07-16 03:57:08', NULL, '2025-07-16 03:57:04', '2025-07-16 03:57:08'),
(223, 'App\\Models\\User', 1, 'api-token', 'fa5c6740ef1b7220b8db521843d1e9ced1ca7effde84f5e7d6490d885f5bf4e8', '[\"*\"]', '2025-07-16 04:40:31', NULL, '2025-07-16 04:12:20', '2025-07-16 04:40:31'),
(224, 'App\\Models\\User', 1, 'api-token', 'f09162cc6ab87770e7143874131e6883ee24b7491b5aff1f45549e886f43d425', '[\"*\"]', NULL, NULL, '2025-07-16 04:13:33', '2025-07-16 04:13:33'),
(225, 'App\\Models\\User', 1, 'api-token', 'e375f7c02e5d536f0a6883990832c5ab31f046189dc46370e8ef879006c6ae84', '[\"*\"]', NULL, NULL, '2025-07-16 04:29:55', '2025-07-16 04:29:55'),
(226, 'App\\Models\\User', 1, 'api-token', '57f76f5aab6d1a24e89066f4495be11f080ce05f0d2094fae8f33f9050a35a0c', '[\"*\"]', '2025-07-16 07:18:58', NULL, '2025-07-16 07:16:46', '2025-07-16 07:18:58'),
(227, 'App\\Models\\User', 1, 'api-token', '6444849dfee8e80fe1110709757ca371cc021d713421bee15e37cf4611e47898', '[\"*\"]', '2025-07-16 12:05:12', NULL, '2025-07-16 11:58:30', '2025-07-16 12:05:12'),
(228, 'App\\Models\\User', 1, 'api-token', '93bda3720897822e9b614b36e1752a57f6f19acb8b1fb12810bdaf951e1e78fb', '[\"*\"]', '2025-07-16 12:44:00', NULL, '2025-07-16 12:17:08', '2025-07-16 12:44:00'),
(229, 'App\\Models\\User', 1, 'api-token', '236c91f143ad621748d6bfab2dc1fd4df56032e659716c50bcb202dfe0bc137c', '[\"*\"]', '2025-07-16 13:24:08', NULL, '2025-07-16 13:23:47', '2025-07-16 13:24:08'),
(230, 'App\\Models\\User', 1, 'api-token', '74901603687dc688a209dc12169308fd515bb60633beb96b2f3fe1ab07d92c84', '[\"*\"]', '2025-07-16 13:27:57', NULL, '2025-07-16 13:27:41', '2025-07-16 13:27:57'),
(231, 'App\\Models\\User', 1, 'api-token', 'effbbba847adbea274bf65ddee3471763cf6c82742fe0f52203b95d6dc7b1dae', '[\"*\"]', '2025-07-16 13:32:14', NULL, '2025-07-16 13:32:02', '2025-07-16 13:32:14'),
(232, 'App\\Models\\User', 1, 'api-token', '747cf4ff2906d4e9ab6658c29723e2a78c2cc2890eebbb17348ad15ad138099c', '[\"*\"]', '2025-07-16 13:39:02', NULL, '2025-07-16 13:39:00', '2025-07-16 13:39:02'),
(233, 'App\\Models\\User', 1, 'api-token', '44a647d63f0ef74a23645cf1ab781940ab4da905e3777c3611b9daac01015109', '[\"*\"]', '2025-07-16 13:42:46', NULL, '2025-07-16 13:42:30', '2025-07-16 13:42:46'),
(234, 'App\\Models\\User', 1, 'api-token', 'b41fc5f1840d26e812bbf1ff028cbf213de5ff9783983fe0da22eb4a6d80a882', '[\"*\"]', '2025-07-16 13:45:07', NULL, '2025-07-16 13:45:02', '2025-07-16 13:45:07'),
(235, 'App\\Models\\User', 1, 'api-token', 'e1071f2b0c3462562a653b1d56e7a4136b2207d4057e80a0f9d0fd78026434bb', '[\"*\"]', '2025-07-16 13:47:50', NULL, '2025-07-16 13:46:06', '2025-07-16 13:47:50'),
(236, 'App\\Models\\User', 1, 'api-token', 'd8abe8ec81e9296e8253d6f5838f0d082842f8028326de2cce3b566899388196', '[\"*\"]', '2025-07-16 13:49:13', NULL, '2025-07-16 13:49:10', '2025-07-16 13:49:13'),
(237, 'App\\Models\\User', 1, 'api-token', '423062c0cbb03530ac41e1c5d08f227066166e9001118edf7d3428e9f87d0da3', '[\"*\"]', '2025-07-16 13:49:39', NULL, '2025-07-16 13:49:34', '2025-07-16 13:49:39'),
(238, 'App\\Models\\User', 1, 'api-token', '1d3cb83e374d8f9264a4993a37c93663f96c6f11f29597c12fe859f1ac3fe90f', '[\"*\"]', '2025-07-16 13:54:43', NULL, '2025-07-16 13:54:33', '2025-07-16 13:54:43'),
(239, 'App\\Models\\User', 1, 'api-token', '2fe14ad55345eab3fa834ecd6e4970796fb13a06c97ac40bd0cab9e0c81903c8', '[\"*\"]', '2025-07-16 13:54:52', NULL, '2025-07-16 13:54:38', '2025-07-16 13:54:52'),
(240, 'App\\Models\\User', 1, 'api-token', '18ec1d7df4d5b677225c4ae373d455b225200507427ba7ea1ddde7a643e4671f', '[\"*\"]', '2025-07-16 14:47:12', NULL, '2025-07-16 14:47:01', '2025-07-16 14:47:12'),
(241, 'App\\Models\\User', 1, 'api-token', 'e09d1102b31dcc4bd73b166e848cc87297318ba5a456d54209d1d697eb83679b', '[\"*\"]', '2025-07-16 14:48:49', NULL, '2025-07-16 14:48:29', '2025-07-16 14:48:49'),
(242, 'App\\Models\\User', 1, 'api-token', '72663e5260aaa1e929ce831625b905df2390e4febe3c2509d664fec7f683ea1f', '[\"*\"]', '2025-07-16 14:51:41', NULL, '2025-07-16 14:50:51', '2025-07-16 14:51:41'),
(243, 'App\\Models\\User', 1, 'api-token', '8ed9a3c81959382f23d24eeebd9c68a2e236593192433dff7b433c5b5d5adea7', '[\"*\"]', NULL, NULL, '2025-07-17 04:19:04', '2025-07-17 04:19:04'),
(244, 'App\\Models\\User', 1, 'api-token', '48ecd2e3a7a9e6b262066b687aa5d805ea9301d11161778f8625b5d103f59062', '[\"*\"]', '2025-07-17 04:42:28', NULL, '2025-07-17 04:41:12', '2025-07-17 04:42:28'),
(245, 'App\\Models\\User', 1, 'api-token', 'bc2ae965ab4b8bf61e4cca30394e0dd9bafd0ee1c5de84e34f72f9d7682fdcd4', '[\"*\"]', NULL, NULL, '2025-07-17 04:45:01', '2025-07-17 04:45:01'),
(246, 'App\\Models\\User', 1, 'api-token', 'e76fadae2cae1f2db98a718bd6b467d6a2df3bf2e68d9d83389cb158dc1031ef', '[\"*\"]', '2025-07-17 06:31:15', NULL, '2025-07-17 06:31:04', '2025-07-17 06:31:15'),
(247, 'App\\Models\\User', 1, 'api-token', '5bebd3a21c0489e17ec24bda3401ec027ef8b775ebbffef2d0f7b17b3f51011e', '[\"*\"]', '2025-07-17 06:57:04', NULL, '2025-07-17 06:57:02', '2025-07-17 06:57:04'),
(248, 'App\\Models\\User', 1, 'api-token', '1aa45ba8d57906a7178450300354ebd5c28563e9e7dac5ece1494de8cf90b35c', '[\"*\"]', '2025-07-18 10:58:28', NULL, '2025-07-17 07:11:11', '2025-07-18 10:58:28'),
(249, 'App\\Models\\User', 1, 'api-token', '987bfeeab42440e29e13a383b228ac1dc27e4d2d9b7a45ec1d8537cc4cfd9df0', '[\"*\"]', '2025-07-17 07:16:20', NULL, '2025-07-17 07:16:15', '2025-07-17 07:16:20'),
(250, 'App\\Models\\User', 1, 'api-token', 'a6a1b724656969b7a7a7d9ace10673f13e1e303400c5153dc4b920234ae3312d', '[\"*\"]', '2025-07-18 02:32:58', NULL, '2025-07-17 07:19:18', '2025-07-18 02:32:58'),
(251, 'App\\Models\\User', 1, 'api-token', '96f26bcdec565e4a1b8675f7acfae8c8caa4c1081b31059e6483e2e5072a5d23', '[\"*\"]', '2025-07-18 11:13:22', NULL, '2025-07-18 11:00:58', '2025-07-18 11:13:22'),
(252, 'App\\Models\\User', 1, 'api-token', '766ee23bd97ff5d75f4adbe4e13d256e444382001c9c625c7668ef9c4ea31643', '[\"*\"]', '2025-07-18 11:05:38', NULL, '2025-07-18 11:05:23', '2025-07-18 11:05:38'),
(253, 'App\\Models\\User', 1, 'api-token', 'dd4ccf9bc20f611b28d44a319af74272d4ec38c21d60ad58e8ecb7eeaf2e0f26', '[\"*\"]', '2025-07-18 11:27:32', NULL, '2025-07-18 11:26:51', '2025-07-18 11:27:32'),
(254, 'App\\Models\\User', 1, 'api-token', '68ce63b9b32d36bd57f607708e3e1d4d9945a021d247c7a6cefd7be36124b6bb', '[\"*\"]', '2025-07-18 11:38:50', NULL, '2025-07-18 11:38:44', '2025-07-18 11:38:50'),
(255, 'App\\Models\\User', 1, 'api-token', 'f5ecab79df71788644bfc13c356ba43c10d5856f353bce3ae5277e08dff00c57', '[\"*\"]', '2025-07-18 11:42:53', NULL, '2025-07-18 11:41:14', '2025-07-18 11:42:53'),
(256, 'App\\Models\\User', 1, 'api-token', '1e3cd24294616fae97ebbdf7f9fcd6e1f5f739965c82aff107691b7300b30719', '[\"*\"]', '2025-07-18 11:44:54', NULL, '2025-07-18 11:44:49', '2025-07-18 11:44:54'),
(257, 'App\\Models\\User', 1, 'api-token', 'fb278cf9bacb956c00121d156ad1aca0b925c05efef6c41cec98418880795026', '[\"*\"]', '2025-07-18 11:47:29', NULL, '2025-07-18 11:47:25', '2025-07-18 11:47:29'),
(258, 'App\\Models\\User', 1, 'api-token', 'c3e5dd9e5c0a5789d60e46fcf7a9438b4da80ef9d82ec9c0aae1654f4c117a17', '[\"*\"]', '2025-07-18 11:48:38', NULL, '2025-07-18 11:48:33', '2025-07-18 11:48:38'),
(259, 'App\\Models\\User', 1, 'api-token', '2544d4406c95e974d92122d51808dd7a4638c2d4483b6bd292e2b4217480cc85', '[\"*\"]', '2025-07-18 11:52:08', NULL, '2025-07-18 11:49:37', '2025-07-18 11:52:08'),
(260, 'App\\Models\\User', 1, 'api-token', 'd8e942bb4d51883390e8f98d5538d684cddbe60f82f275aa1e7c71d231cb4562', '[\"*\"]', '2025-07-19 12:16:32', NULL, '2025-07-19 07:09:52', '2025-07-19 12:16:32'),
(261, 'App\\Models\\User', 1, 'api-token', '4ef79bd9d947ebf7510d508db4e340738840373c8ae3eaf3d9aa089979119f5f', '[\"*\"]', '2025-07-19 12:19:22', NULL, '2025-07-19 12:19:16', '2025-07-19 12:19:22');
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(262, 'App\\Models\\User', 1, 'api-token', '6e6395c1dec76f0affbea1139ea20964f0820dbd7e412ec697e386fa276659ae', '[\"*\"]', '2025-07-19 12:24:49', NULL, '2025-07-19 12:24:21', '2025-07-19 12:24:49'),
(263, 'App\\Models\\User', 1, 'api-token', '3ff1fc8a62c830d1078e47cb340b411f1c34ce0abaf6d8ad81509e9b092e0538', '[\"*\"]', '2025-07-19 13:03:24', NULL, '2025-07-19 12:27:56', '2025-07-19 13:03:24'),
(264, 'App\\Models\\User', 1, 'api-token', 'a1ef73bed5ff5e3b7e47ddbbc69df3780f328ac8efb0b5f0d1d432e9169eb443', '[\"*\"]', '2025-07-19 13:12:06', NULL, '2025-07-19 13:06:39', '2025-07-19 13:12:06'),
(265, 'App\\Models\\User', 1, 'api-token', '8f182ae3618619e7c7fa1c46841e1e24cee12584300720cdbf8278c97a1611a2', '[\"*\"]', '2025-07-19 14:09:07', NULL, '2025-07-19 14:07:59', '2025-07-19 14:09:07'),
(266, 'App\\Models\\User', 1, 'api-token', '768261e5a502a1c21625a2afe3523a687866870aee5e9fde5c190b741c932126', '[\"*\"]', NULL, NULL, '2025-07-20 04:41:00', '2025-07-20 04:41:00'),
(267, 'App\\Models\\User', 1, 'api-token', 'f4b589a5e6a6e58072231b0bf56703c6cd1559c04898b808f76bb75d12ab8979', '[\"*\"]', '2025-07-21 03:01:53', NULL, '2025-07-21 03:00:18', '2025-07-21 03:01:53'),
(268, 'App\\Models\\User', 1, 'api-token', '98de3ea7a4857e638e30878a2ca8f38fb0708e6695e97bc15cc61943855a3218', '[\"*\"]', '2025-07-21 03:33:28', NULL, '2025-07-21 03:32:05', '2025-07-21 03:33:28'),
(269, 'App\\Models\\User', 1, 'api-token', '769399b27bfbbd550889beaff8a99df9ee876ea8e33bf3b10510e1ad3515475e', '[\"*\"]', '2025-07-21 14:31:44', NULL, '2025-07-21 14:31:00', '2025-07-21 14:31:44'),
(270, 'App\\Models\\User', 1, 'api-token', '806d843597ec5a12dce97ee23078a9fef815436d31187ce856b5cdcfcf9a93d5', '[\"*\"]', '2025-07-21 14:34:30', NULL, '2025-07-21 14:34:17', '2025-07-21 14:34:30'),
(271, 'App\\Models\\User', 1, 'api-token', 'e054192d95c0dace82d0a38892c62b55c295f406cc1a977eb5ec6b0e0e8a5f55', '[\"*\"]', '2025-07-21 14:41:18', NULL, '2025-07-21 14:41:11', '2025-07-21 14:41:18'),
(272, 'App\\Models\\User', 1, 'api-token', '2ecf73d7d1bb63596a239aea902fc18eed6653abf5f381f252123d349fe51bad', '[\"*\"]', '2025-07-21 14:43:36', NULL, '2025-07-21 14:43:34', '2025-07-21 14:43:36'),
(273, 'App\\Models\\User', 1, 'api-token', '923d103732987860cd1af2ba44ee63ec9e462df7415101bc05b4c27621c33225', '[\"*\"]', '2025-07-21 15:34:35', NULL, '2025-07-21 15:04:32', '2025-07-21 15:34:35'),
(274, 'App\\Models\\User', 1, 'api-token', '3f5567043b4656c027cc0794f173d55657468b793f07165985ddf62429118016', '[\"*\"]', '2025-07-22 13:41:18', NULL, '2025-07-22 03:11:17', '2025-07-22 13:41:18'),
(275, 'App\\Models\\User', 1, 'api-token', '7c8adea2d396f328d595813445d39c50b755ed0fa683a5dd7deabec9d38d232e', '[\"*\"]', '2025-07-22 03:14:20', NULL, '2025-07-22 03:14:11', '2025-07-22 03:14:20'),
(276, 'App\\Models\\User', 1, 'api-token', '3df0367c2405dc06918d4c1a79a88cb3f43f69e43d55e89c78f12c7e8c63ccd0', '[\"*\"]', '2025-07-22 03:15:51', NULL, '2025-07-22 03:15:49', '2025-07-22 03:15:51'),
(277, 'App\\Models\\User', 1, 'api-token', '755b60b2732dc9805386b53e93429a56aed03f618baf54c3092e15f59a991e9a', '[\"*\"]', '2025-07-23 03:52:17', NULL, '2025-07-22 03:18:54', '2025-07-23 03:52:17'),
(278, 'App\\Models\\User', 1, 'api-token', '2bf344eed284934c2ee120ba9df090781284377ab135b21220e14774da55e5c2', '[\"*\"]', NULL, NULL, '2025-07-22 06:24:20', '2025-07-22 06:24:20'),
(279, 'App\\Models\\User', 1, 'api-token', 'e3cff80d80192094346ec541091ee0be332859dc80f15dab171d0aa02434bce3', '[\"*\"]', NULL, NULL, '2025-07-22 06:24:31', '2025-07-22 06:24:31'),
(280, 'App\\Models\\User', 1, 'api-token', '81eca02ae79a861a24ee0f3c06d97607c6b3a52305db3e910a8590ecb3cc02ef', '[\"*\"]', NULL, NULL, '2025-07-22 07:18:30', '2025-07-22 07:18:30'),
(281, 'App\\Models\\User', 1, 'api-token', '1c576d0fc58db631def710f27a81fada32c5ccd9c0ef8a4f1b39ec9f6b83446e', '[\"*\"]', NULL, NULL, '2025-07-22 07:19:08', '2025-07-22 07:19:08'),
(282, 'App\\Models\\User', 1, 'api-token', '51e068d9a75163540f1fbcb99f7fa99981cf8446e3679b8caaa79f1ae4725fb2', '[\"*\"]', '2025-07-23 14:44:07', NULL, '2025-07-23 05:35:48', '2025-07-23 14:44:07'),
(283, 'App\\Models\\User', 1, 'api-token', 'e46a1911214be208bbe7a39d50dc91bcb6a831414d4c4b909b73854e9f125b29', '[\"*\"]', '2025-07-23 05:48:08', NULL, '2025-07-23 05:44:11', '2025-07-23 05:48:08'),
(284, 'App\\Models\\User', 1, 'api-token', '98699295bc7d392ced6f2772f3b4475f56605bdac2a5c8e1ac19b79cfda238fd', '[\"*\"]', '2025-07-23 10:28:01', NULL, '2025-07-23 10:12:30', '2025-07-23 10:28:01'),
(285, 'App\\Models\\User', 1, 'api-token', 'fd9b6e6ff63ba61a057e54cbe828b43279e3c6f7a28747dfb0fb92135bfb2c91', '[\"*\"]', '2025-07-23 10:16:31', NULL, '2025-07-23 10:14:48', '2025-07-23 10:16:31'),
(286, 'App\\Models\\User', 1, 'api-token', '182e8817613632f73db9f2bc71385302520dc26373d80e3bb98b8ea34c71c80d', '[\"*\"]', '2025-07-23 14:13:48', NULL, '2025-07-23 14:12:51', '2025-07-23 14:13:48'),
(287, 'App\\Models\\User', 1, 'api-token', '5e20da7b702fcb53b62e71a16de5c18b061ea6116f0fbe1fb9ed41f03053a45e', '[\"*\"]', NULL, NULL, '2025-07-23 14:22:44', '2025-07-23 14:22:44'),
(288, 'App\\Models\\User', 1, 'api-token', 'feb0fa236527a7fbd2d3a0886518ba389882223f1e853781b07c1110707ca409', '[\"*\"]', NULL, NULL, '2025-07-23 14:22:53', '2025-07-23 14:22:53'),
(289, 'App\\Models\\User', 1, 'api-token', 'c38f5cd012379c07cd96ce810c0deafd5fccc2119655442e656e47cb06ffa30f', '[\"*\"]', '2025-07-23 14:59:42', NULL, '2025-07-23 14:51:51', '2025-07-23 14:59:42'),
(290, 'App\\Models\\User', 1, 'api-token', 'af8f2969f263f364c7652982398ea41ee16109a4894704dcf5bfc9852fa560a6', '[\"*\"]', NULL, NULL, '2025-07-23 16:21:34', '2025-07-23 16:21:34'),
(291, 'App\\Models\\User', 1, 'api-token', '8e96eac5a3c40cc20fc599c3455132d0cd901019a8da1d8834d9eaad604c806f', '[\"*\"]', NULL, NULL, '2025-07-23 16:22:10', '2025-07-23 16:22:10'),
(292, 'App\\Models\\User', 1, 'api-token', '143291466ba9ca321c62867836fd08e126491b150161ed419d0a1482644997a6', '[\"*\"]', '2025-07-25 12:33:25', NULL, '2025-07-23 16:22:34', '2025-07-25 12:33:25'),
(293, 'App\\Models\\User', 1, 'api-token', '89239e32c4ca782b34f41e740b0a33261b6dbef92e32db1860c0ce8f4e3fd6e9', '[\"*\"]', '2025-07-23 17:06:17', NULL, '2025-07-23 17:06:08', '2025-07-23 17:06:17'),
(294, 'App\\Models\\User', 1, 'api-token', '41069fc64c98a5365e5a97115bcff4b4c5f427b29e962b4feb469192deae230c', '[\"*\"]', '2025-07-23 17:11:09', NULL, '2025-07-23 17:11:07', '2025-07-23 17:11:09'),
(295, 'App\\Models\\User', 1, 'api-token', 'd11c3487a9a08ec61706ef4ccfd176f1ee299c9796f24343dfcb53bf657c4965', '[\"*\"]', '2025-07-23 17:11:42', NULL, '2025-07-23 17:11:29', '2025-07-23 17:11:42'),
(296, 'App\\Models\\User', 1, 'api-token', '00358cf5bf239eddeb28843c1b65ac7d93e43fd6d027e878974e68d06b1d2ef1', '[\"*\"]', '2025-07-23 17:13:45', NULL, '2025-07-23 17:13:40', '2025-07-23 17:13:45'),
(297, 'App\\Models\\User', 1, 'api-token', '07f21c0d88520df29c380b0647b39355ad04dbbd4f926df7b7b139c8370319ff', '[\"*\"]', '2025-07-23 17:22:08', NULL, '2025-07-23 17:16:50', '2025-07-23 17:22:08'),
(298, 'App\\Models\\User', 1, 'api-token', 'e563514c987fcaa52fbe459e8ccf8def2d417938cd64dff88f7ec8845b29aa10', '[\"*\"]', '2025-07-23 17:24:58', NULL, '2025-07-23 17:24:38', '2025-07-23 17:24:58'),
(299, 'App\\Models\\User', 1, 'api-token', 'bab1001c1cae3351d4e0e793497e681d7305da6f584d0bf79404b1a94f05c978', '[\"*\"]', '2025-07-23 17:30:18', NULL, '2025-07-23 17:29:39', '2025-07-23 17:30:18'),
(300, 'App\\Models\\User', 1, 'api-token', '4709dc8a0ddea480b2598732d9a7a3049d543ca24e22cc56f7e82e970cd0b118', '[\"*\"]', '2025-07-23 17:33:40', NULL, '2025-07-23 17:33:13', '2025-07-23 17:33:40'),
(301, 'App\\Models\\User', 1, 'api-token', '8dbe663b954a7740c33e2a4ca1f35ac8d52a2730361a9ba7f6a133bc3ceb0205', '[\"*\"]', '2025-07-23 17:36:20', NULL, '2025-07-23 17:36:01', '2025-07-23 17:36:20'),
(302, 'App\\Models\\User', 1, 'api-token', 'b05ff1ede0e1be027df1712c8f51ea134cc708283b37f9986d68def0e05b8011', '[\"*\"]', '2025-07-23 17:37:21', NULL, '2025-07-23 17:37:11', '2025-07-23 17:37:21'),
(303, 'App\\Models\\User', 1, 'api-token', '6b955d85abe6256c826f0d6e50d9a45bf0b29085b04a88892da3de591c28aa55', '[\"*\"]', '2025-07-23 17:39:06', NULL, '2025-07-23 17:39:01', '2025-07-23 17:39:06'),
(304, 'App\\Models\\User', 1, 'api-token', 'ae2723535d445c977528e764bccaa8556ea6499a30e44d894d941e69e61d1e14', '[\"*\"]', '2025-07-24 05:57:11', NULL, '2025-07-24 05:56:34', '2025-07-24 05:57:11'),
(305, 'App\\Models\\User', 1, 'api-token', '738009a6268ecd4ea0f63aac39037a722805c1b84c43f8bc2643b43181e56dcd', '[\"*\"]', '2025-07-24 06:00:13', NULL, '2025-07-24 05:59:52', '2025-07-24 06:00:13'),
(306, 'App\\Models\\User', 1, 'api-token', '0628f0242fd74d535132e1c8d6470394b0c86490659ce2a7ec9945b2705b4e14', '[\"*\"]', '2025-07-24 06:01:31', NULL, '2025-07-24 06:01:11', '2025-07-24 06:01:31'),
(307, 'App\\Models\\User', 1, 'api-token', '57039dfe7852e6ba678c1748a0df42b85c293bc4d9476c43a053134cbbd77138', '[\"*\"]', '2025-07-24 06:04:37', NULL, '2025-07-24 06:04:12', '2025-07-24 06:04:37'),
(308, 'App\\Models\\User', 1, 'api-token', '1543c312f23e015323bdfdf05271a43484f7f4b7730cb31dcb9a47266fca2e72', '[\"*\"]', '2025-07-24 06:11:41', NULL, '2025-07-24 06:08:23', '2025-07-24 06:11:41'),
(309, 'App\\Models\\User', 1, 'api-token', '48bdf8bb1069209c7fdfeaea187661d6b55b505463ad375e8d08695757578471', '[\"*\"]', '2025-07-24 06:16:11', NULL, '2025-07-24 06:15:15', '2025-07-24 06:16:11'),
(310, 'App\\Models\\User', 1, 'api-token', '76001c7f78a9189244cbe2864198ee195a6f5064efd1c26759846bbd314fa3f9', '[\"*\"]', '2025-07-24 06:17:38', NULL, '2025-07-24 06:17:36', '2025-07-24 06:17:38'),
(311, 'App\\Models\\User', 1, 'api-token', '187bc659d607503cc60abd00df5081dff697910a54572d3640d4b6d1816135ef', '[\"*\"]', NULL, NULL, '2025-07-24 06:18:19', '2025-07-24 06:18:19'),
(312, 'App\\Models\\User', 1, 'api-token', 'ca637370d974a5b1934e43fb11f12b74b22d4c68adb5be37112633009a95be5f', '[\"*\"]', '2025-07-24 06:25:08', NULL, '2025-07-24 06:21:31', '2025-07-24 06:25:08'),
(313, 'App\\Models\\User', 1, 'api-token', 'c2a86bff54106d79a15362f79d174ee50719ec0b98aa2e0d1413b93b35b74bf0', '[\"*\"]', '2025-07-24 06:30:09', NULL, '2025-07-24 06:29:41', '2025-07-24 06:30:09'),
(314, 'App\\Models\\User', 1, 'api-token', '8f9729c0953b1b8aafeb9d4cba2e2f8dc3cd3be823d399c929e308521a1f3b0a', '[\"*\"]', '2025-07-24 06:32:01', NULL, '2025-07-24 06:31:35', '2025-07-24 06:32:01'),
(315, 'App\\Models\\User', 1, 'api-token', '9f60c913c7727f0f43a3c26ddb336a65205bf8e46fd4e0881e9a989a36a15232', '[\"*\"]', '2025-07-24 06:57:30', NULL, '2025-07-24 06:51:16', '2025-07-24 06:57:30'),
(316, 'App\\Models\\User', 1, 'api-token', '0c59b4b372c809c36d4607419dd87fcaf63d5c2d9adf47222fd18f77e7882371', '[\"*\"]', NULL, NULL, '2025-07-24 06:56:29', '2025-07-24 06:56:29'),
(317, 'App\\Models\\User', 1, 'api-token', 'c75c1b8a9052e5e8abb4102f5a00e12201cd4090136bfc2224469afef86e5325', '[\"*\"]', '2025-07-24 06:58:46', NULL, '2025-07-24 06:58:29', '2025-07-24 06:58:46'),
(318, 'App\\Models\\User', 1, 'api-token', 'e306bdc5d591a515faa081fe1a8101118dc9447d78baffa53f62c02c4e9d2111', '[\"*\"]', NULL, NULL, '2025-07-24 07:04:25', '2025-07-24 07:04:25'),
(319, 'App\\Models\\User', 1, 'api-token', '213bca16b480aed44b6e213c81286683dae3d92d92489caf8c34a22e8c4f9377', '[\"*\"]', NULL, NULL, '2025-07-24 07:08:00', '2025-07-24 07:08:00'),
(320, 'App\\Models\\User', 1, 'api-token', 'a04bfab0194e3f9b921db34651eac77286d2abdcd58d0c7a36b6080363910332', '[\"*\"]', '2025-07-24 09:41:22', NULL, '2025-07-24 09:33:42', '2025-07-24 09:41:22'),
(321, 'App\\Models\\User', 1, 'api-token', '1a04e5475c90ff948bb3cee00b0265091815992bc272c04cb1228ba0154d6c01', '[\"*\"]', NULL, NULL, '2025-07-24 10:39:30', '2025-07-24 10:39:30'),
(322, 'App\\Models\\User', 1, 'api-token', 'ac2f7aca3d93801267d7cef50f92936968aec1e75621902c4ba543c240190c6e', '[\"*\"]', '2025-07-24 10:48:34', NULL, '2025-07-24 10:41:59', '2025-07-24 10:48:34'),
(323, 'App\\Models\\User', 1, 'api-token', 'c81f1a30107f7f017d18e34e997e226a815116dc2a6b172bfb1e3e04fba6bd15', '[\"*\"]', NULL, NULL, '2025-07-24 10:49:50', '2025-07-24 10:49:50'),
(324, 'App\\Models\\User', 1, 'api-token', 'f0e1843948536bd75c072492b23625da7cebf399e5f218916aec90e52f6b20fb', '[\"*\"]', '2025-07-24 10:53:45', NULL, '2025-07-24 10:52:13', '2025-07-24 10:53:45'),
(325, 'App\\Models\\User', 1, 'api-token', '04d2d9370045adfa3dd1e01a36ce41ea0b4d58c1f12ab912ec198d9196ac847b', '[\"*\"]', '2025-07-24 11:03:35', NULL, '2025-07-24 10:59:02', '2025-07-24 11:03:35'),
(326, 'App\\Models\\User', 1, 'api-token', 'cc18bb645fb29d4b124299d44d596984897ce99614f0cc1566d905ae2f0b342d', '[\"*\"]', '2025-07-24 12:02:02', NULL, '2025-07-24 12:00:57', '2025-07-24 12:02:02'),
(327, 'App\\Models\\User', 1, 'api-token', '8d0fc7389252032500fa7845120b7c1b8e5d15c2064faf0735c2c66263420d67', '[\"*\"]', '2025-07-24 12:05:54', NULL, '2025-07-24 12:02:41', '2025-07-24 12:05:54'),
(328, 'App\\Models\\User', 1, 'api-token', '367c5dd65ac80e7c9bc618614af1b1cff70c2fb4b15a3fed03694436e8a47c8c', '[\"*\"]', '2025-07-24 17:36:10', NULL, '2025-07-24 17:35:10', '2025-07-24 17:36:10'),
(329, 'App\\Models\\User', 1, 'api-token', 'a3ef432901d6b71c3be639e8167ded54fc4221111fc197061aa8193d6e4c76a3', '[\"*\"]', '2025-07-25 06:00:25', NULL, '2025-07-25 05:42:18', '2025-07-25 06:00:25'),
(330, 'App\\Models\\User', 1, 'api-token', 'a1fce1225f589d6a2e46a84ae2425dc9fd4e1266536b53d5534727136b871abc', '[\"*\"]', NULL, NULL, '2025-07-25 05:44:26', '2025-07-25 05:44:26'),
(331, 'App\\Models\\User', 1, 'api-token', '530538f128ed9b1b880b57f86f162c0084e5a5142615a13f10812f79f0d9409a', '[\"*\"]', '2025-07-25 06:26:23', NULL, '2025-07-25 06:25:36', '2025-07-25 06:26:23'),
(332, 'App\\Models\\User', 1, 'api-token', 'bef6811ff39bfd841d189e2dba1cef73835ab23fd90ea5dcaa9eb55a8a32b61d', '[\"*\"]', '2025-07-25 06:30:51', NULL, '2025-07-25 06:26:46', '2025-07-25 06:30:51'),
(333, 'App\\Models\\User', 1, 'api-token', '4215d6a3bf3592efef73b2003532b7e4e86f16191ff72651fd72c5ec27f1a015', '[\"*\"]', '2025-07-25 06:35:39', NULL, '2025-07-25 06:35:35', '2025-07-25 06:35:39'),
(334, 'App\\Models\\User', 1, 'api-token', '350cc7d6d251b6e0855d9fe5c8db17a5eed1ce60735e398964b0cd451ea129ad', '[\"*\"]', NULL, NULL, '2025-07-25 06:44:42', '2025-07-25 06:44:42'),
(335, 'App\\Models\\User', 1, 'api-token', 'e27944cde9f553d6b5e94cd8b5d4617cc1c281123d0e3b913b1c49a91089fc4d', '[\"*\"]', '2025-07-25 07:29:11', NULL, '2025-07-25 06:48:36', '2025-07-25 07:29:11'),
(336, 'App\\Models\\User', 1, 'api-token', '3c8fbf51329c0dc6e2039d3adfe7a190c234a810225e884b76db578f854ababb', '[\"*\"]', '2025-07-25 09:26:24', NULL, '2025-07-25 06:49:17', '2025-07-25 09:26:24'),
(337, 'App\\Models\\User', 1, 'api-token', '378c9af869edbcd7377a4f30b998579aa30d948112045575387baed77d5cbe16', '[\"*\"]', '2025-07-25 13:12:15', NULL, '2025-07-25 11:31:59', '2025-07-25 13:12:15'),
(338, 'App\\Models\\User', 1, 'api-token', 'd15afc5ca25a5dd017b43f30a687626cfed47aed8770bd307a14dd80ba3a0a79', '[\"*\"]', '2025-07-25 12:28:31', NULL, '2025-07-25 12:10:39', '2025-07-25 12:28:31'),
(339, 'App\\Models\\User', 1, 'api-token', '6a23925a8f6562cb18574d0516effc3d62c885fa088ee1e887f00f85267c212b', '[\"*\"]', '2025-07-25 12:45:31', NULL, '2025-07-25 12:45:27', '2025-07-25 12:45:31'),
(340, 'App\\Models\\User', 1, 'api-token', '219d4b401af2cfa1832af312f180221d1b1cded221271ad576d7d02362679f9e', '[\"*\"]', '2025-07-26 04:49:14', NULL, '2025-07-25 12:46:21', '2025-07-26 04:49:14'),
(341, 'App\\Models\\User', 1, 'api-token', 'cdfa52a214e51e7eb8fd12f4bb1eff99632dfee1c88310e8834afcdf9b09d0cc', '[\"*\"]', '2025-07-25 16:45:11', NULL, '2025-07-25 16:44:55', '2025-07-25 16:45:11'),
(342, 'App\\Models\\User', 1, 'api-token', '7dd6cf77e6e882f304eda604bc1b453f52dc103c5bd4b0136cede478d13863bd', '[\"*\"]', '2025-07-25 16:50:12', NULL, '2025-07-25 16:48:01', '2025-07-25 16:50:12'),
(343, 'App\\Models\\User', 1, 'api-token', '39c557bc9474e6fa32e2c124185fe262d9b06a6f6afe194555dc355f87d2d899', '[\"*\"]', '2025-07-26 05:01:57', NULL, '2025-07-26 05:01:54', '2025-07-26 05:01:57'),
(344, 'App\\Models\\User', 1, 'api-token', '6ee33a0387d455560db97344a9df0f5e8f03d052b07f43ef692a9b792353875c', '[\"*\"]', '2025-07-26 05:09:51', NULL, '2025-07-26 05:04:29', '2025-07-26 05:09:51'),
(345, 'App\\Models\\User', 1, 'api-token', '468d0dd6a9c857d21214cb6eccfed8fc1e336b257ca01305d795b050f40d0408', '[\"*\"]', '2025-07-26 05:13:02', NULL, '2025-07-26 05:11:09', '2025-07-26 05:13:02'),
(346, 'App\\Models\\User', 1, 'api-token', '3e8c490c2cee36db7999f1acf544c1704b9d3ab49d0c22642f772ec741ee8332', '[\"*\"]', '2025-07-26 05:18:15', NULL, '2025-07-26 05:15:02', '2025-07-26 05:18:15'),
(347, 'App\\Models\\User', 1, 'api-token', '9659283273c96e412b816046f1e4b9ea856a561f149e281a03bfd66685afec7f', '[\"*\"]', '2025-07-26 05:19:01', NULL, '2025-07-26 05:18:57', '2025-07-26 05:19:01'),
(348, 'App\\Models\\User', 1, 'api-token', '6015d4cfbc2c841e15ba558255b8092bc41f24162ccea650cf0b6560ea5119e4', '[\"*\"]', '2025-07-26 05:20:38', NULL, '2025-07-26 05:20:13', '2025-07-26 05:20:38'),
(349, 'App\\Models\\User', 1, 'api-token', '9e2ca11bbf3b226b07eef1dbba09db10b9764ace14a8d14b0d1e885a8b7a770c', '[\"*\"]', '2025-07-26 05:22:46', NULL, '2025-07-26 05:22:15', '2025-07-26 05:22:46'),
(350, 'App\\Models\\User', 1, 'api-token', '10d37dac2453d33abed3f83293164f915c648c687848575639e30e75c73f7553', '[\"*\"]', '2025-07-26 05:23:53', NULL, '2025-07-26 05:23:51', '2025-07-26 05:23:53'),
(351, 'App\\Models\\User', 1, 'api-token', '8fe2fda2d62d049c16080384fa64f81f7b8cbaba3f72c8f7c1a1d8c9b0eda721', '[\"*\"]', '2025-07-26 05:47:08', NULL, '2025-07-26 05:45:09', '2025-07-26 05:47:08'),
(352, 'App\\Models\\User', 1, 'api-token', '0b1e8a41d281fb3502f1a9891f39256b010c26fa6a61d73e25b691b67d677de6', '[\"*\"]', '2025-07-26 05:52:54', NULL, '2025-07-26 05:52:51', '2025-07-26 05:52:54'),
(353, 'App\\Models\\User', 1, 'api-token', '9a859b29526ce07a5ec33daca59d6998a45c58e17efdcf2b885bd74aa3286ab4', '[\"*\"]', '2025-07-26 06:02:28', NULL, '2025-07-26 06:02:25', '2025-07-26 06:02:28'),
(354, 'App\\Models\\User', 1, 'api-token', '2eead9f803919e2070e88aa87b6155c6a646b9b74db35cb0b2a2f28be4394d37', '[\"*\"]', '2025-07-26 06:07:41', NULL, '2025-07-26 06:03:16', '2025-07-26 06:07:41'),
(355, 'App\\Models\\User', 1, 'api-token', '955f4e4f50209766cd62296e5768d7006559c4ebf2d6395a4fba1163fac0acc7', '[\"*\"]', '2025-07-26 06:08:36', NULL, '2025-07-26 06:06:15', '2025-07-26 06:08:36'),
(356, 'App\\Models\\User', 1, 'api-token', 'bca7b82de91ffca2d7f3bb5d281e93c70fd5557335eea92e334930bf36941899', '[\"*\"]', '2025-07-26 06:17:04', NULL, '2025-07-26 06:15:26', '2025-07-26 06:17:04'),
(357, 'App\\Models\\User', 1, 'api-token', 'e9f08d878e4535e995d08a60f81f68d3c67f18908295e6b835581601f1572bc7', '[\"*\"]', '2025-07-26 06:18:55', NULL, '2025-07-26 06:18:18', '2025-07-26 06:18:55'),
(358, 'App\\Models\\User', 1, 'api-token', 'f765f36a22fed58dab10a6a0db9086e3cc48825ac8d2056f79a91c30d8681e08', '[\"*\"]', '2025-07-27 04:03:31', NULL, '2025-07-27 04:02:30', '2025-07-27 04:03:31'),
(359, 'App\\Models\\User', 1, 'api-token', 'dbbb9bc488ddd17d7d24148a02e34c7b0f485d10fb57cb77f9a5ec5f3087548b', '[\"*\"]', '2025-07-28 06:01:15', NULL, '2025-07-28 05:59:34', '2025-07-28 06:01:15'),
(360, 'App\\Models\\User', 1, 'api-token', '9850cf648193ed263c28d660cfa54e0fecb8d894c716e53e05e08182fc7f0621', '[\"*\"]', '2025-07-28 06:08:57', NULL, '2025-07-28 06:08:37', '2025-07-28 06:08:57'),
(361, 'App\\Models\\User', 1, 'api-token', '579f8ce21b6f76e9354d3ae06d3ac32cd1e2c53bec231faa0b1ab16ce0186202', '[\"*\"]', '2025-07-28 06:35:43', NULL, '2025-07-28 06:10:22', '2025-07-28 06:35:43'),
(362, 'App\\Models\\User', 1, 'api-token', '5613dda9c72706f4b6921a7dc7eb6c42e7b140de079c834c9d19946c73186245', '[\"*\"]', '2025-07-28 08:28:00', NULL, '2025-07-28 06:33:08', '2025-07-28 08:28:00'),
(363, 'App\\Models\\User', 1, 'api-token', 'f039e727772a0b629078f8ab11d89400c00073175ec6155542c39d376f8921c3', '[\"*\"]', '2025-07-29 12:58:00', NULL, '2025-07-29 12:57:13', '2025-07-29 12:58:00'),
(365, 'App\\Models\\User', 1, 'api-token', 'c60d62e74ed34ba6cc1b016480ae0cb747f1a69ab92dc8456a841000a6c3c098', '[\"*\"]', '2025-08-01 13:06:38', NULL, '2025-08-01 13:03:59', '2025-08-01 13:06:38'),
(366, 'App\\Models\\User', 1, 'api-token', 'd64ef81198d5fbb5ca5f08e14df03d2e8310e6ad9bd8f016547a6c51978194a4', '[\"*\"]', '2025-08-01 16:10:20', NULL, '2025-08-01 16:09:25', '2025-08-01 16:10:20'),
(367, 'App\\Models\\User', 1, 'api-token', '3b0c3f030cac588cb3e54c7b936a2fe9c68071775101c0059e34b0de94e551e0', '[\"*\"]', '2025-08-04 06:29:47', NULL, '2025-08-04 06:29:07', '2025-08-04 06:29:47'),
(368, 'App\\Models\\User', 1, 'api-token', '1e8a620cfa852e47f60392702ed3dcdbe299d96e86f8923ab5d3f062f15f4fd9', '[\"*\"]', '2025-08-04 09:29:41', NULL, '2025-08-04 09:29:04', '2025-08-04 09:29:41'),
(369, 'App\\Models\\User', 1, 'api-token', 'abccd28e829dc24e97fc00026317848fa080cab324cfd6d9539ba06ed76c905e', '[\"*\"]', '2025-08-04 09:49:26', NULL, '2025-08-04 09:48:23', '2025-08-04 09:49:26'),
(370, 'App\\Models\\User', 1, 'api-token', '224cae4f89407df4d474e025c87caf3d19e49df159c5217fa9f19ae3e86f4d54', '[\"*\"]', '2025-08-05 05:38:19', NULL, '2025-08-05 05:38:05', '2025-08-05 05:38:19'),
(371, 'App\\Models\\User', 1, 'api-token', '36aace3f941ab41c11bb792203b31776876ae8a1d930962e652bf474de1abacc', '[\"*\"]', '2025-08-06 08:32:31', NULL, '2025-08-06 08:30:41', '2025-08-06 08:32:31'),
(372, 'App\\Models\\User', 3, 'api-token', 'c482bdf2b03b46dc7cdd6c6b83bf77702b6bfe070837837114494220f0862917', '[\"*\"]', NULL, NULL, '2025-08-10 04:59:19', '2025-08-10 04:59:19'),
(373, 'App\\Models\\User', 1, 'api-token', '4d078d47c670d26daed8f9418f40132c83340c719c3bef86c2ec20023ab18f3f', '[\"*\"]', '2025-08-10 05:05:09', NULL, '2025-08-10 05:00:12', '2025-08-10 05:05:09'),
(374, 'App\\Models\\User', 1, 'api-token', '0227f806e1f4091e920b17e614c7769ccf9535a8f65f29fdb6d6d5b8ba12e2b4', '[\"*\"]', NULL, NULL, '2025-08-10 05:01:54', '2025-08-10 05:01:54'),
(375, 'App\\Models\\User', 1, 'api-token', '416f0164c71b38037c1588f2605aa2628efd2ebf488399dec15d947b6c29aa71', '[\"*\"]', NULL, NULL, '2025-08-10 05:03:57', '2025-08-10 05:03:57'),
(376, 'App\\Models\\User', 1, 'api-token', 'bc81c8d3f5e2278e085af9750b90e38a660be34a770eb8672137acd4863b11e5', '[\"*\"]', NULL, NULL, '2025-08-10 05:04:33', '2025-08-10 05:04:33'),
(377, 'App\\Models\\User', 1, 'api-token', 'a14ad966a132504b768771a3d41263c9a8ea2de0219ca1218ae863464126704e', '[\"*\"]', '2025-08-10 05:06:40', NULL, '2025-08-10 05:06:22', '2025-08-10 05:06:40'),
(378, 'App\\Models\\User', 1, 'api-token', '08b5983f1335b3715094cd3a3009c8fa69e456ea010c83d52e4e270261074abb', '[\"*\"]', '2025-08-20 12:21:41', NULL, '2025-08-20 12:21:33', '2025-08-20 12:21:41'),
(379, 'App\\Models\\User', 1, 'api-token', '2254cbd4b32076d4e297867e658a904410f16221fc4626f709eba9aef22eb214', '[\"*\"]', NULL, NULL, '2025-08-20 12:22:24', '2025-08-20 12:22:24'),
(380, 'App\\Models\\User', 1, 'api-token', '231f9e375497d950e83e7a4224fe0b674e70f2ce1eeef1fa50ae1e810227aff1', '[\"*\"]', '2025-08-21 07:44:46', NULL, '2025-08-21 07:43:15', '2025-08-21 07:44:46'),
(381, 'App\\Models\\User', 1, 'api-token', '8cde4167b9af1532ad0002e125c3480bf2212ed31afec3e4956cd547a98ce053', '[\"*\"]', '2025-08-21 09:06:20', NULL, '2025-08-21 07:47:06', '2025-08-21 09:06:20'),
(382, 'App\\Models\\User', 1, 'api-token', '4a07901ac2b4cf8463d96119e9e61f3270e6673e0530cb1ebc793ba26c4203fa', '[\"*\"]', '2025-08-21 09:07:07', NULL, '2025-08-21 07:48:31', '2025-08-21 09:07:07'),
(383, 'App\\Models\\User', 1, 'api-token', '0387c908c13ccbd9f4ee38238946891080158ba3aae49109b8e1be33a5539a09', '[\"*\"]', '2025-08-22 02:41:48', NULL, '2025-08-21 23:40:54', '2025-08-22 02:41:48'),
(385, 'App\\Models\\User', 1, 'api-token', '89726793be94dd30c76d257438f9950acfb5ff3313e6fd181e73336b4c303cb1', '[\"*\"]', '2025-08-25 08:19:13', NULL, '2025-08-25 06:56:49', '2025-08-25 08:19:13'),
(386, 'App\\Models\\User', 1, 'api-token', 'dc221aa9432015ed422a423e2f658c7decfcb9e751330189dd7c5521d6789c26', '[\"*\"]', '2025-08-25 07:43:29', NULL, '2025-08-25 07:01:11', '2025-08-25 07:43:29'),
(387, 'App\\Models\\User', 1, 'api-token', '14c7700a84679fb1b70aee4323900220993ba0da26b9710606742ecb8980fc87', '[\"*\"]', '2025-08-26 04:17:20', NULL, '2025-08-25 23:21:55', '2025-08-26 04:17:20'),
(388, 'App\\Models\\User', 1, 'api-token', '25754bb671e0565b9327dfa4cc9c46441c69e77ee00793da8dbef33d082ec18b', '[\"*\"]', '2025-08-26 04:02:42', NULL, '2025-08-26 01:22:55', '2025-08-26 04:02:42'),
(389, 'App\\Models\\User', 1, 'api-token', '49daee4a6750e1a7b57c79f1ce9c312a56a0089f47e6945ba93e4ca203b69356', '[\"*\"]', '2025-08-26 08:31:36', NULL, '2025-08-26 06:50:11', '2025-08-26 08:31:36'),
(392, 'App\\Models\\User', 1, 'api-token', '5229f847c8f93f6dfd06dd444043d4cdb924b5ae841cab98afd59522b79df5c9', '[\"*\"]', '2025-08-26 07:52:11', NULL, '2025-08-26 07:51:03', '2025-08-26 07:52:11'),
(393, 'App\\Models\\User', 1, 'api-token', '512f0f4b59d6437fa797aeea6c0db1a399a97807735e3317c9cc8fb11314f708', '[\"*\"]', '2025-08-28 01:45:16', NULL, '2025-08-28 01:42:23', '2025-08-28 01:45:16'),
(394, 'App\\Models\\User', 1, 'api-token', 'a73b66ae5297ce42c2054cff96895939c62820872938b833d3896ed0b94a5f6c', '[\"*\"]', '2025-08-28 04:43:24', NULL, '2025-08-28 04:31:09', '2025-08-28 04:43:24'),
(395, 'App\\Models\\User', 1, 'api-token', '1af0a1d23185832b1b0753e511a8e45517cec5c639130743341144c6f9be921f', '[\"*\"]', '2025-08-28 04:45:41', NULL, '2025-08-28 04:44:43', '2025-08-28 04:45:41'),
(396, 'App\\Models\\User', 1, 'api-token', '92886e30eddb6b210a8d121e14343c71d31cf38eedada476ba27594e47318881', '[\"*\"]', '2025-08-29 00:56:09', NULL, '2025-08-29 00:08:28', '2025-08-29 00:56:09'),
(398, 'App\\Models\\User', 1, 'api-token', '041283f970004e08598d804e30e99ca80947074e0fe0d0bf8a2d1c2fddc7e2cd', '[\"*\"]', '2025-08-30 01:50:36', NULL, '2025-08-30 01:50:36', '2025-08-30 01:50:36'),
(399, 'App\\Models\\User', 1, 'api-token', 'a45aea742aa15984c71d293e1579404a787ec4a66db9348dad6d00048d97c2ff', '[\"*\"]', '2025-08-30 05:03:30', NULL, '2025-08-30 04:02:54', '2025-08-30 05:03:30'),
(400, 'App\\Models\\User', 1, 'api-token', '520e681d6680a52648d9e28c8505393b9456da2371e0d8f8bd8679b2da8a0813', '[\"*\"]', '2025-09-01 00:34:35', NULL, '2025-09-01 00:02:12', '2025-09-01 00:34:35');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint NOT NULL,
  `category_id` bigint NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `brand` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `model` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `base_price` decimal(12,2) NOT NULL,
  `created_by` bigint NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `brand`, `model`, `base_price`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'SunPower', 'SunPower', 'Maxeon 5', 0.00, 1, '2025-06-16 08:38:44', '2025-07-24 10:45:37'),
(2, 1, 'Poly Panel 330W', 'Canadian Solar', 'CS3K-330P', 0.00, 1, '2025-06-16 08:38:44', '2025-07-19 12:56:27'),
(3, 2, 'String Inverter 5kW', 'SMA', 'Sunny Boy 5.0', 0.00, 1, '2025-06-16 08:38:44', '2025-07-19 12:56:27'),
(4, 2, 'Microinverter IQ7+', 'Enphase', 'IQ7PLUS-72-2-US', 0.00, 1, '2025-06-16 08:38:44', '2025-07-19 12:56:27'),
(5, 3, 'Lithium Battery 10kWh', 'LG Chem', 'RESU10H Prime', 0.00, 1, '2025-06-16 08:38:44', '2025-07-19 12:56:27'),
(6, 4, 'Rooftop Mounting Kit - Aluminum', 'IronRidge', 'XR100 Rail System', 0.00, 1, '2025-06-16 08:38:44', '2025-07-19 12:56:27'),
(7, 1, 'TEST', 'SOLARBEE', 'SOLARBEE01', 0.00, 1, '2025-08-25 03:32:44', '2025-08-25 03:32:44');

-- --------------------------------------------------------

--
-- Table structure for table `product_attributes`
--

CREATE TABLE `product_attributes` (
  `id` bigint NOT NULL,
  `product_id` bigint NOT NULL,
  `attribute_id` bigint NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_attributes`
--

INSERT INTO `product_attributes` (`id`, `product_id`, `attribute_id`, `value`) VALUES
(5, 2, 1, '330'),
(6, 2, 2, 'Polycrystalline'),
(7, 2, 3, '19.8'),
(8, 2, 4, '1675 x 992 x 35'),
(15, 5, 8, '9.6'),
(16, 5, 9, '400'),
(17, 5, 10, 'Lithium-ion');

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `id` bigint UNSIGNED NOT NULL,
  `number` varchar(255) NOT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `valid_till` date DEFAULT NULL,
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(14,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `notes` text,
  `is_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `quotations`
--

INSERT INTO `quotations` (`id`, `number`, `customer_id`, `customer_name`, `date`, `valid_till`, `subtotal`, `tax`, `discount`, `total`, `status`, `notes`, `is_hidden`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Q-202508-0001', NULL, 'Acme Industries', '2025-08-01', '2025-08-31', 100000.00, 18000.00, 5000.00, 113000.00, 'sent', 'Please review and confirm.', 0, NULL, '2025-08-26 01:27:30', '2025-08-26 01:27:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quotation_items`
--

CREATE TABLE `quotation_items` (
  `id` bigint UNSIGNED NOT NULL,
  `quotation_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT '1.00',
  `unit_price` decimal(14,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(14,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total` decimal(14,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `quotation_items`
--

INSERT INTO `quotation_items` (`id`, `quotation_id`, `product_id`, `name`, `sku`, `qty`, `unit_price`, `tax`, `discount`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 'TEST', 'SOLARBEE01', 1.00, 40000.00, 7200.00, 0.00, 87200.00, '2025-08-26 01:27:30', '2025-08-26 01:27:30'),
(2, 1, NULL, 'Custom Installation (onsite)', 'INST-ONSITE', 1.00, 12800.00, 2880.00, 5000.00, 10680.00, '2025-08-26 01:27:30', '2025-08-26 01:27:30');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('mother','franchise','any') COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `type`, `created_at`) VALUES
(1, 'Super Administrator', 'mother', '2025-06-16 09:30:51'),
(2, 'Franchise Manager', 'franchise', '2025-06-16 09:30:51'),
(3, 'Inventory Manager', 'any', '2025-06-16 09:30:51'),
(4, 'Sales Representative', 'any', '2025-06-16 09:30:51'),
(5, 'Warehouse Staff', 'any', '2025-06-16 09:30:51'),
(6, 'Company Administrator', 'any', '2025-06-16 09:30:51');

-- --------------------------------------------------------

--
-- Table structure for table `role_module_permissions`
--

CREATE TABLE `role_module_permissions` (
  `id` bigint NOT NULL,
  `role_id` bigint NOT NULL,
  `module_id` bigint NOT NULL,
  `permission_id` bigint NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_module_permissions`
--

INSERT INTO `role_module_permissions` (`id`, `role_id`, `module_id`, `permission_id`, `created_at`) VALUES
(1, 1, 1, 1, '2025-06-16 09:30:51'),
(2, 1, 1, 2, '2025-06-16 09:30:51'),
(3, 1, 1, 3, '2025-06-16 09:30:51'),
(4, 1, 1, 4, '2025-06-16 09:30:51'),
(5, 1, 2, 5, '2025-06-16 09:30:51'),
(6, 1, 2, 6, '2025-06-16 09:30:51'),
(7, 1, 2, 7, '2025-06-16 09:30:51'),
(8, 1, 2, 8, '2025-06-16 09:30:51'),
(9, 1, 2, 9, '2025-06-16 09:30:51'),
(10, 1, 3, 28, '2025-06-16 09:30:51'),
(11, 1, 3, 29, '2025-06-16 09:30:51'),
(12, 1, 3, 30, '2025-06-16 09:30:51'),
(13, 1, 3, 31, '2025-06-16 09:30:51'),
(14, 1, 4, 10, '2025-06-16 09:30:51'),
(15, 1, 4, 11, '2025-06-16 09:30:51'),
(16, 1, 4, 12, '2025-06-16 09:30:51'),
(17, 1, 4, 13, '2025-06-16 09:30:51'),
(18, 1, 5, 14, '2025-06-16 09:30:51'),
(19, 1, 5, 15, '2025-06-16 09:30:51'),
(20, 1, 5, 16, '2025-06-16 09:30:51'),
(21, 1, 5, 17, '2025-06-16 09:30:51'),
(22, 1, 6, 18, '2025-06-16 09:30:51'),
(23, 1, 6, 19, '2025-06-16 09:30:51'),
(24, 1, 6, 20, '2025-06-16 09:30:51'),
(25, 1, 6, 21, '2025-06-16 09:30:51'),
(26, 1, 6, 22, '2025-06-16 09:30:51'),
(27, 1, 6, 23, '2025-06-16 09:30:51'),
(28, 1, 7, 24, '2025-06-16 09:30:51'),
(29, 1, 7, 25, '2025-06-16 09:30:51'),
(30, 1, 7, 26, '2025-06-16 09:30:51'),
(31, 1, 7, 27, '2025-06-16 09:30:51'),
(32, 2, 4, 10, '2025-06-16 09:30:51'),
(33, 2, 4, 11, '2025-06-16 09:30:51'),
(34, 2, 4, 12, '2025-06-16 09:30:51'),
(35, 2, 6, 18, '2025-06-16 09:30:51'),
(36, 2, 6, 19, '2025-06-16 09:30:51'),
(37, 2, 6, 22, '2025-06-16 09:30:51'),
(38, 2, 6, 23, '2025-06-16 09:30:51'),
(39, 2, 7, 24, '2025-06-16 09:30:51'),
(40, 2, 7, 25, '2025-06-16 09:30:51'),
(41, 2, 7, 26, '2025-06-16 09:30:51'),
(42, 3, 4, 10, '2025-06-16 09:30:51'),
(43, 3, 6, 18, '2025-06-16 09:30:51'),
(44, 3, 6, 19, '2025-06-16 09:30:51'),
(45, 3, 6, 20, '2025-06-16 09:30:51'),
(46, 3, 6, 22, '2025-06-16 09:30:51'),
(47, 3, 6, 23, '2025-06-16 09:30:51'),
(48, 3, 7, 24, '2025-06-16 09:30:51'),
(49, 1, 9, 32, '2025-08-26 08:38:32'),
(50, 1, 9, 33, '2025-08-26 08:38:32'),
(51, 1, 9, 34, '2025-08-26 08:46:17'),
(52, 1, 10, 35, '2025-08-30 09:47:10');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('j2SJkG7P5b2xBn8Ma4kaFZtVjsIOpcP0eIp4TXeX', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMEtlUnBCRXVYdDJiQU9Ob2RaN2owNjdUdTZkVXNIc0tOZDR4aE5ZdSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJhcGlfdG9rZW4iO3M6NTI6IjQwMHw3TXZEQXl6T2FPS0ZSaHg1YkpIWERCcGhkaEZCWEZVdDU5VDBMVDQxZWRhNzNkYTQiO3M6NDoidXNlciI7YTo2OntzOjI6ImlkIjtpOjE7czo0OiJuYW1lIjtzOjE2OiJTdXBlciBBZG1pbiBVc2VyIjtzOjU6ImVtYWlsIjtzOjIxOiJzdXBlcmFkbWluQG9uZWh1Yi5jb20iO3M6NzoiY29tcGFueSI7YToyOntzOjI6ImlkIjtpOjE7czo0OiJuYW1lIjtzOjIxOiJPbmVIdWIgTW90aGVyIENvbXBhbnkiO31zOjQ6InJvbGUiO2E6Mzp7czoyOiJpZCI7aToxO3M6NDoibmFtZSI7czoxOToiU3VwZXIgQWRtaW5pc3RyYXRvciI7czo0OiJ0eXBlIjtzOjY6Im1vdGhlciI7fXM6Njoic3RhdHVzIjtzOjY6ImFjdGl2ZSI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGFzaGJvYXJkIjt9fQ==', 1756706675),
('JjHwASGCCH6YHR3hFek0JC3MBp6Jul1H8MVFYG0g', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoib1pZR011OG5TaWpja3hzaTFrZ2RSRWxQb21vS0pGWXBkS0d6aGo5eiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjk6ImFwaV90b2tlbiI7czo1MjoiMzk5fEtnVm0zeGNDRUduN3haZ1lmTlplOVFzb1E5T3FzcExLNDJxeFZycWU5YmE2YjYzNiI7czo0OiJ1c2VyIjthOjY6e3M6MjoiaWQiO2k6MTtzOjQ6Im5hbWUiO3M6MTY6IlN1cGVyIEFkbWluIFVzZXIiO3M6NToiZW1haWwiO3M6MjE6InN1cGVyYWRtaW5Ab25laHViLmNvbSI7czo3OiJjb21wYW55IjthOjI6e3M6MjoiaWQiO2k6MTtzOjQ6Im5hbWUiO3M6MjE6Ik9uZUh1YiBNb3RoZXIgQ29tcGFueSI7fXM6NDoicm9sZSI7YTozOntzOjI6ImlkIjtpOjE7czo0OiJuYW1lIjtzOjE5OiJTdXBlciBBZG1pbmlzdHJhdG9yIjtzOjQ6InR5cGUiO3M6NjoibW90aGVyIjt9czo2OiJzdGF0dXMiO3M6NjoiYWN0aXZlIjt9fQ==', 1756550010);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_id` int NOT NULL,
  `role_id` int NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `company_id`, `role_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Super Admin User', 'superadmin@onehub.com', 1, 1, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2025-06-16 15:00:51', '2025-06-16 15:00:51', 'active'),
(2, 'Franchise Manager TX', 'manager.tx@solaris.com', 2, 2, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2025-06-16 15:00:51', '2025-06-16 15:00:51', 'active'),
(3, 'Inventory Manager Main', 'inventory.main@onehub.com', 1, 3, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2025-06-16 15:00:51', '2025-06-16 15:00:51', 'active'),
(4, 'Sales Rep CA', 'sales.ca@onehub.com', 1, 4, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2025-06-16 15:00:51', '2025-06-16 15:00:51', 'active'),
(5, 'Independent Admin', 'admin@greenenergy.com', 3, 6, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, '2025-06-16 15:00:51', '2025-06-16 15:00:51', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `warehouses`
--

CREATE TABLE `warehouses` (
  `id` bigint NOT NULL,
  `company_id` bigint NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `location` text COLLATE utf8mb4_general_ci,
  `created_by` bigint NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warehouses`
--

INSERT INTO `warehouses` (`id`, `company_id`, `name`, `location`, `created_by`, `created_at`, `updated_at`, `status`) VALUES
(1, 1, 'SolarMax 455W Monocrystalline Panel', 'Fresno, CA, USA', 1, '2025-06-16 08:38:44', '2025-07-25 06:11:03', 'active'),
(2, 1, 'Texas Solar Hub', 'Austin, TX, US', 1, '2025-06-16 08:38:44', '2025-07-21 15:33:12', 'active'),
(3, 4, 'East Coast Solar Dept', 'Newark, NJ, USA', 1, '2025-06-16 08:38:44', '2025-07-11 10:51:12', 'active'),
(79, 4, 'WARE1', 'udupi', 1, '2025-08-10 05:03:25', '2025-08-10 05:03:25', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barcodes`
--
ALTER TABLE `barcodes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barcode_value` (`barcode_value`),
  ADD KEY `inventory_id` (`inventory_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gst_number` (`gst_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `phone` (`phone`),
  ADD KEY `lead_source` (`lead_source`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `warehouse_id` (`warehouse_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_invoice_number` (`company_id`,`invoice_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`),
  ADD KEY `idx_invoice_status` (`status`),
  ADD KEY `idx_invoice_date` (`invoice_date`),
  ADD KEY `idx_due_date` (`due_date`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_invoice_items_invoice` (`invoice_id`),
  ADD KEY `idx_invoice_items_product` (`product_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `attribute_id` (`attribute_id`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `number` (`number`);

--
-- Indexes for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quotation_items_quotation_id_foreign` (`quotation_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_module_permissions`
--
ALTER TABLE `role_module_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `module_id` (`module_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barcodes`
--
ALTER TABLE `barcodes`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `category_attributes`
--
ALTER TABLE `category_attributes`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=401;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `product_attributes`
--
ALTER TABLE `product_attributes`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `quotation_items`
--
ALTER TABLE `quotation_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `role_module_permissions`
--
ALTER TABLE `role_module_permissions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `warehouses`
--
ALTER TABLE `warehouses`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barcodes`
--
ALTER TABLE `barcodes`
  ADD CONSTRAINT `barcodes_ibfk_1` FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`);

--
-- Constraints for table `category_attributes`
--
ALTER TABLE `category_attributes`
  ADD CONSTRAINT `category_attributes_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `inventory_ibfk_2` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_ibfk_4` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD CONSTRAINT `product_attributes_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `product_attributes_ibfk_2` FOREIGN KEY (`attribute_id`) REFERENCES `category_attributes` (`id`);

--
-- Constraints for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD CONSTRAINT `quotation_items_quotation_id_foreign` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_module_permissions`
--
ALTER TABLE `role_module_permissions`
  ADD CONSTRAINT `role_module_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_module_permissions_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_module_permissions_ibfk_3` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD CONSTRAINT `warehouses_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
