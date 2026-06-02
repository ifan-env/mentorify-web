<?php

namespace Database\Seeders;

use App\Models\Materi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MateriSeeder extends Seeder
{
    public function run(): void
    {
        $materis = [

            // ── MATEMATIKA ────────────────────────────────────────────────────
            [
                'name' => 'Matematika', 'emoji' => '🧮', 'category' => 'Matematika',
                'color_from' => '#4f46e5', 'color_to' => '#7c3aed',
                'intro' => 'Matematika adalah bahasa universal alam semesta. Dari menghitung uang kembalian hingga mendesain roket, matematika ada di balik setiap aspek kehidupan modern.',
                'description' => 'Matematika bukan sekadar tentang angka dan rumus — ia adalah cara berpikir logis dan sistematis untuk memecahkan masalah. Aljabar memberikan alat untuk memecahkan persamaan dan memahami pola. Geometri mengeksplorasi bentuk, ukuran, dan sifat ruang dari bangun datar sederhana hingga geometri non-Euclidean.

Kalkulus — yang dikembangkan Newton dan Leibniz — revolusioner dalam kemampuannya menangani perubahan dan akumulasi. Derivatif mengukur laju perubahan, sementara integral menghitung akumulasi. Kalkulus adalah jantung fisika, teknik, dan ekonomi.

Statistika dan Probabilitas mengajarkan cara membuat keputusan di bawah ketidakpastian — keterampilan sangat berharga di era big data dan AI.',
                'fun_facts' => [
                    'Angka 0 adalah salah satu penemuan terpenting dalam sejarah — tanpanya sistem bilangan modern tidak mungkin ada.',
                    'Teorema terakhir Fermat baru terbukti pada 1995, setelah 358 tahun sejak ditulis pada 1637!',
                    'Pi (π) telah dihitung hingga lebih dari 100 triliun angka desimal — dan tidak pernah berulang.',
                    'Dalam sebuah kelompok 23 orang, kemungkinan dua orang berbagi ulang tahun yang sama sudah melebihi 50%!',
                ],
                'topics' => ['Aljabar Dasar & Lanjutan', 'Geometri Euclidean', 'Trigonometri', 'Kalkulus', 'Statistika & Probabilitas', 'Matriks & Vektor', 'Logika Matematika', 'Barisan & Deret'],
            ],
            [
                'name' => 'Kalkulus', 'emoji' => '📐', 'category' => 'Matematika',
                'color_from' => '#3730a3', 'color_to' => '#6366f1',
                'intro' => 'Kalkulus adalah cabang matematika yang mempelajari perubahan berkelanjutan. Ditemukan secara independen oleh Newton dan Leibniz, kalkulus menjadi fondasi sains dan teknik modern.',
                'description' => 'Kalkulus terbagi dua cabang utama yang saling berkebalikan: Kalkulus Diferensial dan Kalkulus Integral, dihubungkan oleh Teorema Dasar Kalkulus yang elegan.

Kalkulus Diferensial mempelajari laju perubahan — derivatif atau turunan. Jika kamu ingin tahu seberapa cepat kecepatan mobil berubah (akselerasi), seberapa cepat populasi tumbuh, atau di titik mana grafik mencapai puncak tertingginya, jawabannya ada di diferensial.

Kalkulus Integral adalah kebalikannya: mengakumulasi nilai-nilai kecil menjadi keseluruhan. Menghitung luas di bawah kurva, volume benda putar, panjang busur kurva — semua ini adalah aplikasi integral.

Limit adalah konsep fundamental yang menopang keduanya: apa yang terjadi pada suatu fungsi saat variabelnya mendekati suatu nilai tertentu. Konsep limit memecahkan paradoks Zeno yang berusia lebih dari 2.000 tahun.',
                'fun_facts' => [
                    'Newton mengembangkan kalkulus untuk memecahkan masalah fisika, sementara Leibniz mengembangkannya secara independen dengan notasi yang kita gunakan hingga hari ini (∫, dx, dy).',
                    'Pertengkaran prioritas antara pengikut Newton dan Leibniz dianggap salah satu kontroversi ilmiah paling pahit dalam sejarah, memisahkan matematika Inggris dan Eropa selama lebih dari satu abad.',
                    'Integral tak tentu ∫eˣdx = eˣ + C — ini salah satu persamaan dalam matematika yang "mengalahkan kalkulus" karena fungsi eˣ adalah turunannya sendiri!',
                    'Kalkulus digunakan dalam desain jembatan, prediksi cuaca, model epidemi, animasi komputer, dan hampir setiap bidang sains dan teknik.',
                ],
                'topics' => ['Limit & Kontinuitas', 'Turunan (Diferensial)', 'Aplikasi Turunan', 'Integral Tak Tentu', 'Integral Tertentu', 'Teknik Integrasi', 'Deret Taylor & Maclaurin', 'Persamaan Diferensial Dasar'],
            ],
            [
                'name' => 'Aljabar Linear', 'emoji' => '🔢', 'category' => 'Matematika',
                'color_from' => '#1d4ed8', 'color_to' => '#4f46e5',
                'intro' => 'Aljabar Linear adalah fondasi matematika modern yang dipelajari setiap insinyur, ilmuwan data, dan pengembang AI. Vektor, matriks, dan transformasi linear membentuk bahasa komputer dan fisika modern.',
                'description' => 'Aljabar Linear mempelajari ruang vektor dan transformasi linear antar ruang tersebut. Meskipun terdengar abstrak, konsep-konsepnya sangat konkret dan memiliki aplikasi yang luar biasa luas.

Vektor dan matriks bukan hanya kumpulan angka — mereka merepresentasikan transformasi geometri: rotasi, refleksi, penskalaan, dan proyeksi. Memahami ini adalah kunci untuk grafis komputer, animasi, dan simulasi fisika.

Nilai eigen (eigenvalue) dan vektor eigen (eigenvector) adalah konsep terpenting dalam aljabar linear modern. Google PageRank — algoritma yang membuat Google menjadi mesin pencari terdominir — pada dasarnya adalah perhitungan eigenvector dari matriks raksasa.',
                'fun_facts' => [
                    'Google PageRank, algoritma yang menentukan peringkat halaman web, adalah aplikasi dari eigenvector matriks berukuran triliunan elemen.',
                    'Principal Component Analysis (PCA) yang digunakan dalam machine learning dan kompresi gambar sepenuhnya didasarkan pada dekomposisi nilai eigen.',
                    'Quantum computing beroperasi sepenuhnya dalam kerangka aljabar linear — qubit adalah vektor dalam ruang Hilbert.',
                ],
                'topics' => ['Sistem Persamaan Linear', 'Vektor & Operasi Vektor', 'Matriks & Determinan', 'Transformasi Linear', 'Ruang Vektor', 'Nilai & Vektor Eigen', 'Ortogonalitas & Proyeksi', 'Dekomposisi Matriks (SVD)'],
            ],
            [
                'name' => 'Statistika', 'emoji' => '📊', 'category' => 'Matematika',
                'color_from' => '#0891b2', 'color_to' => '#0e7490',
                'intro' => 'Statistika adalah seni membuat keputusan cerdas dari data yang tidak sempurna. Di era big data dan AI, statistika menjadi salah satu keterampilan paling berharga di dunia kerja.',
                'description' => 'Statistika dibagi menjadi dua cabang utama. Statistika Deskriptif merangkum dan menggambarkan data melalui ukuran pemusatan (mean, median, modus), ukuran penyebaran (variance, standar deviasi), dan visualisasi (histogram, box plot, scatter plot).

Statistika Inferensial memungkinkan kita membuat kesimpulan tentang populasi berdasarkan sampel. Ini adalah fondasi dari uji hipotesis, interval kepercayaan, dan regresi — alat yang digunakan dalam penelitian ilmiah, pengambilan keputusan bisnis, dan kebijakan publik.

Probabilitas adalah tulang punggung statistika — memahami ketidakpastian secara matematis. Distribusi normal (bell curve), distribusi binomial, dan Teorema Bayes adalah konsep kunci yang membuka pintu ke machine learning dan kecerdasan buatan.',
                'fun_facts' => [
                    'Polling pemilu modern dengan margin of error ±3% menggunakan sampel hanya sekitar 1.000 orang dari jutaan pemilih — inilah keajaiban statistika.',
                    'Teorema Limit Pusat menjelaskan mengapa begitu banyak fenomena alam mengikuti distribusi normal (bell curve), dari tinggi badan hingga kesalahan pengukuran.',
                    'Netflix menghemat lebih dari $1 miliar per tahun melalui algoritma rekomendasi yang didasarkan pada analisis statistika preferensi 230 juta pengguna.',
                ],
                'topics' => ['Statistika Deskriptif', 'Probabilitas Dasar', 'Distribusi Normal & Binomial', 'Pengujian Hipotesis', 'Interval Kepercayaan', 'Regresi Linear', 'Analisis Korelasi', 'Statistika Non-parametrik'],
            ],

            // ── SAINS ─────────────────────────────────────────────────────────
            [
                'name' => 'Fisika', 'emoji' => '⚛️', 'category' => 'Sains',
                'color_from' => '#0e7490', 'color_to' => '#0891b2',
                'intro' => 'Fisika adalah ilmu yang mempelajari materi, energi, dan interaksi keduanya. Dari gerak benda hingga alam semesta, fisika menjawab pertanyaan mendasar tentang bagaimana alam semesta bekerja.',
                'description' => 'Fisika merupakan fondasi dari semua ilmu pengetahuan alam. Dengan mempelajari fisika, kamu akan memahami hukum-hukum yang mengatur segala sesuatu — mulai dari gerakan planet, perilaku cahaya, hingga partikel terkecil yang membentuk materi.

Dalam fisika klasik, kita mempelajari mekanika Newton, termodinamika, elektromagnetisme, dan optik. Mekanika Newton menjelaskan mengapa benda bergerak dan bagaimana gaya bekerja. Termodinamika membahas panas dan energi, sementara elektromagnetisme menjelaskan listrik, magnet, dan gelombang elektromagnetik termasuk cahaya.

Fisika modern membuka era baru: relativitas Einstein menjelaskan ruang, waktu, dan gravitasi pada skala kosmik, sementara mekanika kuantum mengungkap sifat dasar materi pada skala terkecil.',
                'fun_facts' => [
                    'Elektron bisa mengelilingi Bumi 7,5 kali dalam satu detik karena kecepatan cahaya mencapai 300.000 km/s.',
                    'Gravitasi adalah gaya paling lemah dari empat gaya fundamental, namun mendominasi alam semesta berskala besar.',
                    'Air murni adalah isolator listrik yang baik — yang menghantarkan listrik adalah ion terlarut di dalamnya.',
                    'Efek fotolistrik yang dijelaskan Einstein — bukan relativitas — yang membuatnya memenangkan Nobel Fisika 1921.',
                ],
                'topics' => ['Mekanika Newton', 'Termodinamika', 'Elektromagnetisme', 'Optik', 'Gelombang & Bunyi', 'Fisika Modern', 'Relativitas Khusus', 'Mekanika Kuantum Dasar'],
            ],
            [
                'name' => 'Fisika Modern', 'emoji' => '🔬', 'category' => 'Sains',
                'color_from' => '#155e75', 'color_to' => '#0e7490',
                'intro' => 'Fisika Modern merevolusi cara pandang manusia tentang alam semesta. Lahir di awal abad ke-20, bidang ini mencakup teori relativitas Einstein dan mekanika kuantum yang mengubah segalanya.',
                'description' => 'Fisika Modern adalah cabang fisika yang berkembang sejak akhir abad ke-19, ketika para ilmuwan menemukan bahwa hukum Newton tidak cukup untuk menjelaskan fenomena pada skala atom dan kecepatan mendekati cahaya.

Teori Relativitas Khusus (1905) memperkenalkan konsep revolusioner: ruang dan waktu menyatu dalam "ruangwaktu", kecepatan cahaya konstan bagi semua pengamat, dan massa bisa dikonversi menjadi energi melalui E=mc².

Mekanika kuantum menggambarkan perilaku partikel pada skala subatomik. Di dunia kuantum, partikel bisa berada di banyak keadaan sekaligus (superposisi), bisa "terkait" satu sama lain walau terpisah jarak jauh (entanglement), dan lokasinya hanya bisa diprediksi secara probabilistik.',
                'fun_facts' => [
                    'Menurut relativitas khusus, waktu berjalan lebih lambat bagi orang yang bergerak mendekati kecepatan cahaya — fenomena ini disebut dilatasi waktu.',
                    'Kucing Schrödinger bisa secara bersamaan hidup DAN mati sampai seseorang membuka kotaknya.',
                    'Efek terowongan kuantum memungkinkan partikel menembus penghalang yang seharusnya tidak bisa ditembus — inilah yang membuat reaksi fusi di Matahari bisa terjadi.',
                    '1 gram materi yang dikonversi sepenuhnya menjadi energi menghasilkan setara sekitar 21,5 kiloton TNT.',
                ],
                'topics' => ['Relativitas Khusus', 'Relativitas Umum', 'Dualisme Gelombang-Partikel', 'Prinsip Ketidakpastian Heisenberg', 'Model Atom Bohr', 'Efek Fotolistrik', 'Fisika Nuklir', 'Partikel Subatomik'],
            ],
            [
                'name' => 'Kimia', 'emoji' => '🧪', 'category' => 'Sains',
                'color_from' => '#15803d', 'color_to' => '#16a34a',
                'intro' => 'Kimia adalah ilmu yang mempelajari materi, sifat-sifatnya, dan transformasinya. Semua yang ada di alam semesta — termasuk tubuhmu sendiri — adalah kimia yang sedang bekerja.',
                'description' => 'Kimia sering disebut sebagai "ilmu pusat" karena menghubungkan fisika dengan biologi dan ilmu material. Pemahaman kimia memungkinkan kita merancang obat-obatan baru, mengembangkan material canggih, dan memahami proses kehidupan di tingkat molekuler.

Kimia Anorganik mempelajari unsur dan senyawa selain senyawa karbon — termasuk logam, mineral, dan material industri. Kimia Organik berfokus pada senyawa karbon dan menjadi dasar biokimia dan farmasi. Kimia Fisika menggabungkan prinsip fisika untuk memahami fenomena kimia termasuk termodinamika dan kinetika reaksi.',
                'fun_facts' => [
                    'Tubuh manusia mengandung sekitar 7 × 10²⁷ atom — jauh lebih banyak dari jumlah bintang di alam semesta yang bisa diamati.',
                    'Air adalah satu-satunya zat alami yang ditemukan dalam ketiga wujud pada kondisi normal di permukaan Bumi.',
                    'Geosmin yang diproduksi bakteri tanah adalah penyebab bau khas tanah setelah hujan — hidung manusia bisa mendeteksinya pada konsentrasi beberapa bagian per triliun.',
                ],
                'topics' => ['Struktur Atom & Tabel Periodik', 'Ikatan Kimia', 'Stoikiometri', 'Termokimia', 'Kinetika Kimia', 'Kesetimbangan Kimia', 'Asam-Basa & pH', 'Elektrokimia', 'Kimia Organik Dasar'],
            ],
            [
                'name' => 'Kimia Organik', 'emoji' => '⚗️', 'category' => 'Sains',
                'color_from' => '#166534', 'color_to' => '#15803d',
                'intro' => 'Kimia Organik mempelajari senyawa karbon — yang merupakan dasar dari semua kehidupan. Dari obat-obatan hingga plastik, dari minyak bumi hingga protein, kimia organik ada di mana-mana.',
                'description' => 'Kimia Organik adalah cabang kimia yang mempelajari struktur, sifat, komposisi, reaksi, dan sintesis senyawa yang mengandung karbon. Karbon unik karena kemampuannya membentuk empat ikatan kovalen dan membuat rantai panjang atau cincin, menghasilkan jutaan senyawa berbeda.

Gugus fungsi adalah konsep kunci dalam kimia organik — gugus atom tertentu yang menentukan reaktivitas senyawa. Alkohol, asam karboksilat, amina, keton, dan ester adalah contoh gugus fungsi yang sangat umum dalam obat-obatan, makanan, dan bahan industri.

Stereokimia mempelajari bagaimana atom-atom tersusun dalam ruang tiga dimensi. Dua molekul yang secara kimiawi identik tetapi berbeda susunan ruangnya (enantiomer) bisa memiliki sifat yang sangat berbeda — obat yang sama bisa menjadi penyembuh atau racun tergantung mana "tangan" (chirality) yang dimilikinya.',
                'fun_facts' => [
                    'Aspirin (asam asetilsalisilat) adalah salah satu obat tertua dan paling banyak dikonsumsi di dunia — dan sintesisnya adalah contoh reaksi esterifikasi klasik dalam kimia organik.',
                    'Thalidomide adalah contoh tragis stereokimia: satu enantiomer mengobati morning sickness, sementara enantiomer cermin lainnya menyebabkan cacat lahir pada ribuan bayi.',
                    'Karbon bisa membentuk lebih dari 10 juta senyawa berbeda — lebih dari semua unsur lain digabungkan.',
                ],
                'topics' => ['Struktur & Ikatan Organik', 'Gugus Fungsi', 'Reaksi Substitusi (SN1 & SN2)', 'Reaksi Eliminasi', 'Reaksi Adisi', 'Stereokimia & Chiralitas', 'Benzena & Aromatisitas', 'Sintesis Organik Dasar', 'Biokimia Organik'],
            ],
            [
                'name' => 'Biologi', 'emoji' => '🧬', 'category' => 'Sains',
                'color_from' => '#047857', 'color_to' => '#059669',
                'intro' => 'Biologi adalah ilmu kehidupan — mempelajari semua makhluk hidup dari virus terkecil hingga ekosistem terbesar. Di era genomik dan bioteknologi, biologi menjadi kunci masa depan umat manusia.',
                'description' => 'Biologi mencakup spektrum luar biasa luas, dari molekul DNA yang panjangnya beberapa nanometer hingga ekosistem yang membentang ribuan kilometer. Inti dari semua biologi adalah teori evolusi Darwin yang menjelaskan keragaman kehidupan di Bumi sebagai hasil seleksi alam selama miliaran tahun.

Biologi Sel & Molekuler mengeksplorasi unit dasar kehidupan. Setiap sel adalah mesin biokimia yang sangat kompleks dengan ribuan reaksi kimia terjadi secara bersamaan. Revolusi CRISPR-Cas9 kini memungkinkan pengeditan gen secara presisi, membuka kemungkinan pengobatan penyakit genetik.',
                'fun_facts' => [
                    'DNA dalam satu sel manusia, jika direntangkan, panjangnya sekitar 2 meter. Gabungkan semua DNA tubuhmu dan panjangnya cukup untuk pergi-pulang ke Pluto lebih dari 17 kali!',
                    'Otak manusia memiliki sekitar 86 miliar neuron, masing-masing bisa terhubung ke puluhan ribu neuron lain — lebih kompleks dari seluruh internet.',
                    'Jamur lebih dekat kekerabatannya dengan hewan daripada dengan tumbuhan!',
                ],
                'topics' => ['Biologi Sel & Organel', 'Genetika Mendel & Modern', 'Evolusi & Seleksi Alam', 'Ekosistem & Ekologi', 'Fisiologi Manusia', 'Fotosintesis & Respirasi', 'Bioteknologi & CRISPR', 'Klasifikasi Makhluk Hidup'],
            ],
            [
                'name' => 'Anatomi Manusia', 'emoji' => '🫀', 'category' => 'Sains',
                'color_from' => '#b91c1c', 'color_to' => '#dc2626',
                'intro' => 'Anatomi Manusia mempelajari struktur tubuh manusia secara detail — dari sel, jaringan, organ, hingga sistem organ. Ilmu ini adalah fondasi dari semua profesi kesehatan dan kedokteran.',
                'description' => 'Anatomi Manusia adalah ilmu yang mempelajari struktur fisik tubuh manusia. Kata "anatomi" berasal dari bahasa Yunani yang berarti "memotong" — mencerminkan sejarah ilmu ini yang berkembang melalui diseksi.

Tubuh manusia diorganisasi dalam tingkatan hierarki: atom → molekul → sel → jaringan → organ → sistem organ → organisme. Terdapat 11 sistem organ utama dalam tubuh manusia, masing-masing dengan fungsi spesifik: sistem rangka, otot, saraf, endokrin, kardiovaskular, limfatik, pernapasan, pencernaan, kemih, reproduksi, dan integumen (kulit).

Sistem kardiovaskular adalah contoh sistem yang luar biasa: jantung memompa sekitar 5 liter darah per menit, dan total panjang pembuluh darah dalam tubuh manusia — jika direntangkan — bisa mencapai sekitar 96.000 km, lebih dari dua kali keliling Bumi.',
                'fun_facts' => [
                    'Tulang adalah organ hidup yang aktif — tubuh kamu membuat sel darah merah baru di sumsum tulang dengan kecepatan sekitar 2 juta per detik!',
                    'Otak manusia memerlukan sekitar 20% dari total energi tubuh meskipun beratnya hanya sekitar 2% dari berat tubuh.',
                    'Hati adalah organ paling multifungsi — melakukan lebih dari 500 fungsi berbeda, termasuk detoksifikasi, sintesis protein, dan produksi empedu.',
                    'Pembuluh darah dalam tubuh manusia jika direntangkan akan mencapai panjang sekitar 96.000 km — cukup untuk melingkari Bumi 2,4 kali.',
                ],
                'topics' => ['Sistem Rangka & Otot', 'Sistem Saraf & Otak', 'Sistem Kardiovaskular', 'Sistem Pernapasan', 'Sistem Pencernaan', 'Sistem Endokrin', 'Sistem Kemih', 'Histologi (Jaringan)', 'Sel & Biokimia Tubuh'],
            ],

            // ── TEKNOLOGI ─────────────────────────────────────────────────────
            [
                'name' => 'Pemrograman Web', 'emoji' => '🌐', 'category' => 'Teknologi',
                'color_from' => '#ea580c', 'color_to' => '#f97316',
                'intro' => 'Pemrograman Web adalah keterampilan membangun aplikasi dan situs yang berjalan di browser. Dari landing page sederhana hingga aplikasi e-commerce skala besar, web development adalah salah satu karier tech paling dicari.',
                'description' => 'Pemrograman Web terbagi menjadi tiga lapisan utama. HTML (HyperText Markup Language) adalah kerangka — ia mendefinisikan struktur konten halaman. CSS (Cascading Style Sheets) adalah pakaiannya — mengatur tampilan, warna, layout, dan animasi. JavaScript adalah otaknya — membuat halaman interaktif dan dinamis.

Frontend Development berfokus pada apa yang dilihat dan diinteraksikan pengguna. Framework modern seperti React, Vue.js, dan Angular memungkinkan pembangunan interface yang kompleks dengan cara yang terstruktur dan efisien.

Backend Development menangani logika server, database, dan API. Laravel (PHP), Django (Python), Express.js (Node.js), dan Spring Boot (Java) adalah framework backend populer. Database relasional (MySQL, PostgreSQL) dan non-relasional (MongoDB, Redis) menyimpan dan mengelola data.',
                'fun_facts' => [
                    'Saat ini ada lebih dari 1,9 miliar website di internet, namun hanya sekitar 200 juta yang aktif dikunjungi.',
                    'HTTP/3, versi terbaru protokol web, menggunakan QUIC (berbasis UDP) bukan TCP — yang bisa mengurangi latensi loading halaman hingga 20%.',
                    'CSS Flexbox dan Grid yang kini menjadi standar layout web baru distandarkan pada 2017 — sebelumnya developer menggunakan trik "float" yang rumit selama lebih dari 20 tahun.',
                ],
                'topics' => ['HTML5 & Semantik', 'CSS3 & Flexbox/Grid', 'JavaScript Modern (ES6+)', 'React.js / Vue.js', 'Backend dengan Laravel/Node.js', 'Database & SQL', 'RESTful API', 'Git & Version Control', 'Deployment & Hosting'],
            ],
            [
                'name' => 'Flutter & Dart', 'emoji' => '📱', 'category' => 'Teknologi',
                'color_from' => '#0284c7', 'color_to' => '#38bdf8',
                'intro' => 'Flutter adalah framework Google untuk membangun aplikasi mobile, web, dan desktop dari satu codebase menggunakan bahasa Dart. Satu kode, semua platform — itulah kekuatan Flutter.',
                'description' => 'Flutter adalah UI toolkit open-source dari Google yang memungkinkan pembuatan aplikasi yang indah dan cepat untuk mobile (iOS & Android), web, desktop (Windows, macOS, Linux), dan embedded devices — semuanya dari satu codebase.

Dart, bahasa yang digunakan Flutter, adalah bahasa yang kuat dan mudah dipelajari. Dengan sintaks mirip Java/JavaScript namun lebih modern, Dart mendukung type safety, null safety, dan compilation ke native code untuk performa yang sangat baik.

Widget adalah fondasi Flutter — segalanya adalah widget, dari tombol sederhana hingga layout kompleks. Sistem widget yang immutable membuat Flutter bisa merender UI dengan sangat efisien melalui reactive programming. Hot reload memungkinkan developer melihat perubahan kode secara instan tanpa harus restart aplikasi.',
                'fun_facts' => [
                    'Flutter tidak menggunakan komponen UI native platform — ia menggambar setiap piksel sendiri menggunakan Skia/Impeller rendering engine, sehingga UI identik di semua platform.',
                    'Aplikasi Flutter rata-rata memiliki frame rate 60fps atau 120fps (pada layar yang mendukung), menjadikannya salah satu framework mobile paling mulus.',
                    'Dart awalnya dirancang untuk menggantikan JavaScript di web — namun sekarang justru bersinar sebagai bahasa Flutter untuk mobile!',
                ],
                'topics' => ['Dart Fundamentals', 'Widget Tree & Lifecycle', 'State Management (Provider/Riverpod/Bloc)', 'Navigation & Routing', 'HTTP & API Integration', 'Local Storage & Database', 'Firebase Integration', 'Animasi & Custom Paint', 'Build & Deploy ke App Store'],
            ],
            [
                'name' => 'Python', 'emoji' => '🐍', 'category' => 'Teknologi',
                'color_from' => '#ca8a04', 'color_to' => '#eab308',
                'intro' => 'Python adalah bahasa pemrograman paling populer di dunia — elegan, mudah dibaca, dan sangat powerful. Dari skrip otomatisasi hingga machine learning dan analisis data, Python ada di mana-mana.',
                'description' => 'Python diciptakan oleh Guido van Rossum dan dirilis pada 1991. Filosofi desainnya menekankan keterbacaan kode dan sintaks yang bersih, dengan prinsip terkenal: "Readable code is better than clever code."

Python unggul di berbagai domain. Untuk data science dan analisis data, library seperti Pandas, NumPy, dan Matplotlib membuatnya pilihan utama. TensorFlow, PyTorch, dan Scikit-learn menjadikan Python raja machine learning. Django dan Flask adalah framework web Python yang digunakan oleh Instagram, Pinterest, dan banyak perusahaan besar.

Selain itu, Python sangat efektif untuk otomatisasi dan skrip — mulai dari mengotomatiskan pekerjaan berulang di komputer, scraping data web, hingga mengelola sistem Linux. Python juga semakin populer untuk pengembangan game (Pygame) dan aplikasi desktop (PyQt/Tkinter).',
                'fun_facts' => [
                    'Python dinamai bukan berdasarkan ular, melainkan dari acara komedi Inggris "Monty Python\'s Flying Circus" yang disukai penciptanya.',
                    'Python adalah bahasa pemrograman yang diajarkan paling banyak di universitas top dunia — 8 dari 10 universitas terkemuka AS menggunakannya sebagai bahasa pengantar pemrograman.',
                    'NASA, Instagram, Google, Spotify, Netflix, dan YouTube semuanya menggunakan Python secara ekstensif dalam sistem mereka.',
                    '"import antigravity" adalah easter egg Python yang jika dijalankan akan membuka komik xkcd tentang Python!',
                ],
                'topics' => ['Python Basics & Syntax', 'Data Structures (List, Dict, Set)', 'OOP di Python', 'File I/O & Exception Handling', 'Pandas & NumPy', 'Data Visualization (Matplotlib/Seaborn)', 'Web Scraping (BeautifulSoup)', 'Flask/Django Dasar', 'Machine Learning dengan Scikit-learn'],
            ],
            [
                'name' => 'Machine Learning & AI', 'emoji' => '🤖', 'category' => 'Teknologi',
                'color_from' => '#6d28d9', 'color_to' => '#7c3aed',
                'intro' => 'Machine Learning dan Artificial Intelligence adalah teknologi yang membuat komputer "belajar" dari data tanpa diprogram secara eksplisit. Revolusi AI yang sedang terjadi akan mengubah setiap industri.',
                'description' => 'Machine Learning adalah subset dari AI yang berfokus pada pengembangan algoritma yang memungkinkan komputer belajar dari data dan membuat prediksi atau keputusan tanpa diprogram secara eksplisit untuk setiap skenario.

Tiga paradigma utama ML: Supervised Learning (belajar dari data berlabel), Unsupervised Learning (menemukan pola dalam data tak berlabel), dan Reinforcement Learning (belajar melalui coba-coba dan reward).

Deep Learning, subset dari ML yang menggunakan neural network berlapis-lapis, telah merevolusi pengenalan gambar, pemrosesan bahasa alami, dan game playing. GPT, DALL-E, dan model AI modern semuanya dibangun di atas fondasi deep learning.',
                'fun_facts' => [
                    'AlphaGo dari DeepMind mengalahkan juara dunia Go Lee Sedol pada 2016 — sebuah pencapaian yang para ahli prediksi masih 10 tahun lagi dari saat itu.',
                    'Model GPT-4 dilatih dengan dataset yang ukurannya diperkirakan mencapai lebih dari 1 triliun token — setara dengan puluhan juta buku.',
                    'Face recognition AI modern mencapai akurasi 99,97% di beberapa dataset — melampaui kemampuan manusia (97,53%) dalam tugas yang sama.',
                ],
                'topics' => ['Supervised & Unsupervised Learning', 'Regresi & Klasifikasi', 'Decision Tree & Random Forest', 'Neural Networks Dasar', 'Deep Learning & CNN', 'Natural Language Processing', 'Model Evaluation & Validation', 'Python ML Stack (Scikit-learn, TensorFlow)', 'Ethics in AI'],
            ],
            [
                'name' => 'Database & SQL', 'emoji' => '🗄️', 'category' => 'Teknologi',
                'color_from' => '#0369a1', 'color_to' => '#0284c7',
                'intro' => 'Database adalah fondasi dari hampir semua aplikasi modern. SQL memungkinkan kamu berkomunikasi dengan database untuk menyimpan, mengambil, dan menganalisis data dengan efisien.',
                'description' => 'Database adalah sistem terorganisir untuk menyimpan, mengelola, dan mengambil data. Hampir setiap aplikasi — dari aplikasi mobile sederhana hingga sistem perbankan besar — menggunakan database.

SQL (Structured Query Language) adalah bahasa standar untuk berinteraksi dengan database relasional. Dengan SQL, kamu bisa membuat tabel (DDL), memanipulasi data (DML), dan mengontrol akses (DCL). Query sederhana seperti SELECT, INSERT, UPDATE, DELETE adalah fondasi yang bisa kamu pelajari dalam hitungan jam.

Database relasional seperti MySQL, PostgreSQL, dan SQL Server mengorganisir data dalam tabel yang saling berhubungan. NoSQL databases seperti MongoDB, Redis, dan Cassandra menawarkan fleksibilitas untuk data yang tidak terstruktur atau membutuhkan skalabilitas horizontal yang tinggi.',
                'fun_facts' => [
                    'MySQL, salah satu database paling populer, digunakan oleh Facebook, Twitter, YouTube, dan Wikipedia untuk mengelola miliaran baris data.',
                    'Google Spanner adalah database SQL terdistribusi yang berjalan di ratusan ribu server di seluruh dunia dan menjamin konsistensi global dengan akurasi waktu nanosecond menggunakan jam atom.',
                    'Memcached dan Redis — database in-memory — bisa memproses lebih dari 1 juta operasi read/write per detik pada hardware standar.',
                ],
                'topics' => ['Konsep Database Relasional', 'DDL (CREATE, ALTER, DROP)', 'DML (SELECT, INSERT, UPDATE, DELETE)', 'JOIN & Subquery', 'Indexing & Optimasi Query', 'Normalisasi Database', 'Stored Procedure & Trigger', 'NoSQL Database Dasar', 'Database Design & ERD'],
            ],
            [
                'name' => 'UI/UX Design', 'emoji' => '🎨', 'category' => 'Desain',
                'color_from' => '#db2777', 'color_to' => '#ec4899',
                'intro' => 'UI/UX Design adalah seni dan sains menciptakan pengalaman digital yang intuitif, indah, dan menyenangkan. Desainer UX yang baik bisa membuat perbedaan antara produk yang dicintai dan yang diabaikan.',
                'description' => 'UI (User Interface) dan UX (User Experience) sering disebutkan bersama namun berbeda. UX berfokus pada keseluruhan pengalaman pengguna — seberapa mudah, efisien, dan memuaskan menggunakan sebuah produk. UI berfokus pada tampilan visual — bagaimana elemen-elemen di layar terlihat dan berinteraksi.

Proses desain UX yang baik dimulai dengan riset pengguna: memahami siapa yang akan menggunakan produk, apa kebutuhan mereka, dan apa pain points yang ada. Dari riset ini, desainer membuat persona, user journey map, dan wireframe — blueprint kasar interface.

Prinsip desain dasar seperti Gestalt psychology, Fitts\'s Law, Hick\'s Law, dan Nielsen\'s 10 Usability Heuristics memberikan fondasi ilmiah untuk keputusan desain. Tools seperti Figma, Adobe XD, dan Sketch digunakan untuk membuat prototype yang bisa diuji dengan pengguna nyata.',
                'fun_facts' => [
                    'Studi menunjukkan bahwa 75% pengguna menilai kredibilitas sebuah perusahaan berdasarkan desain websitenya — desain buruk langsung merusak kepercayaan.',
                    'Amazon pernah menghitung bahwa setiap 100ms keterlambatan loading halaman mengurangi revenue sebesar 1% — itulah mengapa UX dan performa sangat erat kaitannya.',
                    'Nielsen Norman Group menemukan bahwa usability testing dengan hanya 5 pengguna sudah cukup untuk mengidentifikasi sekitar 85% masalah UX utama.',
                ],
                'topics' => ['Design Thinking Process', 'User Research & Persona', 'Wireframing & Prototyping', 'Figma Fundamentals', 'UI Design Principles', 'Typography & Color Theory', 'Usability Testing', 'Interaction Design', 'Design System & Component Library'],
            ],

            // ── BAHASA ───────────────────────────────────────────────────────
            [
                'name' => 'Bahasa Inggris', 'emoji' => '🇬🇧', 'category' => 'Bahasa',
                'color_from' => '#b45309', 'color_to' => '#d97706',
                'intro' => 'Bahasa Inggris adalah bahasa internasional yang membuka pintu ke pengetahuan global, peluang karier internasional, dan koneksi dengan lebih dari 1,5 miliar penutur di seluruh dunia.',
                'description' => 'Bahasa Inggris telah menjadi lingua franca — bahasa penghubung — dunia modern. Menguasainya bukan hanya tentang tata bahasa, tetapi tentang membuka akses ke pengetahuan dan peluang tanpa batas.

Reading & Comprehension memberikan akses ke jutaan buku, jurnal ilmiah, dan sumber daya online. Writing dalam bahasa Inggris mencakup email bisnis, esai akademik, dan creative writing. Speaking & Listening sering menjadi tantangan terbesar dan memerlukan latihan konsisten.',
                'fun_facts' => [
                    '"Set" adalah kata kerja bahasa Inggris dengan lebih dari 430 definisi berbeda dalam Kamus Oxford!',
                    'Bahasa Inggris meminjam kosakata dari lebih dari 350 bahasa lain.',
                    'Shakespeare menciptakan lebih dari 1.700 kata yang kita gunakan sehari-hari, termasuk "bedroom", "lonely", dan "swagger".',
                ],
                'topics' => ['Grammar Dasar & Lanjutan', 'Vocabulary Building', 'Reading Comprehension', 'Writing Skills', 'Speaking & Pronunciation', 'Listening Skills', 'IELTS/TOEFL Preparation', 'Business English'],
            ],
            [
                'name' => 'Bahasa Indonesia', 'emoji' => '🇮🇩', 'category' => 'Bahasa',
                'color_from' => '#dc2626', 'color_to' => '#ef4444',
                'intro' => 'Bahasa Indonesia adalah bahasa persatuan yang mengikat lebih dari 270 juta warga dari 700+ etnis. Menguasainya dengan baik adalah modal penting untuk sukses akademis dan profesional.',
                'description' => 'Bahasa Indonesia tidak memiliki konjugasi kata kerja berdasarkan waktu dan tidak ada perubahan bentuk berdasarkan gender — namun sistem afiksasinya (awalan, akhiran, konfiks) sangat kaya dan kompleks.

EBI (Ejaan Bahasa Indonesia) mengatur standar penulisan dan sering menjadi sumber kesalahan bahkan bagi penutur asli. Ragam bahasa Indonesia sangat kaya: dari bahasa formal hingga bahasa gaul, dan kemampuan beralih konteks adalah tanda penguasaan yang matang.',
                'fun_facts' => [
                    'Bahasa Indonesia tidak memiliki tenses — tidak perlu mengubah bentuk kata kerja untuk waktu lampau, sekarang, atau masa depan!',
                    'Bahasa Indonesia memiliki dua kata untuk "kita": "kita" (inklusif, termasuk lawan bicara) dan "kami" (eksklusif) — perbedaan yang tidak dimiliki bahasa Inggris.',
                    'Di media sosial, Bahasa Indonesia adalah salah satu bahasa dengan volume tweet terbanyak di dunia.',
                ],
                'topics' => ['Tata Bahasa & Morfologi', 'Ejaan Bahasa Indonesia (EBI)', 'Keterampilan Menulis', 'Teks Argumentasi', 'Sastra Indonesia', 'Debat & Presentasi', 'Surat Resmi', 'Analisis Wacana'],
            ],
            [
                'name' => 'Bahasa Jepang', 'emoji' => '🇯🇵', 'category' => 'Bahasa',
                'color_from' => '#be123c', 'color_to' => '#e11d48',
                'intro' => 'Bahasa Jepang membuka pintu ke budaya yang kaya, peluang bisnis dengan ekonomi terbesar ke-3 dunia, dan akses ke teknologi, anime, dan seni populer yang mendunia.',
                'description' => 'Bahasa Jepang memiliki sistem penulisan yang unik — menggunakan tiga aksara secara bersamaan: Hiragana dan Katakana (masing-masing 46 karakter silabis) serta Kanji (ribuan karakter yang diadopsi dari Tiongkok).

Bahasa Jepang memiliki tingkatan kesopanan (keigo) yang sangat kompleks — cara berbicara kepada atasan, teman, dan orang yang lebih muda sangat berbeda. Ini mencerminkan nilai-nilai budaya Jepang yang menghargai hierarki dan kesopanan.

JLPT (Japanese Language Proficiency Test) adalah sertifikasi internasional bahasa Jepang dari N5 (pemula) hingga N1 (mahir). Level N4-N3 sudah cukup untuk bekerja di lingkungan berbahasa Jepang dengan supervisi.',
                'fun_facts' => [
                    'Bahasa Jepang memiliki kata "木漏れ日" (komorebi) yang berarti "cahaya matahari yang tersaring melalui dedaunan pohon" — tidak ada padanan kata tunggal dalam bahasa lain!',
                    'Orang Jepang rata-rata menggunakan sekitar 2.000 kanji dalam kehidupan sehari-hari, meskipun Kementerian Pendidikan secara resmi menetapkan 2.136 kanji "joyo" sebagai standar.',
                    'Emoji berasal dari Jepang! Kata "emoji" berasal dari bahasa Jepang 絵 (e = gambar) + 文字 (moji = karakter).',
                ],
                'topics' => ['Hiragana & Katakana', 'Kanji Dasar (N5-N4)', 'Tata Bahasa Dasar (wa, ga, wo)', 'Percakapan Sehari-hari', 'Tingkatan Kesopanan (Keigo)', 'JLPT N5 Preparation', 'JLPT N4 Preparation', 'Membaca & Menulis', 'Budaya & Konteks Sosial'],
            ],

            // ── BISNIS ───────────────────────────────────────────────────────
            [
                'name' => 'Ekonomi', 'emoji' => '📈', 'category' => 'Bisnis',
                'color_from' => '#065f46', 'color_to' => '#047857',
                'intro' => 'Ekonomi mempelajari bagaimana individu, perusahaan, dan pemerintah membuat keputusan dalam mengalokasikan sumber daya yang terbatas untuk memenuhi kebutuhan yang tidak terbatas.',
                'description' => 'Ekonomi terbagi menjadi Mikroekonomi yang berfokus pada perilaku individu dan perusahaan, serta Makroekonomi yang melihat gambaran besar: pertumbuhan nasional, inflasi, pengangguran, dan kebijakan pemerintah.

Di era digital, ekonomi perilaku (behavioral economics) menggabungkan psikologi dengan ekonomi untuk memahami mengapa manusia sering tidak bertindak "rasional" dalam pengambilan keputusan.',
                'fun_facts' => [
                    'Adam Smith menulis "The Wealth of Nations" pada 1776 — tahun yang sama dengan Deklarasi Kemerdekaan Amerika.',
                    'Paradoks berlian-air: air jauh lebih penting namun murah, berlian tidak terlalu berguna namun mahal — ini dijelaskan oleh teori nilai marginal.',
                    'Sekitar 90% dari semua uang di dunia hanya eksis sebagai entri digital di komputer bank.',
                ],
                'topics' => ['Penawaran & Permintaan', 'Elastisitas Harga', 'Teori Konsumen & Produsen', 'Struktur Pasar', 'GDP & Pertumbuhan Ekonomi', 'Inflasi & Deflasi', 'Kebijakan Moneter & Fiskal', 'Perdagangan Internasional'],
            ],
            [
                'name' => 'Akuntansi', 'emoji' => '📒', 'category' => 'Bisnis',
                'color_from' => '#1e40af', 'color_to' => '#1d4ed8',
                'intro' => 'Akuntansi adalah "bahasa bisnis" — sistem pencatatan dan pelaporan transaksi keuangan yang memungkinkan pengambilan keputusan bisnis yang tepat.',
                'description' => 'Akuntansi menyediakan kerangka standar untuk mengkomunikasikan informasi keuangan. Persamaan dasar: Aset = Liabilitas + Ekuitas, bersama sistem double-entry (debit-kredit), adalah fondasi akuntansi modern.

Akuntansi Keuangan berfokus pada pelaporan eksternal (neraca, laba rugi, arus kas). Akuntansi Manajemen menyediakan informasi untuk keputusan internal — analisis biaya, anggaran, dan evaluasi kinerja.',
                'fun_facts' => [
                    'Sistem akuntansi double-entry dikembangkan oleh Luca Pacioli pada 1494 — dan prinsip dasarnya tidak berubah sejak saat itu!',
                    'Skandal Enron (2001) menyebabkan regulasi Sarbanes-Oxley Act yang mengubah praktik akuntansi global.',
                    'Big Four firma akuntansi mengaudit sekitar 80% dari semua perusahaan publik besar di dunia.',
                ],
                'topics' => ['Persamaan Dasar Akuntansi', 'Jurnal & Buku Besar', 'Neraca Saldo', 'Laporan Keuangan', 'Akuntansi Biaya', 'Perpajakan Dasar', 'Audit Dasar', 'Software Akuntansi'],
            ],
            [
                'name' => 'Marketing Digital', 'emoji' => '📣', 'category' => 'Bisnis',
                'color_from' => '#9a3412', 'color_to' => '#c2410c',
                'intro' => 'Marketing Digital adalah seni dan sains mempromosikan bisnis melalui saluran digital. Di era smartphone, social media, dan e-commerce, digital marketing adalah keterampilan yang sangat dicari.',
                'description' => 'Marketing Digital mencakup semua aktivitas pemasaran yang menggunakan platform digital: website, media sosial, email, mesin pencari, dan aplikasi mobile. Berbeda dengan marketing tradisional, digital marketing memungkinkan penargetan yang sangat presisi dan pengukuran hasil secara real-time.

SEO (Search Engine Optimization) adalah seni mengoptimalkan website agar muncul di halaman pertama Google. SEM (Search Engine Marketing) menggunakan iklan berbayar di mesin pencari. Social Media Marketing memanfaatkan platform seperti Instagram, TikTok, dan LinkedIn. Content Marketing membangun audiens melalui konten yang berharga dan relevan.

Data analytics adalah jantung digital marketing modern — setiap klik, tayangan, dan konversi bisa diukur dan dioptimalkan.',
                'fun_facts' => [
                    'Google memproses lebih dari 8,5 miliar pencarian per hari — dan 15% dari pencarian tersebut adalah query yang belum pernah dilihat sebelumnya oleh Google.',
                    'Email marketing memiliki ROI tertinggi dari semua saluran digital marketing — rata-rata $42 dikembalikan untuk setiap $1 yang diinvestasikan.',
                    'TikTok mencapai 1 miliar pengguna aktif hanya dalam 5 tahun — Facebook memerlukan 8 tahun untuk mencapai angka yang sama.',
                ],
                'topics' => ['SEO (Search Engine Optimization)', 'SEM & Google Ads', 'Social Media Marketing', 'Content Marketing', 'Email Marketing', 'Analytics & Data Tracking', 'Conversion Rate Optimization', 'Influencer Marketing', 'E-commerce Marketing'],
            ],

            // ── PEMROGRAMAN TAMBAHAN ──────────────────────────────────────────
            [
                'name' => 'Pemrograman', 'emoji' => '💻', 'category' => 'Teknologi',
                'color_from' => '#374151', 'color_to' => '#4b5563',
                'intro' => 'Pemrograman adalah keterampilan mendefinisikan instruksi yang dapat dipahami komputer. Di era digital ini, kemampuan coding membuka pintu ke berbagai karier menarik dan kemampuan membangun solusi inovatif.',
                'description' => 'Pemrograman adalah proses menulis instruksi yang dapat dieksekusi komputer untuk menyelesaikan tugas. Lebih dari sekadar menulis kode, pemrograman adalah tentang berpikir secara algoritmik — memecah masalah kompleks menjadi langkah-langkah kecil yang logis.

Algoritma & Struktur Data adalah fondasi pemrograman. Algoritma adalah langkah-langkah memecahkan masalah, sementara struktur data menentukan cara data disimpan dan diakses. Penguasaan keduanya membedakan programmer biasa dengan yang handal.',
                'fun_facts' => [
                    'Bug pertama komputer yang tercatat adalah benar-benar serangga — ngengat yang tersangkut di relay komputer Harvard pada 1947, ditemukan oleh Grace Hopper.',
                    'Linux — yang menjalankan lebih dari 90% server internet — dibuat oleh mahasiswa berusia 21 tahun sebagai proyek hobi pada 1991.',
                    'Seorang programmer senior rata-rata menulis 10-50 baris kode yang berfungsi per hari — bukan karena lambat, tetapi karena sebagian besar waktu dihabiskan untuk desain dan debugging.',
                ],
                'topics' => ['Algoritma & Struktur Data', 'Python Fundamentals', 'JavaScript & Web', 'OOP', 'Database & SQL', 'Git & Version Control', 'API & REST', 'Mobile Development Dasar'],
            ],
        ];

        foreach ($materis as $data) {
            Materi::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($data['name'])],
                array_merge($data, ['slug' => \Illuminate\Support\Str::slug($data['name'])])
            );
        }
    }
}
