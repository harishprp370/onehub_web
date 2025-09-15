<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OneHub - ERP</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #1e88e5;
            --primary-dark: #1565c0;
            --secondary: #6c757d;
            --success: #28a745;
            --info: #17a2b8;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #212529;
            --sidebar-width: 260px;
            --header-height: 70px;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f9fc;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            padding-top: calc(var(--header-height) + 20px);
            min-height: 100vh;
            transition: all 0.3s ease;
            width: calc(100% - var(--sidebar-width));
            position: relative;
            
        }
        
        /* Header Styles */
        .header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            width: calc(100% - var(--sidebar-width));
            height: var(--header-height);
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
           
            transition: all 0.3s ease;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            transition: all 0.3s ease;
           /* Ensure sidebar is above content */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            top: 0;
            left: 0;
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header h3 {
            color: white;
            margin: 0;
            font-weight: 700;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            text-decoration: none;
            border-left: 4px solid transparent;
        }
        
        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid #4fc3f7;
        }
        
        .menu-item i {
            margin-right: 15px;
            font-size: 18px;
            width: 20px;
            text-align: center;
        }
        
        /* Header Styles */
        .header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            width: calc(100% - var(--sidebar-width));
            height: var(--header-height);
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
             /* Ensure header is above content */
            transition: all 0.3s ease;
        }


        
        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 24px;
            color: var(--dark);
            cursor: pointer;
        }
        
        .header-search {
            flex-grow: 1;
            margin: 0 20px;
        }
        
        .search-form {
            position: relative;
            max-width: 400px;
        }
        
        .search-form input {
            width: 100%;
            padding: 10px 20px 10px 40px;
            border-radius: 50px;
            border: 1px solid #e0e0e0;
            background-color: #f8f9fa;
        }
        
        .search-form i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: var(--secondary);
        }
        
        .user-profile {
            display: flex;
            align-items: center;
        }
        
        .user-profile .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 10px;
            border: 2px solid #e0e0e0;
        }
        
        .user-profile .profile-pic img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Card Styles */
        .dashboard-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            overflow: hidden;
            border: none;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-gradient-header {
            padding: 20px;
            color: white;
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
        }
        
        .dashboard-card .card-body {
            padding: 25px;
        }
        
        .card-icon {
            font-size: 24px;
            margin-right: 15px;
            background: rgba(255, 255, 255, 0.2);
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }
        
        /* Status Badge */
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        /* Utilities */
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out forwards;
        }
        
        /* Dropdown menu for user profile */
        .user-dropdown {
            position: relative;
            cursor: pointer;
        }
        
        .user-dropdown-menu {
            position: absolute;
            right: 0;
            top: 60px;
            width: 250px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: none;
            /* z-index: 1000; */
        }
        
        .user-dropdown-menu.show {
            display: block;
        }
        
        .user-dropdown-menu .user-info {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .user-dropdown-menu .dropdown-menu-items {
            padding: 10px 0;
        }
        
        .user-dropdown-menu .dropdown-menu-items a {
            padding: 10px 20px;
            display: flex;
            align-items: center;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .user-dropdown-menu .dropdown-menu-items a:hover {
            background-color: #f8f9fa;
        }
        
        .user-dropdown-menu .dropdown-menu-items i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Custom module card colors */
        .products-card { background: linear-gradient(45deg, #4a6fdc, #6382db); }
        .inventory-card { background: linear-gradient(45deg, #45b649, #71b85f); }
        .customers-card { background: linear-gradient(45deg, #f46b45, #eea849); }
        .quotations-card { background: linear-gradient(45deg, #614385, #516395); }
        .invoices-card { background: linear-gradient(45deg, #11998e, #38ef7d); }
        .warehouses-card { background: linear-gradient(45deg, #403B4A, #E7E9BB); }
        .users-card { background: linear-gradient(45deg, #457fca, #5691c8); }
        .default-card { background: linear-gradient(45deg, #1e3c72, #2a5298); }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
                padding-left: 20px;
                padding-right: 20px;
            }
            
            .header {
                left: 0;
                width: 100%;
            }
        }

        /* Settings submenu styles */
        .settings-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background-color: rgba(0, 0, 0, 0.1);
        }
        
        .settings-submenu.show {
            max-height: 300px;
        }
        
        .submenu-item {
            padding: 10px 20px 10px 50px;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            text-decoration: none;
            border-left: 4px solid transparent;
            font-size: 14px;
        }
        
        .submenu-item:hover, .submenu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid #4fc3f7;
        }
        
        .submenu-item i {
            margin-right: 12px;
            font-size: 14px;
            width: 16px;
            text-align: center;
        }
        
        .settings-chevron {
            transition: transform 0.3s ease;
            font-size: 12px;
        }
        
        .settings-chevron.rotated {
            transform: rotate(180deg);
        }
        
        .menu-item {
            cursor: pointer;
        }

        /* Modal z-index to prevent overlap */
        .modal {
            /* z-index: 1055;  Higher than header/sidebar */
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>OneHub ERP</h3>
        </div>
        <div class="sidebar-menu">
            <a href="/dashboard" class="menu-item {{ request()->is('dashboard*') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            @if(in_array('products.view', $userPermissions ?? []))
            <a href="/products" class="menu-item {{ request()->is('products*') ? 'active' : '' }}">
                <i class="fas fa-box-open"></i> Products
            </a>
            @endif

            @if(in_array('inventory.view', $userPermissions ?? []))
            <a href="/inventory" class="menu-item {{ request()->is('inventory*') ? 'active' : '' }}">
                <i class="fas fa-warehouse"></i> Inventory
            </a>
            @endif

            @if(in_array('warehouses.view', $userPermissions ?? []))
            <a href="/warehouses" class="menu-item {{ request()->is('warehouses*') ? 'active' : '' }}">
                <i class="fas fa-building"></i> Warehouses
            </a>
            @endif

            @if(in_array('customers.view', $userPermissions ?? []))
            <a href="/customers" class="menu-item {{ request()->is('customers*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Customers
            </a>
            @endif

            @if(in_array('quotations.view', $userPermissions ?? []))
            <a href="/quotations" class="menu-item {{ request()->is('quotations*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i> Quotations
            </a>
            @endif

            @if(in_array('invoices.view', $userPermissions ?? []))
            <a href="/invoices" class="menu-item {{ request()->is('invoices*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice"></i> Invoices
            </a>
            @endif

            @if(($user['role']['name'] ?? '') == 'Super Administrator' || ($user['role']['type'] ?? '') == 'mother')
            <a href="/user-management" class="menu-item {{ request()->is('user-management*') ? 'active' : '' }}">
                <i class="fas fa-user-shield"></i> User Management
            </a>
            @endif
            
            <!-- Settings with submenu -->
            <div class="menu-item {{ request()->is('settings*') ? 'active' : '' }}" onclick="toggleSettingsMenu()">
                <i class="fas fa-cog"></i> Settings
                <i class="fas fa-chevron-down ms-auto settings-chevron {{ request()->is('settings*') ? 'rotated' : '' }}"></i>
            </div>
            <div class="settings-submenu {{ request()->is('settings*') ? 'show' : '' }}" id="settingsSubmenu">
                <a href="/settings/company" class="submenu-item {{ request()->is('settings/company*') ? 'active' : '' }}">
                    <i class="fas fa-building"></i> Company
                </a>
                <a href="/settings/preferences" class="submenu-item {{ request()->is('settings/preferences*') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i> Preferences
                </a>
                <a href="/settings/security" class="submenu-item {{ request()->is('settings/security*') ? 'active' : '' }}">
                    <i class="fas fa-shield-alt"></i> Security
                </a>
                @if(($user['role']['name'] ?? '') == 'Super Administrator' || ($user['role']['type'] ?? '') == 'mother')
                <a href="/settings/system" class="submenu-item {{ request()->is('settings/system*') ? 'active' : '' }}">
                    <i class="fas fa-server"></i> System
                </a>
                <a href="/settings/backup" class="submenu-item {{ request()->is('settings/backup*') ? 'active' : '' }}">
                    <i class="fas fa-download"></i> Backup
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Header -->
    <div class="header" id="header">
        <button class="toggle-sidebar" id="toggle-sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="header-search">
            <div class="search-form">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search...">
            </div>
        </div>
        <div class="user-dropdown" id="user-dropdown">
            <div class="user-profile">
                <div class="profile-pic">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name'] ?? 'User') }}&background=1E88E5&color=fff" alt="Profile">
                </div>
                <div>
                    <div class="fw-bold">{{ $user['name'] ?? 'User' }}</div>
                    <small class="text-muted">{{ $user['role']['name'] ?? 'User' }}</small>
                </div>
                <i class="fas fa-chevron-down ms-2"></i>
            </div>
            <div class="user-dropdown-menu" id="dropdown-menu">
                <div class="user-info">
                    <div class="profile-pic mx-auto mb-3" style="width:60px;height:60px;">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name'] ?? 'User') }}&background=1E88E5&color=fff" alt="Profile">
                    </div>
                    <h6 class="mb-1">{{ $user['name'] ?? 'User' }}</h6>
                    <span class="badge bg-primary">{{ $user['role']['name'] ?? 'User' }}</span>
                    <p class="text-muted small mb-0 mt-2">{{ $user['email'] ?? '' }}</p>
                </div>
                <div class="dropdown-menu-items">
                    <a href="/dashboard/profile">
                        <i class="fas fa-user-circle"></i> My Profile
                    </a>
                    <a href="#">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                    <a href="/logout" class="text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content products-page">  <!-- Added products-page class for scoping -->
        @yield('content')
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Toggle sidebar on mobile
        document.getElementById('toggle-sidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // User dropdown menu
        document.getElementById('user-dropdown').addEventListener('click', function() {
            document.getElementById('dropdown-menu').classList.toggle('show');
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            if (!document.getElementById('user-dropdown').contains(e.target)) {
                document.getElementById('dropdown-menu').classList.remove('show');
            }
        });
        
        // Settings submenu toggle
        function toggleSettingsMenu() {
            const submenu = document.getElementById('settingsSubmenu');
            const chevron = document.querySelector('.settings-chevron');
            
            submenu.classList.toggle('show');
            chevron.classList.toggle('rotated');
        }
    </script>
    
    @yield('scripts')
</body>
</html>