@extends('layouts.app')

@section('content')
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
            <div class="p-5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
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
@endsection
