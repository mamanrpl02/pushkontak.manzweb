<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WAPush - Daftar Akun</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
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

    <!-- Background Glow -->
    <div
        class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-emerald-500/10 rounded-full blur-[100px] pointer-events-none">
    </div>

    <div
        class="absolute bottom-0 right-0 w-[300px] h-[300px] bg-cyan-500/5 rounded-full blur-[100px] pointer-events-none">
    </div>

    <!-- Card -->
    <div
        class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-2xl relative z-10 overflow-hidden">

        <!-- Glow -->
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl"></div>

        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="/"
                class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400 tracking-tight">
                WA<span class="text-white">PUSH</span>
            </a>

            <p class="text-xs text-slate-500 mt-1.5">
                Daftar sekarang dan mulai push kontak tanpa ribet 🚀
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Nama -->
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Nama
                </label>

                <input id="name"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"
                    type="text" name="name" value="{{ old('name') }}" placeholder="Abdurrahman" required
                    autofocus autocomplete="name">

                @if ($errors->get('name'))
                    <div class="text-xs text-rose-400 mt-1.5 flex items-center gap-1">
                        ⚠️ <span>{{ $errors->first('name') }}</span>
                    </div>
                @endif
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Email
                </label>

                <input id="email"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"
                    type="email" name="email" value="{{ old('email') }}" placeholder="admin@gmail.com" required
                    autocomplete="username">

                @if ($errors->get('email'))
                    <div class="text-xs text-rose-400 mt-1.5 flex items-center gap-1">
                        ⚠️ <span>{{ $errors->first('email') }}</span>
                    </div>
                @endif
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Password
                </label>

                <input id="password"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"
                    type="password" name="password" placeholder="••••••••" required autocomplete="new-password">

                @if ($errors->get('password'))
                    <div class="text-xs text-rose-400 mt-1.5 flex items-center gap-1">
                        ⚠️ <span>{{ $errors->first('password') }}</span>
                    </div>
                @endif
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation"
                    class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Konfirmasi Password
                </label>

                <input id="password_confirmation"
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"
                    type="password" name="password_confirmation" placeholder="••••••••" required
                    autocomplete="new-password">

                @if ($errors->get('password_confirmation'))
                    <div class="text-xs text-rose-400 mt-1.5 flex items-center gap-1">
                        ⚠️ <span>{{ $errors->first('password_confirmation') }}</span>
                    </div>
                @endif
            </div>

            <!-- Button -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-slate-950 font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-emerald-500/20 text-sm tracking-wide">
                    Daftar Sekarang 🚀
                </button>
            </div>

        </form>

        <!-- Login -->
        <div class="mt-6 pt-4 border-t border-slate-800/60 text-center">
            <p class="text-xs text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                    class="text-cyan-400 hover:text-cyan-300 font-medium hover:underline ml-1">
                    Masuk Sekarang
                </a>
            </p>
        </div>

    </div>

</body>

</html>
