@extends('layouts.app')

@section('content')
    <!-- ================= MAIN CONTENT RIWAYAT PESAN ================= -->
    <main class="flex-1 p-4 lg:p-8 space-y-6 max-w-6xl w-full mx-auto">

        <!-- ROW 1: HEADER & STATS RINGKASAN -->
        <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <div>
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <span>📋</span> Log & Riwayat Pengiriman
                </h2>
                <p class="text-xs text-slate-400 mt-1">Pantau status pengantaran seluruh pesan broadcast lu secara real-time
                    di sini.</p>
            </div>

            <!-- Aksi Ekspor Global -->
            <div class="flex items-center gap-2 self-start md:self-auto">
                <button
                    class="px-3 py-1.5 bg-slate-950 hover:bg-slate-800 border border-slate-800 text-slate-300 hover:text-white text-xs font-bold rounded-xl transition-all flex items-center gap-1.5">
                    📥 Download CSV
                </button>
                <button
                    class="px-3 py-1.5 bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white border border-rose-500/20 text-xs font-bold rounded-xl transition-all flex items-center gap-1.5">
                    🗑️ Bersihkan Log
                </button>
            </div>
        </div>

        <!-- ROW 2: FILTER & PENCARIAN -->
        <div
            class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col md:flex-row gap-3 items-center justify-between">

            <!-- Kiri: Filter Kategori Status -->
            <div class="flex flex-wrap items-center gap-1.5 w-full md:w-auto">
                <button
                    class="px-3 py-1.5 bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/20 text-xs font-semibold rounded-xl">
                    Semua (1,432)
                </button>
                <button
                    class="px-3 py-1.5 bg-slate-950 hover:bg-slate-800 border border-slate-850 text-slate-400 hover:text-slate-200 text-xs font-medium rounded-xl transition-colors">
                    ✔️ Terkirim (1,420)
                </button>
                <button
                    class="px-3 py-1.5 bg-slate-950 hover:bg-slate-800 border border-slate-850 text-slate-400 hover:text-slate-200 text-xs font-medium rounded-xl transition-colors">
                    ❌ Gagal (12)
                </button>
                <button
                    class="px-3 py-1.5 bg-slate-950 hover:bg-slate-800 border border-slate-850 text-slate-400 hover:text-slate-200 text-xs font-medium rounded-xl transition-colors">
                    ⏳ Antrean (0)
                </button>
            </div>

            <!-- Kanan: Bilah Pencarian Nomor/Teks -->
            <div class="relative w-full md:w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 text-xs">🔍</span>
                <input type="text" placeholder="Cari nomor / isi pesan..."
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl pl-9 pr-4 py-1.5 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-emerald-500/50 transition-colors">
            </div>
        </div>

        <!-- ROW 3: TABEL DATA UTAMA -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300 whitespace-nowrap">
                    <thead
                        class="bg-slate-950/60 text-[10px] font-bold tracking-wider uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3.5 px-5 w-40">Waktu Kirim</th>
                            <th class="py-3.5 px-5 w-44">Nomor Tujuan</th>
                            <th class="py-3.5 px-5">Isi Pesan / Log Promosi</th>
                            <th class="py-3.5 px-5 w-32">Status</th>
                            <th class="py-3.5 px-5 w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/40">

                        <!-- Baris Data 1 (Terkirim) -->
                        <tr class="hover:bg-slate-800/10 transition-colors">
                            <td class="py-3.5 px-5 text-slate-500 font-mono">2026-06-27 15:40:12</td>
                            <td class="py-3.5 px-5 font-semibold text-slate-200">+628139582xxxx</td>
                            <td class="py-3.5 px-5 text-slate-400 max-w-xs truncate"
                                title="Halo bro, ready stock akun ML tier Mythic murah aman. Minat PM!">
                                Halo bro, ready stock akun ML tier Mythic murah aman...
                            </td>
                            <td class="py-3.5 px-5">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold">
                                    ● Terkirim
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                <button
                                    class="text-slate-500 hover:text-white px-2 py-1 text-[11px] rounded bg-slate-950 border border-slate-850"
                                    title="Kirim Ulang">🔄</button>
                            </td>
                        </tr>

                        <!-- Baris Data 2 (Terkirim) -->
                        <tr class="hover:bg-slate-800/10 transition-colors">
                            <td class="py-3.5 px-5 text-slate-500 font-mono">2026-06-27 15:39:45</td>
                            <td class="py-3.5 px-5 font-semibold text-slate-200">+628773951xxxx</td>
                            <td class="py-3.5 px-5 text-slate-400 max-w-xs truncate"
                                title="Misi gan, restock diamond FF legal open harga distributor malam ini saja!">
                                Misi gan, restock diamond FF legal open harga...
                            </td>
                            <td class="py-3.5 px-5">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold">
                                    ● Terkirim
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                <button
                                    class="text-slate-500 hover:text-white px-2 py-1 text-[11px] rounded bg-slate-950 border border-slate-850"
                                    title="Kirim Ulang">🔄</button>
                            </td>
                        </tr>

                        <!-- Baris Data 3 (Gagal) -->
                        <tr class="hover:bg-slate-800/10 transition-colors bg-rose-500/[0.01]">
                            <td class="py-3.5 px-5 text-slate-500 font-mono">2026-06-27 15:37:02</td>
                            <td class="py-3.5 px-5 font-semibold text-rose-300/90">+628521199xxxx</td>
                            <td class="py-3.5 px-5 text-slate-400 max-w-xs truncate"
                                title="Permisi om, info jasa rekber game terpercaya jaminan anti-hacked.">
                                Permisi om, info jasa rekber game terpercaya...
                            </td>
                            <td class="py-3.5 px-5">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-400 border border-rose-500/20 text-[10px] font-bold"
                                    title="Nomor tujuan tidak terdaftar di WA / RTO">
                                    ● Gagal (Timeout)
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                <button
                                    class="text-rose-400 hover:text-rose-300 px-2 py-1 text-[11px] font-bold rounded bg-rose-500/10 border border-rose-500/20"
                                    title="Coba Kirim Ulang Sekarang">🔄 Resend</button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- Panel Navigasi Halaman (Pagination) -->
            <div
                class="p-4 bg-slate-950/40 border-t border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <p class="hidden sm:block">Menampilkan <span class="text-slate-300 font-medium">1 sampai 3</span> dari 1,432
                    riwayat</p>
                <div class="flex items-center gap-1 ml-auto sm:ml-auto">
                    <button disabled
                        class="px-2.5 py-1.5 bg-slate-950 text-slate-600 border border-slate-850 rounded-lg cursor-not-allowed">◀
                        Prev</button>
                    <button
                        class="px-3 py-1.5 bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/20 font-bold rounded-lg">1</button>
                    <button
                        class="px-3 py-1.5 bg-slate-950 hover:bg-slate-800 border border-slate-850 text-slate-400 rounded-lg">2</button>
                    <button
                        class="px-3 py-1.5 bg-slate-950 hover:bg-slate-800 border border-slate-850 text-slate-400 rounded-lg">3</button>
                    <span class="px-1">...</span>
                    <button
                        class="px-3 py-1.5 bg-slate-950 hover:bg-slate-800 border border-slate-850 text-slate-400 rounded-lg">478</button>
                    <button
                        class="px-2.5 py-1.5 bg-slate-950 hover:bg-slate-800 border border-slate-850 text-slate-400 rounded-lg">Next
                        ▶</button>
                </div>
            </div>
        </div>

    </main>
@endsection
