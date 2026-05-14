<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Bán Đồ Ăn</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0ea5e9, #6366f1);
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.3);
            --text-main: #1e293b;
            --primary-color: #0ea5e9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            background: #f8fafc;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Premium Dynamics */
        .bg-glow {
            position: fixed;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            filter: blur(140px);
            z-index: -2;
            opacity: 0.12;
            animation: drift 25s infinite alternate ease-in-out;
            pointer-events: none;
        }
        .glow-1 { background: #0ea5e9; top: -15%; left: -10%; }
        .glow-2 { background: #6366f1; bottom: -10%; right: -5%; animation-delay: -7s; }
        .glow-3 { background: #f43f5e; top: 30%; right: 15%; animation-delay: -12s; }

        @keyframes drift {
            from { transform: translate(0, 0) rotate(0deg) scale(1); }
            to { transform: translate(120px, 80px) rotate(15deg) scale(1.15); }
        }

        /* Modern Glass Navbar */
        .navbar {
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            background: var(--glass-bg);
            border-bottom: 1px solid var(--glass-border);
            padding: 15px 0;
            transition: all 0.4s cubic-bezier(0.19, 1, 0.22, 1);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }

        .navbar.scrolled {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .nav-link {
            color: #64748b !important;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 8px 16px !important;
            transition: all 0.3s ease;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
            background: rgba(14, 165, 233, 0.08);
            transform: translateY(-1px);
        }

        .nav-link.active {
            color: var(--primary-color) !important;
            background: rgba(14, 165, 233, 0.12);
        }

        /* Cart Badge */
        .cart-badge {
            background: #ef4444;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 20px;
            position: absolute;
            top: 2px;
            right: 2px;
            border: 2px solid white;
            animation: pulse-red 2s infinite;
        }

        @keyframes pulse-red {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* Premium Dropdown */
        .dropdown-menu {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            background: white;
            padding: 12px;
            min-width: 240px;
            transform-origin: top right;
            animation: dropFade 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            margin-top: 10px !important;
        }

        @keyframes dropFade {
            from { opacity: 0; transform: translateY(15px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .dropdown-item {
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 500;
            color: #475569;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2px;
        }

        .dropdown-item i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            color: #94a3b8;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: rgba(14, 165, 233, 0.08);
            color: var(--primary-color);
            transform: translateX(4px);
        }

        .dropdown-item:hover i {
            color: var(--primary-color);
            transform: scale(1.1);
        }

        .dropdown-divider {
            border-top: 1px solid #f1f5f9;
            margin: 8px 0;
        }

        /* Micro Interactions */
        .nav-link i {
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-right: 8px;
        }

        .nav-link:hover i {
            transform: scale(1.25) rotate(-10deg);
            color: var(--primary-color);
        }

        /* Auth Buttons */
        .btn-auth-login {
            background: white;
            border: 2px solid #f1f5f9;
            color: #475569;
            border-radius: 16px;
            padding: 8px 18px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .btn-auth-login:hover {
            background: #fff;
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.1);
        }

        .btn-auth-reg {
            background: var(--primary-gradient);
            color: #ffffff !important;
            border-radius: 50px;
            padding: 10px 32px;
            font-weight: 800;
            box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.6);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn-auth-reg:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 20px 30px -10px rgba(14, 165, 233, 0.7);
            filter: brightness(1.1);
            color: #ffffff !important;
        }

        /* Mobile Adjustments */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: white;
                margin-top: 15px;
                padding: 20px;
                border-radius: 20px;
                box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1);
            }
        }
    </style>
    <script>
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</head>
<body>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>
    <div class="bg-glow glow-3"></div>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/WebDoAn">
                <i class="fas fa-bowl-food mr-2"></i>FOODMANAGER
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="fas fa-bars text-dark"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/WebDoAn/Product/">
                            <i class="fas fa-utensils"></i>Thực đơn
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ml-auto align-items-center" style="gap: 10px;">
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php 
                            $cart_count = 0;
                            if (isset($_SESSION['cart'])) {
                                foreach ($_SESSION['cart'] as $item) {
                                    $cart_count += $item['quantity'];
                                }
                            }
                        ?>
                        <li class="nav-item">
                            <a class="nav-link py-1 pr-1" href="/WebDoAn/Customer/profile" style="background: rgba(14, 165, 233, 0.05); border-radius: 30px; padding-left: 15px !important;">
                                <span class="mr-2"><?php echo htmlspecialchars($_SESSION['user']['full_name']); ?></span>
                                <?php if (!empty($_SESSION['user']['avatar'])): ?>
                                    <img src="/WebDoAn/public/uploads/avatars/<?php echo htmlspecialchars($_SESSION['user']['avatar']); ?>" alt="Avatar" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover; border: 2px solid white; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);">
                                <?php else: ?>
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 12px; font-weight: bold;">
                                        <?php echo strtoupper(substr($_SESSION['user']['full_name'], 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/WebDoAn/Order/">
                                <i class="fas fa-history"></i>Lịch sử
                            </a>
                        </li>

                        <?php if ($_SESSION['user']['role'] === 'admin' || $_SESSION['user']['role'] === 'staff'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: #f59e0b !important; background: rgba(245, 158, 11, 0.05);">
                                <i class="fas fa-<?php echo $_SESSION['user']['role'] === 'admin' ? 'shield-halved' : 'user-tie'; ?>"></i> 
                                <?php echo $_SESSION['user']['role'] === 'admin' ? 'Quản trị' : 'Công việc'; ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="adminDropdown">
                                <a class="dropdown-item" href="/WebDoAn/Admin/"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
                                <a class="dropdown-item" href="/WebDoAn/Order/"><i class="fas fa-file-invoice"></i><span>Quản lý đơn hàng</span></a>
                                <a class="dropdown-item" href="/WebDoAn/Table/"><i class="fas fa-map-location-dot"></i><span>Sơ đồ bàn</span></a>
                                
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="/WebDoAn/Product/add"><i class="fas fa-plus-circle"></i><span>Thêm món ăn</span></a>
                                    <a class="dropdown-item" href="/WebDoAn/Category"><i class="fas fa-tags"></i><span>Quản lý danh mục</span></a>
                                    <a class="dropdown-item" href="/WebDoAn/Admin/users"><i class="fas fa-users-gear"></i><span>Quản lý nhân viên</span></a>
                                <?php endif; ?>
                            </div>
                        </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link position-relative" href="/WebDoAn/Order/cart" style="background: rgba(14, 165, 233, 0.05); width: 42px; height: 42px; justify-content: center; border-radius: 12px;">
                                <i class="fas fa-cart-shopping" style="margin: 0;"></i>
                                <?php if ($cart_count > 0): ?>
                                    <span class="cart-badge"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-danger" href="/WebDoAn/Auth/logout" style="background: rgba(239, 68, 68, 0.05);" onclick="return confirm('Bạn có muốn đăng xuất không?');"><i class="fas fa-right-from-bracket"></i> Đăng xuất</a>
                        </li>

                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn-auth-login" href="/WebDoAn/Auth/login">Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn-auth-reg" href="/WebDoAn/Auth/register">Đăng ký</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
