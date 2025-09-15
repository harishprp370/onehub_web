-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Aug 01, 2025 at 09:23 AM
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
(1, 'User Management', 'users', '2025-06-16 15:00:51'),
(2, 'Role Management', 'roles', '2025-06-16 15:00:51'),
(3, 'Company Management', 'companies', '2025-06-16 15:00:51'),
(4, 'Product Catalog', 'products', '2025-06-16 15:00:51'),
(5, 'Category Management', 'categories', '2025-06-16 15:00:51'),
(6, 'Inventory Management', 'inventory', '2025-06-16 15:00:51'),
(7, 'Warehouse Management', 'warehouses', '2025-06-16 15:00:51'),
(8, 'Customer Management', 'customers', '2025-06-16 15:00:51'),
(9, 'Quotation Management', 'quotations', '2025-06-16 15:00:51'),
(10, 'Invoice Management', 'invoices', '2025-06-16 15:00:51'),
(11, 'User Management', 'users', '2025-06-16 15:00:51'),
(12, 'Role Management', 'roles', '2025-06-16 15:00:51'),
(13, 'Permission Management', 'permissions', '2025-06-16 15:00:51');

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
(31, 'Delete Companies', 'companies.delete');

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
(1, 'Super Administrator', 'mother', '2025-06-16 15:00:51'),
(2, 'Franchise Manager', 'franchise', '2025-06-16 15:00:51'),
(3, 'Inventory Manager', 'any', '2025-06-16 15:00:51'),
(4, 'Sales Representative', 'any', '2025-06-16 15:00:51'),
(5, 'Warehouse Staff', 'any', '2025-06-16 15:00:51'),
(6, 'Company Administrator', '', '2025-06-16 15:00:51');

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
(1, 1, 1, 1, '2025-06-16 15:00:51'),
(2, 1, 1, 2, '2025-06-16 15:00:51'),
(3, 1, 1, 3, '2025-06-16 15:00:51'),
(4, 1, 1, 4, '2025-06-16 15:00:51'),
(5, 1, 2, 5, '2025-06-16 15:00:51'),
(6, 1, 2, 6, '2025-06-16 15:00:51'),
(7, 1, 2, 7, '2025-06-16 15:00:51'),
(8, 1, 2, 8, '2025-06-16 15:00:51'),
(9, 1, 2, 9, '2025-06-16 15:00:51'),
(10, 1, 3, 28, '2025-06-16 15:00:51'),
(11, 1, 3, 29, '2025-06-16 15:00:51'),
(12, 1, 3, 30, '2025-06-16 15:00:51'),
(13, 1, 3, 31, '2025-06-16 15:00:51'),
(14, 1, 4, 10, '2025-06-16 15:00:51'),
(15, 1, 4, 11, '2025-06-16 15:00:51'),
(16, 1, 4, 12, '2025-06-16 15:00:51'),
(17, 1, 4, 13, '2025-06-16 15:00:51'),
(18, 1, 5, 14, '2025-06-16 15:00:51'),
(19, 1, 5, 15, '2025-06-16 15:00:51'),
(20, 1, 5, 16, '2025-06-16 15:00:51'),
(21, 1, 5, 17, '2025-06-16 15:00:51'),
(22, 1, 6, 18, '2025-06-16 15:00:51'),
(23, 1, 6, 19, '2025-06-16 15:00:51'),
(24, 1, 6, 20, '2025-06-16 15:00:51'),
(25, 1, 6, 21, '2025-06-16 15:00:51'),
(26, 1, 6, 22, '2025-06-16 15:00:51'),
(27, 1, 6, 23, '2025-06-16 15:00:51'),
(28, 1, 7, 24, '2025-06-16 15:00:51'),
(29, 1, 7, 25, '2025-06-16 15:00:51'),
(30, 1, 7, 26, '2025-06-16 15:00:51'),
(31, 1, 7, 27, '2025-06-16 15:00:51'),
(32, 2, 4, 10, '2025-06-16 15:00:51'),
(33, 2, 4, 11, '2025-06-16 15:00:51'),
(34, 2, 4, 12, '2025-06-16 15:00:51'),
(35, 2, 6, 18, '2025-06-16 15:00:51'),
(36, 2, 6, 19, '2025-06-16 15:00:51'),
(37, 2, 6, 22, '2025-06-16 15:00:51'),
(38, 2, 6, 23, '2025-06-16 15:00:51'),
(39, 2, 7, 24, '2025-06-16 15:00:51'),
(40, 2, 7, 25, '2025-06-16 15:00:51'),
(41, 2, 7, 26, '2025-06-16 15:00:51'),
(42, 3, 4, 10, '2025-06-16 15:00:51'),
(43, 3, 6, 18, '2025-06-16 15:00:51'),
(44, 3, 6, 19, '2025-06-16 15:00:51'),
(45, 3, 6, 20, '2025-06-16 15:00:51'),
(46, 3, 6, 22, '2025-06-16 15:00:51'),
(47, 3, 6, 23, '2025-06-16 15:00:51'),
(48, 3, 7, 24, '2025-06-16 15:00:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `role_module_permissions`
--
ALTER TABLE `role_module_permissions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `role_module_permissions`
--
ALTER TABLE `role_module_permissions`
  ADD CONSTRAINT `role_module_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_module_permissions_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_module_permissions_ibfk_3` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
