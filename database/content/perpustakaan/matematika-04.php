<?php

/**
 * Perpustakaan Materi — Matematika (bagian 4: bab 10-12).
 */

return [
    'subject' => [
        'slug' => 'matematika',
        'name' => 'Matematika',
        'description' => 'Bilangan, aljabar, geometri, trigonometri, statistika, dan peluang untuk siswa SMA/SMK.',
        'icon' => 'calculator',
        'color' => 'brand',
        'version' => 1,
        'sort_order' => 1,
    ],
    'chapters' => [
        [
            'slug' => 'barisan-dan-deret',
            'title' => 'Barisan dan Deret',
            'description' => 'Mengenal pola bilangan pada barisan aritmetika dan geometri, menentukan suku ke-n, jumlah n suku pertama, dan deret geometri tak hingga beserta penerapannya.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menentukan pola dan beda atau rasio suatu barisan bilangan.',
                    'Menghitung suku ke-n barisan aritmetika dan geometri.',
                    'Menghitung jumlah n suku pertama deret aritmetika dan geometri.',
                    'Menyelesaikan masalah kontekstual menggunakan konsep barisan dan deret.',
                ],
                'competencies' => [
                    'Membedakan barisan aritmetika dan geometri dari polanya.',
                    'Menggunakan rumus suku ke-n dan jumlah n suku pertama secara tepat.',
                    'Memodelkan masalah pertumbuhan, tabungan, dan tumpukan benda dengan barisan atau deret.',
                ],
                'introduction' => 'Pola bilangan ada di sekitar kita: nomor kursi bioskop yang bertambah setiap baris, cicilan tabungan yang naik teratur, atau pertumbuhan jumlah pengguna aplikasi. Bab ini mempelajari dua pola utama, yaitu penjumlahan berulang (aritmetika) dan perkalian berulang (geometri), agar kita dapat menghitung nilai yang jauh di depan tanpa menghitung satu per satu.',
                'theory' => [
                    [
                        'heading' => 'Barisan dan Deret Aritmetika',
                        'body' => <<<'TXT'
Barisan aritmetika adalah barisan bilangan dengan selisih antara dua suku berurutan selalu tetap. Selisih itu disebut beda (b): b = U(n) - U(n-1). Contoh: 3, 7, 11, 15, ... memiliki b = 4.

Rumus suku ke-n barisan aritmetika: Un = a + (n - 1)b, dengan a = U1 (suku pertama). Contoh: U10 dari 3, 7, 11, ... adalah 3 + (10 - 1) × 4 = 3 + 36 = 39.

Deret aritmetika adalah jumlah n suku pertama barisan aritmetika, ditulis Sn. Rumusnya: Sn = n/2 × (2a + (n - 1)b) atau Sn = n/2 × (a + Un). Contoh: jumlah 10 suku pertama 3 + 7 + 11 + ... adalah S10 = 10/2 × (3 + 39) = 5 × 42 = 210.
TXT,
                    ],
                    [
                        'heading' => 'Barisan dan Deret Geometri',
                        'body' => <<<'TXT'
Barisan geometri adalah barisan bilangan dengan perbandingan dua suku berurutan selalu tetap. Perbandingan itu disebut rasio (r): r = U(n) / U(n-1). Contoh: 2, 6, 18, 54, ... memiliki r = 3.

Rumus suku ke-n geometri: Un = a × r^(n-1). Contoh: U5 dari 2, 6, 18, ... adalah 2 × 3^4 = 2 × 81 = 162.

Jumlah n suku pertama deret geometri: Sn = a(r^n - 1)/(r - 1) untuk r > 1, atau Sn = a(1 - r^n)/(1 - r) untuk r < 1 (dengan r tidak sama dengan 1). Bila r = 1, maka Sn = n × a.

Untuk deret geometri tak hingga dengan -1 < r < 1 (|r| < 1), jumlahnya konvergen dan dihitung dengan S∞ = a/(1 - r). Contoh: 8 + 4 + 2 + 1 + ... memiliki a = 8 dan r = 1/2, sehingga S∞ = 8/(1 - 1/2) = 16.
TXT,
                    ],
                    [
                        'heading' => 'Penerapan Barisan dan Deret',
                        'body' => <<<'TXT'
Barisan aritmetika cocok untuk masalah yang berubah dengan jumlah tetap, misalnya tumpukan kursi yang bertambah 2 setiap baris, atau tabungan yang naik Rp10.000 per bulan.

Barisan geometri cocok untuk masalah yang berubah dengan faktor pengali tetap, misalnya pertumbuhan penduduk atau bakteri, peluruhan zat, dan bunga majemuk.

Langkah menyelesaikan masalah: (1) tentukan apakah pola bertambah tetap (aritmetika) atau dikali tetap (geometri), (2) tentukan a dan b atau r, (3) tentukan yang ditanya (suku ke-n atau jumlah n suku), (4) gunakan rumus yang sesuai.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Barisan', 'definition' => 'Urutan bilangan yang mengikuti pola tertentu, misalnya U1, U2, U3, ....'],
                    ['term' => 'Beda (b)', 'definition' => 'Selisih tetap antara dua suku berurutan pada barisan aritmetika.'],
                    ['term' => 'Rasio (r)', 'definition' => 'Perbandingan tetap antara dua suku berurutan pada barisan geometri.'],
                    ['term' => 'Deret', 'definition' => 'Jumlah suku-suku suatu barisan.'],
                    ['term' => 'Deret tak hingga', 'definition' => 'Jumlah seluruh suku barisan geometri yang banyak sukunya tak terbatas; memiliki nilai bila |r| < 1.'],
                ],
                'applications' => [
                    'Menghitung jumlah kursi atau tumpukan barang yang bertambah teratur setiap baris.',
                    'Menghitung total tabungan bila setoran naik dengan jumlah tetap setiap bulan.',
                    'Memperkirakan pertumbuhan penduduk atau bakteri dengan faktor pengali tetap.',
                ],
                'examples' => [
                    [
                        'question' => 'Diketahui barisan aritmetika 3, 7, 11, .... Tentukan suku ke-10 dan jumlah 10 suku pertamanya.',
                        'answer' => <<<'TXT'
Suku pertama a = 3, beda b = 7 - 3 = 4.
Suku ke-10: U10 = a + (10 - 1)b = 3 + 9 × 4 = 3 + 36 = 39.
Jumlah 10 suku pertama: S10 = n/2 × (a + U10) = 10/2 × (3 + 39) = 5 × 42 = 210.
Jadi U10 = 39 dan S10 = 210.
TXT,
                    ],
                    [
                        'question' => 'Tentukan suku ke-5 dan jumlah tak hingga dari barisan geometri 2, 6, 18, ... serta 8, 4, 2, 1, ....',
                        'answer' => <<<'TXT'
Untuk 2, 6, 18, ...: a = 2 dan r = 6/2 = 3. U5 = 2 × 3^4 = 2 × 81 = 162.
Untuk 8, 4, 2, 1, ...: a = 8 dan r = 4/8 = 1/2. Karena |r| < 1, jumlah tak hingganya S∞ = a/(1 - r) = 8/(1 - 1/2) = 8/(1/2) = 16.
Jadi U5 = 162 dan S∞ = 16.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menukar rumus aritmetika dan geometri, misalnya memakai Un = a + (n-1)b untuk barisan yang rasionya tetap.',
                    'Salah menentukan banyak suku n, misalnya mengira n = 10 padahal yang ditanya suku ke-11.',
                    'Memakai rumus S∞ = a/(1 - r) untuk deret geometri dengan |r| > 1, padahal deret seperti itu tidak memiliki jumlah tak hingga.',
                ],
                'summary' => 'Barisan aritmetika memiliki beda tetap dengan Un = a + (n - 1)b dan Sn = n/2 × (2a + (n - 1)b). Barisan geometri memiliki rasio tetap dengan Un = a × r^(n - 1) dan Sn = a(r^n - 1)/(r - 1) untuk r tidak sama dengan 1. Deret geometri tak hingga memiliki jumlah S∞ = a/(1 - r) bila |r| < 1. Pola aritmetika dipakai untuk perubahan dengan jumlah tetap, sedangkan geometri untuk perubahan dengan faktor pengali tetap.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Barisan dan Deret.',
                    'Larson, R., & Edwards, B. H. College Algebra (edisi 11). Cengage Learning.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Beda dari barisan aritmetika 5, 9, 13, 17, ... adalah ....',
                    'options' => ['3', '4', '5', '9'],
                    'correct_answer' => '1',
                    'explanation' => 'Beda b = U2 - U1 = 9 - 5 = 4. Periksa: 13 - 9 = 4 dan 17 - 13 = 4.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Suku ke-10 dari barisan aritmetika 3, 7, 11, ... adalah ....',
                    'options' => ['35', '39', '43', '47'],
                    'correct_answer' => '1',
                    'explanation' => 'a = 3 dan b = 4, sehingga U10 = 3 + (10 - 1) × 4 = 3 + 36 = 39.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jumlah 10 suku pertama barisan 3, 7, 11, ... adalah ....',
                    'options' => ['180', '195', '210', '225'],
                    'correct_answer' => '2',
                    'explanation' => 'U10 = 39. Maka S10 = 10/2 × (3 + 39) = 5 × 42 = 210.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Rasio dari barisan geometri 3, 6, 12, 24, ... adalah ....',
                    'options' => ['1/2', '2', '3', '6'],
                    'correct_answer' => '1',
                    'explanation' => 'Rasio r = U2/U1 = 6/3 = 2. Periksa: 12/6 = 2 dan 24/12 = 2.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Suku ke-5 dari barisan geometri 2, 6, 18, ... adalah ....',
                    'options' => ['54', '108', '162', '486'],
                    'correct_answer' => '2',
                    'explanation' => 'a = 2 dan r = 3, sehingga U5 = 2 × 3^(5-1) = 2 × 81 = 162.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Barisan geometri selalu memiliki rasio yang sama antara dua suku berurutan.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Ciri barisan geometri adalah perbandingan dua suku berurutan selalu tetap, disebut rasio.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Jumlah tak hingga deret geometri 8 + 4 + 2 + 1 + ... adalah ....',
                    'correct_answer' => '16',
                    'explanation' => 'a = 8 dan r = 1/2. Karena |r| < 1, S∞ = a/(1 - r) = 8/(1 - 1/2) = 16.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan barisan aritmetika dan barisan geometri, lalu tuliskan rumus suku ke-n masing-masing.',
                    'correct_answer' => 'Barisan aritmetika memiliki selisih tetap (beda) antar suku berurutan, dengan rumus Un = a + (n - 1)b. Contoh: 3, 7, 11, ... bedanya 4. Barisan geometri memiliki perbandingan tetap (rasio) antar suku berurutan, dengan rumus Un = a × r^(n-1). Contoh: 2, 6, 18, ... rasionya 3.',
                    'explanation' => 'Jawaban benar menyebut ciri beda tetap dan rasio tetap, disertai rumus Un yang sesuai untuk masing-masing barisan.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Rina menabung Rp50.000 pada bulan pertama. Setiap bulan berikutnya, setorannya bertambah Rp10.000 dari bulan sebelumnya. Berapa total tabungan Rina setelah 12 bulan?',
                    'correct_answer' => 'Setoran membentuk barisan aritmetika dengan a = 50.000 dan b = 10.000. Setoran bulan ke-12: U12 = 50.000 + 11 × 10.000 = 160.000. Total 12 bulan: S12 = 12/2 × (50.000 + 160.000) = 6 × 210.000 = 1.260.000. Jadi total tabungan Rina setelah 12 bulan adalah Rp1.260.000.',
                    'explanation' => 'Karena selisih setoran tetap, gunakan rumus deret aritmetika. Total = 6 × (50.000 + 160.000) = Rp1.260.000.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebuah gedung pertunjukan memiliki 10 baris kursi. Baris pertama berisi 12 kursi dan setiap baris berikutnya bertambah 2 kursi. Berapa jumlah seluruh kursi di gedung tersebut?',
                    'correct_answer' => 'Barisan aritmetika dengan a = 12, b = 2, dan n = 10. U10 = 12 + 9 × 2 = 30. Jumlah: S10 = 10/2 × (12 + 30) = 5 × 42 = 210. Jadi seluruhnya ada 210 kursi.',
                    'explanation' => 'Banyak kursi bertambah tetap 2 setiap baris. Jumlah 10 suku pertama deret aritmetika adalah 210 kursi.',
                ],
            ],
        ],
        [
            'slug' => 'geometri-bidang-datar',
            'title' => 'Geometri Bidang Datar',
            'description' => 'Mempelajari sudut, segitiga, teorema Pythagoras, luas dan keliling bangun datar, serta kesebangunan dan kekongruenan beserta penerapannya.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menggunakan teorema Pythagoras untuk menentukan panjang sisi segitiga siku-siku.',
                    'Menghitung luas dan keliling bangun datar seperti segitiga, segi empat, dan lingkaran.',
                    'Membedakan syarat kesebangunan dan kekongruenan dua bangun.',
                    'Menyelesaikan masalah kontekstual yang melibatkan bangun datar.',
                ],
                'competencies' => [
                    'Memilih rumus luas dan keliling yang sesuai dengan bangun datar.',
                    'Menerapkan perbandingan sisi pada bangun yang sebangun.',
                    'Menentukan panjang sisi atau jarak yang tidak dapat diukur langsung.',
                ],
                'introduction' => 'Geometri bidang datar membantu kita menghitung luas lantai, panjang pagar, tinggi pohon, atau jarak yang tidak bisa diukur langsung. Dengan memahami sifat segitiga, lingkaran, kesebangunan, dan teorema Pythagoras, banyak masalah praktis dapat diselesaikan menggunakan perhitungan sederhana.',
                'theory' => [
                    [
                        'heading' => 'Sudut, Segitiga, dan Teorema Pythagoras',
                        'body' => <<<'TXT'
Jumlah sudut dalam sebuah segitiga selalu 180 derajat. Segitiga dibedakan berdasarkan sisinya (sama sisi, sama kaki, sembarang) dan berdasarkan sudutnya (lancip, siku-siku, tumpul).

Teorema Pythagoras berlaku untuk segitiga siku-siku: kuadrat sisi miring (hipotenusa) sama dengan jumlah kuadrat kedua sisi siku-sikunya. Bila sisi siku-siku a dan b serta hipotenusa c, maka c^2 = a^2 + b^2, sehingga c = akar(a^2 + b^2).

Tripel Pythagoras yang sering dipakai: 3-4-5, 5-12-13, 8-15-17, dan kelipatannya. Contoh: segitiga siku-siku dengan sisi siku-siku 6 cm dan 8 cm memiliki hipotenusa akar(36 + 64) = akar 100 = 10 cm.
TXT,
                    ],
                    [
                        'heading' => 'Luas dan Keliling Bangun Datar',
                        'body' => <<<'TXT'
Rumus luas dan keliling yang perlu dikuasai:
- Persegi: L = s^2, K = 4s.
- Persegi panjang: L = p × l, K = 2(p + l).
- Segitiga: L = 1/2 × alas × tinggi, K = jumlah ketiga sisi.
- Jajar genjang: L = alas × tinggi, K = 2(sisi sejajar pertama + sisi sejajar kedua).
- Trapesium: L = 1/2 × (jumlah sisi sejajar) × tinggi.
- Belah ketupat: L = 1/2 × diagonal1 × diagonal2.
- Lingkaran: K = 2 × pi × r = pi × d, L = pi × r^2, dengan pi kira-kira 22/7 atau 3,14.

Contoh: lingkaran dengan jari-jari 7 cm memiliki luas pi × 7^2 = 22/7 × 49 = 154 cm^2 dan keliling 2 × 22/7 × 7 = 44 cm.
TXT,
                    ],
                    [
                        'heading' => 'Kesebangunan dan Kekongruenan',
                        'body' => <<<'TXT'
Dua bangun kongruen bila bentuk dan ukurannya sama; semua sisi yang bersesuaian sama panjang dan semua sudut yang bersesuaian sama besar. Dua segitiga kongruen bila memenuhi syarat sisi-sisi-sisi (SSS), sisi-sudut-sisi (SAS), atau sudut-sisi-sudut (ASA).

Dua bangun sebangun bila bentuknya sama tetapi ukurannya boleh berbeda. Syaratnya: sudut-sudut yang bersesuaian sama besar dan panjang sisi-sisi yang bersesuaian sebanding (perbandingannya sama). Contoh: segitiga dengan sisi 4, 6, 8 sebangun dengan segitiga bersisi 6, 9, 12 karena perbandingannya 2 : 3.

Kesebangunan dipakai untuk mengukur tinggi benda yang sulit dijangkau. Contoh: sebuah tongkat setinggi 2 m memiliki bayangan 3 m, sedangkan sebuah pohon memiliki bayangan 12 m pada waktu yang sama. Maka tinggi pohon = (12/3) × 2 = 8 m.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Hipotenusa', 'definition' => 'Sisi miring segitiga siku-siku, yaitu sisi di hadapan sudut siku-siku.'],
                    ['term' => 'Tripel Pythagoras', 'definition' => 'Tiga bilangan bulat yang memenuhi a^2 + b^2 = c^2, misalnya 3, 4, 5.'],
                    ['term' => 'Kesebangunan', 'definition' => 'Dua bangun yang memiliki bentuk sama dengan sudut bersesuaian sama besar dan sisi bersesuaian sebanding.'],
                    ['term' => 'Kekongruenan', 'definition' => 'Dua bangun yang memiliki bentuk dan ukuran sama sehingga semua sisi dan sudut bersesuaian sama.'],
                    ['term' => 'Juring', 'definition' => 'Daerah lingkaran yang dibatasi dua jari-jari dan satu busur.'],
                ],
                'applications' => [
                    'Menghitung banyak keramik yang diperlukan untuk menutup lantai kamar.',
                    'Mengukur tinggi pohon atau gedung menggunakan bayangan dan konsep kesebangunan.',
                    'Menentukan panjang tangga yang bersandar pada dinding menggunakan teorema Pythagoras.',
                ],
                'examples' => [
                    [
                        'question' => 'Sebuah segitiga siku-siku memiliki panjang sisi siku-siku 9 cm dan 12 cm. Tentukan panjang hipotenusanya.',
                        'answer' => <<<'TXT'
Gunakan teorema Pythagoras: c^2 = a^2 + b^2.
c^2 = 9^2 + 12^2 = 81 + 144 = 225.
c = akar 225 = 15.
Jadi panjang hipotenusanya 15 cm.
TXT,
                    ],
                    [
                        'question' => 'Sebuah tongkat setinggi 2 m memiliki bayangan sepanjang 3 m. Pada waktu yang sama, sebuah pohon memiliki bayangan 12 m. Tentukan tinggi pohon tersebut.',
                        'answer' => <<<'TXT'
Karena diukur pada waktu yang sama, tinggi benda dan panjang bayangannya membentuk perbandingan senilai (sebangun):
tinggi tongkat / bayangan tongkat = tinggi pohon / bayangan pohon
2 / 3 = tinggi pohon / 12
tinggi pohon = (2 × 12) / 3 = 24 / 3 = 8 m.
Jadi tinggi pohon tersebut 8 meter.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menempatkan hipotenusa pada sisi yang salah; hipotenusa selalu sisi terpanjang dan berhadapan dengan sudut siku-siku.',
                    'Mengira luas belah ketupat sama dengan hasil kali kedua diagonalnya; yang benar adalah setengah dari hasil kali diagonal.',
                    'Menganggap dua bangun yang sebangun pasti sama ukuran; padahal sebangun boleh berbeda ukuran, yang sama ukuran disebut kongruen.',
                ],
                'summary' => 'Teorema Pythagoras menyatakan c^2 = a^2 + b^2 pada segitiga siku-siku dengan c sebagai hipotenusa. Setiap bangun datar memiliki rumus luas dan keliling, misalnya segitiga L = 1/2 × alas × tinggi dan lingkaran L = pi × r^2. Bangun kongruen sama bentuk dan ukuran, sedangkan bangun sebangun memiliki bentuk sama dengan sisi bersesuaian sebanding. Kesebangunan berguna untuk mengukur tinggi atau jarak yang tidak dapat diukur langsung.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Geometri Bidang Datar.',
                    'Euclid. Elements (terjemahan Inggris oleh T. L. Heath). Cambridge University Press.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Segitiga siku-siku memiliki sisi siku-siku 9 cm dan 12 cm. Panjang hipotenusanya adalah ....',
                    'options' => ['13 cm', '15 cm', '18 cm', '21 cm'],
                    'correct_answer' => '1',
                    'explanation' => 'c^2 = 9^2 + 12^2 = 81 + 144 = 225, sehingga c = 15 cm.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Luas segitiga dengan alas 10 cm dan tinggi 6 cm adalah ....',
                    'options' => ['16 cm^2', '30 cm^2', '60 cm^2', '80 cm^2'],
                    'correct_answer' => '1',
                    'explanation' => 'Luas segitiga = 1/2 × alas × tinggi = 1/2 × 10 × 6 = 30 cm^2.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Keliling lingkaran dengan diameter 14 cm (pi = 22/7) adalah ....',
                    'options' => ['22 cm', '44 cm', '88 cm', '154 cm'],
                    'correct_answer' => '1',
                    'explanation' => 'K = pi × d = 22/7 × 14 = 44 cm.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Luas trapesium dengan sisi sejajar 8 cm dan 14 cm serta tinggi 5 cm adalah ....',
                    'options' => ['40 cm^2', '55 cm^2', '70 cm^2', '110 cm^2'],
                    'correct_answer' => '1',
                    'explanation' => 'L = 1/2 × (8 + 14) × 5 = 1/2 × 22 × 5 = 55 cm^2.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Dua segitiga sebangun memiliki sisi bersesuaian 4 cm dan 6 cm. Jika sisi pada segitiga pertama 6 cm, maka sisi bersesuaian pada segitiga kedua adalah ....',
                    'options' => ['4 cm', '6 cm', '9 cm', '12 cm'],
                    'correct_answer' => '2',
                    'explanation' => 'Perbandingan sisi 4 : 6 = 6 : x, sehingga 4x = 36 dan x = 9 cm.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Segitiga dengan panjang sisi 5 cm, 7 cm, dan 9 cm merupakan segitiga siku-siku.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Untuk siku-siku harus memenuhi c^2 = a^2 + b^2. Di sini 5^2 + 7^2 = 25 + 49 = 74, sedangkan 9^2 = 81, sehingga tidak sama.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Luas lingkaran dengan jari-jari 7 cm (pi = 22/7) adalah ... cm^2.',
                    'correct_answer' => '154',
                    'explanation' => 'L = pi × r^2 = 22/7 × 7 × 7 = 22 × 7 = 154 cm^2.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan teorema Pythagoras dan berikan satu contoh tripel Pythagoras beserta penerapannya.',
                    'correct_answer' => 'Teorema Pythagoras menyatakan bahwa pada segitiga siku-siku, kuadrat panjang sisi miring (hipotenusa) sama dengan jumlah kuadrat panjang kedua sisi siku-sikunya, yaitu c^2 = a^2 + b^2. Contoh tripel Pythagoras adalah 3, 4, 5 karena 3^2 + 4^2 = 9 + 16 = 25 = 5^2. Bila sisi siku-siku sebuah segitiga 6 cm dan 8 cm (dua kali tripel 3-4-5), maka hipotenusanya 10 cm.',
                    'explanation' => 'Jawaban benar memuat rumus c^2 = a^2 + b^2 dengan c hipotenusa, contoh tripel 3-4-5 atau kelipatannya, dan penjelasan bahwa hipotenusa adalah sisi di hadapan sudut siku-siku.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Lantai sebuah kamar berbentuk persegi panjang berukuran 4 m × 3 m akan ditutup keramik berukuran 40 cm × 40 cm. Berapa banyak keramik yang dibutuhkan jika tidak ada keramik yang dipotong?',
                    'correct_answer' => 'Luas lantai = 4 m × 3 m = 12 m^2 = 120.000 cm^2. Luas satu keramik = 40 cm × 40 cm = 1.600 cm^2. Banyak keramik = 120.000 : 1.600 = 75 keramik. Jadi dibutuhkan 75 keramik.',
                    'explanation' => 'Samakan satuan lebih dahulu (1 m^2 = 10.000 cm^2), lalu bagi luas lantai dengan luas satu keramik. Hasilnya 75 keramik.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebuah tangga disandarkan pada dinding. Jarak kaki tangga ke dinding 3 m dan tinggi ujung tangga di dinding 4 m. Berapa panjang tangga tersebut?',
                    'correct_answer' => 'Tangga, dinding, dan lantai membentuk segitiga siku-siku dengan sisi siku-siku 3 m dan 4 m. Panjang tangga = akar(3^2 + 4^2) = akar(9 + 16) = akar 25 = 5 m. Jadi panjang tangga 5 meter.',
                    'explanation' => 'Tangga adalah hipotenusa segitiga siku-siku. Dengan tripel 3-4-5, panjangnya 5 meter.',
                ],
            ],
        ],
        [
            'slug' => 'bangun-ruang',
            'title' => 'Bangun Ruang',
            'description' => 'Menghitung luas permukaan dan volume kubus, balok, prisma, limas, tabung, kerucut, dan bola serta menerapkannya pada masalah nyata.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menentukan rumus luas permukaan dan volume bangun ruang sisi datar dan sisi lengkung.',
                    'Menghitung volume kubus, balok, prisma, limas, tabung, kerucut, dan bola.',
                    'Menghitung luas permukaan bangun ruang sesuai konteks masalah.',
                    'Menyelesaikan masalah kontekstual tentang wadah, kolam, dan kemasan.',
                ],
                'competencies' => [
                    'Memilih rumus luas permukaan atau volume berdasarkan kebutuhan masalah.',
                    'Menggunakan satuan volume dan konversinya dengan tepat.',
                    'Membandingkan volume beberapa bangun ruang dengan ukuran tertentu.',
                ],
                'introduction' => 'Bangun ruang ada di mana-mana: kotak kardus, kaleng minuman, ember, bola, dan kolam air. Memahami volume membantu kita mengetahui daya tampung, sedangkan luas permukaan membantu menghitung bahan yang dibutuhkan untuk membungkus atau mengecat. Bab ini merangkum rumus penting dan cara memakainya.',
                'theory' => [
                    [
                        'heading' => 'Kubus dan Balok',
                        'body' => <<<'TXT'
Kubus memiliki 6 sisi persegi yang sama. Bila panjang rusuknya s, maka volume V = s^3 dan luas permukaan L = 6s^2. Contoh: kubus dengan rusuk 6 cm memiliki V = 216 cm^3 dan L = 216 cm^2.

Balok memiliki panjang p, lebar l, dan tinggi t. Volume V = p × l × t dan luas permukaan L = 2(pl + pt + lt). Contoh: balok 8 cm × 5 cm × 4 cm memiliki V = 160 cm^3 dan L = 2(40 + 32 + 20) = 184 cm^2.

Ingat konversi satuan: 1 liter = 1 dm^3 = 1.000 cm^3 = 0,001 m^3, dan 1 m^3 = 1.000 liter.
TXT,
                    ],
                    [
                        'heading' => 'Prisma dan Limas',
                        'body' => <<<'TXT'
Prisma memiliki dua alas yang sama dan sejajar serta sisi tegak berbentuk persegi atau persegi panjang. Volume prisma = luas alas × tinggi. Luas permukaan prisma = 2 × luas alas + keliling alas × tinggi.

Contoh: prisma segitiga dengan alas segitiga (alas 6 cm, tinggi segitiga 4 cm) dan tinggi prisma 10 cm. Luas alas = 1/2 × 6 × 4 = 12 cm^2, sehingga V = 12 × 10 = 120 cm^3.

Limas memiliki satu alas dan sisi tegak berbentuk segitiga yang bertemu di satu titik puncak. Volume limas = 1/3 × luas alas × tinggi. Luas permukaan limas = luas alas + jumlah luas semua sisi tegak. Volume limas sama dengan sepertiga volume prisma yang alas dan tingginya sama.
TXT,
                    ],
                    [
                        'heading' => 'Tabung, Kerucut, dan Bola',
                        'body' => <<<'TXT'
Tabung memiliki alas dan tutup berbentuk lingkaran berjari-jari r dan tinggi t. Volume tabung V = pi × r^2 × t. Luas permukaan tabung L = 2 × pi × r × (r + t) (tanpa tutup: pi × r × (r + 2t)).

Kerucut memiliki alas lingkaran dan satu titik puncak. Garis pelukis s = akar(r^2 + t^2). Volume kerucut V = 1/3 × pi × r^2 × t. Luas permukaan kerucut L = pi × r × (r + s).

Bola berjari-jari r memiliki volume V = 4/3 × pi × r^3 dan luas permukaan L = 4 × pi × r^2. Contoh: bola berjari-jari 7 cm (pi = 22/7) memiliki L = 4 × 22/7 × 49 = 616 cm^2.

Bila kerucut dan tabung memiliki jari-jari dan tinggi yang sama, volume kerucut sama dengan sepertiga volume tabung.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Volume', 'definition' => 'Ukuran ruang atau daya tampung yang dimiliki suatu bangun ruang.'],
                    ['term' => 'Luas permukaan', 'definition' => 'Jumlah luas seluruh sisi yang membatasi suatu bangun ruang.'],
                    ['term' => 'Garis pelukis', 'definition' => 'Panjang sisi miring kerucut dari titik puncak ke tepi alas, dihitung dengan Pythagoras.'],
                    ['term' => 'Prisma', 'definition' => 'Bangun ruang dengan dua alas sejajar dan kongruen serta sisi tegak berbentuk persegi panjang.'],
                ],
                'applications' => [
                    'Menghitung daya tampung bak mandi atau kolam berbentuk balok.',
                    'Menghitung banyak air dalam drum berbentuk tabung.',
                    'Menentukan luas bahan pembungkus kado atau kaleng berbentuk balok dan tabung.',
                ],
                'examples' => [
                    [
                        'question' => 'Sebuah balok berukuran panjang 8 cm, lebar 5 cm, dan tinggi 4 cm. Hitung volume dan luas permukaannya.',
                        'answer' => <<<'TXT'
Volume = p × l × t = 8 × 5 × 4 = 160 cm^3.
Luas permukaan = 2(pl + pt + lt) = 2(8×5 + 8×4 + 5×4) = 2(40 + 32 + 20) = 2 × 92 = 184 cm^2.
Jadi volume balok 160 cm^3 dan luas permukaannya 184 cm^2.
TXT,
                    ],
                    [
                        'question' => 'Sebuah tabung memiliki jari-jari 7 cm dan tinggi 10 cm (pi = 22/7). Hitung volume dan luas permukaannya.',
                        'answer' => <<<'TXT'
Volume = pi × r^2 × t = 22/7 × 7^2 × 10 = 22/7 × 49 × 10 = 22 × 7 × 10 = 1.540 cm^3.
Luas permukaan = 2 × pi × r × (r + t) = 2 × 22/7 × 7 × (7 + 10) = 44 × 17 = 748 cm^2.
Jadi volume tabung 1.540 cm^3 dan luas permukaannya 748 cm^2.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menggunakan diameter sebagai jari-jari pada rumus tabung, kerucut, atau bola; ingat r = d : 2.',
                    'Lupa mengalikan dengan 1/3 pada volume limas dan kerucut sehingga hasilnya menjadi tiga kali lipat.',
                    'Salah mengonversi satuan volume, misalnya mengira 1 m^3 = 100 liter; yang benar 1 m^3 = 1.000 liter.',
                ],
                'summary' => 'Volume mengukur daya tampung ruang, sedangkan luas permukaan mengukur jumlah luas seluruh sisi bangun. Kubus dan balok memiliki rumus V = s^3 dan V = p × l × t. Prisma memiliki V = luas alas × tinggi, sedangkan limas V = 1/3 × luas alas × tinggi. Tabung V = pi × r^2 × t, kerucut V = 1/3 × pi × r^2 × t, dan bola V = 4/3 × pi × r^3. Konversi satuan volume perlu diperhatikan, yaitu 1 m^3 = 1.000 liter.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Bangun Ruang.',
                    'National Council of Teachers of Mathematics (NCTM). Geometry Resources.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Volume kubus dengan panjang rusuk 6 cm adalah ....',
                    'options' => ['36 cm^3', '108 cm^3', '216 cm^3', '432 cm^3'],
                    'correct_answer' => '2',
                    'explanation' => 'V = s^3 = 6^3 = 216 cm^3.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Volume balok berukuran 10 cm × 6 cm × 5 cm adalah ....',
                    'options' => ['30 cm^3', '150 cm^3', '300 cm^3', '600 cm^3'],
                    'correct_answer' => '2',
                    'explanation' => 'V = p × l × t = 10 × 6 × 5 = 300 cm^3.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Prisma segitiga memiliki alas segitiga dengan alas 6 cm dan tinggi 4 cm, serta tinggi prisma 10 cm. Volume prisma tersebut adalah ....',
                    'options' => ['60 cm^3', '120 cm^3', '240 cm^3', '480 cm^3'],
                    'correct_answer' => '1',
                    'explanation' => 'Luas alas = 1/2 × 6 × 4 = 12 cm^2. Volume = luas alas × tinggi prisma = 12 × 10 = 120 cm^3.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Volume kerucut dengan jari-jari 3 cm dan tinggi 4 cm adalah .... (nyatakan dalam pi)',
                    'options' => ['12 pi cm^3', '24 pi cm^3', '36 pi cm^3', '48 pi cm^3'],
                    'correct_answer' => '0',
                    'explanation' => 'V = 1/3 × pi × r^2 × t = 1/3 × pi × 9 × 4 = 12 pi cm^3.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Luas permukaan bola dengan jari-jari 7 cm (pi = 22/7) adalah ....',
                    'options' => ['154 cm^2', '308 cm^2', '616 cm^2', '1.232 cm^2'],
                    'correct_answer' => '2',
                    'explanation' => 'L = 4 × pi × r^2 = 4 × 22/7 × 49 = 4 × 22 × 7 = 616 cm^2.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Volume limas sama dengan sepertiga volume prisma yang memiliki alas dan tinggi yang sama.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Rumus volume limas adalah 1/3 × luas alas × tinggi, sedangkan prisma luas alas × tinggi, sehingga volume limas sepertiga volume prisma.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Luas permukaan kubus dengan panjang rusuk 5 cm adalah ... cm^2.',
                    'correct_answer' => '150',
                    'explanation' => 'L = 6 × s^2 = 6 × 5^2 = 6 × 25 = 150 cm^2.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan hubungan volume tabung dan kerucut yang memiliki jari-jari dan tinggi yang sama, lalu tuliskan rumus keduanya.',
                    'correct_answer' => 'Volume tabung = pi × r^2 × t, sedangkan volume kerucut = 1/3 × pi × r^2 × t. Karena jari-jari dan tinggi sama, volume kerucut sama dengan sepertiga volume tabung. Artinya dibutuhkan tiga kerucut berisi penuh untuk mengisi satu tabung dengan ukuran yang sama.',
                    'explanation' => 'Jawaban benar menyebutkan rumus tabung dan kerucut serta hubungan bahwa volume kerucut = 1/3 volume tabung dengan r dan t yang sama.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah kolam berbentuk tabung memiliki diameter 14 m dan kedalaman 2 m. Berapa liter air yang dapat ditampung kolam tersebut jika diisi penuh? (pi = 22/7, 1 m^3 = 1.000 liter)',
                    'correct_answer' => 'Jari-jari r = 14 : 2 = 7 m. Volume = pi × r^2 × t = 22/7 × 7^2 × 2 = 22/7 × 49 × 2 = 22 × 7 × 2 = 308 m^3. Dalam liter: 308 × 1.000 = 308.000 liter. Jadi kolam dapat menampung 308.000 liter air.',
                    'explanation' => 'Diameter harus dibagi 2 untuk memperoleh jari-jari 7 m. Volume tabung 308 m^3 dikonversi menjadi 308.000 liter.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebuah kardus berbentuk balok berukuran 20 cm × 15 cm × 10 cm akan diisi penuh dengan kubus kecil berukuran 5 cm × 5 cm × 5 cm. Berapa banyak kubus kecil yang dapat dimasukkan?',
                    'correct_answer' => 'Volume kardus = 20 × 15 × 10 = 3.000 cm^3. Volume satu kubus kecil = 5 × 5 × 5 = 125 cm^3. Banyak kubus = 3.000 : 125 = 24 kubus. Jadi dapat dimasukkan 24 kubus kecil.',
                    'explanation' => 'Karena ukuran kardus merupakan kelipatan rusuk kubus (20, 15, dan 10 habis dibagi 5), volume kardus dapat langsung dibagi volume kubus. Hasilnya 24 kubus.',
                ],
            ],
        ],
    ],
];
