<?php

/**
 * Perpustakaan Materi — Matematika (bagian 2: bab 4-6).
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
            'slug' => 'aljabar-dasar',
            'title' => 'Aljabar Dasar',
            'description' => 'Mengenal variabel, koefisien, konstanta, suku sejenis, serta cara menjumlahkan, mengurangkan, mengalikan, dan memfaktorkan bentuk aljabar.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Mengidentifikasi variabel, koefisien, konstanta, dan suku pada bentuk aljabar.',
                    'Menyederhanakan bentuk aljabar dengan menggabungkan suku sejenis.',
                    'Menjabarkan bentuk perkalian aljabar menggunakan sifat distributif.',
                    'Memfaktorkan bentuk aljabar sederhana dengan faktor persekutuan.',
                ],
                'competencies' => [
                    'Mengubah masalah sederhana menjadi bentuk aljabar.',
                    'Melakukan operasi penjumlahan, pengurangan, dan perkalian bentuk aljabar dengan benar.',
                    'Memfaktorkan bentuk aljabar dan memeriksa hasilnya dengan menjabarkan kembali.',
                ],
                'introduction' => 'Aljabar memakai huruf untuk mewakili bilangan yang belum diketahui. Dengan aljabar, kita dapat menulis aturan umum, misalnya harga total beberapa buku atau keliling persegi panjang, dalam satu bentuk singkat. Bab ini membahas istilah dasar dan aturan hitung yang dipakai di seluruh materi matematika berikutnya.',
                'theory' => [
                    [
                        'heading' => 'Unsur-unsur Bentuk Aljabar',
                        'body' => <<<'TXT'
Bentuk aljabar tersusun atas suku-suku yang dipisahkan oleh tanda tambah atau kurang. Contoh: 4x - 7 terdiri atas dua suku, yaitu 4x dan -7.

Pada suku 4x, angka 4 disebut koefisien, huruf x disebut variabel, dan bilangan -7 disebut konstanta. Koefisien adalah bilangan yang mengalikan variabel. Bila variabel tidak ditulis angka di depannya, koefisiennya 1, misalnya x artinya 1x.

Dua suku disebut suku sejenis bila memiliki variabel yang sama dengan pangkat yang sama. Contoh: 3x dan -5x sejenis; 2x^2 dan 7x^2 sejenis; tetapi 3x dan 3x^2 tidak sejenis. Hanya suku sejenis yang boleh digabungkan dengan menjumlahkan atau mengurangkan koefisiennya.
TXT,
                    ],
                    [
                        'heading' => 'Operasi Penjumlahan, Pengurangan, dan Perkalian',
                        'body' => <<<'TXT'
Untuk menjumlahkan atau mengurangkan bentuk aljabar, kelompokkan suku sejenis lalu jumlahkan koefisiennya. Contoh: 3x + 5y - x + 2y = (3x - x) + (5y + 2y) = 2x + 7y.

Perkalian memakai sifat distributif: a(b + c) = ab + ac. Contoh: 2(3x - 4) = 6x - 8. Bila mengalikan dua suku dua, gunakan a(b + c) = ab + ac secara berulang: (x + 3)(x + 2) = x(x + 2) + 3(x + 2) = x^2 + 2x + 3x + 6 = x^2 + 5x + 6.

Perkalian dua bentuk yang sama menghasilkan kuadrat: (a + b)^2 = a^2 + 2ab + b^2 dan (a - b)^2 = a^2 - 2ab + b^2. Perkalian bentuk konjugat menghasilkan selisih kuadrat: (a + b)(a - b) = a^2 - b^2.
TXT,
                    ],
                    [
                        'heading' => 'Pemfaktoran Sederhana',
                        'body' => <<<'TXT'
Memfaktorkan adalah menulis bentuk penjumlahan menjadi bentuk perkalian. Langkah pertama selalu mencari faktor persekutuan terbesar dari semua suku.

Contoh: 6x^2 + 9x memiliki faktor persekutuan 3x, sehingga 6x^2 + 9x = 3x(2x + 3). Hasilnya dapat diperiksa dengan menjabarkan kembali: 3x × 2x = 6x^2 dan 3x × 3 = 9x.

Bentuk lain yang sering dipakai: a^2 - b^2 = (a + b)(a - b), misalnya 4x^2 - 9 = (2x + 3)(2x - 3). Untuk bentuk x^2 + bx + c, cari dua bilangan yang hasil kalinya c dan jumlahnya b. Contoh: x^2 + 5x + 6 = (x + 2)(x + 3) karena 2 × 3 = 6 dan 2 + 3 = 5.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Variabel', 'definition' => 'Huruf yang mewakili bilangan yang belum diketahui, misalnya x atau y.'],
                    ['term' => 'Koefisien', 'definition' => 'Bilangan yang mengalikan variabel pada suatu suku, misalnya 4 pada 4x.'],
                    ['term' => 'Konstanta', 'definition' => 'Suku yang tidak memiliki variabel; nilainya tetap.'],
                    ['term' => 'Suku sejenis', 'definition' => 'Suku-suku yang memiliki variabel dan pangkat variabel yang sama sehingga dapat digabungkan.'],
                    ['term' => 'Memfaktorkan', 'definition' => 'Mengubah bentuk penjumlahan menjadi bentuk perkalian faktor-faktornya.'],
                ],
                'applications' => [
                    'Menulis rumus total harga bila membeli beberapa buku dengan harga yang sama.',
                    'Menentukan keliling persegi panjang yang panjang dan lebarnya dinyatakan dalam variabel.',
                    'Menyederhanakan rumus luas gabungan beberapa bangun sebelum menghitung nilainya.',
                ],
                'examples' => [
                    [
                        'question' => 'Sederhanakan bentuk 3x + 5y - x + 2y.',
                        'answer' => <<<'TXT'
Kelompokkan suku sejenis: (3x - x) + (5y + 2y).
Hitung koefisiennya: 2x + 7y.
Jadi bentuk sederhananya 2x + 7y.
TXT,
                    ],
                    [
                        'question' => 'Jabarkan dan sederhanakan 2(3x - 4) + 3(x + 5).',
                        'answer' => <<<'TXT'
Gunakan sifat distributif:
2(3x - 4) = 6x - 8
3(x + 5) = 3x + 15
Jumlahkan: 6x - 8 + 3x + 15.
Gabungkan suku sejenis: (6x + 3x) + (-8 + 15) = 9x + 7.
Jadi hasilnya 9x + 7.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menggabungkan suku yang tidak sejenis, misalnya menganggap 3x + 3x^2 = 6x^2. Padahal variabel dan pangkatnya berbeda sehingga tidak dapat dijumlahkan.',
                    'Lupa mengalikan tanda negatif saat menjabarkan, misalnya menulis -(x - 2) = -x - 2 yang seharusnya -x + 2.',
                    'Salah menganggap (a + b)^2 = a^2 + b^2. Seharusnya ada suku tengah 2ab sehingga hasilnya a^2 + 2ab + b^2.',
                ],
                'summary' => 'Bentuk aljabar terdiri atas suku-suku yang memuat koefisien, variabel, dan konstanta. Hanya suku sejenis yang dapat digabungkan dengan menjumlahkan koefisiennya. Perkalian menggunakan sifat distributif, termasuk bentuk kuadrat dan selisih kuadrat. Pemfaktoran adalah kebalikan dari penjabaran, dimulai dengan mencari faktor persekutuan terbesar.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Dasar-dasar Aljabar.',
                    'Purcell, E. J., Rigdon, S. E., & Varberg, D. E. Calculus (edisi 9). Pearson.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Koefisien x pada bentuk 7 - 4x adalah ....',
                    'options' => ['7', '4', '-4', 'x'],
                    'correct_answer' => '2',
                    'explanation' => 'Koefisien adalah bilangan yang mengalikan variabel, termasuk tandanya. Pada -4x koefisiennya -4, sedangkan 7 adalah konstanta.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Hasil penyederhanaan 5a - 2b - a + 4b adalah ....',
                    'options' => ['4a + 2b', '4a - 6b', '6a + 2b', '5a - 6b'],
                    'correct_answer' => '0',
                    'explanation' => 'Kelompokkan suku sejenis: (5a - a) + (-2b + 4b) = 4a + 2b.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Bentuk penjabaran dari 3(x + 4) adalah ....',
                    'options' => ['3x + 4', '3x + 7', '3x + 12', 'x + 12'],
                    'correct_answer' => '2',
                    'explanation' => 'Gunakan sifat distributif: 3 × x = 3x dan 3 × 4 = 12, sehingga hasilnya 3x + 12.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Hasil penjabaran (x + 3)(x + 2) adalah ....',
                    'options' => ['x^2 + 6', 'x^2 + 5x + 6', 'x^2 + 6x + 5', 'x^2 + 5x + 5'],
                    'correct_answer' => '1',
                    'explanation' => '(x + 3)(x + 2) = x(x + 2) + 3(x + 2) = x^2 + 2x + 3x + 6 = x^2 + 5x + 6.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Faktor dari 6x^2 + 9x adalah ....',
                    'options' => ['3x(2x + 3)', '3x(2x + 9)', '2x(3x + 9)', '9x(x + 1)'],
                    'correct_answer' => '0',
                    'explanation' => 'Faktor persekutuan terbesar dari 6x^2 dan 9x adalah 3x. Maka 6x^2 + 9x = 3x(2x + 3).',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Suku 3x dan 3x^2 merupakan suku sejenis sehingga dapat dijumlahkan menjadi 6x^2.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Variabel sama tetapi pangkatnya berbeda (x dan x^2), sehingga bukan suku sejenis dan tidak dapat dijumlahkan.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Nilai dari 2x + 5 untuk x = 3 adalah ....',
                    'correct_answer' => '11',
                    'explanation' => 'Substitusi x = 3: 2(3) + 5 = 6 + 5 = 11.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan suku sejenis dan suku tidak sejenis, lalu berikan satu contoh untuk masing-masing.',
                    'correct_answer' => 'Suku sejenis memiliki variabel yang sama dengan pangkat yang sama, sehingga dapat digabungkan dengan menjumlahkan koefisiennya. Contoh: 4x dan -2x adalah suku sejenis karena sama-sama memuat x pangkat satu, sehingga 4x - 2x = 2x. Suku tidak sejenis memiliki variabel atau pangkat yang berbeda sehingga tidak dapat digabungkan. Contoh: 3x dan 3x^2 tidak sejenis karena pangkat variabelnya berbeda.',
                    'explanation' => 'Jawaban benar menyebut syarat variabel dan pangkat yang sama, disertai contoh yang tepat untuk keduanya.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Andi membeli x buku dengan harga Rp15.000 per buku dan 2 pulpen dengan harga Rp5.000 per pulpen. Tuliskan bentuk aljabar total belanja Andi, lalu hitung totalnya jika Andi membeli 3 buku.',
                    'correct_answer' => 'Total belanja = 15.000x + 2 × 5.000 = 15.000x + 10.000. Untuk x = 3: 15.000(3) + 10.000 = 45.000 + 10.000 = Rp55.000.',
                    'explanation' => 'Harga buku yang jumlahnya belum diketahui ditulis sebagai 15.000x, sedangkan harga 2 pulpen berupa konstanta 10.000. Substitusi x = 3 menghasilkan Rp55.000.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebuah persegi panjang memiliki panjang (2x + 3) cm dan lebar (x + 1) cm. Nyatakan kelilingnya dalam bentuk aljabar paling sederhana.',
                    'correct_answer' => 'Keliling = 2 × (panjang + lebar) = 2 × ((2x + 3) + (x + 1)) = 2 × (3x + 4) = 6x + 8. Jadi kelilingnya (6x + 8) cm.',
                    'explanation' => 'Jumlahkan panjang dan lebar lebih dulu (3x + 4), lalu kalikan 2 sesuai rumus keliling persegi panjang. Hasilnya 6x + 8 cm.',
                ],
            ],
        ],
        [
            'slug' => 'persamaan-linear-satu-variabel',
            'title' => 'Persamaan Linear Satu Variabel',
            'description' => 'Belajar menyelesaikan persamaan linear satu variabel dengan menjaga keseimbangan kedua ruas, termasuk persamaan berpecahan dan masalah cerita.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menentukan nilai variabel yang memenuhi persamaan linear satu variabel.',
                    'Menyelesaikan persamaan linear satu variabel yang memuat tanda kurung dan pecahan.',
                    'Menyusun persamaan dari masalah sehari-hari dan menyelesaikannya.',
                    'Memeriksa kebenaran solusi dengan mensubstitusikannya ke persamaan awal.',
                ],
                'competencies' => [
                    'Menerapkan operasi setara pada kedua ruas persamaan tanpa mengubah solusinya.',
                    'Mengubah masalah kontekstual menjadi persamaan linear satu variabel.',
                    'Menyimpulkan dan memeriksa hasil penyelesaian secara logis.',
                ],
                'introduction' => 'Persamaan linear satu variabel ibarat timbangan yang seimbang. Apa pun yang kita lakukan pada satu ruas harus dilakukan juga pada ruas lain agar tetap seimbang. Kemampuan ini penting untuk menyelesaikan masalah harga, umur, jarak, dan banyak situasi lain yang belum diketahui nilainya.',
                'theory' => [
                    [
                        'heading' => 'Bentuk Umum dan Persamaan Setara',
                        'body' => <<<'TXT'
Persamaan linear satu variabel adalah persamaan yang memuat satu variabel dengan pangkat tertinggi satu. Bentuk umumnya ax + b = c dengan a tidak sama dengan nol. Contoh: 2x + 5 = 17 dan 3(x - 2) = x + 8.

Dua persamaan disebut setara bila memiliki solusi yang sama. Untuk menghasilkan persamaan setara, kita boleh: (1) menambah atau mengurangi kedua ruas dengan bilangan yang sama, (2) mengalikan atau membagi kedua ruas dengan bilangan yang sama (bukan nol), (3) menyederhanakan bentuk di setiap ruas.

Tujuan akhirnya adalah mengisolasi variabel, artinya variabel berdiri sendiri di satu ruas dan bilangan di ruas lainnya.
TXT,
                    ],
                    [
                        'heading' => 'Langkah Menyelesaikan Persamaan',
                        'body' => <<<'TXT'
Langkah yang runtut: (1) buka tanda kurung dan sederhanakan setiap ruas, (2) kumpulkan suku yang memuat variabel di satu ruas dan konstanta di ruas lain dengan cara memindahkan suku (tanda berubah saat berpindah ruas), (3) bagi kedua ruas dengan koefisien variabel, (4) periksa dengan memasukkan solusi ke persamaan awal.

Contoh: 3(x - 2) = x + 8.
Buka kurung: 3x - 6 = x + 8.
Kumpulkan variabel di kiri: 3x - x = 8 + 6 sehingga 2x = 14.
Bagi 2: x = 7.
Periksa: ruas kiri 3(7 - 2) = 15; ruas kanan 7 + 8 = 15. Benar.

Persamaan dengan pecahan dapat diselesaikan dengan mengalikan kedua ruas dengan KPK penyebutnya. Contoh: (x + 1)/2 = (2x - 4)/3. Kalikan 6: 3(x + 1) = 2(2x - 4), lalu 3x + 3 = 4x - 8, sehingga x = 11.
TXT,
                    ],
                    [
                        'heading' => 'Persamaan Tanpa Solusi atau Tak Hingga Solusinya',
                        'body' => <<<'TXT'
Tidak semua persamaan linear memiliki tepat satu solusi. Jika saat diselesaikan variabelnya habis dan tersisa pernyataan yang benar, misalnya 3 = 3, maka persamaan berlaku untuk semua nilai x (tak hingga solusinya). Contoh: 2(x + 1) = 2x + 2.

Jika variabel habis dan tersisa pernyataan yang salah, misalnya 3 = 5, maka persamaan tidak memiliki solusi. Contoh: 2x + 3 = 2x + 5 disederhanakan menjadi 3 = 5 yang mustahil.

Untuk soal cerita, langkahnya: misalkan variabel untuk besaran yang ditanya, tulis persamaan berdasarkan hubungan pada soal, selesaikan, lalu periksa apakah jawabannya masuk akal.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Persamaan linear satu variabel', 'definition' => 'Persamaan dengan satu variabel berpangkat satu dan berbentuk ax + b = c dengan a bukan nol.'],
                    ['term' => 'Persamaan setara', 'definition' => 'Dua persamaan yang memiliki himpunan solusi yang sama.'],
                    ['term' => 'Solusi', 'definition' => 'Nilai variabel yang membuat persamaan bernilai benar.'],
                    ['term' => 'Kontradiksi', 'definition' => 'Persamaan yang tidak memiliki solusi karena menghasilkan pernyataan yang mustahil.'],
                ],
                'applications' => [
                    'Menghitung jarak tempuh taksi bila tarif buka pintu dan tarif per kilometer diketahui.',
                    'Menentukan umur seseorang dari hubungan umur dengan anggota keluarganya.',
                    'Menghitung banyak barang yang dibeli bila total harga dan harga satuan diketahui.',
                ],
                'examples' => [
                    [
                        'question' => 'Selesaikan persamaan 3(x - 2) = x + 8.',
                        'answer' => <<<'TXT'
Buka kurung: 3x - 6 = x + 8.
Kumpulkan variabel di ruas kiri dan konstanta di ruas kanan: 3x - x = 8 + 6.
Sederhanakan: 2x = 14.
Bagi kedua ruas dengan 2: x = 7.
Periksa: 3(7 - 2) = 15 dan 7 + 8 = 15. Jadi solusinya x = 7.
TXT,
                    ],
                    [
                        'question' => 'Selesaikan (x + 1)/2 = (2x - 4)/3.',
                        'answer' => <<<'TXT'
Kalikan kedua ruas dengan KPK dari 2 dan 3, yaitu 6:
6 × (x + 1)/2 = 6 × (2x - 4)/3
3(x + 1) = 2(2x - 4)
3x + 3 = 4x - 8
Pindahkan suku: 3 + 8 = 4x - 3x
11 = x.
Jadi solusinya x = 11.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Lupa mengubah tanda saat memindahkan suku ke ruas lain, misalnya 2x + 5 = 17 menjadi 2x = 17 + 5 yang seharusnya 2x = 17 - 5.',
                    'Saat mengalikan kedua ruas dengan KPK, lupa mengalikan seluruh suku sehingga ada bagian yang tidak ikut dikali.',
                    'Hanya mengoperasikan satu ruas; ingat bahwa setiap operasi harus dikenakan pada kedua ruas.',
                ],
                'summary' => 'Persamaan linear satu variabel berbentuk ax + b = c dengan a bukan nol. Penyelesaian dilakukan dengan membuka kurung, mengumpulkan suku sejenis di kedua ruas, lalu membagi dengan koefisien variabel. Persamaan setara tetap memiliki solusi sama bila kedua ruas dikenai operasi yang sama. Solusi selalu dapat diperiksa dengan substitusi, dan persamaan bisa saja tidak memiliki solusi atau memiliki tak hingga solusi.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Persamaan Linear Satu Variabel.',
                    'Larson, R., & Edwards, B. H. College Algebra (edisi 11). Cengage Learning.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Penyelesaian dari 2x + 5 = 17 adalah ....',
                    'options' => ['4', '6', '8', '11'],
                    'correct_answer' => '1',
                    'explanation' => 'Kurangi kedua ruas dengan 5: 2x = 12. Bagi dengan 2: x = 6.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai x yang memenuhi 3(x - 2) = 9 adalah ....',
                    'options' => ['3', '4', '5', '6'],
                    'correct_answer' => '2',
                    'explanation' => 'Bagi kedua ruas dengan 3: x - 2 = 3, sehingga x = 5. Periksa: 3(5 - 2) = 9.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Penyelesaian dari 5x - 7 = 3x + 5 adalah ....',
                    'options' => ['2', '4', '6', '8'],
                    'correct_answer' => '2',
                    'explanation' => 'Pindahkan 3x ke kiri dan -7 ke kanan: 5x - 3x = 5 + 7, sehingga 2x = 12 dan x = 6.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai x yang memenuhi x/2 + 3 = 7 adalah ....',
                    'options' => ['4', '6', '8', '10'],
                    'correct_answer' => '2',
                    'explanation' => 'Kurangi kedua ruas dengan 3: x/2 = 4. Kalikan 2: x = 8.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Persamaan 4(x - 1) = 4x + 7 memiliki ....',
                    'options' => ['tepat satu solusi', 'dua solusi', 'tak hingga solusi', 'tidak memiliki solusi'],
                    'correct_answer' => '3',
                    'explanation' => 'Jabarkan: 4x - 4 = 4x + 7. Variabel habis dan tersisa -4 = 7 yang salah, sehingga persamaan tidak memiliki solusi.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Persamaan 2x + 3 = 2x + 5 memiliki solusi x = 1.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Bila kedua ruas dikurangi 2x diperoleh 3 = 5 yang mustahil, sehingga persamaan tidak memiliki solusi.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Penyelesaian dari 4x - 3 = 2x + 9 adalah x = ....',
                    'correct_answer' => '6',
                    'explanation' => 'Pindahkan suku: 4x - 2x = 9 + 3, sehingga 2x = 12 dan x = 6.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Tuliskan langkah-langkah menyelesaikan persamaan 5(x - 1) = 2x + 7 dan tentukan nilai x.',
                    'correct_answer' => 'Buka kurung: 5x - 5 = 2x + 7. Kumpulkan variabel di kiri dan konstanta di kanan: 5x - 2x = 7 + 5, sehingga 3x = 12. Bagi kedua ruas dengan 3: x = 4. Periksa: ruas kiri 5(4 - 1) = 15 dan ruas kanan 2(4) + 7 = 15, jadi x = 4 benar.',
                    'explanation' => 'Langkah lengkap mencakup penjabaran, pengelompokan suku, pembagian koefisien, dan pemeriksaan. Nilai yang benar x = 4.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Tarif sebuah taksi adalah Rp7.000 untuk membuka pintu ditambah Rp3.500 untuk setiap kilometer. Jika total tarif yang dibayar Rp38.500, berapa kilometer jarak yang ditempuh?',
                    'correct_answer' => 'Misalkan jarak = x km. Persamaan: 7.000 + 3.500x = 38.500. Kurangi 7.000: 3.500x = 31.500. Bagi 3.500: x = 9. Jadi jarak yang ditempuh 9 km.',
                    'explanation' => 'Tarif buka pintu adalah konstanta dan tarif per kilometer dikalikan x. Penyelesaian 3.500x = 31.500 menghasilkan x = 9 km. Periksa: 7.000 + 3.500(9) = 38.500.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Umur Ayah saat ini 4 kurangnya dari tiga kali umur anaknya. Jika umur Ayah 38 tahun, berapa umur anaknya?',
                    'correct_answer' => 'Misalkan umur anak = x. Maka 3x - 4 = 38. Tambah 4 pada kedua ruas: 3x = 42. Bagi 3: x = 14. Jadi umur anak 14 tahun.',
                    'explanation' => 'Hubungan "4 kurangnya dari tiga kali umur anak" ditulis 3x - 4. Persamaan 3x - 4 = 38 menghasilkan x = 14 tahun.',
                ],
            ],
        ],
        [
            'slug' => 'sistem-persamaan-linear-dua-variabel',
            'title' => 'Sistem Persamaan Linear Dua Variabel',
            'description' => 'Menyelesaikan dua persamaan linear dengan dua variabel menggunakan metode substitusi, eliminasi, dan grafik, serta menerapkannya pada masalah nyata.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menentukan penyelesaian sistem persamaan linear dua variabel (SPLDV) dengan metode substitusi.',
                    'Menyelesaikan SPLDV dengan metode eliminasi dan kombinasi.',
                    'Menafsirkan penyelesaian SPLDV sebagai titik potong dua garis lurus.',
                    'Menyusun model SPLDV dari masalah sehari-hari dan menyelesaikannya.',
                ],
                'competencies' => [
                    'Memilih metode penyelesaian SPLDV yang paling efisien.',
                    'Memeriksa kebenaran pasangan penyelesaian pada kedua persamaan.',
                    'Menerjemahkan masalah kontekstual ke dalam SPLDV.',
                ],
                'introduction' => 'Banyak masalah melibatkan dua hal yang belum diketahui, misalnya harga tiket dewasa dan anak, atau jumlah sepeda motor dan mobil di tempat parkir. Dengan dua persamaan linear dan dua variabel, kedua nilai tersebut dapat ditemukan secara bersamaan. Bab ini membahas cara menyelesaikannya dan memaknai hasilnya.',
                'theory' => [
                    [
                        'heading' => 'Bentuk Umum dan Makna Grafik',
                        'body' => <<<'TXT'
Sistem persamaan linear dua variabel (SPLDV) terdiri atas dua persamaan linear dengan dua variabel yang sama, misalnya:
2x + y = 8
x - y = 1

Penyelesaiannya adalah pasangan nilai (x, y) yang memenuhi kedua persamaan sekaligus. Secara geometris, setiap persamaan linear dua variabel berupa garis lurus pada bidang koordinat. Penyelesaian sistem adalah titik potong kedua garis tersebut.

Sistem dapat memiliki tepat satu penyelesaian (dua garis berpotongan), tak hingga penyelesaian (kedua garis berimpit), atau tidak memiliki penyelesaian (dua garis sejajar).
TXT,
                    ],
                    [
                        'heading' => 'Metode Substitusi dan Eliminasi',
                        'body' => <<<'TXT'
Metode substitusi: nyatakan salah satu variabel dari satu persamaan, lalu gantikan variabel itu pada persamaan lainnya. Contoh: dari y = 2x dan x + y = 9, substitusi y = 2x ke persamaan kedua menghasilkan x + 2x = 9, sehingga 3x = 9 dan x = 3. Maka y = 2(3) = 6.

Metode eliminasi: samakan koefisien salah satu variabel dengan mengalikan persamaan, lalu jumlahkan atau kurangkan kedua persamaan agar variabel itu hilang. Contoh: 2x + y = 8 dan x - y = 1. Jumlahkan kedua persamaan: 3x = 9 sehingga x = 3. Substitusi ke x - y = 1: 3 - y = 1, sehingga y = 2. Penyelesaiannya (3, 2).

Metode campuran memilih eliminasi untuk satu variabel lalu substitusi untuk variabel lainnya. Selalu periksa dengan memasukkan nilai (x, y) ke kedua persamaan asli.
TXT,
                    ],
                    [
                        'heading' => 'Penyusunan Model dari Masalah Nyata',
                        'body' => <<<'TXT'
Langkah menyusun model: (1) tetapkan variabel untuk dua besaran yang ditanya, (2) tulis dua persamaan berdasarkan informasi soal, (3) selesaikan sistemnya, (4) tafsirkan jawaban sesuai konteks dan periksa kewajarannya.

Contoh: jumlah dua bilangan adalah 30 dan selisihnya 8. Misalkan bilangan itu x dan y dengan x > y. Maka x + y = 30 dan x - y = 8. Jumlahkan: 2x = 38 sehingga x = 19. Substitusi: 19 + y = 30 sehingga y = 11. Kedua bilangan adalah 19 dan 11.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'SPLDV', 'definition' => 'Sistem dua persamaan linear dengan dua variabel yang harus dipenuhi secara bersamaan.'],
                    ['term' => 'Substitusi', 'definition' => 'Metode menyelesaikan SPLDV dengan mengganti satu variabel menggunakan bentuk variabel itu dari persamaan lain.'],
                    ['term' => 'Eliminasi', 'definition' => 'Metode menyelesaikan SPLDV dengan menghilangkan salah satu variabel melalui penjumlahan atau pengurangan persamaan.'],
                    ['term' => 'Titik potong', 'definition' => 'Titik pertemuan dua garis yang merupakan penyelesaian SPLDV secara grafik.'],
                ],
                'applications' => [
                    'Menentukan harga tiket dewasa dan anak dari dua pembelian yang berbeda.',
                    'Menghitung banyak kendaraan roda dua dan roda empat dari jumlah kendaraan dan jumlah roda.',
                    'Menentukan banyak kue jenis A dan B yang dibuat dari total bahan dan total keuntungan.',
                ],
                'examples' => [
                    [
                        'question' => 'Selesaikan sistem 2x + y = 8 dan x - y = 1 dengan metode eliminasi.',
                        'answer' => <<<'TXT'
Koefisien y sudah berlawanan tanda, jadi jumlahkan kedua persamaan:
(2x + y) + (x - y) = 8 + 1
3x = 9
x = 3.
Substitusi x = 3 ke x - y = 1: 3 - y = 1, sehingga y = 2.
Periksa ke 2x + y = 8: 2(3) + 2 = 8. Benar.
Jadi penyelesaiannya (3, 2).
TXT,
                    ],
                    [
                        'question' => 'Sebuah toko menjual 2 gelas teh dan 3 roti seharga Rp38.000. Pada hari yang sama, 1 gelas teh dan 2 roti seharga Rp22.000. Berapa harga satu gelas teh dan satu roti?',
                        'answer' => <<<'TXT'
Misalkan harga teh = x dan harga roti = y.
Persamaan: 2x + 3y = 38.000 dan x + 2y = 22.000.
Kalikan persamaan kedua dengan 2: 2x + 4y = 44.000.
Kurangkan dengan persamaan pertama: (2x + 4y) - (2x + 3y) = 44.000 - 38.000, sehingga y = 6.000.
Substitusi ke x + 2y = 22.000: x + 12.000 = 22.000, sehingga x = 10.000.
Jadi harga satu gelas teh Rp10.000 dan satu roti Rp6.000.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Lupa mengalikan seluruh suku pada persamaan saat menyamakan koefisien, misalnya hanya mengalikan suku x.',
                    'Salah tanda saat mengurangkan persamaan, misalnya (2x + 3y) - (x - y) seharusnya 2x + 3y - x + y.',
                    'Tidak memeriksa jawaban pada persamaan kedua, padahal pasangan nilai harus memenuhi kedua persamaan.',
                ],
                'summary' => 'SPLDV terdiri atas dua persamaan linear dengan dua variabel yang sama. Penyelesaiannya adalah pasangan nilai yang memenuhi kedua persamaan dan secara grafik merupakan titik potong dua garis. Metode substitusi mengganti satu variabel, sedangkan metode eliminasi menghilangkan satu variabel dengan menyamakan koefisien. Masalah sehari-hari dapat dimodelkan menjadi SPLDV lalu diselesaikan dan ditafsirkan.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Sistem Persamaan Linear Dua Variabel.',
                    'Larson, R., & Edwards, B. H. College Algebra (edisi 11). Cengage Learning.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Penyelesaian sistem x + y = 5 dan x - y = 1 adalah ....',
                    'options' => ['(2, 3)', '(3, 2)', '(4, 1)', '(1, 4)'],
                    'correct_answer' => '1',
                    'explanation' => 'Jumlahkan kedua persamaan: 2x = 6 sehingga x = 3. Substitusi ke x + y = 5 menghasilkan y = 2. Periksa: 3 + 2 = 5 dan 3 - 2 = 1.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jika y = 2x dan x + y = 9, maka nilai x adalah ....',
                    'options' => ['2', '3', '4', '6'],
                    'correct_answer' => '1',
                    'explanation' => 'Substitusi y = 2x ke x + y = 9: x + 2x = 9, sehingga 3x = 9 dan x = 3.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Penyelesaian sistem 2x + y = 7 dan x + y = 4 adalah ....',
                    'options' => ['(2, 3)', '(3, 1)', '(1, 5)', '(4, 0)'],
                    'correct_answer' => '1',
                    'explanation' => 'Kurangkan persamaan pertama dengan kedua: (2x + y) - (x + y) = 7 - 4, sehingga x = 3. Substitusi ke x + y = 4 menghasilkan y = 1.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sistem x + 2y = 6 dan 2x + 4y = 12 memiliki ....',
                    'options' => ['tepat satu penyelesaian', 'dua penyelesaian', 'tak hingga penyelesaian', 'tidak memiliki penyelesaian'],
                    'correct_answer' => '2',
                    'explanation' => 'Persamaan kedua adalah dua kali persamaan pertama, sehingga kedua garis berimpit. Semua pasangan yang memenuhi persamaan pertama juga memenuhi persamaan kedua (tak hingga penyelesaian).',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sistem 2x + y = 4 dan 2x + y = 6 memiliki ....',
                    'options' => ['tepat satu penyelesaian', 'tak hingga penyelesaian', 'tidak memiliki penyelesaian', 'penyelesaian (1, 2)'],
                    'correct_answer' => '2',
                    'explanation' => 'Kedua persamaan memiliki koefisien sama tetapi konstanta berbeda, sehingga garisnya sejajar dan tidak pernah berpotongan. Sistem tidak memiliki penyelesaian.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Sistem persamaan 2x + y = 4 dan 2x + y = 6 tidak memiliki penyelesaian.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Bila kedua persamaan dikurangkan akan diperoleh 0 = 2 yang mustahil. Secara grafik kedua garis sejajar.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Diketahui x + y = 10 dan x - y = 2. Nilai y adalah ....',
                    'correct_answer' => '4',
                    'explanation' => 'Jumlahkan kedua persamaan: 2x = 12 sehingga x = 6. Substitusi ke x + y = 10: 6 + y = 10, sehingga y = 4.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan langkah metode eliminasi untuk menyelesaikan sistem 3x + 2y = 12 dan x + 2y = 8, lalu tentukan penyelesaiannya.',
                    'correct_answer' => 'Karena koefisien y sudah sama, kurangkan persamaan pertama dengan persamaan kedua: (3x + 2y) - (x + 2y) = 12 - 8, sehingga 2x = 4 dan x = 2. Substitusikan x = 2 ke x + 2y = 8: 2 + 2y = 8, sehingga 2y = 6 dan y = 3. Jadi penyelesaiannya (2, 3). Periksa: 3(2) + 2(3) = 12 dan 2 + 6 = 8.',
                    'explanation' => 'Langkah kunci adalah menghilangkan y dengan mengurangkan kedua persamaan, lalu substitusi untuk memperoleh x = 2 dan y = 3.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Pada suatu pertunjukan, 2 tiket dewasa dan 3 tiket anak berharga Rp100.000. Sementara itu, 3 tiket dewasa dan 2 tiket anak berharga Rp110.000. Tentukan harga satu tiket dewasa dan satu tiket anak.',
                    'correct_answer' => 'Misalkan tiket dewasa = x dan tiket anak = y. Maka 2x + 3y = 100.000 dan 3x + 2y = 110.000. Kalikan persamaan pertama dengan 3 dan persamaan kedua dengan 2: 6x + 9y = 300.000 dan 6x + 4y = 220.000. Kurangkan: 5y = 80.000 sehingga y = 16.000. Substitusi ke 2x + 3y = 100.000: 2x + 48.000 = 100.000, sehingga 2x = 52.000 dan x = 26.000. Jadi tiket dewasa Rp26.000 dan tiket anak Rp16.000.',
                    'explanation' => 'Gunakan eliminasi untuk menghilangkan x dengan menyamakan koefisiennya, lalu substitusi untuk mendapatkan harga tiket anak. Hasil akhir: dewasa Rp26.000 dan anak Rp16.000.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Jumlah dua bilangan adalah 30 dan selisihnya 8. Tentukan kedua bilangan tersebut dengan menyusun SPLDV.',
                    'correct_answer' => 'Misalkan bilangan terbesar x dan terkecil y. Maka x + y = 30 dan x - y = 8. Jumlahkan: 2x = 38 sehingga x = 19. Substitusi: 19 + y = 30 sehingga y = 11. Jadi kedua bilangan adalah 19 dan 11.',
                    'explanation' => 'Model x + y = 30 dan x - y = 8 diselesaikan dengan penjumlahan kedua persamaan. Hasilnya 19 dan 11; periksa jumlah 30 dan selisih 8.',
                ],
            ],
        ],
    ],
];
