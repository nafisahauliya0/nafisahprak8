<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Clean Hub'; ?> | Clean Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        /* Palet Warna Aksen */
        :root {
            --primary-color: #00bcd4; /* Biru Aqua */
            --accent-color: #4dd0e1;  
            --dark-color: #212529;
            --light-color: #f8f9fa;
            --sidebar-width: 250px; /* Lebar Sidebar */
        }

        /* ------------------------------------- */
        /* 1. STYLING SIDEBAR (NAVIGASI KIRI) */
        /* ------------------------------------- */
        .sidebar-nav {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width); 
            background-color: #fff; 
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            z-index: 1050; 
            display: flex;
            flex-direction: column;
            padding: 15px;
            overflow-y: auto; 
        }

        /* Styling Main Content Wrapper */
        .main-content {
            margin-left: var(--sidebar-width); 
            transition: margin-left 0.3s;
            min-height: 100vh;
        }
        
        /* Sidebar Logo/Brand */
        .sidebar-brand {
            padding: 15px 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color) !important;
            text-align: center;
            margin-bottom: 20px;
        }
        
        /* Sidebar Navigation Links */
        .sidebar-nav .nav-link {
            color: var(--dark-color);
            padding: 10px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background-color: var(--primary-color);
            color: white !important;
        }

        /* Styling Tombol di Sidebar */
        .sidebar-buttons {
            margin-top: auto; 
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        /* ------------------------------------- */
        /* 2. RESPONSIVITAS (HP & TABLET) */
        /* ------------------------------------- */
        @media (max-width: 991.98px) { 
            .main-content {
                margin-left: 0; 
            }
            
            .header-top-bar {
                position: sticky;
                top: 0;
                background-color: white;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                z-index: 1000;
                padding: 10px 15px;
            }
        }
        
        /* ------------------------------------- */
        /* 3. STYLING KOMPONEN LAIN */
        /* ------------------------------------- */
        .btn-lapor {
            background-color: var(--primary-color);
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .btn-lapor:hover {
            background-color: var(--accent-color);
            transform: translateY(-2px);
        }

        /* Notification Styles */
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1060;
        }

        .notification-bell {
            position: relative;
            background: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notification-bell:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        .notification-bell i {
            font-size: 20px;
            color: var(--primary-color);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            font-weight: bold;
            display: none;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        .notification-dropdown {
            position: absolute;
            top: 60px;
            right: 0;
            width: 350px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            display: none;
            max-height: 400px;
            overflow-y: auto;
            z-index: 1061;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-header {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            color: var(--primary-color);
        }

        .notification-item {
            padding: 12px 15px;
            border-bottom: 1px solid #f8f9fa;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .notification-item:hover {
            background-color: #f8f9fa;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-icon {
            margin-right: 10px;
            width: 16px;
        }

        .notification-content {
            flex: 1;
        }

        .notification-message {
            font-size: 14px;
            margin-bottom: 2px;
            line-height: 1.4;
        }

        .notification-time {
            font-size: 12px;
            color: #6c757d;
        }

        .notification-close {
            margin-left: 10px;
            opacity: 0.6;
            cursor: pointer;
        }

        .notification-close:hover {
            opacity: 1;
        }

        .no-notifications {
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-style: italic;
        }

        /* Mobile Notification Styles */
        @media (max-width: 991.98px) {
            .notification-container {
                position: static;
                margin-left: auto;
                margin-right: 10px;
            }

            .notification-bell {
                width: 40px;
                height: 40px;
            }

            .notification-bell i {
                font-size: 18px;
            }

            .notification-badge {
                width: 18px;
                height: 18px;
                font-size: 10px;
            }

            .notification-dropdown {
                width: calc(100vw - 40px);
                max-width: 320px;
                right: -10px;
            }
        }
        .hero-section {
            background: linear-gradient(135deg, var(--light-color) 0%, #e3f2fd 50%, var(--primary-color) 100%);
            padding: 120px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(0,188,212,0.1)"/><circle cx="80" cy="80" r="3" fill="rgba(0,188,212,0.1)"/><circle cx="60" cy="30" r="1.5" fill="rgba(0,188,212,0.1)"/></svg>');
            opacity: 0.5;
        }
        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeInUp 1s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .stat-card {
            border-left: 5px solid var(--primary-color);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .clickable-stat {
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .clickable-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
        .map-section {
            min-height: 500px;
            border-radius: 8px;
            overflow: hidden;
            display: none; 
        }
        .status-badge-diproses { background-color: #ffc107; }
        .status-badge-selesai { background-color: #28a745; }
        .status-badge-diajukan { background-color: var(--primary-color); }
        .bg-info.text-white {
            background-color: var(--primary-color) !important;
            color: white !important;
        }

        /* Feature Card Hover Effects */
        .feature-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
        }
        .feature-card:hover .icon-wrapper i {
            transform: scale(1.1);
            color: var(--accent-color) !important;
        }
        .feature-card:hover h4 {
            color: var(--primary-color) !important;
        }

        /* Staggered Animation Keyframes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    
</style>
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar-nav offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarNav">
        <div class="sidebar-brand">
            <i class="fa-solid fa-recycle me-2"></i>Clean Hub
        </div>
        
        <div class="offcanvas-header d-lg-none">
            <h5 class="offcanvas-title fw-bold">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarNav"></button>
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($title == 'Dashboard') ? 'active' : ''; ?>" href="<?php echo base_url('dashboard'); ?>">
                    <i class="fa-solid fa-house me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (strpos($title, 'Laporan') !== false || strpos($title, 'Buat') !== false || strpos($title, 'Edit') !== false) ? 'active' : ''; ?>" href="<?php echo base_url('laporan'); ?>">
                    <i class="fa-solid fa-clipboard-list me-2"></i> Daftar Laporan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('laporan/create'); ?>">
                    <i class="fa-solid fa-plus-circle me-2"></i> Buat Laporan
                </a>
            </li>
        </ul>

        <div class="sidebar-buttons d-grid gap-2">
            <div class="text-center mb-2">
                <span class="user-badge">
                    <i class="fa-solid fa-user"></i>
                    <?php echo $this->session->userdata('user_nama'); ?>
                    <span class="badge bg-light text-dark"><?php echo ucfirst($this->session->userdata('user_role')); ?></span>
                </span>
            </div>
            <a href="<?php echo base_url('auth/logout'); ?>" class="btn btn-outline-danger btn-sm">
                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
            </a>
        </div>
    </nav>

    <!-- Mobile Header -->
    <header class="header-top-bar d-lg-none">
        <div class="d-flex justify-content-between align-items-center">
            <button class="btn btn-outline-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarNav">
                <i class="fa-solid fa-bars"></i>
            </button>
            <span class="fw-bold" style="color: var(--primary-color);">
                <i class="fa-solid fa-recycle me-1"></i>Clean Hub
            </span>
            <a href="<?php echo base_url('laporan/create'); ?>" class="btn btn-sm btn-lapor text-white">
                <i class="fa-solid fa-plus"></i>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-flash alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-check-circle me-2"></i><?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-flash alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-exclamation-circle me-2"></i><?php echo $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

