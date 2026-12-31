<?php

/**
 * Perpustakaan Materi — Sejarah (2 bab).
 * Konten ikut tersimpan di repository dan diimpor secara idempoten oleh
 * LibrarySeeder / php artisan library:import.
 */

return [
    'subject' => [
        'slug' => 'sejarah',
        'name' => 'Sejarah',
        'description' => 'Peristiwa penting Indonesia dan dunia beserta maknanya bagi kehidupan masa kini.',
        'icon' => 'landmark',
        'color' => 'amber',
        'version' => 1,
        'sort_order' => 6,
    ],
    'chapters' => [
        [
            'slug' => 'proklamasi-kemerdekaan-indonesia',
            'title' => 'Proklamasi Kemerdekaan Indonesia',
            'description' => 'Memahami latar belakang, peristiwa, dan makna proklamasi kemerdekaan 17 Agustus 1945.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan latar belakang proklamasi kemerdekaan Indonesia.',
                    'Mengurutkan peristiwa penting menjelang proklamasi.',
                    'Menyebutkan tokoh yang berperan dalam proklamasi.',
                    'Menganalisis makna proklamasi bagi bangsa Indonesia.',
                ],
                'competencies' => [
                    'Menyusun kronologi peristiwa menuju proklamasi.',
                    'Menjelaskan peran golongan muda dan golongan tua.',
                    'Mengaitkan nilai perjuangan dengan kehidupan saat ini.',
                ],
                'introduction' => 'Proklamasi kemerdekaan pada 17 Agustus 1945 menjadi titik penting dalam sejarah Indonesia. Pernyataan kemerdekaan itu bukan hanya hasil keputusan satu orang, melainkan puncak perjuangan panjang bangsa Indonesia setelah bertahun-tahun di bawah penjajahan. Memahami peristiwanya membantu kita menghargai arti kemerdekaan.',
                'theory' => [
                    [
                        'heading' => 'Latar Belakang Proklamasi',
                        'body' => <<<'TXT'
Bangsa Indonesia pernah dijajah oleh Belanda dan Jepang. Perjuangan merebut kemerdekaan dilakukan melalui berbagai cara, mulai dari perjuangan bersenjata, organisasi pergerakan nasional, hingga diplomasi.

Pada masa pendudukan Jepang, Jepang menjanjikan kemerdekaan kepada Indonesia melalui janji yang disampaikan pada tahun 1944. Janji ini dimanfaatkan para tokoh untuk memperkuat organisasi dan mempersiapkan kemerdekaan. Namun Jepang kemudian menyerah kepada Sekutu setelah bom atom dijatuhkan di Hiroshima dan Nagasaki pada awal Agustus 1945.

Kekosongan kekuasaan (vacuum of power) di Indonesia setelah Jepang menyerah dimanfaatkan oleh golongan muda untuk mendesak segera dilakukannya proklamasi. Peristiwa Rengasdengklok menjadi bagian penting dari perdebatan antara golongan muda dan golongan tua tentang waktu serta cara proklamasi.
TXT,
                    ],
                    [
                        'heading' => 'Peristiwa Rengasdengklok hingga Proklamasi',
                        'body' => <<<'TXT'
Golongan muda menganggap kemerdekaan harus diproklamasikan segera tanpa menunggu janji atau keputusan Jepang. Pada 16 Agustus 1945, sekelompok pemuda membawa Ir. Soekarno dan Drs. Mohammad Hatta ke Rengasdengklok, Karawang, untuk menjauhkan mereka dari pengaruh Jepang dan mendesak agar segera memproklamasikan kemerdekaan.

Setelah tercapai kesepakatan, Soekarno dan Hatta kembali ke Jakarta. Rancangan teks proklamasi disusun di rumah Laksamana Maeda, dengan bantuan tokoh-tokoh seperti Ahmad Soebardjo dan pemuda seperti Sukarni serta Sayuti Melik. Teks kemudian diketik oleh Sayuti Melik.

Proklamasi kemerdekaan dibacakan oleh Ir. Soekarno pada Jumat, 17 Agustus 1945, di Jalan Pegangsaan Timur Nomor 56, Jakarta. Bendera Merah Putih dikibarkan oleh Fatmawati, dan berita proklamasi disebarkan ke berbagai daerah melalui radio, surat kabar, dan utusan. Sidang PPKI pada 18 Agustus 1945 kemudian menetapkan UUD 1945 dan memilih Soekarno dan Hatta sebagai presiden dan wakil presiden.
TXT,
                    ],
                    [
                        'heading' => 'Makna Proklamasi',
                        'body' => <<<'TXT'
Makna proklamasi kemerdekaan Indonesia sangat luas:
- Puncak perjuangan bangsa Indonesia dalam melawan penjajahan.
- Pernyataan resmi bahwa Indonesia adalah bangsa yang merdeka dan berdaulat.
- Titik awal berdirinya negara Republik Indonesia.
- Pengakuan atas hak rakyat untuk menentukan nasib sendiri.
- Sumber semangat persatuan dan gotong royong.

Proklamasi juga menandai lahirnya tanggung jawab baru: mengisi kemerdekaan dengan pembangunan, pendidikan, dan keadilan. Karena itu, peringatan 17 Agustus bukan sekadar seremonial, melainkan pengingat nilai perjuangan.

Nilai yang dapat diteladani dari peristiwa ini antara lain keberanian, kebersamaan, musyawarah, dan kesediaan berkorban untuk kepentingan bangsa.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Proklamasi', 'definition' => 'Pernyataan resmi kemerdekaan suatu bangsa kepada dunia.'],
                    ['term' => 'Rengasdengklok', 'definition' => 'Tempat penyingkiran Soekarno dan Hatta oleh golongan muda pada 16 Agustus 1945.'],
                    ['term' => 'PPKI', 'definition' => 'Panitia Persiapan Kemerdekaan Indonesia yang menetapkan UUD 1945 dan presiden-wakil presiden.'],
                    ['term' => 'Vacuum of power', 'definition' => 'Kekosongan kekuasaan setelah Jepang menyerah kepada Sekutu.'],
                    ['term' => 'Golongan muda', 'definition' => 'Kelompok pemuda yang mendesak proklamasi segera dilakukan.'],
                ],
                'applications' => [
                    'Mengaitkan semangat proklamasi dengan kerja sama di kelas dan masyarakat.',
                    'Membaca kronologi peristiwa sejarah dari sumber yang kredibel.',
                    'Menghargai perbedaan pendapat dengan tetap mengutamakan kepentingan bersama.',
                ],
                'examples' => [
                    [
                        'question' => 'Mengapa peristiwa Rengasdengklok penting dalam sejarah proklamasi?',
                        'answer' => <<<'TXT'
Peristiwa Rengasdengklok penting karena golongan muda membawa Soekarno dan Hatta ke Karawang untuk mendesak agar proklamasi segera dilakukan tanpa menunggu pengaruh Jepang. Peristiwa ini menunjukkan perbedaan pendapat antara golongan muda dan golongan tua tentang waktu proklamasi, lalu menghasilkan kesepakatan untuk memproklamasikan kemerdekaan pada 17 Agustus 1945.
TXT,
                    ],
                    [
                        'question' => 'Sebutkan tiga tokoh yang berperan dalam penyusunan atau pembacaan teks proklamasi.',
                        'answer' => <<<'TXT'
Contoh tokoh: Ir. Soekarno yang membacakan proklamasi, Drs. Mohammad Hatta yang ikut menyusun dan mendampingi, Ahmad Soebardjo yang membantu perumusan teks, serta Sayuti Melik yang mengetik teks proklamasi.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Mengira proklamasi dilakukan atas pemberian Jepang tanpa perjuangan bangsa.',
                    'Menyebut proklamasi dibacakan pada 18 Agustus 1945; tanggal yang benar 17 Agustus 1945.',
                    'Mengira teks proklamasi disusun hanya oleh satu orang.',
                    'Menganggap peristiwa Rengasdengklok adalah penculikan tanpa tujuan politik.',
                ],
                'summary' => 'Proklamasi kemerdekaan Indonesia dibacakan pada 17 Agustus 1945 oleh Soekarno di Jalan Pegangsaan Timur 56, Jakarta. Latar belakangnya adalah perjuangan panjang melawan penjajahan dan kekosongan kekuasaan setelah Jepang menyerah. Peristiwa Rengasdengklok mendorong percepatan proklamasi. Makna proklamasi mencakup puncak perjuangan, pengakuan kedaulatan, dan lahirnya negara Republik Indonesia.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Sejarah Indonesia SMA/SMK (Kurikulum Merdeka).',
                    'Arsip Nasional Republik Indonesia. Dokumen Proklamasi Kemerdekaan.',
                    'Rickfles, M. C. A History of Modern Indonesia. Stanford University Press.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Proklamasi kemerdekaan Indonesia dibacakan pada tanggal ....',
                    'options' => ['17 Agustus 1945', '18 Agustus 1945', '16 Agustus 1945', '1 Juni 1945'],
                    'correct_answer' => '0',
                    'explanation' => 'Proklamasi dibacakan pada 17 Agustus 1945 oleh Ir. Soekarno.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Tokoh yang membacakan teks proklamasi adalah ....',
                    'options' => ['Drs. Mohammad Hatta', 'Ir. Soekarno', 'Sutan Sjahrir', 'Ahmad Soebardjo'],
                    'correct_answer' => '1',
                    'explanation' => 'Ir. Soekarno membacakan teks proklamasi didampingi Drs. Mohammad Hatta.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Peristiwa Rengasdengklok terjadi pada ....',
                    'options' => ['14 Agustus 1945', '15 Agustus 1945', '16 Agustus 1945', '18 Agustus 1945'],
                    'correct_answer' => '2',
                    'explanation' => 'Golongan muda membawa Soekarno dan Hatta ke Rengasdengklok pada 16 Agustus 1945.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Teks proklamasi diketik oleh ....',
                    'options' => ['Fatmawati', 'Sayuti Melik', 'Sukarni', 'Laksamana Maeda'],
                    'correct_answer' => '1',
                    'explanation' => 'Sayuti Melik mengetik naskah proklamasi yang telah disusun.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sidang PPKI pada 18 Agustus 1945 menghasilkan ....',
                    'options' => [
                        'pembentukan BPUPKI',
                        'penetapan UUD 1945 dan pemilihan presiden serta wakil presiden',
                        'perjanjian Linggarjati',
                        'pembentukan VOC',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Pada 18 Agustus 1945 PPKI mengesahkan UUD 1945 dan memilih Soekarno serta Hatta sebagai presiden dan wakil presiden.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Peristiwa Rengasdengklok didorong oleh keinginan golongan muda agar proklamasi segera dilakukan.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Golongan muda mendorong agar proklamasi tidak menunggu janji atau keputusan Jepang.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Lembaga yang menetapkan UUD 1945 pada 18 Agustus 1945 adalah ....',
                    'correct_answer' => 'ppki|panitia persiapan kemerdekaan indonesia',
                    'explanation' => 'PPKI atau Panitia Persiapan Kemerdekaan Indonesia menetapkan UUD 1945 pada 18 Agustus 1945.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan makna proklamasi kemerdekaan bagi bangsa Indonesia.',
                    'correct_answer' => 'Proklamasi merupakan puncak perjuangan bangsa melawan penjajahan dan pernyataan resmi bahwa Indonesia merdeka dan berdaulat. Proklamasi menjadi titik awal berdirinya negara Republik Indonesia dan pengakuan hak rakyat menentukan nasib sendiri. Setelah proklamasi, bangsa Indonesia memikul tanggung jawab mengisi kemerdekaan dengan pembangunan.',
                    'explanation' => 'Jawaban lengkap menyebut puncak perjuangan, pernyataan kedaulatan, lahirnya negara, dan tanggung jawab mengisi kemerdekaan.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Bayangkan kamu menjadi pelajar pada masa 1945. Tuliskan dua tindakan yang dapat kamu lakukan untuk mendukung proklamasi kemerdekaan.',
                    'correct_answer' => 'Contoh tindakan: menyebarkan berita proklamasi kepada warga sekitar, mengikuti kegiatan keamanan rakyat, mengumpulkan bantuan untuk pejuang, dan menjaga persatuan dengan tidak menyebarkan kabar bohong.',
                    'explanation' => 'Jawaban baik menunjukkan peran pelajar yang nyata dan sesuai konteks sejarah.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebutkan dua nilai perjuangan dari proklamasi yang dapat kamu terapkan di sekolah.',
                    'correct_answer' => 'Contoh nilai: kebersamaan dengan bekerja sama dalam tugas kelompok, dan musyawarah dengan menghargai pendapat teman saat mengambil keputusan bersama. Nilai lain seperti keberanian bertanya dan tanggung jawab mengerjakan tugas juga dapat diterapkan.',
                    'explanation' => 'Jawaban dinilai baik bila menyebut nilai perjuangan dan contoh penerapan yang masuk akal di sekolah.',
                ],
            ],
        ],
        [
            'slug' => 'kerajaan-hindu-buddha-nusantara',
            'title' => 'Kerajaan Hindu-Buddha di Nusantara',
            'description' => 'Memahami masuknya pengaruh India, perkembangan kerajaan Hindu-Buddha, serta warisan budaya di Indonesia.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan proses masuknya pengaruh Hindu-Buddha ke Nusantara.',
                    'Menyebutkan kerajaan Hindu-Buddha besar dan tokoh pentingnya.',
                    'Mengidentifikasi peninggalan budaya masa Hindu-Buddha.',
                    'Menjelaskan pengaruh Hindu-Buddha terhadap kehidupan masyarakat Indonesia.',
                ],
                'competencies' => [
                    'Menyusun garis waktu kerajaan Hindu-Buddha di Nusantara.',
                    'Menganalisis bukti sejarah berupa prasasti dan candi.',
                    'Mengaitkan warisan budaya masa lalu dengan pelestarian saat ini.',
                ],
                'introduction' => 'Pengaruh Hindu-Buddha dari India masuk ke Nusantara sekitar awal abad Masehi melalui hubungan perdagangan, pelayaran, dan peran pendeta. Pengaruh ini membentuk kerajaan-kerajaan besar yang meninggalkan prasasti, candi, kitab, dan tradisi yang masih dapat kita jumpai hingga sekarang.',
                'theory' => [
                    [
                        'heading' => 'Masuknya Pengaruh Hindu-Buddha',
                        'body' => <<<'TXT'
Pengaruh Hindu-Buddha masuk ke Nusantara melalui jalur perdagangan laut yang menghubungkan India, Nusantara, dan Cina. Para pedagang, pendeta, dan utusan kerajaan membawa ajaran serta kebudayaan India.

Ada beberapa pendapat tentang proses masuknya pengaruh tersebut:
- Teori Brahmana: pengaruh dibawa oleh para pendeta (brahmana) yang diundang raja-raja Nusantara.
- Teori Ksatria: pengaruh dibawa oleh prajurit India yang menetap.
- Teori Waisya: pengaruh dibawa oleh pedagang.
- Teori arus balik: orang Nusantara belajar ke India lalu menyebarkan ajarannya di kampung sendiri.

Bukti masuknya pengaruh Hindu-Buddha antara lain prasasti berbahasa Sanskerta dan huruf Pallawa, arca, candi, serta kitab-kitab seperti Negarakertagama.
TXT,
                    ],
                    [
                        'heading' => 'Kerajaan-Kerajaan Besar',
                        'body' => <<<'TXT'
Beberapa kerajaan Hindu-Buddha besar di Nusantara:

1. Kutai: kerajaan Hindu tertua di Nusantara, terletak di Kalimantan Timur. Peninggalannya adalah tujuh prasasti Yupa yang ditulis dalam huruf Pallawa dan bahasa Sanskerta.

2. Tarumanegara: kerajaan Hindu di Jawa Barat dengan raja terkenal Purnawarman. Peninggalannya antara lain Prasasti Ciaruteun dan Prasasti Tugu.

3. Sriwijaya: kerajaan maritim Buddha di Sumatera Selatan yang berpusat di Palembang. Sriwijaya menguasai jalur perdagangan dan menjadi pusat pembelajaran agama Buddha. Peninggalannya antara lain Prasasti Kedukan Bukit.

4. Mataram Kuno: kerajaan di Jawa Tengah dan Jawa Timur. Dinasti Sanjaya bercorak Hindu dan dinasti Syailendra bercorak Buddha. Peninggalan terkenal adalah Candi Borobudur dan Candi Prambanan.

5. Majapahit: kerajaan besar di Jawa Timur dengan raja terkenal Hayam Wuruk dan mahapatih Gajah Mada. Masa kejayaannya meninggalkan kitab Negarakertagama karya Mpu Prapanca dan Sutasoma karya Mpu Tantular.

Setiap kerajaan meninggalkan bukti sejarah yang dapat diteliti untuk memahami kehidupan politik, ekonomi, sosial, dan budaya masa lalu.
TXT,
                    ],
                    [
                        'heading' => 'Warisan dan Pengaruhnya',
                        'body' => <<<'TXT'
Pengaruh Hindu-Buddha terhadap kehidupan masyarakat Nusantara meliputi:
- Bidang pemerintahan: lahirnya kerajaan dengan raja sebagai pemimpin tertinggi.
- Bidang keagamaan: berkembangnya Hindu dan Buddha dengan tempat ibadah seperti candi.
- Bidang kebudayaan: seni bangun candi, seni patung, seni relief, dan kesusastraan.
- Bidang sosial: pengaruh sistem kasta yang tidak seketat di India dan melebur dengan tradisi lokal.
- Bidang aksara: digunakannya huruf Pallawa dan Sanskerta pada prasasti.

Warisan yang masih dapat kita lihat antara lain Candi Borobudur, Candi Prambanan, situs Kutai, dan tradisi seni pertunjukan. Pelestarian warisan ini penting sebagai identitas bangsa dan sumber pembelajaran sejarah.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Prasasti', 'definition' => 'Tulisan pada batu atau logam yang menjadi bukti sejarah suatu peristiwa atau kerajaan.'],
                    ['term' => 'Candi', 'definition' => 'Bangunan tempat ibadah pemeluk Hindu atau Buddha.'],
                    ['term' => 'Sriwijaya', 'definition' => 'Kerajaan maritim bercorak Buddha di Sumatera Selatan yang berpusat di Palembang.'],
                    ['term' => 'Majapahit', 'definition' => 'Kerajaan besar bercorak Hindu-Buddha di Jawa Timur dengan mahapatih Gajah Mada.'],
                    ['term' => 'Dinasti Syailendra', 'definition' => 'Dinasti bercorak Buddha pada masa Mataram Kuno yang meninggalkan Candi Borobudur.'],
                ],
                'applications' => [
                    'Membaca peta persebaran kerajaan Hindu-Buddha di Indonesia.',
                    'Melestarikan candi dengan tidak mencorat-coret bangunan kuno.',
                    'Menulis laporan kunjungan museum tentang peninggalan masa Hindu-Buddha.',
                ],
                'examples' => [
                    [
                        'question' => 'Mengapa Kutai disebut kerajaan Hindu tertua di Nusantara?',
                        'answer' => <<<'TXT'
Kutai disebut kerajaan Hindu tertua karena prasasti Yupa yang ditemukan di Kalimantan Timur menunjukkan pemerintahan Raja Mulawarman dengan unsur Hindu dan diperkirakan berasal dari abad ke-4 Masehi. Prasasti itu menjadi bukti tertulis tertua tentang kerajaan di Nusantara.
TXT,
                    ],
                    [
                        'question' => 'Sebutkan dua peninggalan kerajaan Sriwijaya dan jelaskan fungsinya sebagai bukti sejarah.',
                        'answer' => <<<'TXT'
Contoh peninggalan: Prasasti Kedukan Bukit dan Prasasti Talang Tuo. Prasasti-prasasti tersebut mencatat peristiwa seperti perjalanan suci dan pembuatan taman, sehingga menjadi bukti tertulis tentang pemerintahan, agama, dan kehidupan masyarakat Sriwijaya.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menyebut Borobudur sebagai peninggalan Majapahit; Borobudur dibangun pada masa dinasti Syailendra.',
                    'Mengira pengaruh Hindu-Buddha masuk hanya melalui satu cara, padahal ada beberapa teori.',
                    'Menyebut Kutai sebagai kerajaan Buddha; Kutai bercorak Hindu.',
                    'Menganggap Majapahit terletak di Sumatera; pusat Majapahit di Jawa Timur.',
                ],
                'summary' => 'Pengaruh Hindu-Buddha masuk ke Nusantara melalui jalur perdagangan dan pelayaran dengan beberapa teori proses masuknya. Kerajaan-kerajaan besar seperti Kutai, Tarumanegara, Sriwijaya, Mataram Kuno, dan Majapahit meninggalkan prasasti, candi, dan kitab. Pengaruh Hindu-Buddha membentuk pemerintahan, keagamaan, seni, dan aksara, dengan warisan yang perlu dilestarikan.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Sejarah Indonesia SMA/SMK (Kurikulum Merdeka).',
                    'Coedes, G. The Indianized States of Southeast Asia. University of Hawaii Press.',
                    'Balai Pelestarian Cagar Budaya. Inventarisasi Candi dan Prasasti Nusantara.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kerajaan Hindu tertua di Nusantara adalah ....',
                    'options' => ['Majapahit', 'Sriwijaya', 'Kutai', 'Mataram Kuno'],
                    'correct_answer' => '2',
                    'explanation' => 'Kutai di Kalimantan Timur dianggap kerajaan Hindu tertua dengan bukti prasasti Yupa.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Candi Borobudur merupakan peninggalan dinasti ....',
                    'options' => ['Sanjaya', 'Syailendra', 'Gajah Mada', 'Purnawarman'],
                    'correct_answer' => '1',
                    'explanation' => 'Candi Borobudur dibangun pada masa dinasti Syailendra yang bercorak Buddha.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kerajaan maritim bercorak Buddha yang berpusat di Palembang adalah ....',
                    'options' => ['Tarumanegara', 'Sriwijaya', 'Majapahit', 'Kutai'],
                    'correct_answer' => '1',
                    'explanation' => 'Sriwijaya adalah kerajaan maritim bercorak Buddha yang berpusat di Palembang.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Mahapatih Majapahit yang terkenal dengan sumpah persatuan adalah ....',
                    'options' => ['Mpu Prapanca', 'Mpu Tantular', 'Gajah Mada', 'Ken Arok'],
                    'correct_answer' => '2',
                    'explanation' => 'Gajah Mada adalah mahapatih Majapahit yang terkenal dengan Sumpah Palapa.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Prasasti Yupa merupakan peninggalan kerajaan ....',
                    'options' => ['Kutai', 'Sriwijaya', 'Majapahit', 'Tarumanegara'],
                    'correct_answer' => '0',
                    'explanation' => 'Tujuh prasasti Yupa ditemukan di Kutai, Kalimantan Timur.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Majapahit berpusat di Jawa Timur.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Pusat Kerajaan Majapahit terletak di Jawa Timur.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Kitab Negarakertagama ditulis oleh ....',
                    'correct_answer' => 'mpu prapanca|prapanca',
                    'explanation' => 'Kitab Negarakertagama ditulis oleh Mpu Prapanca pada masa Majapahit.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan empat teori masuknya pengaruh Hindu-Buddha ke Nusantara secara singkat.',
                    'correct_answer' => 'Teori Brahmana: pengaruh dibawa pendeta yang diundang raja. Teori Ksatria: pengaruh dibawa prajurit India yang menetap. Teori Waisya: pengaruh dibawa pedagang India. Teori arus balik: orang Nusantara belajar ke India lalu menyebarkan ajarannya di Nusantara.',
                    'explanation' => 'Jawaban lengkap menyebut empat teori beserta pelaku utama penyebar pengaruh.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah kelompok siswa menemukan prasasti di area sekolah. Apa langkah yang sebaiknya mereka lakukan agar prasasti tersebut bermanfaat dan tidak rusak?',
                    'correct_answer' => 'Siswa sebaiknya tidak memindahkan atau mencorat-coret prasasti, melaporkan temuan kepada guru atau dinas kebudayaan setempat, mendokumentasikan lokasi dan kondisi dengan foto, serta tidak menggosok atau membersihkan dengan bahan kimia. Prasasti perlu diteliti oleh ahli agar maknanya dapat dipahami.',
                    'explanation' => 'Jawaban baik menekankan pelestarian, pelaporan kepada pihak berwenang, dan dokumentasi.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Tuliskan dua cara nyata yang dapat kamu lakukan untuk melestarikan warisan sejarah Hindu-Buddha di daerahmu.',
                    'correct_answer' => 'Contoh: tidak mencorat-coret atau merusak candi dan prasasti, mengikuti kegiatan pembelajaran atau kunjungan museum secara tertib, menyebarkan informasi tentang pentingnya pelestarian warisan sejarah, dan melaporkan kerusakan kepada pihak berwenang.',
                    'explanation' => 'Jawaban dinilai baik bila menyebut tindakan nyata yang mendukung pelestarian warisan budaya.',
                ],
            ],
        ],
    ],
];
