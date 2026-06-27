@extends('layouts.app')

@section('content')
    <main class="flex-1 p-4 lg:p-8 space-y-6 max-w-6xl w-full mx-auto">

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
            <div class="xl:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col justify-center">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <span>🚀</span> Kirim Pesan Massal (WhatsApp Broadcast)
                </h2>
                <p class="text-xs text-slate-400 mt-1">Kirim ratusan pesan promosi sekaligus dengan sistem jeda otomatis demi
                    meminimalisir risiko blokir.</p>
            </div>

            <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-2xl p-4 flex items-center gap-3">
                <span class="text-2xl">🛡️</span>
                <div class="text-[11px] text-slate-400 leading-tight">
                    <span class="text-emerald-400 font-bold block mb-0.5">Sistem Anti-Blokir Aktif</span>
                    Gunakan fitur jeda waktu acak dan variasi pesan (*spintext*) agar akun WA tetap awet.
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

            <div class="lg:col-span-3 space-y-5">

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="text-xs font-bold text-slate-300 uppercase tracking-wider block">1. Daftar Nomor
                            Tujuan</label>
                        <span class="text-[11px] text-slate-500">Format: 628xxx (Satu nomor per baris)</span>
                    </div>
                    <textarea rows="6"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-xs font-mono text-emerald-400 placeholder-slate-600 focus:outline-none focus:border-emerald-500/50 resize-none leading-relaxed"
                        placeholder="628123456789&#10;628771122334&#10;628958877665"></textarea>
                    <div class="flex justify-between items-center text-[11px] text-slate-500 pt-1">
                        <p>Terdeteksi: <span class="text-white font-bold">3 Nomor</span></p>
                        <button class="text-rose-400 hover:underline">🗑️ Bersihkan Semua</button>
                    </div>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <label class="text-xs font-bold text-slate-300 uppercase tracking-wider block">2. Isi Pesan
                            Promosi</label>
                        <span class="text-[11px] text-slate-500">Mendukung Spintext & Tag</span>
                    </div>

                    <div class="flex flex-wrap gap-1.5 pb-1">
                        <button
                            class="px-2 py-1 bg-slate-950 hover:bg-slate-800 text-[10px] font-mono text-slate-400 rounded-md border border-slate-800 transition-colors"
                            title="Menyisipkan nomor tujuan ke teks">{Nomor}</button>
                        <button
                            class="px-2 py-1 bg-slate-950 hover:bg-slate-800 text-[10px] font-mono text-slate-400 rounded-md border border-slate-800 transition-colors"
                            title="Mengacak kata penutup/sapaan">{Spintext}</button>
                        <button
                            class="px-2 py-1 bg-slate-950 hover:bg-slate-800 text-[10px] font-mono text-slate-400 rounded-md border border-slate-800 transition-colors"
                            title="Menambahkan kode unik di akhir pesan">{KodeUnik}</button>
                    </div>

                    <textarea rows="7"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-emerald-500/50 leading-relaxed"
                        placeholder="Contoh Spintext:&#10;{Halo|Permisi|Misi bro}, ready stok item game murah hari ini!&#10;&#10;Cek katalog lengkapnya di link bio ya.&#10;ID Transaksi: #{KodeUnik}"></textarea>

                    <div
                        class="text-[11px] text-amber-400/80 bg-amber-500/5 border border-amber-500/10 p-3 rounded-xl leading-relaxed">
                        💡 <strong>Info Spintext:</strong> Format <code>{Halo|Misi}</code> akan mengirim kata "Halo" ke
                        nomor pertama, dan kata "Misi" ke nomor kedua secara bergantian otomatis.
                    </div>
                </div>

            </div>

            <div class="lg:col-span-2 space-y-5">

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-4">
                    <label class="text-xs font-bold text-slate-300 uppercase tracking-wider block">3. Setelan Jeda
                        (Delay)</label>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-[10px] text-slate-500 block mb-1">Jeda Minimum (Detik)</label>
                            <input type="number" value="10"
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs font-bold text-white focus:outline-none focus:border-emerald-500/50">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-500 block mb-1">Jeda Maksimum (Detik)</label>
                            <input type="number" value="20"
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs font-bold text-white focus:outline-none focus:border-emerald-500/50">
                        </div>
                    </div>

                    <p class="text-[10px] text-slate-500 leading-relaxed">
                        *Sistem akan memilih waktu acak antara <span class="text-white font-semibold">10 hingga 20
                            detik</span> sebelum mengirim ke nomor berikutnya agar menyerupai ketikan manusia asli.
                    </p>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-4">
                    <label class="text-xs font-bold text-slate-300 uppercase tracking-wider block">4. Konfirmasi
                        Broadcast</label>

                    <div class="bg-slate-950/60 border border-slate-800/80 rounded-xl p-3.5 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-400">
                            <span>Total Target:</span>
                            <span class="text-white font-bold">3 Kontak</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Estimasi Waktu:</span>
                            <span class="text-cyan-400 font-medium">~ 1 Menit selesai</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Gunakan Lampiran Media:</span>
                            <span class="text-slate-500">Tidak ada</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <button
                            class="w-full py-3 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 text-xs font-extrabold rounded-xl transition-all shadow-lg shadow-emerald-500/10 tracking-wide text-center flex items-center justify-center gap-2">
                            🚀 MULAI KIRIM SEKARANG
                        </button>

                        <button
                            class="w-full py-2.5 bg-slate-950 hover:bg-slate-800 border border-slate-800 text-slate-400 hover:text-white text-xs font-bold rounded-xl transition-all text-center">
                            ⏳ Jadwalkan Pesan Nanti
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </main>
@endsection
