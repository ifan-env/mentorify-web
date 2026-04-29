@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-2xl shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengguna
    </h1>
    <p class="text-gray-600">
        Kelola data pengguna Mentorify.
    </p>
</div>

<div class="bg-purple-100 rounded-2xl p-6">

    <div class="flex justify-between mb-6">

        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Pengguna
        </h2>

        <div class="flex gap-3">

            <!-- Search -->
            <form method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari pengguna..."
                    class="pl-10 pr-4 py-2 rounded-xl border">
            </form>

            <!-- Button -->
            <button onclick="openModal()"
                class="bg-purple-500 text-white px-4 py-2 rounded-xl">
                + Tambah
            </button>

        </div>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left table-fixed">

            <thead class="bg-purple-50 text-gray-700">
                <tr>
                    <th class="p-4 w-1/5">Nama</th>
                    <th class="p-4 w-2/5">Email</th>
                    <th class="p-4 w-1/5">Role</th>
                    <th class="p-4 w-1/5">Status</th>
                    <th class="p-4 w-1/5 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                <tr class="border-t">
                    <td class="p-4">{{ $user->name }}</td>
                    <td class="p-4">{{ $user->email }}</td>
                    <td class="p-4">{{ $user->role->name ?? '-' }}</td>

                    <td class="p-4">
                        <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm">
                            Aktif
                        </span>
                    </td>

                    <td class="p-4">
                        <div class="flex justify-center gap-2">
                            <button onclick='openEditModal(@json($user))'
                                class="px-3 py-1 bg-yellow-400 text-white rounded">
                                Edit
                            </button>


                            <form action="{{ route('admin.pengguna.destroy', $user->id) }}" method="POST">
                            <form action="{{ route('admin.pengguna.delete', $user->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="px-3 py-1 bg-red-500 text-white rounded">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-6 text-gray-400">
                        Data tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>

</div>

<!-- Modal -->
<div id="modalUser" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-[420px] p-6 shadow-xl relative">

        <button onclick="closeModal()" 
            class="absolute top-4 right-4 text-gray-400 text-xl">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-purple-500 mb-6">
            Tambah Pengguna
        </h2>

        <form method="POST" action="{{ route('admin.pengguna.store') }}" class="space-y-4">
            @csrf

            <input type="text" name="name" placeholder="Nama" class="w-full border p-2 rounded">
            <input type="email" name="email" placeholder="Email" class="w-full border p-2 rounded">
            <input type="password" name="password" placeholder="Password" class="w-full border p-2 rounded">

            <select name="role_id" class="w-full border p-2 rounded">
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>

            <button class="w-full bg-purple-500 text-white py-2 rounded">
                Simpan
            </button>

        </form>

    </div>
</div>

<!-- Modal Edit -->
<div id="modalEditUser" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-[420px] p-6 shadow-xl relative">

        <button onclick="closeEditModal()" 
            class="absolute top-4 right-4 text-gray-400 text-xl">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-purple-500 mb-6">
            Edit Pengguna
        </h2>

        <form id="formEditUser" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <input type="text" id="editName" name="name" class="w-full border p-2 rounded">
            <input type="email" id="editEmail" name="email" class="w-full border p-2 rounded">
            <input type="password" name="password" placeholder="Password baru" class="w-full border p-2 rounded">

            <select id="editRole" name="role_id" class="w-full border p-2 rounded">
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>

            <button class="w-full bg-purple-500 text-white py-2 rounded">
                Update
            </button>
        </form>

    </div>
</div>

<script>
function openModal() {
    document.getElementById('modalUser').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modalUser').classList.add('hidden');
}

// 🔥 TAMBAH INI DI SINI
function openEditModal(user) {
    const modal = document.getElementById('modalEditUser');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.getElementById('editName').value = user.name;
    document.getElementById('editEmail').value = user.email;
    document.getElementById('editRole').value = user.role_id;

    // 🔥 INI BAGIAN "ACTION DISET"
    document.getElementById('formEditUser').action = `/admin/pengguna/${user.id}`;
}

function closeEditModal() {
    const modal = document.getElementById('modalEditUser');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

@endsection