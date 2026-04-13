<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RasaKita') - Sistem Manajemen Pemesanan Kuliner</title>
    <meta name="description" content="RasaKita - Sistem Manajemen Pemesanan Kuliner Nusantara">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <style>
        :root {
            --terracotta: #C67B5C;
            --terracotta-soft: #D4956F;
            --terracotta-light: #E8B89D;
            --terracotta-lighter: #F0CCBA;
            --terracotta-dark: #A85D3F;
            --cream: #FFF8F0;
            --cream-dark: #F5E6D3;
            --cream-darker: #E8D5C0;
            --brown: #5C3D2E;
            --brown-light: #7A5A4A;
            --brown-dark: #3E2820;
            --white: #FFFFFF;
            --text-primary: #3E2820;
            --text-secondary: #7A5A4A;
            --text-muted: #A08574;
            --success: #4CAF50;
            --warning: #FF9800;
            --danger: #E53935;
            --info: #2196F3;
            --shadow-sm: 0 1px 3px rgba(92, 61, 46, 0.08);
            --shadow-md: 0 4px 12px rgba(92, 61, 46, 0.12);
            --shadow-lg: 0 8px 30px rgba(92, 61, 46, 0.15);
            --shadow-xl: 0 15px 50px rgba(92, 61, 46, 0.2);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Auth Layout */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--cream) 0%, var(--cream-dark) 50%, var(--terracotta-lighter) 100%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .auth-wrapper::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(198, 123, 92, 0.15) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            border-radius: 50%;
        }

        .auth-wrapper::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(212, 149, 111, 0.12) 0%, transparent 70%);
            bottom: -80px;
            left: -80px;
            border-radius: 50%;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(198, 123, 92, 0.15);
            border-radius: var(--radius-xl);
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: var(--shadow-xl);
            position: relative;
            z-index: 1;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .auth-logo h1 {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--terracotta) 0%, var(--terracotta-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .auth-logo p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 6px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--cream-darker);
            border-radius: var(--radius-md);
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--text-primary);
            background: var(--white);
            transition: var(--transition);
            outline: none;
        }

        .form-control:focus {
            border-color: var(--terracotta-soft);
            box-shadow: 0 0 0 4px rgba(198, 123, 92, 0.12);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .input-icon-wrapper .form-control {
            padding-left: 44px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 28px;
            border: none;
            border-radius: var(--radius-md);
            font-size: 0.95rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--terracotta) 0%, var(--terracotta-dark) 100%);
            color: var(--white);
            width: 100%;
            box-shadow: 0 4px 15px rgba(198, 123, 92, 0.35);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(198, 123, 92, 0.45);
        }

        .btn-secondary {
            background: var(--cream-dark);
            color: var(--text-primary);
        }

        .btn-secondary:hover {
            background: var(--cream-darker);
        }

        .btn-success { background: var(--success); color: var(--white); }
        .btn-warning { background: var(--warning); color: var(--white); }
        .btn-danger { background: var(--danger); color: var(--white); }
        .btn-info { background: var(--info); color: var(--white); }

        .btn-sm { padding: 8px 16px; font-size: 0.85rem; }
        .btn-xs { padding: 5px 10px; font-size: 0.78rem; border-radius: 6px; }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--terracotta);
            color: var(--terracotta);
        }

        .btn-outline:hover {
            background: var(--terracotta);
            color: var(--white);
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .auth-footer a {
            color: var(--terracotta);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
        }

        .auth-footer a:hover {
            color: var(--terracotta-dark);
        }

        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-md);
            font-size: 0.88rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            color: #2E7D32;
            border: 1px solid rgba(76, 175, 80, 0.2);
        }

        .alert-danger {
            background: rgba(229, 57, 53, 0.1);
            color: #C62828;
            border: 1px solid rgba(229, 57, 53, 0.2);
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .remember-row input[type="checkbox"] {
            accent-color: var(--terracotta);
            width: 16px;
            height: 16px;
        }

        .remember-row label {
            font-size: 0.88rem;
            color: var(--text-secondary);
            cursor: pointer;
        }

        /* ===== DASHBOARD LAYOUT ===== */
        .dashboard-layout {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--brown-dark) 0%, var(--brown) 100%);
            color: var(--white);
            padding: 0;
            position: fixed;
            top: 0;
            left: -280px; /* Hide by default for offcanvas */
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: var(--transition);
            box-shadow: var(--shadow-xl);
        }
        
        .sidebar.open {
            left: 0;
        }

        .sidebar-brand {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand h2 {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--terracotta-light) 0%, var(--terracotta-soft) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar-brand small {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            padding: 16px 12px;
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 4px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            border-radius: var(--radius-md);
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.08);
            color: var(--white);
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, var(--terracotta) 0%, var(--terracotta-dark) 100%);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(198, 123, 92, 0.3);
        }

        .sidebar-menu a i {
            width: 22px;
            text-align: center;
            font-size: 1rem;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,0.08);
            margin: 12px 16px;
        }

        .sidebar-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35);
            padding: 8px 16px;
            font-weight: 700;
        }

        .main-content {
            margin-left: 0; /* Remove left margin to span full width */
            flex: 1;
            min-height: 100vh;
            background: var(--cream);
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--cream-darker);
            position: sticky;
            top: 0;
            z-index: 50;
            width: 100%;
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .top-bar-left h2 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .top-bar-left p {
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--terracotta) 0%, var(--terracotta-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 1rem;
            overflow: hidden;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-primary);
        }

        .user-role {
            font-size: 0.78rem;
            color: var(--text-muted);
            text-transform: capitalize;
        }

        .page-content {
            padding: 32px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(198, 123, 92, 0.06);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 16px;
        }

        .stat-card .stat-icon.terracotta { background: rgba(198, 123, 92, 0.12); color: var(--terracotta); }
        .stat-card .stat-icon.success { background: rgba(76, 175, 80, 0.12); color: var(--success); }
        .stat-card .stat-icon.warning { background: rgba(255, 152, 0, 0.12); color: var(--warning); }
        .stat-card .stat-icon.info { background: rgba(33, 150, 243, 0.12); color: var(--info); }
        .stat-card .stat-icon.danger { background: rgba(229, 57, 53, 0.12); color: var(--danger); }

        .stat-card .stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* Cards */
        .card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(198, 123, 92, 0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--cream-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header h3 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .card-body {
            padding: 24px;
        }

        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            padding: 12px 16px;
            text-align: left;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--cream-dark);
            background: var(--cream);
        }

        .data-table td {
            padding: 14px 16px;
            font-size: 0.88rem;
            border-bottom: 1px solid var(--cream-dark);
            vertical-align: middle;
        }

        .data-table tr:hover td {
            background: rgba(198, 123, 92, 0.03);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success { background: rgba(76, 175, 80, 0.12); color: #2E7D32; }
        .badge-warning { background: rgba(255, 152, 0, 0.12); color: #E65100; }
        .badge-danger { background: rgba(229, 57, 53, 0.12); color: #C62828; }
        .badge-info { background: rgba(33, 150, 243, 0.12); color: #1565C0; }
        .badge-terracotta { background: rgba(198, 123, 92, 0.12); color: var(--terracotta-dark); }
        .badge-secondary { background: rgba(158, 158, 158, 0.12); color: #616161; }

        /* Menu Cards for Pelanggan */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        .menu-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(198, 123, 92, 0.06);
            transition: var(--transition);
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .menu-card-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--cream-dark) 0%, var(--terracotta-lighter) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            position: relative;
        }

        .menu-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-card-favorite {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 38px;
            height: 38px;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.1rem;
            color: var(--text-muted);
            transition: var(--transition);
            z-index: 2;
        }

        .menu-card-favorite.active {
            color: var(--danger);
        }

        .menu-card-favorite:hover {
            transform: scale(1.15);
        }

        .menu-card-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: linear-gradient(135deg, var(--terracotta) 0%, var(--terracotta-dark) 100%);
            color: var(--white);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            z-index: 2;
        }

        .menu-card-body {
            padding: 20px;
        }

        .menu-card-category {
            font-size: 0.75rem;
            color: var(--terracotta);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .menu-card-name {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 6px 0;
        }

        .menu-card-desc {
            font-size: 0.82rem;
            color: var(--text-muted);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .menu-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 16px;
        }

        .menu-card-price {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--terracotta);
        }

        .menu-card-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.85rem;
            color: var(--warning);
        }

        .menu-card-rating span {
            color: var(--text-muted);
            font-weight: 600;
        }

        .btn-add-cart {
            width: 100%;
            margin-top: 12px;
            background: linear-gradient(135deg, var(--terracotta) 0%, var(--terracotta-dark) 100%);
            color: var(--white);
            border: none;
            border-radius: var(--radius-md);
            padding: 12px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(198, 123, 92, 0.35);
        }

        /* Search Bar */
        .search-section {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 24px 28px;
            margin-bottom: 28px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(198, 123, 92, 0.06);
        }

        .search-bar {
            display: flex;
            gap: 12px;
            align-items: center;
            width: 100%;
        }

        .search-input-wrapper {
            flex: 1;
            position: relative;
        }

        .search-input-wrapper i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .search-input-wrapper input {
            width: 100%;
            height: 55px; /* Larger input */
            padding: 0 20px 0 50px;
            border: 2px solid var(--cream-darker);
            border-radius: 50px; /* Pill shape */
            font-size: 1.05rem;
            font-family: inherit;
            outline: none;
            transition: var(--transition);
        }

        .search-input-wrapper input:focus {
            border-color: var(--terracotta-soft);
            box-shadow: 0 0 0 4px rgba(198, 123, 92, 0.1);
        }

        .search-bar button[type="submit"] {
            border-radius: 50px;
            height: 42px; /* Smaller button */
            padding: 0 18px; /* Narrower button padding */
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .category-filters {
            display: flex;
            gap: 8px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .category-chip {
            padding: 8px 18px;
            border-radius: 25px;
            border: 2px solid var(--cream-darker);
            background: var(--white);
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .category-chip:hover, .category-chip.active {
            border-color: var(--terracotta);
            background: rgba(198, 123, 92, 0.08);
            color: var(--terracotta);
        }

        /* Cart Badge */
        .cart-badge {
            position: relative;
        }

        .cart-badge .count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--danger);
            color: var(--white);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
        }

        /* Order Cards */
        .order-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(198, 123, 92, 0.06);
            transition: var(--transition);
        }

        .order-card:hover {
            box-shadow: var(--shadow-md);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .order-items-list {
            border-top: 1px solid var(--cream-dark);
            padding-top: 16px;
        }

        .order-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(62, 40, 32, 0.5);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: var(--white);
            border-radius: var(--radius-xl);
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease-out;
        }

        .modal-header {
            padding: 24px 28px;
            border-bottom: 1px solid var(--cream-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            border: none;
            background: var(--cream);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: var(--text-muted);
            transition: var(--transition);
        }

        .modal-close:hover { background: var(--cream-darker); }

        .modal-body { padding: 28px; }

        .modal-footer {
            padding: 16px 28px 24px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        /* Toast */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .toast {
            background: var(--white);
            border-radius: var(--radius-md);
            padding: 14px 20px;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.88rem;
            animation: slideIn 0.3s ease-out;
            min-width: 280px;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(100px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .toast-success { border-left: 4px solid var(--success); }
        .toast-error { border-left: 4px solid var(--danger); }
        .toast-info { border-left: 4px solid var(--info); }

        /* Period Toggle */
        .period-toggle {
            display: flex;
            background: var(--cream);
            border-radius: var(--radius-md);
            padding: 4px;
            gap: 4px;
        }

        .period-toggle a {
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            transition: var(--transition);
        }

        .period-toggle a.active {
            background: var(--white);
            color: var(--terracotta);
            box-shadow: var(--shadow-sm);
        }

        /* Pagination */
        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin-top: 28px;
        }

        .pagination a, .pagination span {
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .pagination a:hover { background: var(--cream-dark); }
        .pagination .active span { background: var(--terracotta); color: var(--white); }

        /* Grid helpers */
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 16px;
            color: var(--cream-darker);
        }

        .empty-state p { font-size: 1rem; }

        /* Mobile Responsive */
        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.4rem;
            color: var(--text-primary);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            border-radius: 50%;
            transition: var(--transition);
        }
        
        .sidebar-toggle:hover {
            background: var(--cream-darker);
        }

        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .grid-2, .grid-3 {
                grid-template-columns: 1fr;
            }

            .page-content {
                padding: 20px;
            }

            .top-bar {
                padding: 12px 20px;
            }

            .auth-card {
                padding: 32px 24px;
            }

            .data-table {
                display: block;
                overflow-x: auto;
            }
        }
        
        /* Sidebar Overlay */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(62, 40, 32, 0.4);
            backdrop-filter: blur(2px);
            z-index: 999;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }

        /* Cart Sidepanel */
        .cart-sidepanel {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: var(--cream);
            box-shadow: -5px 0 20px rgba(0,0,0,0.1);
            z-index: 1050;
            transition: right 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .cart-sidepanel.open {
            right: 0;
        }

        .cart-sidepanel-header {
            padding: 20px;
            border-bottom: 1px solid var(--cream-darker);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
        }

        .cart-sidepanel-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .cart-sidepanel-footer {
            padding: 20px;
            background: var(--white);
            border-top: 1px solid var(--cream-darker);
        }

        @media (max-width: 400px) {
            .cart-sidepanel { width: 100%; right: -100%; }
        }
    </style>
    @yield('styles')
</head>
<body>
    @yield('content')
    
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- Global Profile Modal --}}
    @auth
    <div class="modal-overlay" id="globalProfileModal">
        <div class="modal" style="max-width:400px;">
            <div class="modal-header">
                <h3><i class="fas fa-user-circle"></i> Profil Saya</h3>
                <button class="modal-close" onclick="closeModal('globalProfileModal')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <div style="text-align:center;margin-bottom:20px;">
                    <div class="user-avatar" style="width:100px;height:100px;margin:0 auto;font-size:2.5rem;cursor:pointer;position:relative;" onclick="document.getElementById('profileAvatarInput').click()">
                        @if(auth()->user()->avatar)
                            <img id="currentProfileImage" src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                        @else
                            <span id="currentProfileImageText">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                        <div style="position:absolute;bottom:0;right:0;background:var(--terracotta);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid var(--white);">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <input type="file" id="profileAvatarInput" style="display:none;" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" id="profileNameInput" value="{{ auth()->user()->name }}">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" onclick="closeModal('globalProfileModal')">Batal</button>
                <button class="btn btn-sm btn-primary" onclick="saveProfile()">Simpan</button>
            </div>
        </div>
    </div>

    {{-- Cropper Modal --}}
    <div class="modal-overlay" id="cropperModal" style="z-index: 1050;">
        <div class="modal">
            <div class="modal-header">
                <h3>Potong Gambar Profile</h3>
                <button class="modal-close" onclick="closeCropper()"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body" style="text-align:center;">
                <div style="max-width: 100%; max-height: 400px;overflow:hidden;">
                    <img id="cropperImage" src="" style="max-width: 100%;">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" onclick="closeCropper()">Batal</button>
                <button class="btn btn-sm btn-primary" onclick="cropImage()">Potong Lengkapi</button>
            </div>
        </div>
    </div>
    @endauth

    <div class="toast-container" id="toastContainer"></div>

    <script>
        // CSRF Setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Toast notification
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-times-circle' : 'fa-info-circle';
            toast.innerHTML = `<i class="fas ${icon}"></i><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateX(100px)'; setTimeout(() => toast.remove(), 300); }, 3000);
        }

        // Fetch helper
        async function apiCall(url, method = 'POST', data = null) {
            const options = {
                method,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
            };
            if (data) options.body = JSON.stringify(data);
            const resp = await fetch(url, options);
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Terjadi kesalahan');
            return json;
        }

        // Modal
        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        // Sidebar toggle
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('open');
            const overlay = document.getElementById('sidebarOverlay');
            if (overlay) {
                if (document.querySelector('.sidebar').classList.contains('open')) {
                    overlay.classList.add('active');
                } else {
                    overlay.classList.remove('active');
                }
            }
        }

        // Format currency
        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    @auth
    <script>
        let cropper = null;
        let croppedAvatarBase64 = '';

        document.querySelectorAll('.user-info').forEach(el => {
            el.style.cursor = 'pointer';
            el.addEventListener('click', () => {
                openModal('globalProfileModal');
            });
        });

        document.getElementById('profileAvatarInput')?.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('cropperImage').src = event.target.result;
                    openModal('cropperModal');
                    if (cropper) cropper.destroy();
                    cropper = new Cropper(document.getElementById('cropperImage'), {
                        aspectRatio: 1,
                        viewMode: 1,
                    });
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        function closeCropper() {
            closeModal('cropperModal');
            if(cropper) cropper.destroy();
            document.getElementById('profileAvatarInput').value = '';
        }

        function cropImage() {
            if (!cropper) return;
            const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
            croppedAvatarBase64 = canvas.toDataURL('image/jpeg', 0.95);
            
            // Show preview
            const textEl = document.getElementById('currentProfileImageText');
            if (textEl) textEl.style.display = 'none';
            
            let imgEl = document.getElementById('currentProfileImage');
            if (!imgEl) {
                const avatarDiv = document.querySelector('#globalProfileModal .user-avatar');
                imgEl = document.createElement('img');
                imgEl.id = 'currentProfileImage';
                imgEl.style.width = '100%';
                imgEl.style.height = '100%';
                imgEl.style.objectFit = 'cover';
                imgEl.style.borderRadius = '50%';
                avatarDiv.appendChild(imgEl);
            }
            imgEl.src = croppedAvatarBase64;
            
            closeCropper();
        }

        async function saveProfile() {
            try {
                const data = {
                    name: document.getElementById('profileNameInput').value,
                };
                if (croppedAvatarBase64) {
                    data.avatar = croppedAvatarBase64;
                }
                
                const res = await apiCall('/profile/update', 'POST', data);
                showToast(res.message);
                setTimeout(() => location.reload(), 1000);
            } catch (e) {
                showToast(e.message, 'error');
            }
        }
    </script>
    @endauth

    {{-- Cart Sidepanel --}}
    @if(auth()->check() && auth()->user()->role === 'pelanggan')
    <div class="sidebar-overlay" id="cartOverlay" onclick="closeCart()"></div>
    <div class="cart-sidepanel" id="cartSidepanel">
        <div class="cart-sidepanel-header">
            <h3 style="margin:0;"><i class="fas fa-shopping-cart" style="color:var(--terracotta);"></i> Keranjang Saya</h3>
            <button onclick="closeCart()" style="background:none;border:none;font-size:1.2rem;cursor:pointer;color:var(--text-muted);"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-sidepanel-body" id="cartSidepanelBody">
            <div style="text-align:center;padding:40px 0;color:var(--text-muted);">
                <i class="fas fa-spinner fa-spin" style="font-size:2rem;margin-bottom:10px;"></i>
                <p>Memuat keranjang...</p>
            </div>
        </div>
        <div class="cart-sidepanel-footer" id="cartSidepanelFooter">
            <div style="display:flex;justify-content:space-between;margin-bottom:15px;font-weight:600;">
                <span>Subtotal</span>
                <span id="cartSidepanelTotal">Rp 0</span>
            </div>
            <a href="{{ route('pelanggan.checkout') }}" class="btn btn-primary" style="width:100%;">Lanjut ke Pembayaran</a>
        </div>
    </div>
    
    <script>
        function openCart() {
            document.getElementById('cartSidepanel').classList.add('open');
            document.getElementById('cartOverlay').classList.add('active');
            renderCart();
        }
        
        function closeCart() {
            document.getElementById('cartSidepanel').classList.remove('open');
            document.getElementById('cartOverlay').classList.remove('active');
        }
        
        function renderCart(cartData = null) {
            if (cartData) {
                updateCartUI(cartData);
            } else {
                fetch('/pelanggan/cart/data', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(data => updateCartUI(data))
                .catch(e => document.getElementById('cartSidepanelBody').innerHTML = '<p style="text-align:center;">Gagal memuat keranjang.</p>');
            }
        }
        
        function updateCartUI(data) {
            const body = document.getElementById('cartSidepanelBody');
            const totalEl = document.getElementById('cartSidepanelTotal');
            
            if (!data.cart || Object.keys(data.cart).length === 0) {
                body.innerHTML = `
                    <div style="text-align:center;padding:40px 0;color:var(--text-muted);">
                        <i class="fas fa-shopping-basket" style="font-size:3rem;margin-bottom:15px;color:var(--cream-darker);"></i>
                        <p>Keranjang masih kosong</p>
                    </div>`;
                totalEl.textContent = 'Rp 0';
                return;
            }
            
            let html = '';
            for (let id in data.cart) {
                const item = data.cart[id];
                html += `
                    <div style="display:flex;background:var(--white);border-radius:var(--radius-sm);padding:10px;margin-bottom:10px;box-shadow:var(--shadow-sm);border:1px solid var(--cream-dark);">
                        <div style="width:60px;height:60px;background:var(--cream-darker);border-radius:4px;margin-right:12px;overflow:hidden;flex-shrink:0;">
                            ${item.image ? `<img src="${item.image.startsWith('http') ? item.image : '/storage/' + item.image}" style="width:100%;height:100%;object-fit:cover;">` : '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:var(--white);">🍽️</div>'}
                        </div>
                        <div style="flex:1;">
                            <h4 style="margin:0;font-size:0.95rem;color:var(--text-primary);margin-bottom:4px;">${item.name}</h4>
                            <div style="font-size:0.85rem;color:var(--terracotta);font-weight:600;margin-bottom:8px;">Rp ${formatRupiahInternal(item.price)}</div>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="display:flex;align-items:center;background:var(--cream);border-radius:4px;overflow:hidden;">
                                    <button onclick="updateCartItemCount(${id}, ${item.quantity - 1})" style="border:none;background:none;padding:2px 8px;cursor:pointer;">-</button>
                                    <span style="font-size:0.85rem;font-weight:600;padding:2px 8px;background:var(--white);">${item.quantity}</span>
                                    <button onclick="updateCartItemCount(${id}, ${item.quantity + 1})" style="border:none;background:none;padding:2px 8px;cursor:pointer;">+</button>
                                </div>
                                <button onclick="removeCartItemCount(${id})" style="border:none;background:none;color:var(--danger);cursor:pointer;font-size:0.85rem;"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                `;
            }
            body.innerHTML = html;
            totalEl.textContent = 'Rp ' + formatRupiahInternal(data.subtotal);
            
            // update badge
            const count = Object.keys(data.cart).length;
            const badge = document.getElementById('cartCount');
            if (badge) badge.textContent = count;
        }

        async function updateCartItemCount(id, qty) {
            if (qty < 1) { removeCartItemCount(id); return; }
            try {
                await apiCall(`/pelanggan/cart/update/${id}`, 'PATCH', {quantity: qty});
                renderCart();
            } catch(e) { showToast(e.message, 'error'); }
        }

        async function removeCartItemCount(id) {
            try {
                await apiCall(`/pelanggan/cart/remove/${id}`, 'DELETE');
                renderCart();
            } catch(e) { showToast(e.message, 'error'); }
        }
        
        function formatRupiahInternal(amount) {
            return new Intl.NumberFormat('id-ID').format(amount);
        }
    </script>
    @endif

    @yield('scripts')
</body>
</html>
