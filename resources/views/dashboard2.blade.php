<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard WAPush</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body class="bg-slate-950 text-slate-100 overflow-x-hidden">

    <div class="min-h-screen flex">

        <!-- BACKDROP SCREEN UNTUK HP (Muncul saat sidebar terbuka di mobile) -->
        <div id="sidebar-overlay"
            class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-300 opacity-0">
        </div>

        <!-- SIDEBAR MENU (RESPONSIF) -->
        <aside id="sidebar"
            class="fixed top-0 bottom-0 left-0 w-64 bg-slate-900 border-r border-slate-800 z-50 transform -translate-x-full lg:translate-x-0 lg:static lg:flex lg:flex-col transition-transform duration-300 ease-in-out">
            <!-- Logo & Brand -->
            <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
                <div class="flex items-center gap-2">
                    <span
                        class="text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">WA<span
                            class="text-white">PUSH</span></span>
                    <span
                        class="bg-emerald-500/10 text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full border border-emerald-500/20">USER</span>
                </div>
                <!-- Tombol Close Sidebar (Hanya Muncul di Mobile) -->
                <button id="btn-close-sidebar" class="text-slate-400 hover:text-white lg:hidden">
                    ✕
                </button>
            </div>

            <!-- Menu List -->
            <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
                <p class="px-3 text-[10px] font-bold tracking-wider text-slate-500 uppercase mb-2">Utama</p>

                <a href="#"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 font-medium border border-emerald-500/10 transition-all">
                    <span>📊</span> Dashboard
                </a>

                <p class="px-3 text-[10px] font-bold tracking-wider text-slate-500 uppercase pt-4 mb-2">Fitur WA</p>

                <a href="#"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium transition-all group">
                    <span class="group-hover:scale-110 transition-transform">🔌</span> Koneksi WA
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium transition-all group">
                    <span class="group-hover:scale-110 transition-transform">👥</span> Ambil Nomor Grup
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium transition-all group">
                    <span class="group-hover:scale-110 transition-transform">🚀</span> Kirim Massal (BC)
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium transition-all group">
                    <span class="group-hover:scale-110 transition-transform">📋</span> Riwayat Pesan
                </a>

                <p class="px-3 text-[10px] font-bold tracking-wider text-slate-500 uppercase pt-4 mb-2">Akun</p>

                <a href="#"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 font-medium transition-all group">
                    <span>💳</span> Paket & Langganan
                </a>
            </nav>

            <!-- User Info & Logout Button -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/40">
                <div class="flex items-center gap-3 mb-3 px-2">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center font-bold text-sm text-emerald-400 border border-slate-700">
                        JB
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-semibold text-white truncate">Juragan Item</p>
                        <p class="text-[10px] text-slate-500 truncate">Paket Juragan</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white text-xs font-bold border border-rose-500/20 transition-all">
                        🚪 Keluar Akun
                    </button>
                </form>
            </div>
        </aside>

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

            <!-- ISI DASHBOARD UTAMA -->
            <main class="flex-1 p-4 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">

                <!-- ROW 1: KARTU STATISTIK (RESPONSIF GRID) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Card 1: Status Device -->
                    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-400">Status Koneksi WA</span>
                            <span class="text-xl">🔌</span>
                        </div>
                        <div class="mt-4 flex items-center gap-2">
                            <!-- Indikator Hijau Terhubung -->
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-lg font-bold text-white">Terhubung</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Nomor aktif: +628123xxxx</p>
                    </div>

                    <!-- Card 2: Pesan Berhasil -->
                    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-400">Total BC Sukses</span>
                            <span class="text-xl">✔️</span>
                        </div>
                        <p class="text-2xl font-extrabold text-emerald-400 mt-4">1,420 <span
                                class="text-xs font-normal text-slate-500">pesan</span></p>
                        <p class="text-[11px] text-slate-500 mt-1">Bulan ini</p>
                    </div>

                    <!-- Card 3: Pesan Gagal -->
                    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-400">Total BC Gagal</span>
                            <span class="text-xl">❌</span>
                        </div>
                        <p class="text-2xl font-extrabold text-rose-400 mt-4">12 <span
                                class="text-xs font-normal text-slate-500">pesan</span></p>
                        <p class="text-[11px] text-slate-500 mt-1">Sistem otomatis skip nomor mati</p>
                    </div>

                    <!-- Card 4: Limit Hari Ini -->
                    <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-400">Kuota Pemakaian Hari Ini</span>
                            <span class="text-xl">⏳</span>
                        </div>
                        <p class="text-2xl font-extrabold text-cyan-400 mt-4">Unlimited</p>
                        <p class="text-[11px] text-emerald-400 mt-1">Aman pakai fitur jeda pesan</p>
                    </div>
                </div>

                <!-- ROW 2: NOTIFIKASI PERINGATAN BANNED (EDUKASI) -->
                <div class="bg-amber-500/5 border border-amber-500/20 rounded-2xl p-4 flex gap-3 items-start">
                    <span class="text-lg">⚠️</span>
                    <div class="text-xs text-slate-400 leading-relaxed">
                        <strong class="text-amber-400">Tips Mengurangi Risiko Blokir:</strong> Jangan mengirim pesan
                        terlalu agresif tanpa jeda waktu. Gunakan fitur **3 Template Pesan (Spintext)** bergilir dan
                        pastikan setelan **Jeda Waktu** minimal di atas 10-15 detik per nomor agar aktivitas tidak
                        terbaca sebagai bot instan yang tidak wajar.
                    </div>
                </div>

                <!-- ROW 3: TABEL AKTIVITAS TERAKHIR (RESPONSIF) -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                    <div
                        class="p-5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-white">Log Pengiriman Broadcast Terakhir</h3>
                            <p class="text-[11px] text-slate-500">Daftar laporan pengiriman pesan massal terakhir lu.
                            </p>
                        </div>
                        <a href="#"
                            class="text-xs font-bold text-emerald-400 hover:underline inline-flex items-center gap-1 self-start sm:self-auto">
                            Lihat Semua Riwayat ➜
                        </a>
                    </div>

                    <!-- Pembungkus Tabel agar bisa di-scroll horizontal di HP kecil -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-300 whitespace-nowrap">
                            <thead
                                class="bg-slate-950/60 text-[10px] font-bold tracking-wider uppercase text-slate-400 border-b border-slate-800">
                                <tr>
                                    <th class="py-3.5 px-5">Waktu</th>
                                    <th class="py-3.5 px-5">Nomor Tujuan</th>
                                    <th class="py-3.5 px-5">Template Digunakan</th>
                                    <th class="py-3.5 px-5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/50">
                                <!-- Data Row 1 -->
                                <tr class="hover:bg-slate-800/20 transition-colors">
                                    <td class="py-3 px-5 text-slate-500 font-mono">2026-06-27 15:40</td>
                                    <td class="py-3 px-5 font-medium text-slate-200">+628139582xxxx</td>
                                    <td class="py-3 px-5 text-slate-400 truncate max-w-xs">[Template A] Ready Stock
                                        Akun ML...</td>
                                    <td class="py-3 px-5">
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold">
                                            ● Terkirim
                                        </span>
                                    </td>
                                </tr>
                                <!-- Data Row 2 -->
                                <tr class="hover:bg-slate-800/20 transition-colors">
                                    <td class="py-3 px-5 text-slate-500 font-mono">2026-06-27 15:39</td>
                                    <td class="py-3 px-5 font-medium text-slate-200">+628773951xxxx</td>
                                    <td class="py-3 px-5 text-slate-400 truncate max-w-xs">[Template B] Restock Item
                                        Game FF...</td>
                                    <td class="py-3 px-5">
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold">
                                            ● Terkirim
                                        </span>
                                    </td>
                                </tr>
                                <!-- Data Row 3 -->
                                <tr class="hover:bg-slate-800/20 transition-colors">
                                    <td class="py-3 px-5 text-slate-500 font-mono">2026-06-27 15:37</td>
                                    <td class="py-3 px-5 font-medium text-slate-200">+628521199xxxx</td>
                                    <td class="py-3 px-5 text-slate-400 truncate max-w-xs">[Template C] Info Jasa
                                        Rekber...</td>
                                    <td class="py-3 px-5">
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-400 border border-rose-500/20 text-[10px] font-bold">
                                            ● Gagal (Timeout)
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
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
