@extends('layouts.app')
@section('content')
    <main class="p-4 md:p-8 bg-slate-950 min-h-screen text-slate-100 pt-20">
        <div class="max-w-7xl mx-auto space-y-6">

            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-800 pb-5">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white">Manajemen User Platform</h1>
                    <p class="text-xs text-slate-400 mt-1">Kelola data pemain JB, atur limit harian, dan konfigurasi lisensi
                        supplier.</p>
                </div>
                <button onclick="openModal('create')"
                    class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-5 py-2 rounded-xl text-sm transition-all shadow-md">
                    Tambah User
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl">
                    <span class="text-xs text-slate-400 block">Total User</span>
                    <span class="text-xl font-extrabold text-white">{{ $users->count() }}</span>
                </div>

                <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl">
                    <span class="text-xs text-emerald-400 block">Supplier</span>
                    <span class="text-xl font-extrabold text-emerald-400">
                        {{ $users->where('package_type', 'supplier')->count() }}
                    </span>
                </div>

                <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl">
                    <span class="text-xs text-cyan-400 block">Medium</span>
                    <span class="text-xl font-extrabold text-cyan-400">
                        {{ $users->where('package_type', 'medium')->count() }}
                    </span>
                </div>

                <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl">
                    <span class="text-xs text-slate-400 block">Free</span>
                    <span class="text-xl font-extrabold text-slate-300">
                        {{ $users->where('package_type', 'free')->count() }}
                    </span>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-slate-950/60 border-b border-slate-800 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                <th class="p-4">Nama / Toko</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Role</th>
                                <th class="p-4">Paket</th>
                                <th class="p-4 text-center">Limit Harian</th>
                                <th class="p-4">Masa Aktif</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-sm">

                            @forelse($users as $user)
                                <tr class="hover:bg-slate-800/30">

                                    <td class="p-4">
                                        <div class="font-semibold text-white">
                                            {{ $user->name }}
                                        </div>

                                        {{-- <small class="text-slate-500">
                                            {{ $user->id }}
                                        </small> --}}
                                    </td>

                                    <td class="p-4 text-slate-400">
                                        {{ $user->email }}
                                    </td>

                                    <td class="p-4">

                                        @if ($user->role == 'super_admin')
                                            <span class="bg-purple-500/10 text-purple-400 px-2 py-1 rounded-lg text-xs">
                                                Super Admin
                                            </span>
                                        @else
                                            <span class="bg-slate-800 text-slate-300 px-2 py-1 rounded-lg text-xs">
                                                User
                                            </span>
                                        @endif

                                    </td>

                                    <td class="p-4">

                                        <span class="uppercase">

                                            {{ $user->package_type }}

                                        </span>

                                    </td>

                                    <td class="text-center">

                                        {{ number_format($user->daily_limit) }}

                                    </td>

                                    <td>

                                        {{ $user->expired_at ? $user->expired_at->format('d M Y') : '-' }}

                                    </td>

                                    <td class="text-right">

                                        <button onclick="openModal('edit', this)" data-user='@json($user)'>

                                            Edit

                                        </button>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">

                                            @csrf
                                            @method('DELETE')

                                            <button onclick="return confirm('Hapus user?')" class="text-rose-400">

                                                Hapus

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="text-center py-10 text-slate-500">

                                        Belum ada data user

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="user-modal"
            class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm hidden flex items-center justify-center p-4">
            <div class="bg-slate-900 border border-slate-800 w-full max-w-lg rounded-3xl p-6 md:p-8 shadow-2xl relative">
                <h3 id="modal-title" class="text-xl font-bold text-white mb-6">Tambah User Baru</h3>

                <form id="form-user" method="POST" action="" class="space-y-4">

                    @csrf

                    <div id="form-method-helper"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama /
                                Nama Toko</label>
                            <input type="text" name="name" required
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Email
                                Address</label>
                            <input type="email" name="email" required
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>

                    <div id="password-field">
                        <label
                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Password</label>
                        <input type="password" name="password"
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500"
                            placeholder="••••••••">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Role
                                Sistem</label>
                            <select name="role"
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500">
                                <option value="user">User Biasa / Pelanggan</option>
                                <option value="super_admin">Super Admin (Platform)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Paket
                                Langganan</label>
                            <select name="package_type"
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500">
                                <option value="free">Free Trial</option>
                                <option value="medium">Paket Medium</option>
                                <option value="supplier">Paket Supplier (License)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Limit
                                Pesan WA / Hari</label>
                            <input type="number" name="daily_limit" default="50"
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Masa
                                Aktif Paket</label>
                            <input type="date" name="expired_at"
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-800/60 mt-6">
                        <button type="button" onclick="closeModal()"
                            class="bg-slate-950 hover:bg-slate-800 text-slate-400 px-4 py-2 rounded-xl text-sm transition-all border border-slate-800">Batal</button>
                        <button type="submit"
                            class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold px-5 py-2 rounded-xl text-sm transition-all shadow-md">Simpan
                            Data</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function openModal(type, button = null) {

            const modal = document.getElementById('user-modal');
            const form = document.getElementById('form-user');
            const title = document.getElementById('modal-title');
            const methodHelper = document.getElementById('form-method-helper');
            const passwordField = document.getElementById('password-field');

            modal.classList.remove('hidden');

            // Reset form dulu
            form.reset();

            if (type === 'create') {

                title.innerText = 'Tambah User Baru';

                form.action = "{{ route('users.store') }}";

                methodHelper.innerHTML = '';

                passwordField.classList.remove('hidden');

            } else {

                const user = JSON.parse(button.dataset.user);

                title.innerText = 'Edit User';

                form.action = `/users/${user.id}`;

                methodHelper.innerHTML =
                    '<input type="hidden" name="_method" value="PUT">';

                passwordField.classList.add('hidden');

                document.querySelector('[name=name]').value = user.name;
                document.querySelector('[name=email]').value = user.email;
                document.querySelector('[name=role]').value = user.role;
                document.querySelector('[name=package_type]').value = user.package_type;
                document.querySelector('[name=daily_limit]').value = user.daily_limit;
                document.querySelector('[name=expired_at]').value =
                    user.expired_at ? user.expired_at.substring(0, 10) : '';
            }
        }

        function closeModal() {
            document.getElementById('user-modal').classList.add('hidden');
        }

        function confirmDelete(uuid) {
            if (confirm('Lu yakin mau hapus user ini? Data device WA & antrean kirim bakal kehapus permanen.')) {
                // Logika tembak form delete laravel lu di sini
                alert('Proses Hapus UUID: ' + uuid);
            }
        }
    </script>
@endsection
