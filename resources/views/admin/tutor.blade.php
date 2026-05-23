@extends('layouts.admin')

@section('content')

<!-- Header Halaman -->
<div class="bg-white rounded-2xl shadow p-6 mb-6">

    <h1 class="text-3xl font-bold text-purple-400 mb-2">
        Manajemen Pengajar
    </h1>

    <p class="text-gray-600">
        Kelola data pengajar Mentorify.
    </p>

</div>

<!-- Panel Utama -->
<div class="bg-purple-100 rounded-2xl p-6">

    <!-- Header Tabel -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-purple-600">
            Daftar Pengajar
        </h2>

        <!-- Action -->
        <div class="flex flex-col sm:flex-row gap-3">

            <!-- Tombol Tambah -->
            <button onclick="openModalTutor()"
                class="flex items-center justify-center gap-2
                       bg-purple-500 hover:bg-purple-600
                       text-white px-6 py-3 rounded-xl
                       font-semibold shadow-sm hover:shadow-md
                       transition duration-300">

                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Pengajar
            </button>

            <!-- Search -->
            <form method="GET">

                <div class="relative w-72">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari pengajar..."
                        class="w-full pl-11 pr-4 py-3 rounded-xl
                               bg-white border border-gray-200
                               shadow-sm focus:outline-none
                               focus:ring-2 focus:ring-purple-300">

                    <i data-lucide="search"
                       class="w-5 h-5 absolute left-4 top-3.5 text-gray-500">
                    </i>

                </div>

            </form>

        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden mb-6">

        <table class="w-full text-left">

            <!-- Header -->
            <thead class="bg-purple-50 text-gray-700 border-b">

                <tr>

                    <th class="p-4 font-semibold">
                        Nama
                    </th>

                    <th class="p-4 font-semibold">
                        Keahlian
                    </th>

                    <th class="p-4 font-semibold">
                        Email
                    </th>

                    <th class="p-4 font-semibold">
                        CV
                    </th>

                    <th class="p-4 font-semibold">
                        Status
                    </th>

                    <th class="p-4 font-semibold text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <!-- Body -->
            <tbody>

                @forelse($tutors as $tutor)

                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- Nama -->
                    <td class="p-4 font-medium text-gray-900">
                        {{ $tutor->user->name ?? 'Tanpa Nama' }}
                    </td>

                    <!-- Keahlian -->
                    <td class="p-4 text-gray-600">
                        {{ $tutor->title ?? '-' }}
                    </td>

                    <!-- Email -->
                    <td class="p-4 text-gray-600">
                        {{ $tutor->user->email ?? '-' }}
                    </td>

                    <!-- CV -->
                    <td class="p-4">
                        @if($tutor->cv_file)
                            <a href="{{ asset('storage/' . $tutor->cv_file) }}"
                               target="_blank"
                               class="text-purple-600 hover:text-purple-800 underline font-medium">
                                Lihat CV
                            </a>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>

                    <!-- Status -->
                    <td class="p-4">
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-sm font-semibold">
                            Pending
                        </span>
                    </td>

                    <!-- Aksi -->
                    <td class="p-4">
                        <div class="flex justify-center items-center gap-2">
                            <button type="button" onclick="openModalDetail({{ $tutor->id }})" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm transition">
                                Detail
                            </button>

                            <form action="{{ route('admin.tutor.approve', $tutor->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-sm transition">
                                    Terima
                                </button>
                            </form>

                            <form action="{{ route('admin.tutor.reject', $tutor->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm transition">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>

                <!-- Modal Detail -->
                <div id="modalDetail{{ $tutor->id }}" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[100] p-4 backdrop-blur-sm transition-opacity">
                    <div class="bg-white rounded-[24px] w-full max-w-4xl max-h-[85vh] overflow-y-auto p-[32px] shadow-2xl relative">
                        <button onclick="closeModalDetail({{ $tutor->id }})" class="absolute top-[24px] right-[24px] w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 hover:text-gray-700 transition-colors">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13 1L1 13M1 1L13 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        
                        <h2 class="text-[24px] font-bold text-[#3B4AD0] mb-[24px]">Detail Pengajuan Tutor</h2>
                        
                        <div class="flex flex-col md:flex-row gap-[24px] items-start pb-[24px] mb-[24px] border-b border-gray-100">
                            <div class="w-[100px] h-[100px] rounded-[20px] bg-purple-100 overflow-hidden flex-shrink-0 flex items-center justify-center border-4 border-white shadow-sm">
                                @if($tutor->avatar)
                                    <img src="{{ asset('storage/' . $tutor->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    <span class="text-3xl font-bold text-[#3B4AD0]">{{ substr($tutor->user->name ?? 'A', 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0"> 
                                <h3 class="text-[20px] font-bold text-gray-900 truncate">{{ $tutor->display_name ?? $tutor->user->name ?? '-' }}</h3>
                                <p class="text-[#3B4AD0] font-semibold text-[15px] mt-[4px] truncate">{{ $tutor->title ?? 'Belum ada keahlian' }}</p>
                                <p class="text-gray-500 text-[14px] mt-[4px] truncate">{{ $tutor->user->email ?? '-' }}</p>
                            </div>
                            <div class="flex flex-col gap-[12px] min-w-[140px] shrink-0">
                                <form action="{{ route('admin.tutor.approve', $tutor->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white px-[20px] py-[10px] rounded-[12px] font-medium transition-colors shadow-sm text-[14px] flex justify-center items-center gap-2">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Terima
                                    </button>
                                </form>
                                <form action="{{ route('admin.tutor.reject', $tutor->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-[20px] py-[10px] rounded-[12px] font-medium transition-colors shadow-sm text-[14px] flex justify-center items-center gap-2">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-[30px]">
                            
                            <div class="md:col-span-7 space-y-[24px] min-w-0">
                                <div>
                                    <h4 class="text-[16px] font-bold text-gray-900 mb-[12px] flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-[#3B4AD0]"></div> Tentang Pengajar
                                    </h4>
                                    <p class="text-[14px] text-gray-600 leading-relaxed bg-gray-50 p-[16px] rounded-[16px] whitespace-pre-wrap break-words break-all">{{ $tutor->bio ?? 'Belum ada deskripsi tentang pengajar ini.' }}</p>
                                </div>

                                <div>
                                    <h4 class="text-[16px] font-bold text-gray-900 mb-[12px] flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-[#3B4AD0]"></div> Pengalaman Kerja
                                    </h4>
                                    @if(is_array($tutor->experience) && count($tutor->experience) > 0)
                                        <div class="space-y-[12px]">
                                            @foreach($tutor->experience as $exp)
                                            <div class="border border-gray-100 bg-white p-[16px] rounded-[16px] shadow-sm relative overflow-hidden">
                                                <div class="absolute left-0 top-0 bottom-0 w-[4px] bg-[#3B4AD0]"></div>
                                                <h5 class="font-bold text-gray-900 text-[15px] break-words">{{ $exp['title'] ?? '-' }}</h5>
                                                <p class="text-[#3B4AD0] font-medium text-[13px] mt-[2px] break-words">{{ $exp['company'] ?? '-' }}</p>
                                                <p class="text-gray-400 text-[12px] mt-[4px]">{{ $exp['start_year'] ?? '' }} - {{ $exp['end_year'] ?? 'Sekarang' }}</p>
                                                @if(!empty($exp['description']))
                                                    <p class="text-gray-600 text-[13px] mt-[8px] whitespace-pre-wrap break-words">{{ $exp['description'] }}</p>
                                                @endif
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[14px] text-gray-400 italic">Tidak ada riwayat pengalaman.</p>
                                    @endif
                                </div>

                                <div>
                                    <h4 class="text-[16px] font-bold text-gray-900 mb-[12px] flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-[#3B4AD0]"></div> Riwayat Pendidikan
                                    </h4>
                                    @if(is_array($tutor->education) && count($tutor->education) > 0)
                                        <div class="space-y-[12px]">
                                            @foreach($tutor->education as $edu)
                                            <div class="border border-gray-100 bg-white p-[16px] rounded-[16px] shadow-sm relative overflow-hidden">
                                                <div class="absolute left-0 top-0 bottom-0 w-[4px] bg-purple-400"></div>
                                                <h5 class="font-bold text-gray-900 text-[15px] break-words">{{ $edu['institution'] ?? '-' }}</h5>
                                                <p class="text-gray-700 text-[13px] font-medium mt-[2px] break-words">{{ $edu['field'] ?? '-' }}</p>
                                                <p class="text-gray-400 text-[12px] mt-[4px]">Lulus: {{ $edu['graduation_year'] ?? '-' }}</p>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[14px] text-gray-400 italic">Tidak ada riwayat pendidikan.</p>
                                    @endif
                                </div>
                            </div>

                            <div class="md:col-span-5 space-y-[24px] min-w-0">
                                @if($tutor->cv_file)
                                <div class="bg-[#3B4AD0]/5 p-[20px] rounded-[16px] border border-[#3B4AD0]/10">
                                    <h4 class="text-[15px] font-bold text-gray-900 mb-[12px]">Dokumen Terlampir</h4>
                                    <a href="{{ asset('storage/' . $tutor->cv_file) }}" target="_blank" class="flex items-center gap-[12px] bg-white p-[12px] rounded-[12px] shadow-sm hover:shadow-md transition-shadow group overflow-hidden">
                                        <div class="w-[40px] h-[40px] shrink-0 rounded-[10px] bg-[#3B4AD0]/10 text-[#3B4AD0] flex items-center justify-center group-hover:bg-[#3B4AD0] group-hover:text-white transition-colors">
                                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-gray-900 text-[14px] group-hover:text-[#3B4AD0] transition-colors truncate">Curriculum Vitae</p>
                                            <p class="text-[12px] text-gray-500">Buka di tab baru</p>
                                        </div>
                                    </a>
                                </div>
                                @endif

                                <div>
                                    <h4 class="text-[15px] font-bold text-gray-900 mb-[12px]">Keahlian (Skills)</h4>
                                    @if(is_array($tutor->skills) && count($tutor->skills) > 0)
                                        <div class="flex flex-wrap gap-[8px]">
                                            @foreach($tutor->skills as $skill)
                                            <span class="px-[12px] py-[6px] bg-[#3B4AD0]/5 text-[#3B4AD0] border border-[#3B4AD0]/20 rounded-full text-[13px] font-semibold inline-block max-w-full truncate" title="{{ is_array($skill) ? ($skill['name'] ?? '-') : $skill }}">
                                                {{ is_array($skill) ? ($skill['name'] ?? '-') : $skill }}
                                            </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[14px] text-gray-400 italic">Belum ada keahlian.</p>
                                    @endif
                                </div>

                                <div>
                                    <h4 class="text-[15px] font-bold text-gray-900 mb-[12px]">Sertifikasi</h4>
                                    @if(is_array($tutor->certifications) && count($tutor->certifications) > 0)
                                        <div class="space-y-[10px]">
                                            @foreach($tutor->certifications as $cert)
                                            <div class="bg-gray-50 p-[12px] rounded-[12px] text-[13px] border border-gray-100">
                                                <p class="font-bold text-gray-900 break-words">{{ $cert['name'] ?? '-' }}</p>
                                                <p class="text-gray-600 mt-[2px] break-words">{{ $cert['issuer'] ?? '-' }}</p>
                                                <p class="text-gray-400 text-[11px] mt-[4px]">Tahun: {{ $cert['year'] ?? '-' }}</p>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[14px] text-gray-400 italic">Belum ada sertifikasi.</p>
                                    @endif
                                </div>

                                <div>
                                    <h4 class="text-[15px] font-bold text-gray-900 mb-[12px]">Tautan Portofolio</h4>
                                    @if(is_array($tutor->portfolio_links) && count($tutor->portfolio_links) > 0)
                                        <div class="space-y-[8px]">
                                            @foreach($tutor->portfolio_links as $link)
                                            <a href="{{ $link }}" target="_blank" class="block w-full truncate text-[#3B4AD0] hover:text-[#2e3ba3] text-[13px] font-medium bg-gray-50 p-[10px] rounded-[10px] border border-gray-100 hover:border-[#3B4AD0]/30 transition-colors" title="{{ $link }}">
                                                🔗 {{ $link }}
                                            </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[14px] text-gray-400 italic">Belum ada tautan portofolio.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @empty

                <!-- Empty State -->
                <tr>

                    <td colspan="6" class="p-10 text-center">

                        <div class="flex justify-center mb-3">

                            <i data-lucide="graduation-cap"
                               class="w-10 h-10 text-purple-300">
                            </i>

                        </div>

                        <p class="text-gray-400 text-lg font-medium">
                            Belum ada pengajuan tutor.
                        </p>

                        <p class="text-gray-300 text-sm mt-1">
                            Pengajuan pengajar akan muncul di sini.
                        </p>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6 flex justify-center">
        {{ $tutors->links() }}
    </div>

</div>

<!-- Modal Tambah -->
<div id="modalTutor"
     class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 transition-opacity">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6 relative">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-purple-500">
                Tambah Pengajar
            </h2>

            <button onclick="closeModalTutor()"
                class="text-gray-400 hover:text-red-400 text-2xl">
                ✕
            </button>

        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.tutor.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Nama -->
            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">
                    Nama
                </label>
                <input
                    type="text"
                    name="name"
                    required
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    required
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <!-- Keahlian -->
            <div class="mb-4">
                <label class="block mb-2 font-semibold text-gray-700">
                    Keahlian
                </label>
                <input
                    type="text"
                    name="keahlian"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
            </div>

            <!-- Upload CV -->
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">
                    Upload CV
                </label>
                <input
                    type="file"
                    name="cv"
                    accept=".pdf,.doc,.docx"
                    class="w-full border rounded-xl px-4 py-3">
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-purple-500 hover:bg-purple-600 text-white py-3 rounded-xl font-semibold transition">
                Simpan Pengajar
            </button>

        </form>
    </div>

</div>

<script>
function openModalTutor() {
    const modal = document.getElementById('modalTutor');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModalTutor() {
    const modal = document.getElementById('modalTutor');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openModalDetail(id) {
    const modal = document.getElementById('modalDetail' + id);
    if(modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function closeModalDetail(id) {
    const modal = document.getElementById('modalDetail' + id);
    if(modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}
</script>

@endsection