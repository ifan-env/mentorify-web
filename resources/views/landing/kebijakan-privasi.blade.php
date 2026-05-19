@extends('layouts.company')

@section('title', 'Kebijakan Privasi | Mentorify')

@section('styles')
<style>
    .legal-hero {
        background: var(--surface); border-bottom: 1px solid var(--border);
        padding: 60px 0 40px;
    }
    .legal-hero-eyebrow {
        font-size: 12px; font-weight: 700; letter-spacing: 0.1em;
        text-transform: uppercase; color: var(--accent); margin-bottom: 12px;
    }
    .legal-hero h1 {
        font-size: clamp(28px, 4vw, 42px); font-weight: 800;
        letter-spacing: -0.03em; margin-bottom: 12px;
    }
    .legal-hero p { font-size: 15px; color: var(--text-muted); }

    .legal-body {
        display: grid; grid-template-columns: 240px 1fr;
        gap: 48px; padding: 56px 0 80px; align-items: start;
    }

    /* SIDEBAR TOC */
    .toc {
        position: sticky; top: 80px;
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 14px; padding: 20px;
    }
    .toc-title { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 14px; }
    .toc a {
        display: block; font-size: 13px; color: var(--text-muted);
        padding: 7px 10px; border-radius: 8px;
        transition: all 0.15s; margin-bottom: 2px;
    }
    .toc a:hover, .toc a.active { color: var(--accent); background: var(--accent-light); font-weight: 600; }

    /* CONTENT */
    .legal-content h2 {
        font-size: 20px; font-weight: 800; letter-spacing: -0.02em;
        margin-top: 48px; margin-bottom: 14px;
        padding-top: 48px; border-top: 1px solid var(--border);
    }
    .legal-content h2:first-child { margin-top: 0; padding-top: 0; border-top: none; }
    .legal-content p { font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 16px; }
    .legal-content ul { padding-left: 20px; margin-bottom: 16px; }
    .legal-content ul li { font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 8px; }
    .legal-content strong { color: var(--text); font-weight: 600; }
    .info-box {
        background: var(--accent-light); border: 1px solid rgba(176,136,222,0.25);
        border-radius: 12px; padding: 16px 20px; margin-bottom: 24px;
        font-size: 14px; color: var(--text-muted); line-height: 1.7;
    }
    .info-box strong { color: var(--accent-dark); }

    @media (max-width: 900px) {
        .legal-body { grid-template-columns: 1fr; }
        .toc { position: static; }
    }
</style>
@endsection

@section('content')

<div class="legal-hero">
    <div class="container">
        <p class="legal-hero-eyebrow">Mentorify</p>
        <h1>Kebijakan Privasi</h1>
        <p>Terakhir diperbarui: 1 Mei 2026</p>
    </div>
</div>

<div class="container">
    <div class="legal-body">

        {{-- SIDEBAR --}}
        <aside class="toc">
            <p class="toc-title">Daftar Isi</p>
            <a href="#pendahuluan" class="active">1. Pendahuluan</a>
            <a href="#data-dikumpulkan">2. Data yang Dikumpulkan</a>
            <a href="#penggunaan-data">3. Penggunaan Data</a>
            <a href="#berbagi-data">4. Berbagi Data</a>
            <a href="#cookie">5. Cookie & Pelacakan</a>
            <a href="#keamanan">6. Keamanan Data</a>
            <a href="#hak-pengguna">7. Hak Pengguna</a>
            <a href="#penyimpanan">8. Penyimpanan Data</a>
            <a href="#perubahan">9. Perubahan Kebijakan</a>
            <a href="#kontak">10. Kontak</a>
        </aside>

        {{-- CONTENT --}}
        <div class="legal-content">

            <div class="info-box">
                <strong>Ringkasan singkat:</strong> Mentorify mengumpulkan data yang diperlukan untuk menjalankan layanan. Kami tidak menjual data pribadi kamu kepada pihak ketiga untuk tujuan iklan.
            </div>

            <h2 id="pendahuluan">1. Pendahuluan</h2>
            <p>Mentorify ("kami", "platform") berkomitmen untuk melindungi privasi pengguna. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi informasi pribadi kamu saat menggunakan layanan Mentorify.</p>
            <p>Dengan mendaftar dan menggunakan Mentorify, kamu menyetujui pengumpulan dan penggunaan data sebagaimana dijelaskan dalam kebijakan ini. Jika kamu tidak setuju, harap tidak menggunakan platform kami.</p>

            <h2 id="data-dikumpulkan">2. Data yang Dikumpulkan</h2>
            <p>Kami mengumpulkan beberapa jenis informasi dalam rangka menyediakan dan meningkatkan layanan:</p>
            <ul>
                <li><strong>Data Akun:</strong> Nama lengkap, alamat email, foto profil, dan kata sandi (tersimpan dalam bentuk terenkripsi).</li>
                <li><strong>Data Profil Pengajar:</strong> CV, riwayat pendidikan, pengalaman kerja, keahlian, sertifikasi, dan foto profil.</li>
                <li><strong>Data Transaksi:</strong> Riwayat pembayaran, informasi dompet, dan detail sesi yang dipesan.</li>
                <li><strong>Data Penggunaan:</strong> Halaman yang dikunjungi, waktu akses, browser, dan perangkat yang digunakan.</li>
                <li><strong>Data Komunikasi:</strong> Pesan yang dikirim antar pengguna dalam platform dan komunikasi dengan tim dukungan kami.</li>
            </ul>

            <h2 id="penggunaan-data">3. Penggunaan Data</h2>
            <p>Data yang kami kumpulkan digunakan untuk:</p>
            <ul>
                <li>Menyediakan, mengelola, dan meningkatkan layanan Mentorify.</li>
                <li>Mencocokkan pelajar dengan pengajar yang sesuai.</li>
                <li>Memproses pembayaran dan transaksi dalam platform.</li>
                <li>Mengirimkan notifikasi penting terkait akun dan sesi.</li>
                <li>Mencegah penipuan, penyalahgunaan, dan aktivitas yang melanggar ketentuan layanan.</li>
                <li>Menganalisis tren penggunaan untuk meningkatkan pengalaman pengguna.</li>
            </ul>

            <h2 id="berbagi-data">4. Berbagi Data</h2>
            <p>Kami <strong>tidak menjual</strong> data pribadi kamu. Kami hanya berbagi data dalam situasi berikut:</p>
            <ul>
                <li><strong>Antar Pengguna:</strong> Profil pengajar (nama, foto, keahlian, ulasan) ditampilkan kepada pelajar sebagai bagian dari layanan.</li>
                <li><strong>Mitra Pembayaran:</strong> Data transaksi dibagikan kepada penyedia layanan pembayaran untuk memproses transaksi.</li>
                <li><strong>Kewajiban Hukum:</strong> Kami dapat mengungkapkan data jika diwajibkan oleh hukum atau perintah pengadilan yang sah.</li>
                <li><strong>Perlindungan Keamanan:</strong> Kami dapat berbagi data untuk mencegah penipuan atau melindungi hak dan keselamatan pengguna.</li>
            </ul>

            <h2 id="cookie">5. Cookie & Pelacakan</h2>
            <p>Kami menggunakan cookie dan teknologi pelacakan serupa untuk:</p>
            <ul>
                <li>Menjaga sesi login kamu tetap aktif.</li>
                <li>Mengingat preferensi dan pengaturan kamu.</li>
                <li>Menganalisis penggunaan platform melalui layanan analitik (contoh: Google Analytics).</li>
            </ul>
            <p>Kamu dapat mengatur preferensi cookie melalui pengaturan browser. Namun, menonaktifkan cookie tertentu dapat mempengaruhi fungsi platform.</p>

            <h2 id="keamanan">6. Keamanan Data</h2>
            <p>Kami menerapkan langkah-langkah teknis dan organisasional untuk melindungi data kamu, termasuk enkripsi data saat transit (HTTPS/TLS), kata sandi tersimpan dalam hash bcrypt, dan kontrol akses berbasis peran untuk data internal.</p>
            <p>Namun, tidak ada sistem yang 100% aman. Jika kamu mencurigai akun kamu telah dikompromikan, segera hubungi kami dan ganti kata sandi.</p>

            <h2 id="hak-pengguna">7. Hak Pengguna</h2>
            <p>Kamu memiliki hak atas data pribadimu, termasuk:</p>
            <ul>
                <li><strong>Akses:</strong> Meminta salinan data pribadi yang kami simpan tentang kamu.</li>
                <li><strong>Koreksi:</strong> Memperbarui data yang tidak akurat melalui pengaturan akun.</li>
                <li><strong>Penghapusan:</strong> Meminta penghapusan akun dan data kamu (beberapa data mungkin dipertahankan untuk kewajiban hukum).</li>
                <li><strong>Pembatasan:</strong> Membatasi cara kami memproses datamu dalam kondisi tertentu.</li>
            </ul>
            <p>Untuk menggunakan hak-hak ini, hubungi kami di <strong>privasi@mentorify.id</strong>.</p>

            <h2 id="penyimpanan">8. Penyimpanan Data</h2>
            <p>Kami menyimpan data pribadi selama akun kamu aktif atau selama diperlukan untuk menyediakan layanan. Setelah akun dihapus, kami akan menghapus atau menganonim data dalam waktu 30 hari, kecuali data yang wajib disimpan berdasarkan hukum.</p>

            <h2 id="perubahan">9. Perubahan Kebijakan</h2>
            <p>Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu. Jika ada perubahan material, kami akan memberitahu kamu melalui email atau notifikasi di platform setidaknya 7 hari sebelum perubahan berlaku. Penggunaan platform setelah tanggal berlakunya perubahan dianggap sebagai penerimaan kebijakan yang diperbarui.</p>

            <h2 id="kontak">10. Kontak</h2>
            <p>Jika kamu memiliki pertanyaan atau kekhawatiran tentang Kebijakan Privasi ini, silakan hubungi kami:</p>
            <ul>
                <li><strong>Email:</strong> privasi@mentorify.id</li>
                <li><strong>Alamat:</strong> Jakarta, Indonesia</li>
            </ul>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script>
const headings = document.querySelectorAll('.legal-content h2');
const tocLinks = document.querySelectorAll('.toc a');
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            tocLinks.forEach(a => a.classList.remove('active'));
            const active = document.querySelector(`.toc a[href="#${entry.target.id}"]`);
            if (active) active.classList.add('active');
        }
    });
}, { rootMargin: '-20% 0px -70% 0px' });
headings.forEach(h => observer.observe(h));
</script>
@endsection
