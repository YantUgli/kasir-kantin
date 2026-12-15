<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir Kantin')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .datetime {
            text-align: right;
            color: #71816d;
            font-size: 12px;
            line-height: 1.8;
        }

        .datetime strong {
            display: block;
            font-size: 15px;
            color: #40513d;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-button {
            border: none;
            background: #f1f5ef;
            color: #71866c;
            padding: 9px 13px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
        }

        .logout-button:hover {
            background: #e4ebe0;
        }

        .menu-item.active {
            background: #eaf0e7;
            color: #586e53;
            font-weight: 700;
        }

        @media (max-width: 700px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar-right {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
            }

            .datetime {
                text-align: left;
            }
        }

        .pager { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 18px; }
        .pager-info { color: #89958d; font-size: 14px; }
        .pager-list { display: flex; gap: 6px; list-style: none; margin: 0; padding: 0; flex-wrap: wrap; }
        .pager-list a, .pager-list span { display: block; min-width: 36px; padding: 8px 12px; text-align: center; border: 1px solid #dce5df; border-radius: 8px; color: #344e41; text-decoration: none; font-size: 14px; background: white; }
        .pager-list a:hover { background: #f1f6f3; }
        .pager-list .active span { background: #527c61; border-color: #527c61; color: white; font-weight: 600; }
        .pager-list .disabled span { color: #b8c2bb; background: #f7f9f8; }
    </style>
</head>

<body>

<div class="app-container">

    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">K</div>
            <div>
                <h2>Kasir Kantin</h2>
                <small>Point of Sale</small>
            </div>
        </div>

        <p class="menu-label">MENU UTAMA</p>

        <nav>
            <a href="{{ route('dashboard') }}"
               class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                🏠 Dashboard
            </a>

            <a href="{{ url('/kasir') }}" class="menu-item {{ request()->is('kasir*') ? 'active' : '' }}">
                🛒 Kasir
            </a>

            <a href="{{ url('/barang') }}" class="menu-item {{ request()->is('barang*') ? 'active' : '' }}">
                📦 Data Barang
            </a>

            <a href="{{ url('/kategori') }}" class="menu-item {{ request()->is('kategori*') ? 'active' : '' }}">
                📁 Kategori
            </a>

            <a href="{{ route('stock.index') }}" class="menu-item {{ request()->routeIs('stock.*') ? 'active' : '' }}">
                📊 Stok Barang
            </a>

            <p class="menu-label">TRANSAKSI</p>

            <a href="{{ url('/transaksi') }}" class="menu-item {{ request()->is('transaksi*') ? 'active' : '' }}">
                🧾 Riwayat Transaksi
            </a>

            <a href="{{ route('reports.sales') }}" class="menu-item {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                📈 Laporan Penjualan
            </a>

            <a href="{{ route('reports.stock') }}" class="menu-item {{ request()->routeIs('reports.stock') ? 'active' : '' }}">
                📋 Laporan Stok
            </a>

            <p class="menu-label">AKUN</p>

            <a href="{{ route('profile') }}"
               class="menu-item {{ request()->routeIs('profile*') ? 'active' : '' }}">
                👤 Profil Saya
            </a>
        </nav>

        <div class="sidebar-footer">
            <span>Kasir Kantin v1.0</span>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Buka menu">☰</button>
                <div>
                    <h3>@yield('heading', 'Dashboard')</h3>
                    <p>Selamat datang di Kasir Kantin!</p>
                </div>
            </div>

            <div class="topbar-right">

                <div class="datetime">
                    <span id="current-date">Memuat tanggal...</span>
                    <strong id="current-time">Memuat jam...</strong>
                </div>

                <div class="user-profile">
                    <div class="avatar">K</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        Keluar
                    </button>
                </form>

            </div>

        </header>

        <section class="page-content">
            @yield('content')
        </section>

    </main>

</div>

<script>
    function updateDateTime() {
        const now = new Date();

        const date = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        }).format(now);

        const time = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        }).format(now);

        document.getElementById('current-date').textContent = date;
        document.getElementById('current-time').textContent = time + ' WIB';
    }

    const toggleSidebar = (open) => document.body.classList.toggle('sidebar-open', open);
    document.getElementById('menu-toggle').addEventListener('click', () => toggleSidebar());
    document.getElementById('sidebar-overlay').addEventListener('click', () => toggleSidebar(false));
    document.querySelectorAll('#sidebar .menu-item').forEach(a => a.addEventListener('click', () => toggleSidebar(false)));

    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>

</body>
</html>
