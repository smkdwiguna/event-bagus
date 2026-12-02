<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventWeb Indonesia - Portal Event Terkini')</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', 'EventWeb Indonesia - Platform pendaftaran event terbaik dengan sistem tiket QR Code otomatis.')">
    <meta name="keywords" content="event, tiket, konser, seminar, festival, pendaftaran online">
    <meta name="author" content="EventWeb Indonesia">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', 'EventWeb Indonesia')">
    <meta property="og:description" content="@yield('meta_description', 'Dapatkan tiket event impianmu dengan mudah di EventWeb.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('meta_image', 'https://cdn-icons-png.flaticon.com/512/3094/3094617.png')">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap"
        rel="stylesheet">

    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#B91C1C">

    <style>
        :root {
            --primary: #B91C1C;
            --primary-hover: #991B1B;
            --bg-color: #F8FAFC;
            --text-main: #0F172A;
            --text-muted: #64748B;
            --border-color: #E2E8F0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3,
        .font-judul {
            font-family: 'Playfair Display', serif;
            text-transform: none;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            padding: 16px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 800;
            color: #1E3A8A;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .logo-text span {
            color: var(--primary);
        }

        /* Navbar */
        .navbar {
            background: var(--primary);
            color: white;
            padding: 0 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 56px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-left {
            display: flex;
            gap: 24px;
            align-items: center;
            overflow-x: auto;
        }

        .navbar-left a,
        .navbar-right a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 14px;
            padding: 16px 0;
            transition: color 0.2s;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
        }

        .navbar-left a:hover {
            color: #fff;
            border-bottom-color: #fff;
        }

        .navbar-right {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        /* Container */
        .container {
            max-width: 1280px;
            margin: 32px auto;
            padding: 0 20px;
        }

        /* Tombol */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: #fff;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.3);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 4px;
        }

        /* Alert */
        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-weight: 500;
        }

        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border: 1px solid #10B981;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #EF4444;
        }

        /* Tabel */
        .table-container {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            margin-top: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #F8FAFC;
            padding: 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 14px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #F8FAFC;
        }

        /* Progress Bar & Indikator Koneksi */
        #progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 4px;
            background: var(--primary);
            width: 0%;
            z-index: 99999;
            transition: width 0.1s;
        }

        #connection-status {
            position: fixed;
            bottom: 20px;
            left: 20px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            z-index: 9999;
            display: none;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .status-online {
            background: #D1FAE5;
            color: #065F46;
            border: 1px solid #10B981;
        }

        .status-offline {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #EF4444;
        }

        /* Dark Mode */
        body.dark-mode {
            background-color: #0F172A !important;
            color: #F8FAFC !important;
        }

        body.dark-mode .navbar,
        body.dark-mode .topbar {
            background-color: #1E293B !important;
            border-bottom: 1px solid #334155;
        }

        body.dark-mode .logo-text {
            color: #F8FAFC !important;
        }

        body.dark-mode .card,
        body.dark-mode .table-container,
        body.dark-mode div[style*="background: #fff"],
        body.dark-mode div[style*="background: white"] {
            background-color: #1E293B !important;
            border-color: #334155 !important;
            color: #F8FAFC !important;
        }

        body.dark-mode th {
            background-color: #0F172A !important;
            color: #94A3B8 !important;
        }

        body.dark-mode td {
            border-bottom-color: #334155 !important;
        }

        body.dark-mode h1,
        body.dark-mode h2,
        body.dark-mode h3 {
            color: #F8FAFC !important;
        }

        body.dark-mode p,
        body.dark-mode span,
        body.dark-mode .text-muted {
            color: #94A3B8 !important;
        }

        body.dark-mode input,
        body.dark-mode textarea {
            background-color: #0F172A !important;
            color: #F8FAFC !important;
            border-color: #334155 !important;
        }

        /* Reduce Motion */
        html.reduce-motion * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }

        html.reduce-motion .event-card:hover img {
            transform: none !important;
        }

        /* Tooltip Modern */
        [data-tooltip] {
            position: relative;
            cursor: pointer;
        }

        [data-tooltip]:before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            background: #0F172A;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s, visibility 0.2s;
            z-index: 1000;
            font-weight: 500;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        [data-tooltip]:hover:before {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>

<body>

    <!-- Scroll Progress Bar -->
    <div id="progress-bar"></div>

    <!-- Loading Overlay -->
    <div id="page-loader"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.9); z-index: 99999; display: none; align-items: center; justify-content: center; flex-direction: column;">
        <div
            style="width: 50px; height: 50px; border: 5px solid #E5E7EB; border-top-color: #B91C1C; border-radius: 50%; animation: spin 1s linear infinite;">
        </div>
        <p style="margin-top: 16px; font-weight: 700; color: #B91C1C; font-family: 'Oswald';">MEMUAT...</p>
    </div>

    <!-- Topbar (Logo) -->
    <div class="topbar">
        <a href="{{ route('events.index') }}" class="logo-text">Event<span>Web</span></a>
        <div style="font-size: 14px; font-weight: 600; color: var(--text-muted);">Portal Informasi Event Indonesia</div>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-left">
            <a href="{{ route('events.index') }}">Home</a>
            <!-- Tambahkan parameter category pada link -->
            <a href="{{ route('events.index', ['category' => 'Festival']) }}">Festival</a>
            <a href="{{ route('events.index', ['category' => 'Konser']) }}">Konser</a>
            <a href="{{ route('events.index', ['category' => 'Seminar']) }}">Seminar</a>
            <a href="{{ route('events.index', ['category' => 'Olahraga']) }}">Olahraga</a>
            <a href="{{ route('events.check_ticket') }}">Cek Tiket</a>
            <a href="{{ route('pages.about') }}">Tentang</a>
            <a href="{{ route('pages.contact') }}">Kontak</a>
        </div>
        <div class="navbar-right">
            <form action="{{ route('events.index') }}" method="GET" style="display: flex; align-items: center;">
                <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                    placeholder="Cari event..."
                    style="padding: 8px 12px; border-radius: 4px 0 0 4px; border: none; font-family: inherit; font-size: 13px; width: 200px; outline: none;">
                <button type="submit"
                    style="background: #0F172A; border: none; color: white; padding: 8px 12px; border-radius: 0 4px 4px 0; cursor: pointer;">🔍</button>
            </form>

            <button id="reduce-motion-toggle" data-tooltip="Mode Hemat Data" style="..." title="">⚡</button>
            <button id="theme-toggle" data-tooltip="Ganti Tema" style="..." title="">🌙</button>

            @auth
                <a href="{{ route('admin.dashboard') }}"
                    style="background: #0F172A; padding: 8px 16px; border-radius: 4px; color: white;">Dashboard</a>
                <a href="{{ route('admin.logout') }}"
                    style="background: #DC2626; padding: 6px 12px; border-radius: 4px; color: white;">Logout</a>
            @else
                <a href="{{ route('admin.login') }}"
                    style="background: #0F172A; padding: 8px 16px; border-radius: 4px; color: white;">Login</a>
            @endauth
        </div>
    </nav>

    <!-- Alert -->
    @if (session('success'))
        <div class="container">
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="container">
            <div class="alert alert-error">⚠️ {{ session('error') }}</div>
        </div>
    @endif

    <!-- Konten Utama -->
    @yield('content')

    <!-- Back to Top -->
    <button id="backToTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
        style="display: none; position: fixed; bottom: 30px; right: 30px; background: var(--primary); color: white; width: 50px; height: 50px; border-radius: 50%; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 999; align-items: center; justify-content: center; transition: opacity 0.3s, transform 0.3s;">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <!-- Indikator Koneksi -->
    <div id="connection-status" class="status-online">
        <span>●</span> <span id="status-text">Online</span>
    </div>

    <!-- Toast Notification -->
    <div id="toast-container"
        style="position: fixed; top: 24px; right: 24px; z-index: 9999; display: flex; flex-direction: column; gap: 12px;">
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>

    <script>
        // 1. Inisialisasi AOS
        AOS.init({
            duration: 800,
            once: true
        });

        // 2. Efek 3D Tilt
        VanillaTilt.init(document.querySelectorAll(".event-card"), {
            max: 15,
            speed: 400,
            glare: true,
            "max-glare": 0.2
        });

        // 3. Dark Mode
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            themeToggle.innerText = '☀️';
        }
        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                themeToggle.innerText = '☀️';
            } else {
                localStorage.setItem('theme', 'light');
                themeToggle.innerText = '🌙';
            }
        });

        // 4. Reduce Motion (Hemat Data)
        const reduceBtn = document.getElementById('reduce-motion-toggle');
        const html = document.documentElement;
        if (localStorage.getItem('reduceMotion') === 'true') {
            html.classList.add('reduce-motion');
            reduceBtn.innerText = '🐢';
            reduceBtn.style.background = '#F59E0B';
        }
        reduceBtn.addEventListener('click', () => {
            html.classList.toggle('reduce-motion');
            if (html.classList.contains('reduce-motion')) {
                localStorage.setItem('reduceMotion', 'true');
                reduceBtn.innerText = '🐢';
                reduceBtn.style.background = '#F59E0B';
            } else {
                localStorage.setItem('reduceMotion', 'false');
                reduceBtn.innerText = '⚡';
                reduceBtn.style.background = 'rgba(255,255,255,0.2)';
            }
        });

        // 5. Back to Top & Scroll Progress
        window.addEventListener('scroll', () => {
            const btn = document.getElementById('backToTop');
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;

            document.getElementById('progress-bar').style.width = scrolled + '%';

            if (winScroll > 300) {
                btn.style.display = 'flex';
            } else {
                btn.style.display = 'none';
            }
        });

        // 6. Indikator Koneksi
        const statusEl = document.getElementById('connection-status');
        const statusText = document.getElementById('status-text');

        function updateStatus() {
            statusEl.style.display = 'flex';
            if (navigator.onLine) {
                statusEl.className = 'status-online';
                statusText.innerText = 'Online';
                setTimeout(() => {
                    statusEl.style.display = 'none';
                }, 3000);
            } else {
                statusEl.className = 'status-offline';
                statusText.innerText = 'Offline - Periksa Koneksi';
            }
        }
        window.addEventListener('online', updateStatus);
        window.addEventListener('offline', updateStatus);
        if (!navigator.onLine) updateStatus();

        // 7. Toast Notification
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.style.background = type === 'success' ? '#10B981' : '#EF4444';
            toast.style.color = '#fff';
            toast.style.padding = '16px 24px';
            toast.style.borderRadius = '8px';
            toast.style.boxShadow = '0 10px 15px -3px rgba(0,0,0,0.1)';
            toast.style.fontWeight = '600';
            toast.style.transform = 'translateX(100%)';
            toast.style.opacity = '0';
            toast.style.transition = 'all 0.3s ease';
            const icon = type === 'success' ? '✅' : '⚠️';
            toast.innerHTML = `<span>${icon}</span> <span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
                toast.style.opacity = '1';
            }, 100);
            setTimeout(() => {
                toast.style.transform = 'translateX(100%)';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }
        @if (session('success'))
            showToast("{{ session('success') }}", 'success');
        @endif
        @if (session('error'))
            showToast("{{ session('error') }}", 'error');
        @endif

        // 8. Loading Overlay
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.target !== '_blank' && !this.href.includes('logout')) {
                    document.getElementById('page-loader').style.display = 'flex';
                }
            });
        });
        window.addEventListener('load', () => {
            document.getElementById('page-loader').style.display = 'none';
        });

        // 9. Keyboard Shortcut (Ctrl+K)
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.querySelector('input[name="search"]');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.style.boxShadow = '0 0 0 3px rgba(185, 28, 28, 0.5)';
                    setTimeout(() => {
                        searchInput.style.boxShadow = 'none';
                    }, 1000);
                }
            }
        });

        // Pencarian Otomatis (Debounce)
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            let debounceTimer;
            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    // Submit form secara otomatis setelah user berhenti mengetik 500ms
                    this.form.submit();
                }, 500);
            });
        }

                // Real-time Visitor Counter (Update setiap 10 detik)
        function updateVisitorCount() {
            fetch('{{ route("visitor.count") }}')
                .then(response => response.json())
                .then(data => {
                    const el = document.getElementById('visitor-count');
                    if (el) el.innerText = data.count;
                });
        }
        setInterval(updateVisitorCount, 10000); // Update tiap 10 detik
        updateVisitorCount(); // Panggil saat pertama kali load
    </script>
</body>

</html>
