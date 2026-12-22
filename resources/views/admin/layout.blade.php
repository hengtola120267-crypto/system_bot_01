<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - MORNING COFFEE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --coffee-950: #1B0F0A;
            --coffee-900: #2C1A12;
            --coffee-800: #4A2E20;
            --coffee-600: #79543A;
            --gold: #D4AF37;
            --gold-bright: #F3D36B;
            --cream: #FAF6F0;
            --paper: #FFFDF9;
            --line: #E9DDCA;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            background:
                radial-gradient(circle at 90% 10%, rgba(212, 175, 55, 0.08), transparent 35%),
                radial-gradient(circle at 15% 90%, rgba(74, 46, 32, 0.06), transparent 40%),
                var(--cream);
            background-attachment: fixed;
            font-family: 'Kantumruy Pro', sans-serif;
            color: #1F120C;
            margin: 0;
        }

        .sidebar {
            position: sticky;
            top: 0;
            min-height: 100vh;
            max-height: 100vh;
            overflow-y: auto;
            background: linear-gradient(180deg, var(--coffee-950) 0%, var(--coffee-900) 55%, #23140D 100%);
            border-right: 1.5px solid rgba(212, 175, 55, 0.45);
            box-shadow: 6px 0 24px rgba(27, 15, 10, 0.14);
        }

        .sidebar-brand-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(212, 175, 55, 0.25);
            border-radius: 16px;
            padding: 12px;
        }

        .brand-logo-box {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: rgba(212, 175, 55, 0.16);
            border: 1px solid rgba(212, 175, 55, 0.65);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            color: var(--gold-bright);
            letter-spacing: 0.06em;
            line-height: 1.15;
        }

        .nav-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(243, 211, 107, 0.65);
            padding: 6px 12px 4px;
        }

        .nav-link-admin {
            color: #F7EFE4;
            border-radius: 12px;
            padding: 10px 13px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            border: 1px solid transparent;
            transition: all 0.18s ease;
        }

        .nav-link-admin i {
            width: 20px;
            text-align: center;
            color: rgba(243, 211, 107, 0.8);
            transition: color 0.18s ease, transform 0.18s ease;
        }

        .nav-link-admin:hover {
            background-color: rgba(212, 175, 55, 0.13);
            border-color: rgba(212, 175, 55, 0.25);
            color: var(--gold-bright);
            transform: translateX(2px);
        }

        .nav-link-admin.active {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.25) 0%, rgba(212, 175, 55, 0.10) 100%);
            border-color: rgba(212, 175, 55, 0.55);
            color: var(--gold-bright);
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
        }

        .nav-link-admin.active i {
            color: var(--gold-bright);
        }

        .nav-link-logout {
            color: #FCA5A5;
        }

        .nav-link-logout i {
            color: #F87171;
        }

        .nav-link-logout:hover {
            background-color: rgba(239, 68, 68, 0.14);
            border-color: rgba(248, 113, 113, 0.35);
            color: #FECACA;
        }

        .topbar-admin {
            background: rgba(255, 253, 249, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 14px 20px;
            box-shadow: 0 8px 24px -14px rgba(27, 15, 10, 0.16);
        }

        .status-pill-live {
            background-color: #ECFDF5;
            color: #047857;
            border: 1px solid #A7F3D0;
            font-weight: 600;
        }

        .card-coffee {
            background-color: #FFFFFF;
            border: 1px solid rgba(212, 175, 55, 0.45);
            border-radius: 16px;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                position: relative;
                min-height: auto;
                max-height: none;
                border-right: none;
                border-bottom: 2px solid rgba(212, 175, 55, 0.45);
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        use Illuminate\Support\Facades\Route;

        $homeMenuUrl = Route::has('shop.menu')
            ? route('shop.menu')
            : (Route::has('home') ? route('home') : url('/shopping/show_menu'));
        $dashboardRoute  = Route::has('admin.dashboard') ? route('admin.dashboard') : '#';
        $ordersRoute     = Route::has('admin.orders') ? route('admin.orders') : (Route::has('admin.orders.index') ? route('admin.orders.index') : '#');
        $productsRoute   = Route::has('admin.product.index') ? route('admin.product.index') : '#';
        $categoriesRoute = Route::has('admin.categories.index') ? route('admin.categories.index') : (Route::has('admin.category.index') ? route('admin.category.index') : '#');
        $stockRoute      = Route::has('admin.product.stock.index') ? route('admin.product.stock.index') : (Route::has('admin.stock') ? route('admin.stock') : '#');
        $customersRoute  = Route::has('admin.customers') ? route('admin.customers') : '#';
        $logoutPageRoute = Route::has('admin.logout.page') ? route('admin.logout.page') : (Route::has('admin.logout') ? route('admin.logout') : '#');

        $badgeOrders = $ordersCount ?? 0;
        $logoCandidates = ['images/logo.png', 'images/logo.jpg', 'images/logo.webp', 'uploads/logo.png'];
        $logoUrl = null;
        foreach ($logoCandidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                $logoUrl = asset($candidate);
                break;
            }
        }
        $activeOrdersCount = \App\Models\Order::whereNotIn('status', [
            'Completed', 'completed', 'រួចរាល់',
            'Cancelled', 'Canceled', 'cancelled', 'canceled', 'លុប'
        ])->count();
    @endphp

    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar --}}
            <aside class="col-md-3 col-lg-2 sidebar p-3 text-white">
                <div class="sidebar-brand-card d-flex align-items-center gap-3 mb-3">
                    <div class="brand-logo-box">
                        @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="MORNING COFFEE Logo">
                        @else
                            <i class="fa-solid fa-mug-hot fs-5" style="color: #F3D36B;"></i>
                        @endif
                    </div>
                    <div class="text-start overflow-hidden">
                        <div class="brand-title fs-6 fw-bold text-truncate">MORNING COFFEE</div>
                        <small class="d-block text-light" style="opacity: 0.78; font-size: 0.75rem;">Admin Panel</small>
                    </div>
                </div>

                <button class="btn btn-outline-warning d-md-none w-100 mb-3 rounded-3 fw-semibold" type="button"
                        data-bs-toggle="collapse" data-bs-target="#adminNavigation"
                        aria-expanded="false" aria-controls="adminNavigation">
                    <i class="fa-solid fa-bars me-2"></i> បើកម៉ឺនុយ Admin
                </button>

                <nav class="nav flex-column collapse d-md-flex" id="adminNavigation">
                    <a href="{{ $homeMenuUrl }}" class="nav-link-admin {{ request()->is('shopping/show_menu') || request()->routeIs('home') ? 'active' : '' }}">
                        <span><i class="fa-solid fa-house me-2"></i> Home</span>
                    </a>
                    <a href="{{ $dashboardRoute }}" class="nav-link-admin {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span><i class="fa-solid fa-gauge-high me-2"></i> Dashboard</span>
                    </a>

                    <a href="{{ $ordersRoute }}" class="nav-link-admin {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                        <span><i class="fa-solid fa-receipt me-2"></i> Orders</span>
                        @if($badgeOrders > 0)
                            <span class="badge rounded-pill bg-warning text-dark fw-bold">
                            {{ $activeOrdersCount }}
                        </span>
                        @endif
                    </a>
                    <a href="{{ $customersRoute }}" class="nav-link-admin {{ request()->routeIs('admin.customers') ? 'active' : '' }}">
                        <span><i class="fa-solid fa-users me-2"></i> Customers</span>
                    </a>

                    <a href="{{ $productsRoute }}" class="nav-link-admin {{ request()->routeIs('admin.product.index') ? 'active' : '' }}">
                        <span><i class="fa-solid fa-mug-hot me-2"></i> Add Product</span>
                    </a>
                    <a href="{{ $categoriesRoute }}" class="nav-link-admin {{ request()->routeIs('admin.categories*') || request()->routeIs('admin.category*') ? 'active' : '' }}">
                        <span><i class="fa-solid fa-tags me-2"></i> Categories</span>
                    </a>

                    <hr class="border-light border-opacity-10 my-3">

                    <a href="{{ $logoutPageRoute }}" class="nav-link-admin nav-link-logout">
                        <span><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</span>
                    </a>
                </nav>
            </aside>

            {{-- Main Content --}}
            <main class="col-md-9 col-lg-10 p-3 p-md-4">
                <header class="topbar-admin d-flex justify-content-between align-items-center mb-4 gap-3">
                    <div>
                        <div class="small text-uppercase fw-semibold" style="color: #8A6548; letter-spacing: 0.05em;">
                            ADMINISTRATION / MORNING COFFEE
                        </div>
                        <div class="fw-bold fs-6 text-dark">ប្រព័ន្ធគ្រប់គ្រងហាងកាហ្វេ</div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="d-none d-sm-inline-flex align-items-center gap-2 rounded-pill px-3 py-1.5 status-pill-live small">
                            <i class="fa-solid fa-circle text-success" style="font-size: 0.5rem;"></i>
                            <span>ប្រព័ន្ធដំណើរការ</span>
                        </span>
                    </div>
                </header>

                @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Modals Section --}}
    @yield('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>