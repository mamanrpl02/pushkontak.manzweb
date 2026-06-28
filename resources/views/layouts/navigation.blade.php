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

         <a href="{{ route('dashboard') }}"
             class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group
    {{ request()->routeIs('dashboard')
        ? 'bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/10'
        : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
             <span>📊</span> Dashboard
         </a>

         <p class="px-3 text-[10px] font-bold tracking-wider text-slate-500 uppercase pt-4 mb-2">Fitur WA</p>

         <a href="{{ route('koneksi') }}"
             class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all group
    {{ request()->routeIs('koneksi')
        ? 'bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/10'
        : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
             <span class="group-hover:scale-110 transition-transform">🔌</span>
             Koneksi WA
         </a>

         <a href="{{ route('getnumber') }}"
             class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all group
    {{ request()->routeIs('getnumber')
        ? 'bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/10'
        : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}"><span
                 class="group-hover:scale-110 transition-transform">👥</span> Ambil Nomor
         </a>

         <a href="{{ route('sendmessages') }}"
             class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all group
    {{ request()->routeIs('sendmessages')
        ? 'bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/10'
        : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}"><span
                 class="group-hover:scale-110 transition-transform">🚀</span> Kirim Pesan
         </a>

         <a href="{{ route('history') }}"
             class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all group
    {{ request()->routeIs('history')
        ? 'bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/10'
        : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}"><span
                 class="group-hover:scale-110 transition-transform">📋</span> Riwayat Pesan
         </a>

         <p class="px-3 text-[10px] font-bold tracking-wider text-slate-500 uppercase pt-4 mb-2">Akun</p>

         <a href="{{ route('subscription') }}"
             class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all group
    {{ request()->routeIs('subscription')
        ? 'bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/10'
        : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}"><span>💳</span>
             Paket & Langganan
         </a>

         @auth
             @if (auth()->user()->isSuperAdmin())
                 <a href="{{ route('users.index') }}"
                     class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all group
           {{ request()->routeIs('users.index')
               ? 'bg-gradient-to-r from-emerald-500/10 to-teal-500/5 text-emerald-400 border border-emerald-500/10'
               : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                     <span>💳</span>
                     User
                 </a>
             @endif
         @endauth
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
