<?php

/**
 * Perpustakaan Materi — Bahasa Indonesia (2 bab).
 * Konten ikut tersimpan di repository dan diimpor secara idempoten oleh
 * LibrarySeeder / php artisan library:import.
 */

return [
    'subject' => [
        'slug' => 'bahasa-indonesia',
        'name' => 'Bahasa Indonesia',
        'description' => 'Membaca, menulis, sastra, dan keterampilan berbahasa untuk siswa SMA/SMK.',
        'icon' => 'book-open-text',
        'color' => 'sky',
        'version' => 1,
        'sort_order' => 2,
    ],
    'chapters' => [
        [
            'slug' => 'teks-argumentasi',
            'title' => 'Teks Argumentasi',
            'description' => 'Memahami struktur, ciri kebahasaan, dan cara menyusun teks argumentasi yang logis serta didukung bukti.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan tujuan dan fungsi teks argumentasi.',
                    'Mengidentifikasi struktur teks argumentasi: tesis, argumen, dan penegasan ulang.',
                    'Menggunakan konjungsi kausalitas dan kata kerja mental secara tepat.',
                    'Menyusun argumen yang logis dengan bukti dan sumber yang relevan.',
                ],
                'competencies' => [
                    'Menganalisis bagian-bagian teks argumentasi dalam bacaan.',
                    'Menilai kekuatan argumen berdasarkan bukti yang disajikan.',
                    'Menulis paragraf argumentasi yang efektif dan tidak bertele-tele.',
                ],
                'introduction' => 'Teks argumentasi sering muncul di artikel opini, kolom media, debat, dan esai ujian. Tujuannya meyakinkan pembaca agar menerima pandangan penulis. Supaya meyakinkan, penulis tidak cukup menyampaikan pendapat, tetapi harus menyusun alasan yang logis dan mendukungnya dengan data atau fakta yang relevan. Bab ini membahas struktur dan cara menulis teks argumentasi dengan runtut.',
                'theory' => [
                    [
                        'heading' => 'Pengertian dan Tujuan Teks Argumentasi',
                        'body' => <<<'TXT'
Teks argumentasi adalah teks yang berisi pendapat disertai alasan dan bukti untuk meyakinkan pembaca. Teks ini berbeda dengan teks narasi yang menceritakan peristiwa atau teks deskripsi yang menggambarkan objek. Fokus utama teks argumentasi adalah pendirian penulis terhadap suatu isu.

Tujuan teks argumentasi adalah membuat pembaca memahami, menerima, atau setidaknya mempertimbangkan pandangan penulis. Karena itu, penulis perlu memilih isu yang jelas, menyampaikan pendirian secara tegas, lalu menunjukkan alasan yang masuk akal.

Teks argumentasi yang baik bersifat objektif dan jujur. Penulis menyebutkan bukti yang mendukung, termasuk data yang mungkin melemahkan argumennya, lalu menjelaskan mengapa kesimpulannya tetap kuat. Sikap ini membuat tulisan lebih dipercaya daripada sekadar retorika kosong.
TXT,
                    ],
                    [
                        'heading' => 'Struktur Teks Argumentasi',
                        'body' => <<<'TXT'
Struktur umum teks argumentasi terdiri atas tiga bagian.

1. Tesis atau pendapat. Bagian ini berada di awal teks dan memuat pandangan utama penulis tentang isu yang dibahas. Contoh tesis: "Sekolah perlu membatasi penggunaan ponsel saat jam pelajaran."

2. Argumen atau alasan. Bagian ini menjelaskan mengapa tesis itu benar. Setiap argumen sebaiknya didukung bukti berupa data, hasil penelitian, pengalaman, atau contoh nyata. Argumen yang kuat biasanya disusun dari yang paling penting menuju pendukung.

3. Penegasan ulang. Bagian ini berada di akhir teks. Isinya menguatkan kembali tesis berdasarkan argumen yang sudah diuraikan, bukan mengulang kalimat tesis secara persis. Penegasan ulang dapat disertai saran atau ajakan yang sesuai.

Di luar ketiga bagian itu, penulis dapat menambahkan latar belakang singkat sebelum tesis agar pembaca memahami konteks isu. Namun bagian inti tetap tesis, argumen, dan penegasan ulang.
TXT,
                    ],
                    [
                        'heading' => 'Ciri Kebahasaan dan Cara Menyusun Argumen',
                        'body' => <<<'TXT'
Ciri kebahasaan teks argumentasi antara lain:

- Konjungsi kausalitas seperti karena, sebab, oleh karena itu, dan akibatnya untuk menunjukkan hubungan sebab-akibat.
- Konjungsi pertentangan seperti namun, tetapi, dan sebaliknya untuk membandingkan pandangan.
- Kata kerja mental seperti berpendapat, menilai, menyimpulkan, dan meyakini untuk menyatakan sikap penulis.
- Kalimat efektif yang tidak berulang dan tidak bertele-tele.
- Kata rujukan dan kata teknis yang dipakai secara konsisten.

Langkah menyusun teks argumentasi: (1) tentukan isu dan pendirian; (2) kumpulkan bukti dari sumber yang dapat diperiksa; (3) susun kerangka tesis dan argumen; (4) tulis paragraf argumen dengan pola pernyataan lalu bukti lalu penjelasan; (5) periksa kembali relevansi bukti dan kejelasan kalimat.

Kesalahan umum adalah menulis opini tanpa bukti, memakai data yang tidak relevan, atau menyerang pribadi lawan bicara. Argumen yang baik menyerang gagasan, bukan orangnya.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Teks argumentasi', 'definition' => 'Teks yang berisi pendapat disertai alasan dan bukti untuk meyakinkan pembaca.'],
                    ['term' => 'Tesis', 'definition' => 'Pernyataan pendapat utama penulis yang terdapat di awal teks argumentasi.'],
                    ['term' => 'Argumen', 'definition' => 'Alasan atau bukti yang mendukung tesis agar pembaca dapat menerima pandangan penulis.'],
                    ['term' => 'Konjungsi kausalitas', 'definition' => 'Kata penghubung yang menunjukkan hubungan sebab-akibat, misalnya karena dan oleh karena itu.'],
                    ['term' => 'Penegasan ulang', 'definition' => 'Bagian akhir teks argumentasi yang menguatkan kembali tesis berdasarkan argumen yang ada.'],
                ],
                'applications' => [
                    'Menulis surat pembaca tentang masalah lalu lintas di sekolah.',
                    'Menyusun pendapat dalam debat kelas tentang penggunaan gadget bagi pelajar.',
                    'Menulis esai opini untuk lomba atau tugas sekolah dengan data yang dapat diperiksa.',
                ],
                'examples' => [
                    [
                        'question' => 'Tentukan tesis dan argumen dari kalimat berikut: "Kantin sekolah sebaiknya menyediakan menu sehat. Karena banyak siswa makan siang di sekolah setiap hari, menu yang bergizi membantu memenuhi kebutuhan energi belajar."',
                        'answer' => <<<'TXT'
Tesis: Kantin sekolah sebaiknya menyediakan menu sehat.
Argumen: Banyak siswa makan siang di sekolah setiap hari sehingga menu bergizi membantu memenuhi kebutuhan energi belajar.
Kalimat "Karena" menjadi penanda hubungan sebab-akibat antara argumen dan tesis.
TXT,
                    ],
                    [
                        'question' => 'Perbaiki kalimat berikut agar menjadi kalimat argumentasi yang efektif: "Menurut saya, membaca buku itu penting, karena itu sangat bagus, jadi semua harus membaca."',
                        'answer' => <<<'TXT'
Kalimat tersebut terlalu berulang dan tidak spesifik. Perbaikannya: "Membaca buku penting bagi siswa karena meningkatkan pemahaman kosakata dan kemampuan menulis. Karena itu, sekolah perlu menyediakan waktu membaca setiap minggu."
Kalimat baru memuat klaim, bukti atau alasan, dan ajakan yang jelas.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menulis pendapat tanpa bukti sehingga teks hanya berisi opini subjektif.',
                    'Memakai data atau kutipan yang tidak relevan dengan tesis.',
                    'Mengulang kalimat tesis persis di bagian penegasan ulang tanpa pengembangan.',
                    'Menyerang pribadi pihak yang berbeda pendapat, bukan gagasannya.',
                ],
                'summary' => 'Teks argumentasi bertujuan meyakinkan pembaca agar menerima pandangan penulis. Strukturnya terdiri atas tesis, argumen yang didukung bukti, dan penegasan ulang. Ciri kebahasaannya meliputi konjungsi kausalitas, konjungsi pertentangan, kata kerja mental, dan kalimat efektif. Argumen yang baik bersifat logis, relevan, dan didukung sumber yang dapat diperiksa.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Bahasa Indonesia SMA/SMK (Kurikulum Merdeka).',
                    'Badan Pengembangan dan Pembinaan Bahasa. Pedoman Umum Ejaan Bahasa Indonesia.',
                    'Kamus Besar Bahasa Indonesia (KBBI) Daring. https://kbbi.kemdikbud.go.id',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Bagian teks argumentasi yang memuat pandangan utama penulis disebut ....',
                    'options' => ['orientasi', 'tesis', 'rangkuman', 'koda'],
                    'correct_answer' => '1',
                    'explanation' => 'Tesis adalah bagian awal teks argumentasi yang memuat pendapat utama penulis.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kalimat berikut yang merupakan kalimat argumentasi adalah ....',
                    'options' => [
                        'Jalan itu ramai sekali kemarin malam.',
                        'Saya rasa topik itu membosankan.',
                        'Sekolah perlu menambah jam olahraga karena kebugaran siswa memengaruhi daya konsentrasi belajar.',
                        'Mereka pergi ke perpustakaan pukul sepuluh.',
                    ],
                    'correct_answer' => '2',
                    'explanation' => 'Kalimat argumentasi memuat pendapat disertai alasan. Pilihan C memuat klaim dan alasan yang relevan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kata penghubung yang menunjukkan sebab-akibat dalam teks argumentasi adalah ....',
                    'options' => ['oleh karena itu', 'sementara itu', 'misalnya', 'selain itu'],
                    'correct_answer' => '0',
                    'explanation' => 'Oleh karena itu adalah konjungsi kausalitas yang menunjukkan akibat dari alasan sebelumnya.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Bagian penegasan ulang dalam teks argumentasi berfungsi untuk ....',
                    'options' => [
                        'memperkenalkan tokoh',
                        'menguatkan kembali tesis berdasarkan argumen',
                        'menceritakan peristiwa secara urut',
                        'menggambarkan sifat objek',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Penegasan ulang ada di bagian akhir dan menguatkan kembali tesis yang sudah didukung argumen.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Ciri teks argumentasi yang baik adalah ....',
                    'options' => [
                        'memuat opini tanpa bukti',
                        'menyerang pribadi pihak lain',
                        'memuat klaim yang didukung bukti relevan',
                        'menggunakan kalimat berulang agar panjang',
                    ],
                    'correct_answer' => '2',
                    'explanation' => 'Argumen yang baik didukung bukti relevan dan tidak menyerang pribadi.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Konjungsi "karena" termasuk konjungsi kausalitas.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Konjungsi kausalitas menunjukkan hubungan sebab-akibat, termasuk karena, sebab, dan oleh karena itu.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Bagian teks argumentasi yang berisi alasan atau bukti pendukung tesis disebut ....',
                    'correct_answer' => 'argumen|argumentasi|alasan',
                    'explanation' => 'Argumen adalah alasan atau bukti yang mendukung tesis.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan tesis dan argumen dalam teks argumentasi, lalu berikan satu contoh masing-masing.',
                    'correct_answer' => 'Tesis adalah pernyataan pendapat utama penulis yang berada di awal teks. Argumen adalah alasan atau bukti yang menjelaskan mengapa tesis benar. Contoh tesis: "Sekolah perlu membatasi penggunaan ponsel saat jam pelajaran." Contoh argumen: "Penggunaan ponsel tanpa batas mengalihkan perhatian siswa dari penjelasan guru."',
                    'explanation' => 'Jawaban lengkap memuat perbedaan fungsi tesis (pendapat utama) dan argumen (alasan atau bukti pendukung), disertai contoh yang sesuai.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah artikel menyatakan: "Perpustakaan sekolah harus buka sampai sore karena minat baca siswa meningkat, tetapi survei hanya dilakukan pada satu kelas." Nilailah kekuatan argumen artikel tersebut dan berikan saran perbaikan.',
                    'correct_answer' => 'Argumen tersebut lemah karena data survei hanya dari satu kelas sehingga belum mewakili seluruh siswa. Saran: perluas survei ke beberapa kelas atau semua jenjang, sertakan jumlah responden dan waktu survei, lalu kaitkan data dengan klaim minat baca. Data yang lebih luas akan membuat tesis lebih meyakinkan.',
                    'explanation' => 'Penilaian yang baik menyoroti keterbatasan sampel dan menyarankan bukti yang lebih representatif.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Tulis satu paragraf argumentasi singkat (3-4 kalimat) tentang pentingnya sarapan bagi siswa. Paragraf harus memuat tesis, satu argumen dengan bukti atau alasan, dan penegasan.',
                    'correct_answer' => 'Contoh: "Siswa sebaiknya membiasakan sarapan sebelum ke sekolah. Sarapan memberikan energi bagi otak sehingga konsentrasi saat belajar lebih terjaga, terutama pada jam pertama. Oleh karena itu, sekolah dapat mengingatkan siswa dan menyediakan kantin sehat pada pagi hari."',
                    'explanation' => 'Paragraf dinilai baik bila memuat klaim, alasan yang mendukung, dan penutup atau penegasan.',
                ],
            ],
        ],
        [
            'slug' => 'teks-eksposisi',
            'title' => 'Teks Eksposisi',
            'description' => 'Memahami struktur dan ciri teks eksposisi serta cara menyajikan informasi secara objektif dan padat.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan pengertian dan tujuan teks eksposisi.',
                    'Mengidentifikasi struktur teks eksposisi.',
                    'Membedakan teks eksposisi dengan teks argumentasi dan deskripsi.',
                    'Menulis teks eksposisi yang objektif dengan bahasa efektif.',
                ],
                'competencies' => [
                    'Menganalisis gagasan pokok dan gagasan pendukung dalam teks eksposisi.',
                    'Menyajikan informasi secara runtut berdasarkan fakta.',
                    'Menyusun teks eksposisi dengan struktur yang tepat.',
                ],
                'introduction' => 'Teks eksposisi dipakai untuk memaparkan informasi agar pembaca memahami suatu hal dengan jelas. Teks ini banyak dijumpai pada artikel ilmiah populer, ensiklopedia, laporan, dan penjelasan prosedur. Berbeda dengan argumentasi yang berusaha meyakinkan, eksposisi lebih menekankan penyampaian informasi secara objektif dan berbasis fakta.',
                'theory' => [
                    [
                        'heading' => 'Pengertian dan Ciri Teks Eksposisi',
                        'body' => <<<'TXT'
Teks eksposisi adalah teks yang memaparkan informasi tentang suatu topik dengan tujuan memperluas pengetahuan pembaca. Informasi disajikan secara logis, objektif, dan didukung fakta.

Ciri utama teks eksposisi:
- Berisi informasi atau pengetahuan, bukan cerita rekaan.
- Menggunakan bahasa yang denotatif atau sebenarnya.
- Memuat fakta dan data yang mendukung.
- Menyajikan gagasan pokok dan gagasan pendukung secara runtut.
- Tidak bertujuan memaksa pembaca untuk setuju.

Teks eksposisi berbeda dengan teks argumentasi. Argumentasi berusaha meyakinkan pembaca terhadap satu pendirian, sedangkan eksposisi berusaha menjelaskan informasi agar pembaca paham. Meskipun begitu, keduanya dapat memakai fakta dan struktur yang mirip.
TXT,
                    ],
                    [
                        'heading' => 'Struktur Teks Eksposisi',
                        'body' => <<<'TXT'
Struktur teks eksposisi secara umum terdiri atas:

1. Tesis atau pernyataan umum. Bagian ini memperkenalkan topik dan gagasan utama. Contoh: "Komodo adalah hewan endemik Indonesia yang hanya hidup di beberapa pulau."

2. Rangkaian argumen atau penjelasan. Bagian ini menguraikan gagasan utama dengan fakta, data, contoh, atau proses. Setiap paragraf sebaiknya memiliki satu gagasan pokok yang jelas.

3. Penegasan atau simpulan. Bagian ini menyimpulkan informasi yang sudah dipaparkan dan dapat berisi pandangan penulis berdasarkan fakta.

Variasi struktur lain adalah definisi, klasifikasi, proses, dan ilustrasi. Misalnya teks eksposisi proses menjelaskan tahapan terjadinya suatu peristiwa atau cara membuat sesuatu.

Setiap paragraf eksposisi dikembangkan dengan pola gagasan pokok di awal, lalu penjelasan pendukung. Pola ini memudahkan pembaca menangkap inti informasi.
TXT,
                    ],
                    [
                        'heading' => 'Kaidah Kebahasaan dan Cara Menulis',
                        'body' => <<<'TXT'
Kaidah kebahasaan teks eksposisi meliputi:

- Menggunakan kata teknis sesuai topik, misalnya ekosistem, fotosintesis, atau inflasi.
- Menggunakan konjungsi penjelas seperti yaitu, adalah, misalnya, dan seperti.
- Menggunakan kalimat pasif dan aktif secara wajar.
- Menghindari kata-kata emotif berlebihan yang tidak berdasarkan fakta.
- Menggunakan ejaan dan tanda baca yang benar.

Langkah menulis teks eksposisi: (1) pilih topik yang dikuasai; (2) kumpulkan fakta dari sumber tepercaya; (3) buat kerangka tesis dan penjelasan; (4) kembangkan paragraf dengan satu gagasan pokok; (5) periksa ketepatan data dan efektivitas kalimat.

Kesalahan umum adalah mencampur opini pribadi tanpa data, memakai istilah teknis tanpa penjelasan, dan menumpuk informasi dalam satu paragraf panjang.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Teks eksposisi', 'definition' => 'Teks yang memaparkan informasi atau pengetahuan secara objektif untuk memperluas pemahaman pembaca.'],
                    ['term' => 'Gagasan pokok', 'definition' => 'Inti pembahasan suatu paragraf yang biasanya dinyatakan dalam kalimat utama.'],
                    ['term' => 'Gagasan pendukung', 'definition' => 'Kalimat atau informasi yang menjelaskan dan memperkuat gagasan pokok.'],
                    ['term' => 'Kata teknis', 'definition' => 'Istilah khusus yang berkaitan dengan bidang tertentu dan dipakai secara konsisten.'],
                    ['term' => 'Denotatif', 'definition' => 'Makna sebenarnya atau makna kamus, tanpa kiasan.'],
                ],
                'applications' => [
                    'Menulis artikel majalah dinding tentang cara menghemat air di sekolah.',
                    'Menyusun laporan observasi tumbuhan atau hewan di lingkungan sekitar.',
                    'Membuat teks penjelasan prosedur pendaftaran ekstrakurikuler.',
                ],
                'examples' => [
                    [
                        'question' => 'Tentukan struktur teks eksposisi berikut: "Sampah plastik membutuhkan waktu lama untuk terurai. Kantong plastik memerlukan puluhan hingga ratusan tahun untuk terurai di tanah. Karena itu, membawa tas sendiri saat berbelanja membantu mengurangi sampah plastik."',
                        'answer' => <<<'TXT'
Tesis atau pernyataan umum: Sampah plastik membutuhkan waktu lama untuk terurai.
Penjelasan: Kantong plastik memerlukan puluhan hingga ratusan tahun untuk terurai di tanah.
Penegasan atau simpulan: Karena itu, membawa tas sendiri saat berbelanja membantu mengurangi sampah plastik.
TXT,
                    ],
                    [
                        'question' => 'Sebutkan dua perbedaan teks eksposisi dan teks argumentasi.',
                        'answer' => <<<'TXT'
Pertama, tujuan: eksposisi memaparkan informasi agar pembaca paham, sedangkan argumentasi meyakinkan pembaca agar menerima pendirian penulis.
Kedua, sikap penulis: eksposisi cenderung netral dan menyajikan fakta, sedangkan argumentasi menyampaikan pendirian yang tegas dan alasan pendukung.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Mencampur opini pribadi tanpa dukungan fakta ke dalam teks eksposisi.',
                    'Memakai istilah teknis tanpa menjelaskan maknanya bagi pembaca.',
                    'Menulis paragraf sangat panjang yang memuat lebih dari satu gagasan pokok.',
                    'Menyajikan data tanpa menyebutkan sumber sehingga informasi sulit dipercaya.',
                ],
                'summary' => 'Teks eksposisi memaparkan informasi secara objektif untuk memperluas pemahaman pembaca. Strukturnya terdiri atas tesis atau pernyataan umum, rangkaian penjelasan, dan penegasan. Cirinya memakai bahasa denotatif, kata teknis, konjungsi penjelas, serta fakta yang dapat diperiksa. Teks eksposisi berbeda dari argumentasi karena tidak bertujuan memaksa pembaca untuk setuju.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Bahasa Indonesia SMA/SMK (Kurikulum Merdeka).',
                    'Badan Pengembangan dan Pembinaan Bahasa. Pedoman Umum Ejaan Bahasa Indonesia.',
                    'Kamus Besar Bahasa Indonesia (KBBI) Daring. https://kbbi.kemdikbud.go.id',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Tujuan utama teks eksposisi adalah ....',
                    'options' => [
                        'menghibur pembaca dengan cerita',
                        'memaparkan informasi agar pembaca memahami suatu hal',
                        'meyakinkan pembaca untuk setuju dengan pendirian penulis',
                        'menggambarkan suasana secara imajinatif',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Teks eksposisi bertujuan memaparkan informasi secara objektif agar pembaca paham.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Bagian teks eksposisi yang menguraikan gagasan utama dengan fakta dan contoh disebut ....',
                    'options' => ['tesis', 'rangkaian penjelasan', 'koda', 'orientasi'],
                    'correct_answer' => '1',
                    'explanation' => 'Rangkaian penjelasan atau argumen berisi fakta, data, dan contoh yang menguraikan tesis.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Ciri kebahasaan yang khas dalam teks eksposisi adalah ....',
                    'options' => [
                        'banyak kalimat perintah',
                        'penggunaan kata denotatif dan istilah teknis',
                        'penggunaan majas berlebihan',
                        'dialog antartokoh',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Teks eksposisi memakai makna denotatif dan istilah teknis sesuai topik.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Perbedaan teks eksposisi dengan teks argumentasi adalah ....',
                    'options' => [
                        'eksposisi selalu berupa cerita fiksi',
                        'eksposisi memaparkan informasi, argumentasi berusaha meyakinkan pembaca',
                        'argumentasi tidak boleh memakai fakta',
                        'eksposisi tidak memiliki struktur',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Eksposisi menekankan pemaparan informasi, sedangkan argumentasi menekankan pendirian dan alasan untuk meyakinkan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kalimat berikut yang paling sesuai untuk teks eksposisi adalah ....',
                    'options' => [
                        'Aku sangat benci pelajaran ini!',
                        'Menurutku semua orang harus setuju denganku.',
                        'Fotosintesis adalah proses tumbuhan mengubah energi cahaya menjadi energi kimia.',
                        'Kemarin aku bermimpi indah sekali.',
                    ],
                    'correct_answer' => '2',
                    'explanation' => 'Pilihan C menyampaikan informasi objektif dengan istilah teknis, sesuai ciri eksposisi.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Teks eksposisi bertujuan memaksa pembaca menerima pendapat penulis.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Tujuan utama eksposisi adalah memaparkan informasi agar pembaca paham, bukan memaksa setuju.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Inti pembahasan suatu paragraf yang biasanya terdapat pada kalimat utama disebut ....',
                    'correct_answer' => 'gagasan pokok|ide pokok|gagasan utama|pikiran pokok',
                    'explanation' => 'Gagasan pokok atau ide pokok adalah inti pembahasan paragraf.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan struktur teks eksposisi secara lengkap beserta fungsi setiap bagiannya.',
                    'correct_answer' => 'Teks eksposisi terdiri atas tesis atau pernyataan umum yang memperkenalkan topik, rangkaian penjelasan yang menguraikan gagasan utama dengan fakta dan contoh, serta penegasan atau simpulan yang merangkum informasi. Tesis memberi arah topik, rangkaian penjelasan mengembangkan isi dengan data, dan penegasan menutup pembahasan.',
                    'explanation' => 'Jawaban lengkap menyebut tiga bagian dan fungsinya masing-masing.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah teks eksposisi tentang kebersihan kelas hanya berisi kalimat "Kelas kita harus bersih karena saya suka kelas bersih." Apa kelemahan teks tersebut dan bagaimana memperbaikinya?',
                    'correct_answer' => 'Teks tersebut belum layak disebut eksposisi karena hanya memuat opini pribadi tanpa informasi atau fakta. Perbaikannya: tambahkan pernyataan umum tentang pentingnya kebersihan kelas, jelaskan akibat kelas kotor bagi kesehatan dan konsentrasi belajar dengan data atau contoh, lalu tutup dengan simpulan dan saran yang didukung fakta.',
                    'explanation' => 'Kelemahan utama adalah tidak ada informasi objektif dan data pendukung.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Tulis satu paragraf eksposisi singkat tentang proses terjadinya hujan. Gunakan bahasa denotatif dan runtut.',
                    'correct_answer' => 'Contoh: "Hujan terjadi melalui siklus air. Air di permukaan bumi menguap karena panas matahari, lalu uap tersebut naik dan mendingin di atmosfer. Uap yang dingin mengembun menjadi titik-titik air di awan. Ketika titik air semakin berat, air jatuh kembali ke bumi sebagai hujan."',
                    'explanation' => 'Paragraf eksposisi proses dinilai baik bila urutan tahapan logis, memakai bahasa denotatif, dan menjelaskan sebab-akibat.',
                ],
            ],
        ],
    ],
];
