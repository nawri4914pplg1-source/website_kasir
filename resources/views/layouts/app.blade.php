<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard - KasirNarwi' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #020617;
            color: #f8fafc;
        }
        .sidebar-glass {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }
        .card-glass {
            background: rgba(30, 41, 59, 0.5);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .nav-link-active {
            background: linear-gradient(to right, rgba(59, 130, 246, 0.1), transparent);
            border-left: 4px solid #3b82f6;
            color: #3b82f6;
        }
        .neon-shadow {
            box-shadow: 0 0 15px rgba(0, 242, 255, 0.2);
        }
    </style>
</head>
<body class="flex min-h-screen overflow-x-hidden">
    <!-- Sidebar -->
    <aside class="sidebar-glass w-72 fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="p-8">
            <h1 class="text-2xl font-bold text-white mb-10 tracking-tight">
                Kasir<span class="text-brand-neon">Narwi</span>
            </h1>

            <nav class="space-y-2">
                @if(Auth::user()->role === 'admin')
                    <x-nav-link href="{{ route('admin.dashboard') }}" icon="layout-dashboard" active="{{ request()->routeIs('admin.dashboard') }}">Dashboard</x-nav-link>
                    <x-nav-link href="{{ route('admin.sales.index') }}" icon="shopping-cart" active="{{ request()->routeIs('admin.sales.index') }}">Data Penjualan</x-nav-link>
                    <x-nav-link href="{{ route('admin.products.index') }}" icon="box" active="{{ request()->routeIs('admin.products.index') }}">Data Produk</x-nav-link>
                    <x-nav-link href="{{ route('admin.users.index') }}" icon="users" active="{{ request()->routeIs('admin.users.index') }}">Data Petugas</x-nav-link>
                    <x-nav-link href="{{ route('admin.reports.index') }}" icon="file-text" active="{{ request()->routeIs('admin.reports.index') }}">Laporan</x-nav-link>
                @else
                    <x-nav-link href="{{ route('kasir.dashboard') }}" icon="layout-dashboard" active="{{ request()->routeIs('kasir.dashboard') }}">Dashboard</x-nav-link>
                    <x-nav-link href="{{ route('kasir.pos.index') }}" icon="monitor" active="{{ request()->routeIs('kasir.pos.index') }}">Transaksi Kasir</x-nav-link>
                    <x-nav-link href="{{ route('admin.products.index') }}" icon="box" active="{{ request()->routeIs('admin.products.index') }}">Produk</x-nav-link>
                    <x-nav-link href="{{ route('admin.sales.index') }}" icon="history" active="{{ request()->routeIs('admin.sales.index') }}">Riwayat</x-nav-link>
                @endif
                
                <div class="pt-10">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-3 text-slate-400 hover:text-red-400 hover:bg-red-400/5 rounded-xl transition-all group">
                            <i data-lucide="log-out" class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 lg:ml-72 flex flex-col">
        <!-- Top Navbar -->
        <header class="h-20 border-b border-white/5 flex items-center justify-between px-8 bg-brand-dark/50 backdrop-blur-md sticky top-0 z-40">
            <div class="flex items-center">
                <button class="lg:hidden p-2 text-slate-400 mr-4">
                    <i data-lucide="menu"></i>
                </button>
                <h2 class="text-xl font-semibold text-white">@yield('page_title', 'Dashboard')</h2>
            </div>
            
            <div class="flex items-center space-x-6">
                <div class="flex items-center space-x-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-400 uppercase tracking-widest">{{ Auth::user()->role }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-brand-primary to-brand-neon p-0.5">
                        <div class="w-full h-full rounded-full bg-brand-dark flex items-center justify-center overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0a0f1e&color=fff" alt="Profile">
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="p-8">
            @yield('content')
        </div>
    </main>

    <script>
        lucide.createIcons();

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                background: '#0f172a',
                color: '#fff',
                confirmButtonColor: '#3b82f6'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: '{{ session("error") }}',
                background: '#0f172a',
                color: '#fff',
                confirmButtonColor: '#3b82f6'
            });
        @endif
    </script>
</body>
</html>
