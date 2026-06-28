<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WAPush - Masuk / Daftar Akun JB Lu</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden">

    <!-- Background Glow Efek -->
    <div
        class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-emerald-500/10 rounded-full blur-[100px] pointer-events-none">
    </div>
    <div
        class="absolute bottom-0 right-0 w-[300px] h-[300px] bg-cyan-500/5 rounded-full blur-[100px] pointer-events-none">
    </div>

    <!-- MAIN CARD CONTROLLER -->
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-2xl relative z-10">

        <!-- Logo Brand -->
        <div class="text-center mb-8">
            <a href="index.html"
                class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">
                WA<span class="text-white">PUSH</span>
            </a>
            <p class="text-xs text-slate-500 mt-1">Gaskeun push kontak, banjir orderan!</p>
        </div>

        <!-- TAB SELECTOR (LOGIN / REGISTER) -->
        <div class="flex bg-slate-950 border border-slate-800 rounded-xl p-1 mb-6">
            <button id="tab-login"
                class="flex-1 py-2.5 text-sm font-semibold rounded-lg transition-all text-slate-950 bg-gradient-to-r from-emerald-400 to-teal-500 shadow-md">
                Masuk (Login)
            </button>
            <button id="tab-register"
                class="flex-1 py-2.5 text-sm font-semibold rounded-lg transition-all text-slate-400 hover:text-white">
                Daftar (Register)
            </button>
        </div>

        <!-- ==================== FORM LOGIN ==================== -->
        <form id="form-login" class="space-y-4" onsubmit="handleLogin(event)">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Username / Email
                    JB Lu</label>
                <input type="text" required placeholder="Contoh: adminjuro atau email@gmail.com"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Password</label>
                    <a href="#" class="text-xs text-cyan-400 hover:underline">Lupa Sandi?</a>
                </div>
                <input type="password" required placeholder="••••••••"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" id="remember"
                    class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-emerald-500 focus:ring-0 accent-emerald-500">
                <label for="remember" class="text-xs text-slate-400 select-none">Ingat akun gua di device ini</label>
            </div>

            <button type="submit"
                class="w-full mt-2 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-emerald-500/10">
                Masuk Sekarang ⚡
            </button>
        </form>

        <!-- ==================== FORM REGISTER ==================== -->
        <form id="form-register" class="space-y-4 hidden" onsubmit="handleRegister(event)">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Lengkap /
                    Nama Toko</label>
                <input type="text" required placeholder="Contoh: Juro Store Admin"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nomor WhatsApp
                    Aktif</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-sm text-slate-500 font-medium">+62</span>
                    <input type="tel" required placeholder="812345678xx"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl pl-14 pr-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 transition-colors">
                </div>
                <span class="text-[10px] text-slate-500 mt-1 block">*Buat kirim notifikasi & verifikasi akun</span>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat
                    Email</label>
                <input type="email" required placeholder="nama@gmail.com"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Buat Password
                    Baru</label>
                <input type="password" required placeholder="Minimal 6 karakter"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 transition-colors">
            </div>

            <button type="submit"
                class="w-full mt-2 bg-gradient-to-r from-cyan-500 to-teal-600 hover:from-cyan-400 hover:to-teal-500 text-slate-950 font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-cyan-500/10">
                Buat Akun (Free Trial) 🔥
            </button>
        </form>

        <!-- FOOTER BACK TO HOME -->
        <div class="mt-6 pt-4 border-t border-slate-800/60 text-center">
            <a href="index.html"
                class="text-xs text-slate-500 hover:text-slate-300 transition-colors inline-flex items-center gap-1">
                ← Kembali ke Halaman Utama
            </a>
        </div>

    </div>

    <!-- JAVASCRIPT CONTROLLER -->
    <script>
        const tabLogin = document.getElementById('tab-login');
        const tabRegister = document.getElementById('tab-register');
        const formLogin = document.getElementById('form-login');
        const formRegister = document.getElementById('form-register');

        // Fungsi Switch ke Mode Login
        tabLogin.addEventListener('click', () => {
            // Ubah Style Tab
            tabLogin.className =
                "flex-1 py-2.5 text-sm font-semibold rounded-lg transition-all text-slate-950 bg-gradient-to-r from-emerald-400 to-teal-500 shadow-md";
            tabRegister.className =
                "flex-1 py-2.5 text-sm font-semibold rounded-lg transition-all text-slate-400 hover:text-white";

            // Tampilkan / Sembunyikan Form
            formLogin.classList.remove('hidden');
            formRegister.classList.add('hidden');
        });

        // Fungsi Switch ke Mode Register
        tabRegister.addEventListener('click', () => {
            // Ubah Style Tab
            tabRegister.className =
                "flex-1 py-2.5 text-sm font-semibold rounded-lg transition-all text-slate-950 bg-gradient-to-r from-cyan-400 to-teal-500 shadow-md";
            tabLogin.className =
                "flex-1 py-2.5 text-sm font-semibold rounded-lg transition-all text-slate-400 hover:text-white";

            // Tampilkan / Sembunyikan Form
            formRegister.classList.remove('hidden');
            formLogin.classList.add('hidden');
        });

        // Dummy Handler saat Submit (Bisa kamu ganti pakai Fetch API ke Backend)
        function handleLogin(e) {
            e.preventDefault();
            alert('Gas login! Hubungkan ke API backend lu di sini.');
        }

        function handleRegister(e) {
            e.preventDefault();
            alert('Akun berhasil dibuat! Silahkan cek WhatsApp untuk verifikasi.');
        }
    </script>
</body>

</html>
