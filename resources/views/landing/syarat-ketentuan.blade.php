@extends('layouts.company')

@section('title', 'Syarat & Ketentuan | Mentorify')

@section('styles')
<style>
    .legal-hero {
        background: var(--surface); border-bottom: 1px solid var(--border);
        padding: 60px 0 40px;
    }
    .legal-hero-eyebrow { font-size: 12px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--accent); margin-bottom: 12px; }
    .legal-hero h1 { font-size: clamp(28px, 4vw, 42px); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 12px; }
    .legal-hero p { font-size: 15px; color: var(--text-muted); }

    .legal-body { display: grid; grid-template-columns: 240px 1fr; gap: 48px; padding: 56px 0 80px; align-items: start; }

    .toc { position: sticky; top: 80px; background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 20px; }
    .toc-title { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 14px; }
    .toc a { display: block; font-size: 13px; color: var(--text-muted); padding: 7px 10px; border-radius: 8px; transition: all 0.15s; margin-bottom: 2px; }
    .toc a:hover, .toc a.active { color: var(--accent); background: var(--accent-light); font-weight: 600; }

    .legal-content h2 { font-size: 20px; font-weight: 800; letter-spacing: -0.02em; margin-top: 48px; margin-bottom: 14px; padding-top: 48px; border-top: 1px solid var(--border); }
    .legal-content h2:first-child { margin-top: 0; padding-top: 0; border-top: none; }
    .legal-content p { font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 16px; }
    .legal-content ul { padding-left: 20px; margin-bottom: 16px; }
    .legal-content ul li { font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 8px; }
    .legal-content strong { color: var(--text); font-weight: 600; }
    .info-box { background: var(--accent-light); border: 1px solid rgba(176,136,222,0.25); border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; font-size: 14px; color: var(--text-muted); line-height: 1.7; }
    .info-box strong { color: var(--accent-dark); }
    .warning-box { background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.25); border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; font-size: 14px; color: #92400e; line-height: 1.7; }

    @media (max-width: 900px) { .legal-body { grid-template-columns: 1fr; } .toc { position: static; } }
</style>
@endsection

@section('content')

<div class="legal-hero">
    <div class="container">
        <p class="legal-hero-eyebrow">Mentorify</p>
        <h1>Syarat & Ketentuan</h1>
        <p>Terakhir diperbarui: 1 Mei 2026</p>
    </div>
</div>

<div class="container">
    <div class="legal-body">

        {{-- SIDEBAR --}}
        <aside class="toc">
            <p class="toc-title">Daftar Isi</p>
            <a href="#penerimaan" class="active">1. Penerimaan Syarat</a>
            <a href="#akun">2. Akun Pengguna</a>
            <a href="#layanan">3. Layanan Platform</a>
            <a href="#kewajiban-tutor">4. Kewajiban Pengajar</a>
            <a href="#kewajiban-pelajar">5. Kewajiban Pelajar</a>
            <a href="#pembayaran">6. Pembayaran & Dompet</a>
            <a href="#larangan">7. Larangan</a>
            <a href="#kekayaan">8. Kekayaan Intelektual</a>
            <a href="#tanggung-jawab">9. Batasan Tanggung Jawab</a>
            <a href="#penghentian">10. Penghentian Akun</a>
            <a href="#hukum">11. Hukum yang Berlaku</a>
            <a href="#kontak">12. Kontak</a>
        </aside>

        {{-- CONTENT --}}
        <div class="legal-content">

            <div class="info-box">
                <strong>Penting:</strong> Dengan mendaftar atau menggunakan Mentorify, kamu setuju terikat oleh syarat dan ketentuan ini. Harap baca seluruh dokumen dengan seksama.
            </div>

            <h2 id="penerimaan">1. Penerimaan Syarat</h2>
            <p>Syarat dan Ketentuan ini merupakan perjanjian yang mengikat secara hukum antara kamu ("Pengguna") dan PT Mentorify Indonesia ("Mentorify", "kami") terkait penggunaan platform Mentorify, termasuk situs web, aplikasi, dan layanan terkait.</p>
            <p>Dengan mengakses atau menggunakan platform, kamu menyatakan bahwa kamu telah berusia minimal 17 tahun atau menggunakannya di bawah pengawasan orang tua/wali yang telah memberikan persetujuan.</p>

            <h2 id="akun">2. Akun Pengguna</h2>
            <p>Untuk menggunakan fitur utama Mentorify, kamu harus membuat akun dengan informasi yang akurat dan terkini. Kamu bertanggung jawab untuk:</p>
            <ul>
                <li>Menjaga kerahasiaan kata sandi akun kamu.</li>
                <li>Semua aktivitas yang terjadi melalui akun kamu.</li>
                <li>Segera memberitahu kami jika terjadi akses tidak sah ke akun kamu.</li>
            </ul>
            <p>Satu pengguna hanya diperbolehkan memiliki satu akun. Pembuatan akun duplikat dapat menyebabkan penangguhan.</p>

            <h2 id="layanan">3. Layanan Platform</h2>
            <p>Mentorify adalah platform yang mempertemukan pelajar dengan pengajar independen. Kami menyediakan infrastruktur untuk pencarian, pemesanan sesi, komunikasi, dan pembayaran.</p>
            <p>Mentorify <strong>bukan merupakan pihak langsung</strong> dalam hubungan pengajaran antara pelajar dan pengajar. Pengajar adalah mitra independen, bukan karyawan Mentorify. Namun, kami menetapkan standar kualitas yang wajib dipenuhi semua pengajar.</p>

            <h2 id="kewajiban-tutor">4. Kewajiban Pengajar</h2>
            <p>Sebagai pengajar di Mentorify, kamu wajib:</p>
            <ul>
                <li>Memberikan informasi yang akurat dan dapat diverifikasi pada profil kamu.</li>
                <li>Memenuhi sesi yang telah disepakati dengan pelajar sesuai waktu yang dijadwalkan.</li>
                <li>Memberikan pengajaran yang berkualitas sesuai dengan keahlian yang diklaim.</li>
                <li>Menjaga komunikasi yang profesional dan sopan dengan pelajar.</li>
                <li>Tidak memindahkan transaksi keluar dari platform Mentorify.</li>
                <li>Mematuhi kebijakan pembatalan yang berlaku.</li>
            </ul>
            <p>Pelanggaran berulang terhadap kewajiban ini dapat mengakibatkan penangguhan atau penghapusan akun pengajar.</p>

            <h2 id="kewajiban-pelajar">5. Kewajiban Pelajar</h2>
            <p>Sebagai pelajar di Mentorify, kamu wajib:</p>
            <ul>
                <li>Menghadiri sesi yang telah dipesan pada waktu yang disepakati.</li>
                <li>Memberikan ulasan yang jujur dan konstruktif setelah sesi.</li>
                <li>Menghormati pengajar dan menjaga komunikasi yang baik.</li>
                <li>Tidak merekam, menyebarkan, atau menggunakan materi sesi tanpa izin pengajar.</li>
            </ul>

            <h2 id="pembayaran">6. Pembayaran & Dompet</h2>
            <p>Mentorify menggunakan sistem dompet virtual untuk memfasilitasi transaksi. Ketentuan pembayaran:</p>
            <ul>
                <li>Pembayaran dilakukan oleh pelajar sebelum sesi dikonfirmasi.</li>
                <li>Dana akan ditahan oleh sistem hingga sesi selesai, kemudian diteruskan ke pengajar.</li>
                <li>Mentorify memungut biaya platform sebesar yang tertera pada saat pendaftaran pengajar.</li>
                <li>Penarikan dana oleh pengajar dapat dilakukan minimal 7 hari kerja setelah sesi selesai.</li>
            </ul>
            <div class="warning-box">
                <strong>Kebijakan Pembatalan:</strong> Pembatalan lebih dari 24 jam sebelum sesi mendapat pengembalian dana penuh. Pembatalan kurang dari 24 jam dikenakan biaya 50%. Tidak hadir tanpa pemberitahuan tidak mendapat pengembalian dana.
            </div>

            <h2 id="larangan">7. Larangan</h2>
            <p>Pengguna dilarang melakukan hal-hal berikut di platform Mentorify:</p>
            <ul>
                <li>Menyebarkan konten yang melanggar hukum, menyesatkan, atau menyinggung SARA.</li>
                <li>Menggunakan platform untuk tujuan penipuan atau aktivitas ilegal.</li>
                <li>Melakukan transaksi di luar platform untuk menghindari biaya layanan.</li>
                <li>Mencoba mengakses sistem, server, atau data kami secara tidak sah.</li>
                <li>Membuat akun palsu atau menyamar sebagai orang lain.</li>
                <li>Menggunakan bot atau alat otomatis untuk mengakses atau mengikis data platform.</li>
            </ul>

            <h2 id="kekayaan">8. Kekayaan Intelektual</h2>
            <p>Seluruh elemen platform Mentorify — termasuk desain, kode, merek dagang, dan konten yang dibuat oleh tim kami — adalah milik Mentorify dan dilindungi hukum kekayaan intelektual Indonesia.</p>
            <p>Konten yang kamu unggah (profil, materi pengajaran) tetap menjadi milikmu. Namun, dengan mengunggahnya ke platform, kamu memberikan Mentorify lisensi non-eksklusif untuk menampilkan dan menggunakannya dalam rangka mengoperasikan layanan.</p>

            <h2 id="tanggung-jawab">9. Batasan Tanggung Jawab</h2>
            <p>Mentorify menyediakan platform sebagaimana adanya ("as is") tanpa jaminan bahwa layanan akan selalu berjalan tanpa gangguan atau bebas dari kesalahan.</p>
            <p>Sejauh diizinkan hukum, Mentorify tidak bertanggung jawab atas:</p>
            <ul>
                <li>Kerugian tidak langsung atau insidental yang timbul dari penggunaan platform.</li>
                <li>Kualitas pengajaran yang diberikan oleh pengajar independen.</li>
                <li>Gangguan layanan akibat pemeliharaan atau kondisi di luar kendali kami.</li>
            </ul>

            <h2 id="penghentian">10. Penghentian Akun</h2>
            <p>Kamu dapat menghapus akun kapan saja melalui pengaturan akun. Mentorify berhak menangguhkan atau menghapus akun yang melanggar Syarat & Ketentuan ini, dengan atau tanpa pemberitahuan sebelumnya tergantung keparahan pelanggaran.</p>
            <p>Setelah penghentian, kamu tidak lagi dapat mengakses konten atau riwayat akun kamu. Dana yang tersisa di dompet akan dikembalikan sesuai kebijakan yang berlaku.</p>

            <h2 id="hukum">11. Hukum yang Berlaku</h2>
            <p>Syarat & Ketentuan ini diatur oleh dan ditafsirkan sesuai dengan hukum Republik Indonesia. Setiap sengketa yang timbul sehubungan dengan Syarat & Ketentuan ini akan diselesaikan melalui mediasi terlebih dahulu, dan jika tidak berhasil, akan dibawa ke Pengadilan Negeri Jakarta Selatan.</p>

            <h2 id="kontak">12. Kontak</h2>
            <p>Jika kamu memiliki pertanyaan tentang Syarat & Ketentuan ini, hubungi kami:</p>
            <ul>
                <li><strong>Email:</strong> legal@mentorify.id</li>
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
