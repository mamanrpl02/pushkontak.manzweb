<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WAPush - Alat Bantu Broadcast WA Komunitas JB</title>
    <script src="https://cdn.tailwindcss.com"></script>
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

<body class="bg-slate-950 text-slate-100 overflow-x-hidden">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full z-50 bg-slate-950/80 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span
                    class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">WA<span
                        class="text-white">PUSH</span></span>
                <span
                    class="bg-emerald-500/10 text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded-full border border-emerald-500/20">REKOMENDASI
                    ADMIN JB</span>
            </div>
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-400">
                <a href="#fitur" class="hover:text-white transition-colors">Fitur Aplikasi</a>
                <a href="#mekanisme" class="hover:text-white transition-colors">Cara Kerja</a>
                <a href="#harga" class="hover:text-white transition-colors">Harga</a>
                <a href="#faq" class="hover:text-white transition-colors">FAQ & Risiko</a>
            </div>
            <div>
                <a href="#harga"
                    class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-slate-950 font-bold px-5 py-2 rounded-xl text-sm transition-all shadow-lg shadow-emerald-500/20 block text-center">
                    Mulai Sekarang
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-20 md:pt-40 md:pb-32 overflow-hidden">
        <div
            class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[120px] pointer-events-none">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div
                class="inline-flex items-center gap-2 bg-slate-900 border border-slate-800 rounded-full px-4 py-1.5 text-xs font-medium text-slate-300 mb-6 shadow-inner">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Kelola broadcast grup & kontak lebih terstruktur
            </div>

            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight max-w-4xl mx-auto leading-tight">
                Sebar Info Stock & Link Grup WA <br class="hidden sm:inline">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400">
                    Lebih Efisien dan Terjadwal
                </span>
            </h1>

            <p class="mt-6 text-lg text-slate-400 max-w-2xl mx-auto">
                Tools bantu untuk Admin JB, Supplier, dan Rekber. Ambil nomor dari grup, atur jeda kirim, dan gunakan
                multi-template pesan untuk mengurangi risiko pembatasan WhatsApp.
            </p>

            <!-- Preview Pengetikan Otomatis (Menggambarkan Fitur Rotasi Template) -->
            <div
                class="mt-10 max-w-xl mx-auto bg-slate-900 border border-slate-800 rounded-2xl p-4 text-left shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-3">
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        <span class="text-xs text-slate-500 ml-2" id="template-name">Simulasi Template 1</span>
                    </div>
                    <span class="text-[10px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded font-mono">Pesan Bergilir
                        (Dinamiis)</span>
                </div>
                <div class="text-sm font-mono text-emerald-400 min-h-[80px]" id="typing-box"></div>
            </div>

            <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                <a href="#harga"
                    class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-8 py-4 rounded-xl text-base transition-all shadow-xl shadow-emerald-500/20">
                    Lihat Paket Berlangganan
                </a>
                <a href="#fitur"
                    class="bg-slate-900 hover:bg-slate-800 border border-slate-800 text-white font-semibold px-8 py-4 rounded-xl text-base transition-all">
                    Eksplor Fitur Aplikasi
                </a>
            </div>
        </div>
    </section>

    <!-- FITUR UTAMA -->
    <section id="fitur" class="py-20 bg-slate-900/50 border-y border-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold">Fitur Manajemen Kebutuhan JB Lu</h2>
                <p class="text-slate-400 mt-4">Dirancang agar aktivitas share list stock atau rekap grup jadi lebih
                    praktis, rapi, dan terkontrol.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Fitur 1 -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition-all">
                    <div
                        class="w-12 h-12 bg-emerald-500/10 text-emerald-400 rounded-xl flex items-center justify-center font-bold text-xl mb-4">
                        🔌</div>
                    <h3 class="text-xl font-bold mb-2">Koneksi & Status WA</h3>
                    <p class="text-slate-400 text-sm">Hubungkan nomor WhatsApp via scan QR Code dengan mudah. Cek status
                        koneksi aktif atau terputus langsung dari *dashboard* utama.</p>
                </div>
                <!-- Fitur 2 -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition-all">
                    <div
                        class="w-12 h-12 bg-cyan-500/10 text-cyan-400 rounded-xl flex items-center justify-center font-bold text-xl mb-4">
                        👥</div>
                    <h3 class="text-xl font-bold mb-2">List & Copy Nomor Grup</h3>
                    <p class="text-slate-400 text-sm">Menampilkan semua daftar grup tempat nomor lu bergabung. Ekstrak
                        dan *copy* seluruh nomor anggota grup sekali klik untuk disimpan.</p>
                </div>
                <!-- Fitur 3 -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition-all">
                    <div
                        class="w-12 h-12 bg-purple-500/10 text-purple-400 rounded-xl flex items-center justify-center font-bold text-xl mb-4">
                        🔄</div>
                    <h3 class="text-xl font-bold mb-2">3 Template Pesan Dinamis</h3>
                    <p class="text-slate-400 text-sm">Tulis hingga 3 variasi format pesan yang berbeda. Sistem akan
                        menggilir template tersebut saat mengirim agar pesan tidak terbaca seragam.</p>
                </div>
                <!-- Fitur 4 -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition-all">
                    <div
                        class="w-12 h-12 bg-amber-500/10 text-amber-400 rounded-xl flex items-center justify-center font-bold text-xl mb-4">
                        ⏳</div>
                    <h3 class="text-xl font-bold mb-2">Jeda Per Pesan (Delay)</h3>
                    <p class="text-slate-400 text-sm">Atur waktu tunggu (detik) antar satu pesan ke pesan berikutnya
                        secara fleksibel untuk menghindari deteksi spam beruntun.</p>
                </div>
                <!-- Fitur 5 -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition-all">
                    <div
                        class="w-12 h-12 bg-rose-500/10 text-rose-400 rounded-xl flex items-center justify-center font-bold text-xl mb-4">
                        📋</div>
                    <h3 class="text-xl font-bold mb-2">Kirim Pesan Massal</h3>
                    <p class="text-slate-400 text-sm">Kirim teks format orderan atau promosi ke banyak nomor target
                        sekaligus tanpa perlu menyimpan nomor tersebut ke kontak hp.</p>
                </div>
                <!-- Fitur 6 -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition-all">
                    <div
                        class="w-12 h-12 bg-indigo-500/10 text-indigo-400 rounded-xl flex items-center justify-center font-bold text-xl mb-4">
                        📊</div>
                    <h3 class="text-xl font-bold mb-2">Riwayat & Status Pesan</h3>
                    <p class="text-slate-400 text-sm">Pantau log pengiriman secara berkala. Lu bisa melihat detail pesan
                        mana yang statusnya Berhasil (*Sent*) atau Gagal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NOTIFIKASI EDUKASI RISIKO -->
    <section id="mekanisme" class="py-12 bg-amber-500/5 border-b border-amber-500/10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-slate-900 border border-amber-500/30 rounded-2xl p-6 flex flex-col md:flex-row gap-4 items-center">
                <div class="text-3xl">⚠️</div>
                <div>
                    <h4 class="text-base font-bold text-amber-400 mb-1">Catatan Penting Mengenai Risiko Banned</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        **Tidak ada aplikasi broadcast yang menjamin 100% anti-ban**. WhatsApp mendeteksi aktivitas spam
                        berdasarkan laporan pengguna (*report/block*) serta frekuensi kirim yang tidak wajar. WAPush
                        menyediakan fitur **Jeda Detik** dan **Rotasi 3 Template Pesan** sebagai alat bantu mitigasi
                        (meminimalisir risiko), namun kebijakan akhir tetap berada di pihak WhatsApp. Gunakan secara
                        bijak!
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- HARGA -->
    <section id="harga" class="py-20 bg-slate-900/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold">Paket Berlangganan Ramah Dikantong</h2>
                <p class="text-slate-400 mt-4">Akses semua fitur manajemen WhatsApp tanpa biaya tersembunyi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto items-center">
                <!-- Paket 1 -->
                <div class="bg-slate-900 border border-slate-800 p-8 rounded-2xl">
                    <h3 class="text-lg font-bold text-slate-300">Paket Eceran</h3>
                    <div class="mt-4 flex items-baseline gap-1">
                        <span class="text-3xl font-extrabold text-white">Rp 35k</span>
                        <span class="text-sm text-slate-400">/bulan</span>
                    </div>
                    <ul class="mt-6 space-y-4 text-sm text-slate-400">
                        <li class="flex items-center gap-2">✔️ Limit 2,000 Pesan / hari</li>
                        <li class="flex items-center gap-2">✔️ Hubungkan 1 Device WA</li>
                        <li class="flex items-center gap-2">✔️ Fitur Jeda & 3 Template Pesan</li>
                        <li class="flex items-center gap-2">✔️ Fitur Ekstrak Kontak Grup</li>
                    </ul>
                    <a href="/login">
                        <button
                            class="mt-8 w-full bg-slate-800 hover:bg-slate-700 text-white font-medium py-2.5 rounded-xl transition-all">Pilih
                            Paket</button></a>
                </div>

                <!-- Paket 2 -->
                <div
                    class="bg-slate-900 border-2 border-emerald-500 p-8 rounded-2xl relative shadow-xl shadow-emerald-500/5 transform md:-translate-y-4">
                    <span
                        class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-emerald-500 text-slate-950 text-xs font-black uppercase tracking-widest px-3 py-1 rounded-full shadow-md">Paling
                        Laris</span>
                    <h3 class="text-xl font-bold text-white">Paket Juragan</h3>
                    <div class="mt-4 flex items-baseline gap-1">
                        <span class="text-4xl font-extrabold text-emerald-400">Rp 75k</span>
                        <span class="text-sm text-slate-400">/bulan</span>
                    </div>
                    <ul class="mt-6 space-y-4 text-sm text-slate-300">
                        <li class="flex items-center gap-2">🔥 <span class="text-white font-semibold">Unlimited</span>
                            Kirim Pesan</li>
                        <li class="flex items-center gap-2">🔥 Hubungkan <span class="text-white font-semibold">3
                                Device WA</span> Bergantian</li>
                        <li class="flex items-center gap-2">✔️ Fitur Jeda & 3 Template Pesan</li>
                        <li class="flex items-center gap-2">✔️ Fitur Ekstrak Kontak Grup</li>
                        <li class="flex items-center gap-2">✔️ Log Riwayat Status Pengiriman</li>
                    </ul>
                    <a href="/login">
                        <button
                            class="mt-8 w-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold py-3 rounded-xl transition-all shadow-lg shadow-emerald-500/20">Sikat
                            Sekarang</button></a>
                </div>

                <!-- Paket 3 -->
                <div class="bg-slate-900 border border-slate-800 p-8 rounded-2xl">
                    <h3 class="text-lg font-bold text-slate-300">Paket Supplier</h3>
                    <div class="mt-4 flex items-baseline gap-1">
                        <span class="text-3xl font-extrabold text-white">Rp 150k</span>
                        <span class="text-sm text-slate-400">/bulan</span>
                    </div>
                    <ul class="mt-6 space-y-4 text-sm text-slate-400">
                        <li class="flex items-center gap-2">✔️ <span class="text-slate-200">Unlimited
                                Everything</span></li>
                        <li class="flex items-center gap-2">✔️ Hubungkan 10 Device WA</li>
                        <li class="flex items-center gap-2">✔️ Fitur Jeda & 3 Template Pesan</li>
                        <li class="flex items-center gap-2">✔️ Fitur Ekstrak Kontak Grup</li>
                        <li class="flex items-center gap-2">✔️ Log Riwayat Status Pengiriman</li>
                    </ul>
                    <a href="/login">
                        <button
                            class="mt-8 w-full bg-slate-800 hover:bg-slate-700 text-white font-medium py-2.5 rounded-xl transition-all">Pilih
                            Paket</button></a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-20 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold">Pertanyaan yang Sering Diajukan</h2>
        </div>

        <div class="space-y-4">
            <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden faq-item">
                <button
                    class="w-full p-5 text-left font-semibold flex justify-between items-center hover:bg-slate-800/50 transition-colors">
                    <span>Apakah aplikasi ini menjamin 100% bebas blokir?</span>
                    <span class="faq-icon text-slate-500 transition-transform duration-300">▼</span>
                </button>
                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 bg-slate-950/40">
                    <p class="p-5 text-sm text-slate-400 leading-relaxed">
                        **Tidak.** Kami mengutamakan kejujuran. WhatsApp mendeteksi spam berdasarkan pola dan laporan
                        dari penerima pesan. Untuk menekan risiko tersebut, WAPush menyediakan fitur **Jeda Waktu Per
                        Pesan** serta fitur **3 Template Acak** agar isi pesan lu bervariasi dan tidak dianggap sebagai
                        bot otomatis yang agresif.
                    </p>
                </div>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden faq-item">
                <button
                    class="w-full p-5 text-left font-semibold flex justify-between items-center hover:bg-slate-800/50 transition-colors">
                    <span>Bagaimana cara kerja 3 Template Pesan Dinamis?</span>
                    <span class="faq-icon text-slate-500 transition-transform duration-300">▼</span>
                </button>
                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 bg-slate-950/40">
                    <p class="p-5 text-sm text-slate-400 leading-relaxed">
                        Lu bisa mengisi 3 variasi tulisan promosi yang berbeda di aplikasi. Saat lu mulai mengirim pesan
                        massal, target ke-1 akan menerima Template A, target ke-2 menerima Template B, target ke-3
                        menerima Template C, dan berulang kembali ke awal. Ini menjaga aktivitas pengiriman terlihat
                        lebih natural.
                    </p>
                </div>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden faq-item">
                <button
                    class="w-full p-5 text-left font-semibold flex justify-between items-center hover:bg-slate-800/50 transition-colors">
                    <span>Apakah saya bisa memantau pesan mana yang gagal terkirim?</span>
                    <span class="faq-icon text-slate-500 transition-transform duration-300">▼</span>
                </button>
                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 bg-slate-950/40">
                    <p class="p-5 text-sm text-slate-400 leading-relaxed">
                        Bisa. Aplikasi dilengkapi dengan halaman **Riwayat Pesan**. Di sana akan tercantum daftar nomor
                        target, jam kirim, isi template pesan yang digunakan, serta label status pengiriman
                        (**Berhasil** atau **Gagal**).
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-slate-900 py-8 bg-slate-950 text-center text-xs text-slate-500">
        <p>&copy; 2026 WAPush Indonesia. Seluruh hak cipta dilindungi. Dibuat transparan dan realistis untuk membantu
            ekosistem Jual-Beli online.</p>
    </footer>

    <!-- SCRIPT ANIMASI -->
    <script>
        // Efek simulasi pergantian template pesan di Hero Section
        const templates = [{
                name: "Template Pesan A",
                text: "[STOCK GAME ML] 🔥\nReady Akun Spek Sultan Legal 100%.\nMinat? Hubungi Admin JB sekarang.\n👉 Hub: wa.me/xxx"
            },
            {
                name: "Template Pesan B",
                text: "[PROMO SUPPLIER] ⚡\nRestock item PUBG & FF harga bersaing malam ini.\nCek list stock lengkap di bio grup.\n👉 Link: chat.whatsapp.com/xxx"
            },
            {
                name: "Template Pesan C",
                text: "[INFO REKBER] 🛡️\nTelah dibuka jasa rekber untuk transaksi aman malam ini.\nUtamakan keamanan transaksi lu pada bro.\n👉 Jam Operasional: 13.00 - 22.00"
            }
        ];

        const typingBox = document.getElementById('typing-box');
        const templateNameLabel = document.getElementById('template-name');

        let templateIdx = 0;
        let charIdx = 0;
        let currentText = '';

        function typeEffect() {
            currentText = templates[templateIdx].text;
            templateNameLabel.innerText = templates[templateIdx].name;

            if (charIdx < currentText.length) {
                if (currentText.charAt(charIdx) === '\n') {
                    typingBox.innerHTML += '<br>';
                } else {
                    typingBox.innerHTML += currentText.charAt(charIdx);
                }
                charIdx++;
                setTimeout(typeEffect, 30);
            } else {
                // Beri jeda membaca lalu ganti ke template berikutnya
                setTimeout(() => {
                    typingBox.innerHTML = '';
                    charIdx = 0;
                    templateIdx = (templateIdx + 1) % templates.length;
                    typeEffect();
                }, 3500);
            }
        }

        document.addEventListener('DOMContentLoaded', typeEffect);

        // Accordion FAQ Dinamis
        document.querySelectorAll('.faq-item button').forEach(button => {
            button.addEventListener('click', () => {
                const content = button.nextElementSibling;
                const icon = button.querySelector('.faq-icon');

                if (content.style.maxHeight && content.style.maxHeight !== '0px') {
                    content.style.maxHeight = '0px';
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    document.querySelectorAll('.faq-content').forEach(c => c.style.maxHeight = '0px');
                    document.querySelectorAll('.faq-icon').forEach(i => i.style.transform = 'rotate(0deg)');

                    content.style.maxHeight = content.scrollHeight + 'px';
                    icon.style.transform = 'rotate(180deg)';
                }
            });
        });
    </script>
</body>

</html>
