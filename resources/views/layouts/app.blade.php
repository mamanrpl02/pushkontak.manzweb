<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />


    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-slate-100 overflow-x-hidden">

    <div class="min-h-screen flex">

        @include('layouts.navigation')

        <!-- KONTEN UTAMA (DASHBOARD) -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- TOPBAR / HEADER -->
            <header
                class="h-16 border-b border-slate-800 flex items-center justify-between px-4 lg:px-8 bg-slate-950/50 backdrop-blur-md sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <!-- Tombol Hamburger (Hanya muncul di HP/Tablet) -->
                    <button id="btn-toggle-sidebar"
                        class="p-2 -ml-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white lg:hidden">
                        ☰
                    </button>
                    <div>
                        <h1 class="text-base font-bold text-white hidden sm:block">Selamat Datang, Bro!</h1>
                        <p class="text-[11px] text-slate-500 hidden sm:block">Pantau status broadcast dan aktivitas WA
                            lu disini.</p>
                    </div>
                </div>

                <!-- Status Berlangganan & Indikator -->
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <span
                            class="text-[10px] bg-amber-500/10 text-amber-400 border border-amber-500/20 px-2 py-0.5 rounded-full font-medium">Masa
                            Aktif: 24 Hari Lagi</span>
                    </div>
                    <div class="h-8 w-px bg-slate-800 hidden md:block"></div>
                    <span class="text-xs font-semibold text-slate-300">ID: #94821</span>
                </div>
            </header>


            <!-- KONTEN UTAMA (DASHBOARD) -->
            @yield('content')


        </div>
    </div>

    <!-- JAVASCRIPT UNTUK MENU SIDEBAR (RESPONSIF MOBILE) -->
    <script>
        // Mengambil semua element yang dibutuhkan
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const btnToggleSidebar = document.getElementById('btn-toggle-sidebar');
        const btnCloseSidebar = document.getElementById('btn-close-sidebar');

        // Fungsi untuk membuka sidebar (Mobile)
        function openSidebar() {
            // Memunculkan backdrop/overlay hitam transparan
            sidebarOverlay.classList.remove('hidden');
            setTimeout(() => {
                sidebarOverlay.classList.add('opacity-100');
            }, 10); // delay kecil supaya transisi opacity Tailwind berjalan mulus

            // Menggeser sidebar masuk ke dalam layar
            sidebar.classList.remove('-translate-x-full');
        }

        // Fungsi untuk menutup sidebar (Mobile)
        function closeSidebar() {
            // Menyembunyikan backdrop/overlay
            sidebarOverlay.classList.remove('opacity-100');
            setTimeout(() => {
                sidebarOverlay.classList.add('hidden');
            }, 300); // samakan dengan durasi 'duration-300' di class overlay

            // Menggeser sidebar keluar layar
            sidebar.classList.add('-translate-x-full');
        }

        // Event Listener saat tombol hamburger (☰) di klik
        if (btnToggleSidebar) {
            btnToggleSidebar.addEventListener('click', openSidebar);
        }

        // Event Listener saat tombol close (✕) di klik
        if (btnCloseSidebar) {
            btnCloseSidebar.addEventListener('click', closeSidebar);
        }

        // Event Listener ketika area luar/overlay di klik, otomatis menutup sidebar
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebar);
        }

        // Opsional: Menghindari bug jika user resize browser dari mobile ke desktop sewaktu sidebar terbuka
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) { // 1024px adalah breakpoint 'lg' di Tailwind
                if (sidebarOverlay) {
                    sidebarOverlay.classList.remove('opacity-100');
                    sidebarOverlay.classList.add('hidden');
                }
            }
        });
    </script>

</body>

</html>
