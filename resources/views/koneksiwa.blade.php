@extends('layouts.app')

@section('content')
    <main class="flex-1 p-4 lg:p-8 space-y-6 max-w-5xl w-full mx-auto">

        <!-- GRID UTAMA: QR CODE UTAMA & DATA DEVICE -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- KIRI: QR CODE CONTAINER -->
            <div
                class="md:col-span-1 bg-slate-900 border border-slate-800 rounded-2xl p-6 flex flex-col items-center justify-center text-center relative overflow-hidden">
                <span
                    class="absolute top-3 right-3 text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20">
                    Menunggu Scan
                </span>

                <p class="text-xs font-bold text-slate-300 mb-4">Scan QR Code via WhatsApp</p>

                <!-- Box Simbolis Tempat QR Code -->
                <div class="w-48 h-48 bg-white p-3 rounded-xl shadow-xl flex items-center justify-center relative group">
                    <!-- Contoh placeholder QR Code tiruan menggunakan SVG/Kotak -->
                    <div
                        class="w-full h-full bg-slate-100 flex flex-col items-center justify-center border-2 border-dashed border-slate-300 rounded-lg">
                        <span class="text-4xl">📱</span>
                        <span class="text-[10px] font-mono font-bold text-slate-700 mt-2">QR_CODE_PLACEHOLDER</span>
                    </div>
                    <!-- Overlay refresh jika QR timeout -->
                    <div
                        class="absolute inset-0 bg-slate-950/80 backdrop-blur-xs rounded-xl opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center transition-opacity duration-300 cursor-pointer">
                        <span class="text-xl">🔄</span>
                        <span class="text-[11px] font-semibold text-white mt-1">Refresh QR Code</span>
                    </div>
                </div>

                <p class="text-[10px] text-slate-500 mt-4 leading-relaxed">
                    QR code akan diperbarui otomatis setiap 60 detik demi keamanan sesi enkripsi.
                </p>
            </div>

            <!-- KANAN: STATUS & INSTRUKSI KONEKSI -->
            <div class="md:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-bold text-white mb-4">Informasi Sesi Perangkat</h3>

                    <!-- Detail Info Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-slate-950/50 border border-slate-800/80 rounded-xl p-4">
                            <span class="text-[11px] text-slate-500 block">Status Perangkat Saat Ini</span>
                            <div class="flex items-center gap-2 mt-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                <span class="text-sm font-bold text-amber-400">Belum Terhubung</span>
                            </div>
                        </div>
                        <div class="bg-slate-950/50 border border-slate-800/80 rounded-xl p-4">
                            <span class="text-[11px] text-slate-500 block">Nomor HP Terpaut</span>
                            <p class="text-sm font-bold text-slate-300 mt-1.5">-</p>
                        </div>
                        <div class="bg-slate-950/50 border border-slate-800/80 rounded-xl p-4">
                            <span class="text-[11px] text-slate-500 block">Tipe Perangkat</span>
                            <p class="text-sm font-semibold text-slate-300 mt-1.5">Multi-Device Beta Node</p>
                        </div>
                        <div class="bg-slate-950/50 border border-slate-800/80 rounded-xl p-4">
                            <span class="text-[11px] text-slate-500 block">Sesi Terakhir Diperbarui</span>
                            <p class="text-sm font-mono text-slate-400 mt-1.5">Tidak ada riwayat</p>
                        </div>
                    </div>

                    <!-- Langkah-langkah Scan -->
                    <div class="mt-6 border-t border-slate-800/60 pt-4">
                        <h4 class="text-xs font-bold text-slate-400 mb-2">Cara Menghubungkan:</h4>
                        <ol class="text-xs text-slate-400 space-y-2 list-decimal list-inside leading-relaxed">
                            <li>Buka aplikasi <span class="text-emerald-400 font-medium">WhatsApp</span> di HP lu.</li>
                            <li>Ketuk <span class="text-slate-200">Menu (titik tiga)</span> atau masuk ke <span
                                    class="text-slate-200">Pengaturan / Settings</span>.</li>
                            <li>Pilih opsi <span class="text-slate-200">Perangkat Tertaut / Linked Devices</span>.</li>
                            <li>Ketuk tombol <span class="text-emerald-400 font-medium">Tautkan Perangkat (Link a
                                    Device)</span>, lalu arahkan kamera ke QR Code di sebelah kiri.</li>
                        </ol>
                    </div>
                </div>

                <!-- Panel Tombol Aksi Kendali Perangkat -->
                <div class="mt-6 pt-4 border-t border-slate-800/60 flex flex-wrap gap-3">
                    <button
                        class="px-4 py-2 bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold rounded-xl transition-all shadow-lg shadow-emerald-500/10">
                        🔄 Tes Koneksi Perangkat
                    </button>
                    <button
                        class="px-4 py-2 bg-slate-800 hover:bg-rose-600/20 text-slate-400 hover:text-rose-400 border border-slate-700 hover:border-rose-500/30 text-xs font-bold rounded-xl transition-all">
                        🚪 Putuskan Sesi (Logout)
                    </button>
                </div>
            </div>

        </div>

        <!-- NOTIFIKASI EDUKASI MENGENAI KONEKSI STABIL -->
        <div class="bg-emerald-500/5 border border-emerald-500/10 rounded-2xl p-4 flex gap-3 items-start">
            <span class="text-lg">💡</span>
            <div class="text-xs text-slate-400 leading-relaxed">
                <strong class="text-emerald-400">Informasi Enkripsi:</strong> WAPush tidak menyimpan pesan obrolan atau data
                kontak lu pribadi di server kami. Sesi koneksi ini memanfaatkan protokol resmi Web Whatsapp Enkripsi
                ujung-ke-ujung (*End-to-End Encrypted*). Supaya penyiaran broadcast massal lancar tanpa tersendat, pastikan
                koneksi internet di HP lu stabil.
            </div>
        </div>

    </main>
@endsection
