<?php

/**
 * Perpustakaan Materi — Informatika (2 bab).
 * Konten ikut tersimpan di repository dan diimpor secara idempoten oleh
 * LibrarySeeder / php artisan library:import.
 */

return [
    'subject' => [
        'slug' => 'informatika',
        'name' => 'Informatika',
        'description' => 'Algoritma, pemrograman, jaringan, keamanan siber, dan literasi digital untuk siswa SMA/SMK.',
        'icon' => 'cpu',
        'color' => 'emerald',
        'version' => 1,
        'sort_order' => 4,
    ],
    'chapters' => [
        [
            'slug' => 'algoritma-dan-flowchart',
            'title' => 'Algoritma dan Flowchart',
            'description' => 'Memahami konsep algoritma, jenis struktur kontrol, dan cara menggambarkannya dengan flowchart.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan pengertian dan ciri algoritma.',
                    'Mengidentifikasi struktur dasar algoritma: urutan, percabangan, dan pengulangan.',
                    'Menyusun flowchart dari masalah sederhana.',
                    'Mengevaluasi algoritma berdasarkan kebenaran dan efisiensi.',
                ],
                'competencies' => [
                    'Menyusun langkah penyelesaian masalah secara sistematis.',
                    'Menggambarkan algoritma dalam bentuk flowchart dengan simbol yang tepat.',
                    'Melacak jalannya algoritma untuk menemukan kesalahan sederhana.',
                ],
                'introduction' => 'Algoritma adalah dasar dari semua program komputer. Resep masakan, petunjuk arah, dan langkah mengurus dokumen juga dapat dipandang sebagai algoritma. Sebelum menulis kode, programmer perlu merancang urutan langkah yang jelas. Bab ini membahas cara menyusun algoritma dan menggambarkannya dengan flowchart.',
                'theory' => [
                    [
                        'heading' => 'Pengertian dan Ciri Algoritma',
                        'body' => <<<'TXT'
Algoritma adalah urutan langkah logis dan terbatas yang disusun untuk menyelesaikan suatu masalah. Setiap langkah harus jelas sehingga dapat dilaksanakan dan hasilnya dapat diperiksa.

Ciri algoritma yang baik:
- Jelas dan tidak ambigu. Setiap langkah hanya memiliki satu makna.
- Memiliki masukan dan keluaran. Masukan adalah data awal, keluaran adalah hasil.
- Terbatas. Algoritma harus berhenti setelah sejumlah langkah tertentu.
- Efisien. Waktu dan memori yang dipakai wajar untuk ukuran masalah.
- Penulisan yang runtut dari langkah pertama sampai akhir.

Algoritma dapat ditulis dalam beberapa bentuk: kalimat biasa (natural language), pseudocode, atau flowchart. Pseudocode memakai perintah mirip bahasa pemrograman tanpa terikat aturan sintaks bahasa tertentu.
TXT,
                    ],
                    [
                        'heading' => 'Tiga Struktur Dasar Algoritma',
                        'body' => <<<'TXT'
Semua algoritma dapat disusun dari tiga struktur dasar berikut.

1. Runtunan (sequence). Langkah dikerjakan berurutan dari atas ke bawah. Contoh: membaca panjang dan lebar, menghitung luas, lalu menampilkan hasil.

2. Percabangan (selection). Langkah dipilih berdasarkan kondisi. Bentuk umum: jika kondisi benar, kerjakan langkah A; jika salah, kerjakan langkah B. Contoh: jika nilai lebih dari atau sama dengan 75, tampilkan "Lulus"; selain itu tampilkan "Belum lulus".

3. Pengulangan (repetition). Langkah yang sama dikerjakan beberapa kali selama kondisi terpenuhi. Contoh: menampilkan angka 1 sampai 10 dengan penghitung yang bertambah satu setiap putaran.

Kondisi percabangan dan pengulangan memakai operator pembanding seperti sama dengan, tidak sama dengan, lebih besar, lebih kecil, dan operator logika seperti DAN, ATAU, dan TIDAK.

Kesalahan umum dalam pengulangan adalah lupa mengubah variabel penghitung sehingga pengulangan tidak pernah berhenti (infinite loop).
TXT,
                    ],
                    [
                        'heading' => 'Flowchart dan Simbolnya',
                        'body' => <<<'TXT'
Flowchart adalah diagram yang menggambarkan alur algoritma dengan simbol-simbol standar.

Simbol flowchart yang umum:
- Oval atau terminator: mulai dan selesai.
- Persegi panjang: proses atau perhitungan.
- Jajar genjang: masukan atau keluaran.
- Belah ketupat: keputusan atau kondisi, memiliki jalur ya dan tidak.
- Panah: arah alur eksekusi.

Langkah membuat flowchart:
1. Tentukan masukan, proses, dan keluaran masalah.
2. Tuliskan algoritma dalam bentuk pseudocode atau kalimat.
3. Gambar terminator mulai.
4. Tambahkan simbol sesuai urutan langkah.
5. Untuk setiap kondisi, gambar belah ketupat dan beri label ya dan tidak pada jalurnya.
6. Tutup dengan terminator selesai dan periksa apakah semua jalur berakhir.

Contoh flowchart menghitung luas persegi panjang: mulai, masukkan panjang dan lebar, proses luas = panjang kali lebar, tampilkan luas, selesai. Semua langkah itu berupa runtunan tanpa percabangan.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Algoritma', 'definition' => 'Urutan langkah logis dan terbatas untuk menyelesaikan suatu masalah.'],
                    ['term' => 'Pseudocode', 'definition' => 'Penulisan algoritma dengan perintah mirip bahasa pemrograman tanpa sintaks ketat.'],
                    ['term' => 'Flowchart', 'definition' => 'Diagram alur yang memakai simbol standar untuk menggambarkan algoritma.'],
                    ['term' => 'Percabangan', 'definition' => 'Struktur algoritma yang memilih langkah berdasarkan kondisi benar atau salah.'],
                    ['term' => 'Pengulangan', 'definition' => 'Struktur algoritma yang mengerjakan langkah yang sama selama kondisi terpenuhi.'],
                ],
                'applications' => [
                    'Merancang langkah menghitung total belanja di aplikasi kasir.',
                    'Membuat alur pendaftaran akun yang memeriksa kelengkapan data.',
                    'Menyusun prosedur pengecekan suhu ruangan dengan ambang batas tertentu.',
                ],
                'examples' => [
                    [
                        'question' => 'Tuliskan algoritma untuk menentukan apakah sebuah bilangan genap atau ganjil.',
                        'answer' => <<<'TXT'
1. Mulai.
2. Masukkan bilangan n.
3. Hitung sisa = n mod 2.
4. Jika sisa sama dengan 0, tampilkan "genap".
5. Jika tidak, tampilkan "ganjil".
6. Selesai.
Langkah 4 dan 5 adalah percabangan. Operator mod menghasilkan sisa pembagian.
TXT,
                    ],
                    [
                        'question' => 'Tentukan kesalahan algoritma berikut: "Mulai, angka = 1, selama angka <= 5 tampilkan angka, selesai."',
                        'answer' => <<<'TXT'
Algoritma tidak mengubah nilai angka di dalam pengulangan sehingga kondisi angka <= 5 selalu benar dan pengulangan tidak berhenti. Perbaikan: tambahkan langkah "angka = angka + 1" setelah menampilkan angka.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menulis langkah yang ambigu sehingga sulit dilaksanakan.',
                    'Lupa mengubah variabel penghitung pada pengulangan sehingga terjadi infinite loop.',
                    'Memakai simbol belah ketupat untuk proses, bukan untuk keputusan.',
                    'Tidak memeriksa semua jalur flowchart hingga mencapai selesai.',
                ],
                'summary' => 'Algoritma adalah urutan langkah logis untuk menyelesaikan masalah. Ciri algoritma yang baik adalah jelas, memiliki masukan dan keluaran, terbatas, dan efisien. Struktur dasarnya meliputi runtunan, percabangan, dan pengulangan. Flowchart menggambarkan algoritma dengan simbol standar seperti oval, persegi panjang, jajar genjang, belah ketupat, dan panah.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Informatika SMA/SMK (Kurikulum Merdeka).',
                    'Cormen, T. H. et al. Introduction to Algorithms. MIT Press.',
                    'W3Schools. Computer Programming - Flowcharts.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Simbol flowchart yang dipakai untuk keputusan atau kondisi adalah ....',
                    'options' => ['persegi panjang', 'oval', 'belah ketupat', 'jajar genjang'],
                    'correct_answer' => '2',
                    'explanation' => 'Belah ketupat adalah simbol keputusan yang memiliki jalur ya dan tidak.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Urutan langkah yang dikerjakan dari atas ke bawah tanpa memilih jalur disebut struktur ....',
                    'options' => ['runtunan', 'percabangan', 'pengulangan', 'rekursi'],
                    'correct_answer' => '0',
                    'explanation' => 'Struktur runtunan atau sequence mengerjakan langkah secara berurutan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Simbol jajar genjang pada flowchart menyatakan ....',
                    'options' => ['mulai atau selesai', 'proses perhitungan', 'masukan atau keluaran', 'keputusan'],
                    'correct_answer' => '2',
                    'explanation' => 'Jajar genjang dipakai untuk operasi masukan (input) atau keluaran (output).',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sebuah algoritma dikatakan terbatas jika ....',
                    'options' => [
                        'memiliki banyak percabangan',
                        'berhenti setelah sejumlah langkah tertentu',
                        'menggunakan bahasa pemrograman tertentu',
                        'tidak memiliki masukan',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Algoritma harus berhenti dalam jumlah langkah tertentu agar menghasilkan keluaran.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kesalahan pada pengulangan yang tidak mengubah variabel penghitung menyebabkan ....',
                    'options' => ['syntax error', 'infinite loop', 'pembagian dengan nol', 'overflow memori'],
                    'correct_answer' => '1',
                    'explanation' => 'Jika kondisi pengulangan selalu benar dan penghitung tidak berubah, pengulangan tidak pernah berhenti (infinite loop).',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Pseudocode terikat pada aturan sintaks satu bahasa pemrograman tertentu.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Pseudocode ditulis mirip bahasa pemrograman tetapi tidak terikat aturan sintaks bahasa tertentu.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Simbol flowchart berbentuk oval atau terminator dipakai untuk menyatakan ... dan selesai.',
                    'correct_answer' => 'mulai|start|awal',
                    'explanation' => 'Oval atau terminator menandai titik mulai dan selesai algoritma.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan struktur runtunan, percabangan, dan pengulangan beserta satu contoh masing-masing.',
                    'correct_answer' => 'Runtunan mengerjakan langkah berurutan tanpa memilih, contohnya menghitung luas persegi panjang. Percabangan memilih langkah berdasarkan kondisi, contohnya menentukan lulus atau belum lulus berdasarkan nilai. Pengulangan mengerjakan langkah yang sama selama kondisi terpenuhi, contohnya menampilkan angka 1 sampai 10.',
                    'explanation' => 'Jawaban lengkap memuat definisi dan contoh yang sesuai untuk ketiga struktur dasar.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah aplikasi kasir menghitung total harga sebagai berikut: masukkan harga, masukkan jumlah, total = harga kali jumlah. Jika total lebih dari 100000, diskon 10 persen. Tuliskan algoritma atau langkah logisnya.',
                    'correct_answer' => '1. Mulai. 2. Masukkan harga dan jumlah. 3. Hitung total = harga kali jumlah. 4. Jika total > 100000, maka diskon = 0,1 kali total dan total_bayar = total - diskon. 5. Jika tidak, total_bayar = total. 6. Tampilkan total_bayar. 7. Selesai.',
                    'explanation' => 'Algoritma memuat runtunan perhitungan dan percabangan untuk kondisi total lebih dari 100000.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Rancang algoritma sederhana untuk mencari bilangan terbesar dari dua bilangan yang dimasukkan pengguna.',
                    'correct_answer' => '1. Mulai. 2. Masukkan bilangan a dan b. 3. Jika a > b, tampilkan a. 4. Jika tidak, tampilkan b. 5. Selesai.',
                    'explanation' => 'Algoritma memakai satu percabangan untuk membandingkan dua bilangan dan menampilkan yang lebih besar.',
                ],
            ],
        ],
        [
            'slug' => 'berpikir-komputasional',
            'title' => 'Berpikir Komputasional',
            'description' => 'Memahami dekomposisi, pengenalan pola, abstraksi, dan algoritma sebagai cara menyelesaikan masalah secara sistematis.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan empat fondasi berpikir komputasional.',
                    'Menerapkan dekomposisi untuk memecah masalah kompleks.',
                    'Mengenali pola dan menyusun abstraksi sederhana.',
                    'Menyelesaikan masalah sehari-hari dengan pendekatan komputasional.',
                ],
                'competencies' => [
                    'Memecah masalah besar menjadi bagian-bagian yang lebih kecil.',
                    'Menemukan kesamaan pola untuk menyusun langkah yang efisien.',
                    'Menyusun model atau abstraksi dari masalah nyata.',
                ],
                'introduction' => 'Berpikir komputasional adalah cara menyelesaikan masalah dengan meminjam konsep ilmu komputer, tanpa harus langsung menulis program. Empat fondasinya adalah dekomposisi, pengenalan pola, abstraksi, dan algoritma. Kemampuan ini berguna di pelajaran lain maupun kehidupan sehari-hari.',
                'theory' => [
                    [
                        'heading' => 'Dekomposisi dan Pengenalan Pola',
                        'body' => <<<'TXT'
Dekomposisi adalah memecah masalah besar menjadi bagian-bagian yang lebih kecil dan lebih mudah dikelola. Contoh: menyiapkan acara kelas dapat dipecah menjadi tugas dekorasi, konsumsi, undangan, dan susunan acara. Setiap bagian dapat dikerjakan oleh orang berbeda lalu digabungkan.

Pengenalan pola adalah mencari kesamaan atau keteraturan untuk memahami masalah dan menyusun solusi yang cepat. Contoh: ketika mengerjakan soal barisan bilangan, kita mencari selisih atau rasio yang tetap. Dalam kehidupan, kita mengenali pola jadwal pelajaran untuk mengatur waktu belajar.

Dekomposisi dan pengenalan pola membantu mengurangi kerumitan. Masalah yang sudah dipecah dan dikenali polanya lebih mudah diubah menjadi langkah penyelesaian.
TXT,
                    ],
                    [
                        'heading' => 'Abstraksi',
                        'body' => <<<'TXT'
Abstraksi adalah menyaring informasi penting dan mengabaikan detail yang tidak relevan untuk menyelesaikan masalah. Tujuannya membuat model yang lebih sederhana tetapi tetap mewakili masalah nyata.

Contoh: saat membuat aplikasi ojek online, kita cukup memodelkan data pengguna, lokasi jemput, lokasi tujuan, dan tarif. Warna jaket pengemudi atau merek helm tidak diperlukan untuk menghitung tarif.

Abstraksi juga dipakai pada peta. Peta menyajikan jalan dan tempat penting, tetapi tidak menggambar setiap pohon atau batu. Detail yang tidak dibutuhkan dihilangkan agar informasi utama mudah dibaca.

Abstraksi yang baik memilih variabel yang relevan, menentukan aturan hubungan antarvariabel, lalu memeriksa apakah model masih sesuai dengan masalah asli.
TXT,
                    ],
                    [
                        'heading' => 'Algoritma dan Evaluasi Solusi',
                        'body' => <<<'TXT'
Setelah masalah dipecah, pola dikenali, dan model abstraksi dibuat, langkah penyelesaian dirumuskan sebagai algoritma. Algoritma harus jelas, runtut, dan dapat diuji.

Evaluasi solusi dilakukan dengan memeriksa:
- Kebenaran: apakah hasil sesuai dengan masalah.
- Kelengkapan: apakah semua kasus sudah ditangani, termasuk kasus khusus.
- Efisiensi: apakah langkahnya wajar dan tidak berulang tanpa perlu.

Contoh penerapan pada masalah antrean kantin: dekomposisi menjadikan antrean sebagai daftar pesanan yang diambil dari depan, pengenalan pola menunjukkan urutan layanan yang sama, abstraksi mengabaikan nama siswa, dan algoritma menjadi langkah tambah pesanan di belakang lalu layani dari depan.

Berpikir komputasional tidak berhenti pada satu solusi. Bila ada solusi lain yang lebih sederhana atau cepat, kita dapat membandingkan dan memilih yang terbaik.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Berpikir komputasional', 'definition' => 'Cara menyelesaikan masalah secara sistematis dengan konsep ilmu komputer.'],
                    ['term' => 'Dekomposisi', 'definition' => 'Memecah masalah besar menjadi bagian-bagian kecil yang lebih mudah diselesaikan.'],
                    ['term' => 'Pengenalan pola', 'definition' => 'Mencari kesamaan atau keteraturan dalam data atau masalah.'],
                    ['term' => 'Abstraksi', 'definition' => 'Menyaring informasi penting dan mengabaikan detail yang tidak relevan.'],
                    ['term' => 'Algoritma', 'definition' => 'Urutan langkah logis untuk menyelesaikan masalah.'],
                ],
                'applications' => [
                    'Membagi tugas kelompok menjadi bagian yang jelas dan terukur.',
                    'Mengenali pola jadwal belajar untuk menentukan waktu istirahat.',
                    'Membuat model sederhana perhitungan biaya perjalanan.',
                ],
                'examples' => [
                    [
                        'question' => 'Terapkan dekomposisi untuk masalah "membuat situs web profil kelas".',
                        'answer' => <<<'TXT'
Situs profil kelas dapat dipecah menjadi: (1) pengumpulan data dan foto siswa, (2) perancangan tampilan halaman, (3) pembuatan halaman struktur kelas, (4) pembuatan halaman galeri kegiatan, dan (5) pengujian serta publikasi. Setiap bagian dapat dikerjakan bertahap dan digabungkan di akhir.
TXT,
                    ],
                    [
                        'question' => 'Sebutkan informasi yang perlu diabstraksi dan tidak perlu diabstraksi saat membuat aplikasi peminjaman buku perpustakaan.',
                        'answer' => <<<'TXT'
Perlu: judul buku, kode buku, nama peminjam, tanggal pinjam, tanggal kembali, status ketersediaan. Tidak perlu: warna sampul buku, nama penerbit jika tidak dipakai untuk pencarian, atau suasana ruangan perpustakaan. Abstraksi menyimpan data yang mendukung proses peminjaman.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Langsung menulis langkah tanpa memecah masalah terlebih dahulu.',
                    'Memasukkan terlalu banyak detail yang tidak relevan ke dalam model.',
                    'Menganggap satu pola selalu berlaku tanpa memeriksa kasus khusus.',
                    'Tidak menguji solusi pada contoh data yang berbeda.',
                ],
                'summary' => 'Berpikir komputasional adalah pendekatan sistematis menyelesaikan masalah melalui dekomposisi, pengenalan pola, abstraksi, dan algoritma. Dekomposisi memecah masalah, pengenalan pola mencari keteraturan, abstraksi menyaring informasi penting, dan algoritma menyusun langkah penyelesaian. Solusi perlu dievaluasi kebenaran, kelengkapan, dan efisiensinya.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Informatika SMA/SMK (Kurikulum Merdeka).',
                    'Wing, J. M. Computational Thinking. Communications of the ACM.',
                    'BBC Bitesize. Computational Thinking.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Memecah masalah besar menjadi bagian-bagian yang lebih kecil disebut ....',
                    'options' => ['abstraksi', 'dekomposisi', 'pengenalan pola', 'pengulangan'],
                    'correct_answer' => '1',
                    'explanation' => 'Dekomposisi adalah memecah masalah besar menjadi bagian-bagian yang lebih kecil dan mudah dikelola.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Menyaring informasi penting dan mengabaikan detail yang tidak relevan disebut ....',
                    'options' => ['dekomposisi', 'abstraksi', 'algoritma', 'debugging'],
                    'correct_answer' => '1',
                    'explanation' => 'Abstraksi menyaring informasi penting agar model masalah lebih sederhana.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Empat fondasi berpikir komputasional adalah ....',
                    'options' => [
                        'dekomposisi, pengenalan pola, abstraksi, algoritma',
                        'membaca, menulis, menghitung, menghafal',
                        'input, proses, output, penyimpanan',
                        'hardware, software, brainware, jaringan',
                    ],
                    'correct_answer' => '0',
                    'explanation' => 'Empat fondasi berpikir komputasional: dekomposisi, pengenalan pola, abstraksi, dan algoritma.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Peta yang hanya menampilkan jalan dan tempat penting tanpa setiap pohon adalah contoh ....',
                    'options' => ['dekomposisi', 'pengenalan pola', 'abstraksi', 'debugging'],
                    'correct_answer' => '2',
                    'explanation' => 'Peta menyaring detail yang tidak relevan, sehingga merupakan contoh abstraksi.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Langkah berikut yang termasuk pengenalan pola adalah ....',
                    'options' => [
                        'menghapus semua data yang tidak dipakai',
                        'mengamati bahwa barisan 2, 4, 6, 8 bertambah 2 setiap suku',
                        'membagi tugas kelompok menjadi beberapa bagian',
                        'menulis program tanpa menguji',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Mengamati selisih tetap pada barisan adalah pengenalan pola.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Berpikir komputasional hanya dapat dilakukan oleh orang yang bisa menulis kode program.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Berpikir komputasional adalah cara menyelesaikan masalah dan dapat dilakukan tanpa menulis kode.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Mencari kesamaan atau keteraturan dalam masalah disebut pengenalan ....',
                    'correct_answer' => 'pola|pattern',
                    'explanation' => 'Pengenalan pola adalah mencari kesamaan atau keteraturan untuk memahami masalah.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan empat fondasi berpikir komputasional dan berikan contoh singkat masing-masing.',
                    'correct_answer' => 'Dekomposisi memecah masalah, contohnya membagi tugas acara kelas. Pengenalan pola mencari keteraturan, contohnya menemukan selisih tetap pada barisan bilangan. Abstraksi menyaring informasi penting, contohnya peta hanya menampilkan jalan penting. Algoritma menyusun langkah penyelesaian, contohnya langkah menghitung total belanja.',
                    'explanation' => 'Jawaban lengkap memuat keempat fondasi beserta contoh yang sesuai.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Kamu diminta membuat jadwal belajar mingguan untuk tiga mata pelajaran. Terapkan dekomposisi dan algoritma untuk menyelesaikan tugas ini.',
                    'correct_answer' => 'Dekomposisi: tentukan daftar mata pelajaran, perkiraan waktu belajar tiap mapel, dan waktu luang harian. Algoritma: (1) daftar semua mapel dan target waktu; (2) bagi waktu luang ke dalam blok belajar; (3) tempatkan mapel prioritas pada blok yang tersedia; (4) sisakan waktu istirahat; (5) periksa total waktu tidak melebihi waktu luang; (6) tulis jadwal akhir.',
                    'explanation' => 'Jawaban baik memecah tugas menjadi bagian yang dapat dikelola lalu menyusun langkah logis.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Saat membuat aplikasi pengingat minum air, informasi apa saja yang perlu disimpan dalam model abstraksinya? Sebutkan minimal tiga.',
                    'correct_answer' => 'Informasi yang perlu disimpan antara lain nama pengguna atau ID pengguna, jadwal atau interval pengingat, jumlah air yang sudah diminum atau target harian, dan status aktif pengingat. Warna botol atau merek air tidak diperlukan.',
                    'explanation' => 'Abstraksi menyimpan data yang relevan untuk fungsi pengingat dan mengabaikan detail yang tidak memengaruhi fungsi.',
                ],
            ],
        ],
    ],
];
