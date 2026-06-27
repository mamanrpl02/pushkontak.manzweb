@extends('layouts.app')

@section('content')
    <!-- ================= MAIN CONTENT PAKET & LANGGANAN ================= -->
    <main class="flex-1 p-4 lg:p-8 space-y-6 max-w-6xl w-full mx-auto">

        <!-- ROW 1: STATUS PAKET AKTIF USER -->
        <div
            class="bg-slate-900 border border-slate-800 rounded-2xl p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative overflow-hidden">
            <!-- Ornamen Background Estetik -->
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <span
                        class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        Paket Aktif Lu
                    </span>
                </div>
                <h2 class="text-xl font-extrabold text-white">
                    Paket Juragan 🔥 <span class="text-xs font-normal text-slate-400">(Sesi Perangkat Multi-Beta)</span>
                </h2>
                <p class="text-xs text-slate-400">
                    Terdaftar sejak: <span class="text-slate-200 font-mono">2026-06-03</span> • Metode perpanjangan otomatis
                    via QRIS.
                </p>
            </div>

            <!-- Masa Aktif & Progress Bar -->
            <div class="w-full md:w-72 space-y-2">
                <div class="flex justify-between text-xs">
                    <span class="text-slate-400">Sisa Masa Aktif:</span>
                    <span class="text-amber-400 font-bold">24 Hari Lagi</span>
                </div>
                <!-- Progress Bar Tiruan -->
                <div class="w-full h-2 bg-slate-950 rounded-full overflow-hidden border border-slate-850">
                    <div class="h-full w-[70%] bg-gradient-to-r from-emerald-500 to-cyan-500 rounded-full"></div>
                </div>
                <p class="text-[10px] text-slate-500 text-right">Berakhir pada: 2026-07-21</p>
            </div>
        </div>

        <!-- ROW 2: PILIHAN UPGRADE PAKET (RESPONSIF GRID) -->
        <div class="space-y-4">
            <div>
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">Pilihan Paket & Upgrade</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pilih paket yang sesuai dengan skala bisnis broadcast jual beli lu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Paket 1: Eceran -->
                <div
                    class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col justify-between hover:border-slate-700 transition-all">
                    <div class="space-y-4">
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Paket Eceran</h4>
                            <p class="text-2xl font-extrabold text-white mt-1">Rp 35.000<span
                                    class="text-xs font-normal text-slate-500"> /bulan</span></p>
                        </div>
                        <hr class="border-slate-800">
                        <ul class="text-xs text-slate-400 space-y-2.5">
                            <li class="flex items-center gap-2">✔️ <span class="text-slate-300">1 Perangkat WA</span></li>
                            <li class="flex items-center gap-2">✔️ <span>Limit 1,000 BC /hari</span></li>
                            <li class="flex items-center gap-2">✔️ <span>Fitur Jeda Acak</span></li>
                            <li class="flex items-center gap-2 text-slate-600">❌ <span>Grab Nomor Grup</span></li>
                        </ul>
                    </div>
                    <button
                        class="w-full mt-6 py-2 bg-slate-950 hover:bg-slate-800 text-slate-300 hover:text-white text-xs font-bold rounded-xl border border-slate-800 transition-all">
                        Pilih Paket
                    </button>
                </div>

                <!-- Paket 2: Juragan (CURRENT/BEST VALUE) -->
                <div
                    class="bg-slate-900 border-2 border-emerald-500/40 rounded-2xl p-5 flex flex-col justify-between relative overflow-hidden shadow-xl shadow-emerald-500/[0.02]">
                    <!-- Badge Populer -->
                    <div
                        class="absolute top-0 right-0 bg-emerald-500 text-slate-950 text-[9px] font-extrabold px-3 py-1 rounded-bl-xl uppercase tracking-wider">
                        Aktif
                    </div>

                    <div class="space-y-4">
                        <div>
                            <h4 class="text-xs font-bold text-emerald-400 uppercase tracking-wider">Paket Juragan ⭐</h4>
                            <p class="text-2xl font-extrabold text-white mt-1">Rp 75.000<span
                                    class="text-xs font-normal text-slate-500"> /bulan</span></p>
                        </div>
                        <hr class="border-slate-800">
                        <ul class="text-xs text-slate-300 space-y-2.5">
                            <li class="flex items-center gap-2">✔️ <span class="text-white font-medium">3 Perangkat
                                    WA</span></li>
                            <li class="flex items-center gap-2">✔️ <span class="text-emerald-400 font-medium">Unlimited
                                    Kirim BC</span></li>
                            <li class="flex items-center gap-2">✔️ <span>Fitur Jeda & Spintext</span></li>
                            <li class="flex items-center gap-2">✔️ <span>Unlimited Grab Nomor Grup</span></li>
                        </ul>
                    </div>
                    <button disabled
                        class="w-full mt-6 py-2 bg-emerald-500/10 text-emerald-400 text-xs font-bold rounded-xl border border-emerald-500/20 cursor-not-allowed text-center">
                        Paket Sedang Digunakan
                    </button>
                </div>

                <!-- Paket 3: Supplier / Sepuh -->
                <div
                    class="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col justify-between hover:border-slate-700 transition-all">
                    <div class="space-y-4">
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Paket Sepuh / API</h4>
                            <p class="text-2xl font-extrabold text-white mt-1">Rp 150.000<span
                                    class="text-xs font-normal text-slate-500"> /bulan</span></p>
                        </div>
                        <hr class="border-slate-800">
                        <ul class="text-xs text-slate-400 space-y-2.5">
                            <li class="flex items-center gap-2">✔️ <span class="text-slate-300">10 Perangkat WA</span></li>
                            <li class="flex items-center gap-2">✔️ <span>Unlimited Kirim BC</span></li>
                            <li class="flex items-center gap-2">✔️ <span>Integrasi API Webhook</span></li>
                            <li class="flex items-center gap-2">✔️ <span>Prioritas Server Utama</span></li>
                        </ul>
                    </div>
                    <button
                        class="w-full mt-6 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 text-xs font-extrabold rounded-xl transition-all shadow-lg shadow-emerald-500/5">
                        Upgrade Ke Sepuh
                    </button>
                </div>

            </div>
        </div>

        <!-- ROW 3: RIWAYAT INVOICE / NOTA PEMBAYARAN -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-800">
                <h3 class="text-xs font-bold text-slate-300 uppercase tracking-wider">Riwayat Transaksi & Invoice</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300 whitespace-nowrap">
                    <thead
                        class="bg-slate-950/60 text-[10px] font-bold tracking-wider uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-5">No. Invoice</th>
                            <th class="py-3 px-5">Tanggal</th>
                            <th class="py-3 px-5">Paket</th>
                            <th class="py-3 px-5">Nominal</th>
                            <th class="py-3 px-5">Metode</th>
                            <th class="py-3 px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/40">
                        <tr class="hover:bg-slate-800/10 font-medium">
                            <td class="py-3 px-5 text-cyan-400 font-mono">#INV-94821</td>
                            <td class="py-3 px-5 text-slate-500">2026-06-03</td>
                            <td class="py-3 px-5 text-slate-200">Paket Juragan (1 Bulan)</td>
                            <td class="py-3 px-5 text-slate-300">Rp 75.000</td>
                            <td class="py-3 px-5 text-slate-400">QRIS Otomatis</td>
                            <td class="py-3 px-5">
                                <span
                                    class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold">Lunas</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
@endsection
