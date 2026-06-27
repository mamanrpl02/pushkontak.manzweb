@extends('layouts.app')

@section('content')
    <main class="flex-1 p-4 lg:p-8 space-y-6 max-w-6xl w-full mx-auto">

        <div
            class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <span>👥</span> Ekstrak Kontak dari Grup WA
                </h2>
                <p class="text-xs text-slate-400 mt-1">Ambil seluruh nomor anggota dari grup tempat WA lu bergabung secara
                    instan tanpa save manual.</p>
            </div>
            <div
                class="flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1.5 rounded-xl self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-[11px] font-medium text-emerald-400">WA Terkoneksi</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

            <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl flex flex-col h-[520px]">
                <div class="p-4 border-b border-slate-800 flex items-center justify-between">
                    <h3 class="text-xs font-bold text-slate-300 uppercase tracking-wider">Daftar Grup Aktif</h3>
                    <button
                        class="text-[11px] font-bold text-emerald-400 hover:text-emerald-300 flex items-center gap-1 transition-colors">
                        🔄 Muat Ulang Grup
                    </button>
                </div>

                <div class="p-3 border-b border-slate-800/60 bg-slate-950/20">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 text-xs">🔍</span>
                        <input type="text" placeholder="Cari nama grup lu..."
                            class="w-full bg-slate-900 border border-slate-800 rounded-xl pl-9 pr-4 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-emerald-500/50 font-medium transition-colors">
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-2 space-y-1 divide-y divide-slate-800/30">

                    <button
                        class="w-full text-left p-3 rounded-xl bg-gradient-to-r from-emerald-500/10 to-teal-500/5 border border-emerald-500/20 flex items-center justify-between group transition-all">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div
                                class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center font-bold text-emerald-400 text-sm flex-shrink-0">
                                G1
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-xs font-bold text-white truncate">OFFICIAL JB AKUN ML - RDP 2</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">256 Anggota</p>
                            </div>
                        </div>
                        <span
                            class="text-xs text-emerald-400 opacity-100 group-hover:translate-x-1 transition-transform">➜</span>
                    </button>

                    <button
                        class="w-full text-left p-3 rounded-xl hover:bg-slate-800/40 border border-transparent hover:border-slate-800 flex items-center justify-between group transition-all">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div
                                class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-slate-400 text-sm flex-shrink-0">
                                G2
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-xs font-semibold text-slate-300 group-hover:text-white truncate">SUPPLIER FF
                                    MURAH INDO</p>
                                <p class="text-[10px] text-slate-500 mt-0.5">182 Anggota</p>
                            </div>
                        </div>
                        <span
                            class="text-xs text-slate-600 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all">➜</span>
                    </button>

                    <button
                        class="w-full text-left p-3 rounded-xl hover:bg-slate-800/40 border border-transparent hover:border-slate-800 flex items-center justify-between group transition-all">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div
                                class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-slate-400 text-sm flex-shrink-0">
                                G3
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-xs font-semibold text-slate-300 group-hover:text-white truncate">REKBER
                                    REKREASI AMAN AMAN</p>
                                <p class="text-[10px] text-slate-500 mt-0.5">512 Anggota</p>
                            </div>
                        </div>
                        <span
                            class="text-xs text-slate-600 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all">➜</span>
                    </button>

                </div>
            </div>

            <div class="lg:col-span-3 bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col h-[520px]">

                <div
                    class="border-b border-slate-800 pb-4 mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span
                            class="text-[10px] text-emerald-400 font-bold uppercase bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 rounded">Grup
                            Terpilih</span>
                        <h3 class="text-sm font-bold text-white mt-1.5 truncate max-w-xs">OFFICIAL JB AKUN ML - RDP 2</h3>
                    </div>

                    <div class="flex items-center gap-2 self-end sm:self-auto">
                        <button
                            class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-bold rounded-xl transition-all flex items-center gap-1.5">
                            <span>📋</span> Copy Semua Nomor
                        </button>
                        <button
                            class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold rounded-xl transition-all shadow-lg shadow-emerald-500/10 flex items-center gap-1.5">
                            <span>🚀</span> Broadcast Grup Ini
                        </button>
                    </div>
                </div>

                <div class="flex-1 flex flex-col min-h-0">
                    <label class="block text-xs font-semibold text-slate-400 mb-2">
                        Daftar Nomor HP Hasil Ekstrak (Format pisah baris/Enter, Siap di-Copy):
                    </label>

                    <textarea readonly
                        class="flex-1 w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-xs font-mono text-cyan-400 placeholder-slate-600 focus:outline-none focus:border-slate-700 resize-none overflow-y-auto leading-relaxed select-all"
                        placeholder="Pilih salah satu grup di sebelah kiri lalu klik ambil data untuk memunculkan nomor kontak di sini...">+6281234567890
+6287711223344
+6289588776655
+6281399887766
+6285222334455
+6281288990011
+6287877665544
+6289655443322
+6281311223344
+6285399001122</textarea>
                </div>

                <div
                    class="mt-4 pt-3 border-t border-slate-800/60 flex items-center justify-between text-[11px] text-slate-500">
                    <p>Berhasil mengekstrak: <span class="text-white font-bold">10 Nomor</span> (Melewati akun Bot/Sistem)
                    </p>
                    <p class="hidden sm:block">Format: <span class="font-mono text-slate-400">Pure Number (\n)</span></p>
                </div>

            </div>

        </div>

        <div class="bg-amber-500/5 border border-amber-500/10 rounded-2xl p-4 flex gap-3 items-start">
            <span class="text-lg">💡</span>
            <div class="text-xs text-slate-400 leading-relaxed">
                <strong class="text-amber-400">Tips Optimasi Broadcast:</strong> Kontak yang didapatkan dari grup jual beli
                biasanya sangat tertarget. Ketika lu menyalin nomor ini ke fitur **Kirim Massal (BC)**, sangat disarankan
                untuk menyapa nama grup asalnya di template pesan (Contoh: *"Halo bro, salam kenal dari sesama penghuni Grup
                JB ML RDP 2..."*) agar penerima tidak kaget dan tidak langsung melakukan *Report/Spam* pada nomor WA lu.
            </div>
        </div>

    </main>
@endsection
