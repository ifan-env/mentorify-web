@extends('layouts.admin')

@section('content')

{{-- Header --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h1>
        <p class="text-gray-400 text-sm mt-0.5">Kelola seluruh akun pengguna Mentorify</p>
    </div>
    <div class="bg-purple-50 rounded-2xl px-6 py-3 text-center">
        <p class="text-3xl font-bold text-purple-600">{{ $users->total() }}</p>
        <p class="text-xs text-purple-400 font-medium tracking-wide uppercase mt-0.5">Total Pengguna</p>
    </div>
</div>

{{-- Main Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    {{-- Toolbar --}}
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <form method="GET" class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                <i data-lucide="search" class="w-4 h-4"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama atau email..."
                class="pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg w-64
                       focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
        </form>

        <button onclick="openModal()"
            class="flex items-center gap-2 bg-purple-600 hover:bg-purple-700 active:bg-purple-800
                   text-white text-sm font-semibold px-4 py-2 rounded-lg transition shadow-sm shadow-purple-200">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            Tambah Pengguna
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    <th class="px-6 py-3 text-left">Pengguna</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Role</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50/70 transition">
                    {{-- Name + Avatar --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-purple-100 text-purple-600 font-bold text-sm
                                        flex items-center justify-center flex-shrink-0 select-none">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-800 truncate max-w-[160px]">{{ $user->name }}</span>
                        </div>
                    </td>

                    {{-- Email --}}
                    <td class="px-6 py-4 text-gray-500 truncate max-w-[200px]">{{ $user->email }}</td>

                    {{-- Role badge --}}
                    <td class="px-6 py-4">
                        @php
                            $roleName = $user->role->name ?? '-';
                            $badgeClass = match(strtolower($roleName)) {
                                'admin'            => 'bg-red-50 text-red-500 ring-red-200',
                                'tutor'            => 'bg-blue-50 text-blue-500 ring-blue-200',
                                'user', 'student'  => 'bg-emerald-50 text-emerald-500 ring-emerald-200',
                                default            => 'bg-gray-100 text-gray-400 ring-gray-200',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 {{ $badgeClass }}">
                            {{ ucfirst($roleName) }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold
                                     bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Aktif
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick='openEditModal(@json($user))'
                                class="p-1.5 rounded-lg text-amber-500 bg-amber-50 hover:bg-amber-100 transition" title="Edit">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </button>
                            <button onclick="confirmDelete({{ $user->id }})"
                                class="p-1.5 rounded-lg text-red-500 bg-red-50 hover:bg-red-100 transition" title="Hapus">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <form id="deleteForm{{ $user->id }}"
                              action="{{ route('admin.pengguna.destroy', $user->id) }}"
                              method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-20 text-center">
                        <div class="flex flex-col items-center gap-3 text-gray-300">
                            <i data-lucide="users" class="w-14 h-14"></i>
                            <p class="text-base font-semibold text-gray-400">Tidak ada pengguna</p>
                            @if(request('search'))
                                <p class="text-sm text-gray-400">Hasil pencarian untuk "<strong>{{ request('search') }}</strong>" tidak ditemukan</p>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between px-6 py-4 border-t border-gray-100">

        {{-- Info text --}}
        <p class="text-sm text-gray-400">
            @if($users->total() > 0)
                Menampilkan
                <span class="font-semibold text-gray-600">{{ $users->firstItem() }}</span>–<span class="font-semibold text-gray-600">{{ $users->lastItem() }}</span>
                dari <span class="font-semibold text-gray-600">{{ $users->total() }}</span> pengguna
            @else
                Tidak ada data
            @endif
        </p>

        {{-- Page controls --}}
        @if($users->hasPages())
        @php
            $current = $users->currentPage();
            $last    = $users->lastPage();
            $pages   = [];
            for ($i = 1; $i <= $last; $i++) {
                if ($i === 1 || $i === $last || abs($i - $current) <= 1) {
                    $pages[] = $i;
                }
            }
            $pages = array_unique($pages);
            sort($pages);
        @endphp

        <div class="flex items-center gap-1">

            {{-- Prev button --}}
            @if($users->onFirstPage())
                <span class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-300 cursor-not-allowed">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </span>
            @else
                <a href="{{ $users->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                   class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-500
                          hover:bg-purple-50 hover:text-purple-600 transition">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </a>
            @endif

            {{-- Page numbers --}}
            @php $prev = null; @endphp
            @foreach($pages as $page)
                @if($prev !== null && $page - $prev > 1)
                    <span class="w-9 h-9 flex items-center justify-center text-sm text-gray-400 select-none">…</span>
                @endif

                @if($page === $current)
                    <span class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-bold
                                 bg-purple-600 text-white shadow-sm shadow-purple-300">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $users->url($page) }}&{{ http_build_query(request()->except('page')) }}"
                       class="w-9 h-9 flex items-center justify-center rounded-lg text-sm text-gray-600
                              hover:bg-purple-50 hover:text-purple-600 transition">
                        {{ $page }}
                    </a>
                @endif

                @php $prev = $page; @endphp
            @endforeach

            {{-- Next button --}}
            @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                   class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-500
                          hover:bg-purple-50 hover:text-purple-600 transition">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            @else
                <span class="w-9 h-9 flex items-center justify-center rounded-lg text-gray-300 cursor-not-allowed">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </span>
            @endif

        </div>
        @endif

    </div>
</div>


{{-- ─── Modal: Tambah Pengguna ─────────────────────────── --}}
<div id="modalUser" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 shadow-2xl">

        <div class="flex items-center justify-between px-6 pt-6 pb-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Tambah Pengguna</h2>
                <p class="text-xs text-gray-400 mt-0.5">Isi data untuk membuat akun baru</p>
            </div>
            <button onclick="closeModal()"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.pengguna.store') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Nama</label>
                <input type="text" name="name" placeholder="Nama lengkap"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Email</label>
                <input type="email" name="email" placeholder="email@contoh.com"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Password</label>
                <input type="password" name="password" placeholder="Min. 8 karakter"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Role</label>
                <select name="role_id"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm bg-white
                           focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
                    <option value="admin">Admin</option>
                    <option value="user" selected>User</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2.5 rounded-lg transition mt-2">
                Simpan Pengguna
            </button>
        </form>
    </div>
</div>


{{-- ─── Modal: Edit Pengguna ───────────────────────────── --}}
<div id="modalEditUser" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl w-full max-w-md mx-4 shadow-2xl">

        <div class="flex items-center justify-between px-6 pt-6 pb-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Edit Pengguna</h2>
                <p class="text-xs text-gray-400 mt-0.5">Perbarui data pengguna</p>
            </div>
            <button onclick="closeEditModal()"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="formEditUser" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Nama</label>
                <input type="text" id="editName" name="name"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Email</label>
                <input type="email" id="editEmail" name="email"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Password Baru <span class="font-normal text-gray-400">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" placeholder="Password baru"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Role</label>
                <select id="editRole" name="role_id"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm bg-white
                           focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition">
                    <option value="1">Admin</option>
                    <option value="2">User</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2.5 rounded-lg transition mt-2">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>


<script>
function openModal() {
    const m = document.getElementById('modalUser');
    m.classList.remove('hidden');
    m.classList.add('flex');
}
function closeModal() {
    const m = document.getElementById('modalUser');
    m.classList.add('hidden');
    m.classList.remove('flex');
}

function openEditModal(user) {
    const m = document.getElementById('modalEditUser');
    m.classList.remove('hidden');
    m.classList.add('flex');
    document.getElementById('editName').value  = user.name;
    document.getElementById('editEmail').value = user.email;
    document.getElementById('editRole').value  = user.role_id;
    document.getElementById('formEditUser').action = `/admin/pengguna/${user.id}`;
}
function closeEditModal() {
    const m = document.getElementById('modalEditUser');
    m.classList.add('hidden');
    m.classList.remove('flex');
}

// Close modal on backdrop click
['modalUser', 'modalEditUser'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
            this.classList.remove('flex');
        }
    });
});
</script>

@endsection
