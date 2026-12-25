<?php

/**
 * Perpustakaan Materi — Ekonomi (2 bab).
 * Konten ikut tersimpan di repository dan diimpor secara idempoten oleh
 * LibrarySeeder / php artisan library:import.
 */

return [
    'subject' => [
        'slug' => 'ekonomi',
        'name' => 'Ekonomi',
        'description' => 'Permintaan, penawaran, pasar, harga, dan kebijakan ekonomi untuk siswa SMA/SMK.',
        'icon' => 'trending-up',
        'color' => 'emerald',
        'version' => 1,
        'sort_order' => 7,
    ],
    'chapters' => [
        [
            'slug' => 'permintaan-dan-penawaran',
            'title' => 'Permintaan dan Penawaran',
            'description' => 'Memahami hukum permintaan dan penawaran, faktor yang memengaruhinya, serta pergeseran kurva.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan pengertian permintaan dan penawaran.',
                    'Menerapkan hukum permintaan dan hukum penawaran.',
                    'Menyebutkan faktor-faktor yang memengaruhi permintaan dan penawaran.',
                    'Membedakan pergerakan di sepanjang kurva dan pergeseran kurva.',
                ],
                'competencies' => [
                    'Membaca data permintaan dan penawaran dalam tabel atau grafik.',
                    'Menganalisis pengaruh perubahan harga dan faktor lain terhadap jumlah barang.',
                    'Menghubungkan konsep permintaan dan penawaran dengan kehidupan sehari-hari.',
                ],
                'introduction' => 'Setiap hari kita mengambil keputusan membeli barang, sementara penjual menentukan berapa banyak barang yang ingin dijual. Interaksi antara keinginan pembeli dan penjual membentuk harga pasar. Bab ini membahas konsep permintaan dan penawaran beserta faktor yang memengaruhinya.',
                'theory' => [
                    [
                        'heading' => 'Permintaan',
                        'body' => <<<'TXT'
Permintaan adalah jumlah barang atau jasa yang ingin dibeli konsumen pada berbagai tingkat harga dalam periode tertentu. Hukum permintaan menyatakan bahwa apabila harga suatu barang naik, jumlah barang yang diminta cenderung turun; sebaliknya, bila harga turun, jumlah yang diminta cenderung naik. Hubungan ini terjadi dengan asumsi faktor lain tetap (ceteris paribus).

Kurva permintaan bergerak dari kiri atas ke kanan bawah. Faktor yang memengaruhi permintaan:
- Harga barang itu sendiri.
- Pendapatan konsumen. Pendapatan naik umumnya meningkatkan permintaan barang normal.
- Selera dan preferensi konsumen.
- Harga barang lain yang berkaitan. Barang substitusi dapat menggantikan barang utama; barang komplementer dipakai bersama.
- Jumlah penduduk dan ekspektasi harga masa depan.

Bedakan antara pergerakan di sepanjang kurva permintaan yang disebabkan perubahan harga barang itu sendiri, dan pergeseran kurva permintaan yang disebabkan faktor selain harga, seperti pendapatan atau selera.
TXT,
                    ],
                    [
                        'heading' => 'Penawaran',
                        'body' => <<<'TXT'
Penawaran adalah jumlah barang atau jasa yang ingin dijual produsen pada berbagai tingkat harga dalam periode tertentu. Hukum penawaran menyatakan bahwa apabila harga suatu barang naik, jumlah barang yang ditawarkan cenderung naik; sebaliknya, bila harga turun, jumlah yang ditawarkan cenderung turun. Kurva penawaran bergerak dari kiri bawah ke kanan atas.

Faktor yang memengaruhi penawaran:
- Harga barang itu sendiri.
- Biaya produksi. Biaya bahan baku, upah, dan energi yang naik dapat mengurangi penawaran.
- Teknologi. Teknologi yang lebih baik meningkatkan efisiensi produksi sehingga penawaran dapat naik.
- Harga barang lain yang berkaitan.
- Jumlah produsen atau penjual.
- Ekspektasi produsen dan kebijakan pemerintah seperti pajak dan subsidi.

Sama seperti permintaan, pergerakan di sepanjang kurva penawaran terjadi karena perubahan harga barang itu sendiri, sedangkan pergeseran kurva penawaran terjadi karena faktor lain, misalnya biaya produksi atau teknologi.
TXT,
                    ],
                    [
                        'heading' => 'Interaksi Permintaan dan Penawaran',
                        'body' => <<<'TXT'
Permintaan dan penawaran bertemu di pasar. Pada harga yang sangat tinggi, produsen ingin menjual banyak barang tetapi konsumen hanya mau membeli sedikit sehingga terjadi kelebihan penawaran (surplus). Pada harga yang sangat rendah, konsumen ingin membeli banyak barang tetapi produsen hanya mau menjual sedikit sehingga terjadi kelebihan permintaan (kekurangan barang).

Harga akan bergerak menuju titik keseimbangan pasar, yaitu tingkat harga ketika jumlah yang diminta sama dengan jumlah yang ditawarkan. Jika harga di atas harga keseimbangan, penjual menurunkan harga; jika harga di bawah keseimbangan, pembeli bersaing sehingga harga naik.

Contoh sederhana: pada tabel harga Rp10.000 jumlah diminta 100 unit dan jumlah ditawarkan 40 unit; pada harga Rp15.000 jumlah diminta 60 unit dan ditawarkan 60 unit. Maka harga keseimbangan Rp15.000 dengan jumlah 60 unit.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Permintaan', 'definition' => 'Jumlah barang atau jasa yang ingin dibeli konsumen pada berbagai tingkat harga.'],
                    ['term' => 'Penawaran', 'definition' => 'Jumlah barang atau jasa yang ingin dijual produsen pada berbagai tingkat harga.'],
                    ['term' => 'Hukum permintaan', 'definition' => 'Hubungan negatif antara harga dan jumlah barang yang diminta, dengan asumsi faktor lain tetap.'],
                    ['term' => 'Ceteris paribus', 'definition' => 'Asumsi bahwa faktor lain dianggap tetap.'],
                    ['term' => 'Barang substitusi', 'definition' => 'Barang yang dapat menggantikan barang lain dalam pemakaian.'],
                    ['term' => 'Barang komplementer', 'definition' => 'Barang yang dipakai bersama dengan barang lain.'],
                ],
                'applications' => [
                    'Menjelaskan mengapa harga buah turun saat musim panen melimpah.',
                    'Memprediksi pengaruh kenaikan harga tiket terhadap jumlah penonton bioskop.',
                    'Menganalisis mengapa kenaikan harga bahan bakar dapat memengaruhi penawaran barang lain.',
                ],
                'examples' => [
                    [
                        'question' => 'Harga minyak goreng naik. Bagaimana pengaruhnya terhadap jumlah minyak goreng yang diminta, dengan asumsi faktor lain tetap?',
                        'answer' => <<<'TXT'
Menurut hukum permintaan, kenaikan harga minyak goreng menyebabkan jumlah minyak goreng yang diminta turun, karena konsumen akan mengurangi pembelian atau beralih ke barang substitusi. Ini merupakan pergerakan di sepanjang kurva permintaan.
TXT,
                    ],
                    [
                        'question' => 'Teknologi produksi pakaian menjadi lebih efisien. Apa pengaruhnya terhadap kurva penawaran pakaian?',
                        'answer' => <<<'TXT'
Teknologi yang lebih efisien menurunkan biaya produksi per unit sehingga produsen lebih banyak memproduksi pada setiap tingkat harga. Kurva penawaran bergeser ke kanan (penawaran meningkat).
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Mengira kenaikan harga selalu menaikkan permintaan; menurut hukum permintaan, jumlah yang diminta justru cenderung turun.',
                    'Menyamakan pergeseran kurva dengan pergerakan di sepanjang kurva.',
                    'Menganggap perubahan pendapatan menggeser kurva penawaran; pendapatan konsumen memengaruhi permintaan.',
                    'Lupa asumsi ceteris paribus saat menganalisis pengaruh satu faktor.',
                ],
                'summary' => 'Permintaan adalah jumlah barang yang ingin dibeli konsumen pada berbagai harga, sedangkan penawaran adalah jumlah yang ingin dijual produsen. Hukum permintaan menyatakan hubungan negatif antara harga dan jumlah diminta, sedangkan hukum penawaran menyatakan hubungan positif antara harga dan jumlah ditawarkan. Perubahan harga barang itu sendiri menyebabkan pergerakan di sepanjang kurva, sedangkan faktor lain seperti pendapatan, selera, biaya, dan teknologi menggeser kurva.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Ekonomi SMA/SMK (Kurikulum Merdeka).',
                    'Mankiw, N. G. Principles of Economics. Cengage Learning.',
                    'Badan Pusat Statistik. Data Harga dan Konsumsi.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Hukum permintaan menyatakan bahwa apabila harga naik, jumlah barang yang diminta ....',
                    'options' => ['naik', 'turun', 'tetap', 'naik dua kali lipat'],
                    'correct_answer' => '1',
                    'explanation' => 'Hukum permintaan: harga naik menyebabkan jumlah yang diminta cenderung turun, dengan asumsi faktor lain tetap.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kurva penawaran yang normal bergerak dari ....',
                    'options' => [
                        'kiri atas ke kanan bawah',
                        'kiri bawah ke kanan atas',
                        'kanan atas ke kiri atas',
                        'kiri bawah ke kanan bawah',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Hubungan harga dan jumlah penawaran positif sehingga kurva penawaran bergerak dari kiri bawah ke kanan atas.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Berikut yang menyebabkan pergeseran kurva permintaan ke kanan adalah ....',
                    'options' => [
                        'harga barang itu sendiri naik',
                        'pendapatan konsumen meningkat',
                        'biaya produksi menurun',
                        'jumlah produsen berkurang',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Kenaikan pendapatan konsumen meningkatkan permintaan pada setiap tingkat harga sehingga kurva bergeser ke kanan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Barang berikut yang merupakan contoh barang substitusi adalah ....',
                    'options' => ['teh dan kopi', 'mobil dan bensin', 'sepatu dan kaos kaki', 'printer dan kertas'],
                    'correct_answer' => '0',
                    'explanation' => 'Teh dan kopi dapat saling menggantikan sebagai minuman sehingga merupakan barang substitusi.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Peningkatan teknologi produksi akan menggeser kurva penawaran ke ....',
                    'options' => ['kiri', 'kanan', 'atas', 'titik nol'],
                    'correct_answer' => '1',
                    'explanation' => 'Teknologi yang lebih efisien meningkatkan penawaran pada setiap tingkat harga sehingga kurva bergeser ke kanan.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Perubahan harga barang itu sendiri menyebabkan pergeseran kurva permintaan.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Perubahan harga barang itu sendiri menyebabkan pergerakan di sepanjang kurva, bukan pergeseran kurva.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Jumlah barang yang ingin dijual produsen pada berbagai tingkat harga disebut ....',
                    'correct_answer' => 'penawaran|supply',
                    'explanation' => 'Penawaran adalah jumlah barang atau jasa yang ingin dijual produsen pada berbagai tingkat harga.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan antara pergerakan di sepanjang kurva permintaan dan pergeseran kurva permintaan.',
                    'correct_answer' => 'Pergerakan di sepanjang kurva permintaan terjadi karena perubahan harga barang itu sendiri, misalnya harga naik sehingga jumlah diminta turun. Pergeseran kurva permintaan terjadi karena faktor selain harga, seperti pendapatan, selera, harga barang lain, jumlah penduduk, atau ekspektasi harga, sehingga seluruh kurva bergeser ke kanan atau kiri.',
                    'explanation' => 'Jawaban lengkap membedakan penyebab perubahan harga barang sendiri dan faktor lain.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Pada harga Rp20.000, jumlah barang yang diminta 50 unit dan ditawarkan 80 unit. Pada harga Rp25.000, jumlah diminta 40 unit dan ditawarkan 90 unit. Pada harga Rp15.000, jumlah diminta 60 unit dan ditawarkan 70 unit. Pada harga Rp10.000, jumlah diminta 70 unit dan ditawarkan 60 unit. Tentukan harga keseimbangan pasar.',
                    'correct_answer' => 'Keseimbangan terjadi saat jumlah diminta sama dengan jumlah ditawarkan. Pada harga Rp10.000, diminta 70 dan ditawarkan 60 (kelebihan permintaan). Pada harga Rp15.000, diminta 60 dan ditawarkan 70 (kelebihan penawaran). Keduanya belum sama, tetapi di antara harga tersebut terdapat harga keseimbangan. Dari pola data, pada harga Rp12.500 jumlah diminta dan ditawarkan sama-sama 65 unit, sehingga harga keseimbangan sekitar Rp12.500.',
                    'explanation' => 'Jawaban baik memeriksa data dan mencari tingkat harga ketika jumlah diminta sama dengan jumlah ditawarkan; berdasarkan interpolasi linear diperoleh sekitar Rp12.500.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Saat musim panen raya, jumlah buah mangga di pasar meningkat tajam. Jelaskan pengaruhnya terhadap harga mangga dan jumlah yang diminta.',
                    'correct_answer' => 'Peningkatan jumlah mangga berarti penawaran bertambah sehingga kurva penawaran bergeser ke kanan. Pada harga awal terjadi kelebihan penawaran, sehingga harga cenderung turun. Sesuai hukum permintaan, harga yang lebih rendah membuat jumlah mangga yang diminta naik. Keseimbangan baru terbentuk pada harga lebih rendah dengan jumlah lebih besar.',
                    'explanation' => 'Jawaban baik menggabungkan pergeseran penawaran, penurunan harga, dan kenaikan jumlah diminta sesuai hukum permintaan.',
                ],
            ],
        ],
        [
            'slug' => 'pasar-dan-keseimbangan-harga',
            'title' => 'Pasar dan Keseimbangan Harga',
            'description' => 'Memahami pengertian pasar, jenis-jenis pasar, fungsi harga, serta cara menghitung keseimbangan pasar.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan pengertian pasar dalam ilmu ekonomi.',
                    'Membedakan jenis pasar berdasarkan bentuk dan waktu.',
                    'Menentukan harga dan jumlah keseimbangan pasar dari fungsi permintaan dan penawaran.',
                    'Menjelaskan fungsi harga bagi produsen dan konsumen.',
                ],
                'competencies' => [
                    'Menghitung harga keseimbangan pasar secara matematis sederhana.',
                    'Menganalisis dampak kelebihan permintaan dan kelebihan penawaran.',
                    'Mengklasifikasikan jenis pasar berdasarkan jumlah penjual dan jenis barang.',
                ],
                'introduction' => 'Pasar bukan hanya bangunan tempat berjualan. Dalam ilmu ekonomi, pasar adalah tempat bertemunya permintaan dan penawaran yang membentuk harga. Memahami cara kerja pasar dan keseimbangan harga membantu kita menjelaskan perubahan harga di sekitar kita.',
                'theory' => [
                    [
                        'heading' => 'Pengertian dan Fungsi Pasar',
                        'body' => <<<'TXT'
Pasar adalah tempat atau mekanisme bertemunya pembeli dan penjual untuk melakukan transaksi barang atau jasa. Pasar tidak harus berupa tempat fisik; transaksi daring juga merupakan pasar.

Fungsi utama pasar:
- Fungsi pembentukan harga, yaitu menentukan harga melalui interaksi permintaan dan penawaran.
- Fungsi distribusi, yaitu menyalurkan barang dari produsen ke konsumen.
- Fungsi promosi, yaitu memperkenalkan barang kepada pembeli.
- Fungsi penyerapan tenaga kerja dan pengembangan ekonomi.

Jenis pasar dapat dibedakan berdasarkan waktu, luas wilayah, jenis barang, dan jumlah penjual. Contoh berdasarkan jumlah penjual: pasar persaingan sempurna, monopoli, oligopoli, dan persaingan monopolistik.
TXT,
                    ],
                    [
                        'heading' => 'Keseimbangan Pasar',
                        'body' => <<<'TXT'
Keseimbangan pasar terjadi ketika jumlah barang yang diminta (Qd) sama dengan jumlah barang yang ditawarkan (Qs) pada tingkat harga tertentu. Fungsi permintaan umumnya menurun terhadap harga, misalnya Qd = 100 - 2P. Fungsi penawaran umumnya naik terhadap harga, misalnya Qs = -20 + 3P.

Cara menghitung harga keseimbangan:
1. Samakan Qd = Qs.
2. Selesaikan persamaan untuk mencari P.
3. Masukkan nilai P ke salah satu fungsi untuk mencari Q.

Contoh: 100 - 2P = -20 + 3P, maka 120 = 5P sehingga P = 24. Jumlah keseimbangan Q = 100 - 2(24) = 52. Jadi harga keseimbangan 24 dan jumlah 52 unit.

Jika harga di atas keseimbangan, Qs lebih besar daripada Qd sehingga terjadi surplus atau kelebihan penawaran. Jika harga di bawah keseimbangan, Qd lebih besar daripada Qs sehingga terjadi shortage atau kelebihan permintaan.
TXT,
                    ],
                    [
                        'heading' => 'Fungsi Harga dan Jenis Pasar',
                        'body' => <<<'TXT'
Harga memiliki beberapa fungsi penting:
- Sebagai sinyal bagi produsen tentang barang yang dibutuhkan pasar.
- Sebagai pengatur jumlah permintaan dan penawaran.
- Sebagai pembagi sumber daya melalui mekanisme pasar.
- Sebagai ukuran nilai barang bagi konsumen.

Bentuk-bentuk pasar:
- Pasar persaingan sempurna: banyak penjual dan pembeli, barang seragam, informasi terbuka, harga ditentukan pasar.
- Pasar monopoli: hanya satu penjual sehingga penjual dapat memengaruhi harga.
- Pasar oligopoli: beberapa penjual menguasai pasar dan saling memengaruhi.
- Pasar persaingan monopolistik: banyak penjual dengan barang yang dibedakan melalui merek atau kualitas.

Pemerintah dapat turun tangan menetapkan harga eceran tertinggi atau terendah untuk melindungi konsumen atau produsen. Kebijakan ini perlu mempertimbangkan keseimbangan pasar agar tidak menimbulkan kelangkaan atau surplus.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Pasar', 'definition' => 'Tempat atau mekanisme bertemunya pembeli dan penjual untuk bertransaksi.'],
                    ['term' => 'Keseimbangan pasar', 'definition' => 'Keadaan saat jumlah barang yang diminta sama dengan jumlah yang ditawarkan.'],
                    ['term' => 'Surplus', 'definition' => 'Kelebihan penawaran yang terjadi saat harga di atas harga keseimbangan.'],
                    ['term' => 'Shortage', 'definition' => 'Kelebihan permintaan atau kekurangan barang saat harga di bawah harga keseimbangan.'],
                    ['term' => 'Monopoli', 'definition' => 'Pasar yang dikuasai oleh satu penjual.'],
                    ['term' => 'Oligopoli', 'definition' => 'Pasar yang dikuasai oleh beberapa penjual besar.'],
                ],
                'applications' => [
                    'Menghitung harga keseimbangan sederhana dari fungsi permintaan dan penawaran.',
                    'Menjelaskan mengapa harga tiket pesawat berbeda saat liburan.',
                    'Menganalisis pengaruh kebijakan harga eceran tertinggi terhadap ketersediaan barang.',
                ],
                'examples' => [
                    [
                        'question' => 'Diketahui Qd = 60 - 2P dan Qs = -10 + 3P. Tentukan harga dan jumlah keseimbangan.',
                        'answer' => <<<'TXT'
Samakan Qd dan Qs: 60 - 2P = -10 + 3P.
60 + 10 = 3P + 2P, sehingga 70 = 5P dan P = 14.
Masukkan P = 14 ke Qd: Q = 60 - 2(14) = 60 - 28 = 32.
Jadi harga keseimbangan 14 dan jumlah keseimbangan 32 unit.
TXT,
                    ],
                    [
                        'question' => 'Apa yang terjadi bila pemerintah menetapkan harga di bawah harga keseimbangan?',
                        'answer' => <<<'TXT'
Jika harga ditetapkan di bawah harga keseimbangan, jumlah barang yang diminta lebih besar daripada jumlah yang ditawarkan. Akibatnya terjadi shortage atau kelangkaan barang di pasar. Produsen mengurangi produksi karena harga rendah, sementara konsumen ingin membeli lebih banyak, sehingga dapat muncul antrean atau pasar gelap.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Mengira pasar selalu berupa bangunan atau lokasi fisik.',
                    'Menyamakan surplus dengan laba; surplus pasar berarti kelebihan penawaran.',
                    'Salah memindahkan suku saat menyelesaikan persamaan keseimbangan.',
                    'Mengira monopoli memiliki banyak penjual; monopoli hanya memiliki satu penjual.',
                ],
                'summary' => 'Pasar adalah mekanisme bertemunya pembeli dan penjual yang menjalankan fungsi pembentukan harga, distribusi, dan promosi. Keseimbangan pasar terjadi saat Qd = Qs dan dapat dihitung dengan menyamakan fungsi permintaan dan penawaran. Harga di atas keseimbangan menimbulkan surplus, sedangkan harga di bawah keseimbangan menimbulkan shortage. Jenis pasar dibedakan berdasarkan jumlah penjual dan sifat barang.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Ekonomi SMA/SMK (Kurikulum Merdeka).',
                    'Mankiw, N. G. Principles of Economics. Cengage Learning.',
                    'Komisi Pengawas Persaingan Usaha. Modul Persaingan Usaha.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Keseimbangan pasar terjadi ketika ....',
                    'options' => [
                        'jumlah diminta lebih besar daripada jumlah ditawarkan',
                        'jumlah diminta sama dengan jumlah ditawarkan',
                        'harga ditetapkan pemerintah',
                        'tidak ada pembeli di pasar',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Keseimbangan pasar terjadi saat Qd sama dengan Qs pada tingkat harga tertentu.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Diketahui Qd = 50 - P dan Qs = 10 + P. Harga keseimbangan pasar adalah ....',
                    'options' => ['10', '20', '30', '40'],
                    'correct_answer' => '1',
                    'explanation' => '50 - P = 10 + P, maka 40 = 2P sehingga P = 20.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Pasar yang hanya memiliki satu penjual disebut pasar ....',
                    'options' => ['oligopoli', 'persaingan sempurna', 'monopoli', 'persaingan monopolistik'],
                    'correct_answer' => '2',
                    'explanation' => 'Monopoli adalah pasar yang dikuasai oleh satu penjual.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jika harga berada di atas harga keseimbangan, maka yang terjadi adalah ....',
                    'options' => ['shortage', 'surplus atau kelebihan penawaran', 'harga tetap', 'permintaan naik tajam'],
                    'correct_answer' => '1',
                    'explanation' => 'Pada harga di atas keseimbangan, jumlah ditawarkan lebih besar daripada jumlah diminta sehingga terjadi surplus.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Fungsi pasar yang menentukan harga melalui interaksi permintaan dan penawaran disebut fungsi ....',
                    'options' => ['distribusi', 'promosi', 'pembentukan harga', 'penyerapan tenaga kerja'],
                    'correct_answer' => '2',
                    'explanation' => 'Fungsi pembentukan harga adalah fungsi pasar dalam menentukan tingkat harga melalui interaksi permintaan dan penawaran.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Pasar dalam ilmu ekonomi hanya berupa tempat fisik.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Pasar juga dapat berupa mekanisme transaksi daring atau jaringan distribusi, tidak harus tempat fisik.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Keadaan kekurangan barang yang terjadi saat harga di bawah harga keseimbangan disebut ....',
                    'correct_answer' => 'shortage|kekurangan|kelangkaan|kelebihan permintaan',
                    'explanation' => 'Shortage atau kelebihan permintaan terjadi ketika harga di bawah keseimbangan sehingga jumlah diminta melebihi jumlah ditawarkan.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan cara menentukan harga keseimbangan pasar dari fungsi permintaan dan penawaran. Berikan contoh singkat.',
                    'correct_answer' => 'Harga keseimbangan ditentukan dengan menyamakan fungsi permintaan (Qd) dan fungsi penawaran (Qs), lalu menyelesaikan persamaan untuk mendapat P. Contoh: Qd = 40 - P dan Qs = 10 + P, maka 40 - P = 10 + P sehingga P = 15. Setelah harga ditemukan, masukkan P ke salah satu fungsi untuk mendapatkan jumlah keseimbangan.',
                    'explanation' => 'Jawaban lengkap menyebut langkah menyamakan Qd dan Qs, menghitung P, lalu menghitung Q.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Pemerintah menetapkan harga eceran tertinggi untuk beras di bawah harga keseimbangan. Jelaskan dampak yang mungkin timbul bagi konsumen dan produsen.',
                    'correct_answer' => 'Bagi konsumen, harga lebih murah membuat jumlah yang diminta meningkat. Namun karena harga rendah, produsen atau penjual mengurangi pasokan sehingga muncul kelangkaan, antrean, atau penjualan terbatas. Bagi produsen, pendapatan dapat turun dan insentif memproduksi berkurang. Pemerintah perlu menyiapkan pasokan atau subsidi agar kebijakan tidak menimbulkan shortage.',
                    'explanation' => 'Jawaban baik menjelaskan dampak jangka pendek pada permintaan dan penawaran serta risiko kelangkaan.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Saat menjelang hari raya, permintaan tiket bus meningkat. Jelaskan bagaimana keseimbangan harga tiket bus berubah.',
                    'correct_answer' => 'Permintaan meningkat sehingga kurva permintaan bergeser ke kanan. Pada harga awal terjadi kelebihan permintaan, lalu harga tiket cenderung naik. Kenaikan harga mendorong penjual menambah layanan, sehingga keseimbangan baru terbentuk pada harga lebih tinggi dan jumlah tiket terjual lebih banyak, selama kapasitas tersedia.',
                    'explanation' => 'Jawaban baik menunjukkan pergeseran permintaan ke kanan dan kenaikan harga keseimbangan.',
                ],
            ],
        ],
    ],
];
