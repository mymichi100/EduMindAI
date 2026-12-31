<?php

/**
 * Perpustakaan Materi — Matematika (bagian 1: bab 1-3).
 * Konten ikut tersimpan di repository dan diimpor secara idempoten oleh
 * LibrarySeeder / php artisan library:import.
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
            'slug' => 'bilangan-real-dan-operasi-hitung',
            'title' => 'Bilangan Real dan Operasi Hitung',
            'description' => 'Mengenal jenis-jenis bilangan real, sifat operasi hitung, urutan pengerjaan, nilai mutlak, dan cara menggunakannya dalam masalah sehari-hari.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Membedakan bilangan asli, bilangan bulat, bilangan rasional, dan bilangan irasional.',
                    'Menerapkan sifat komutatif, asosiatif, dan distributif pada operasi hitung.',
                    'Menghitung operasi campuran bilangan bulat dan pecahan sesuai urutan pengerjaan.',
                    'Menentukan nilai mutlak dan menerapkannya pada masalah jarak atau selisih.',
                ],
                'competencies' => [
                    'Mengklasifikasikan bilangan ke dalam sistem bilangan real secara tepat.',
                    'Menghitung operasi hitung campuran dengan teliti tanpa kesalahan tanda.',
                    'Menyelesaikan masalah kontekstual sederhana menggunakan operasi bilangan real.',
                ],
                'introduction' => 'Hampir semua kegiatan sehari-hari melibatkan bilangan: membayar belanjaan, membaca suhu ruangan, mengukur panjang kain, atau menghitung kembalian. Supaya tidak salah hitung, kita perlu memahami jenis bilangan dan aturan pengerjaannya. Bab ini membangun dasar tersebut sebelum masuk ke aljabar dan topik lanjutan.',
                'theory' => [
                    [
                        'heading' => 'Sistem Bilangan Real',
                        'body' => <<<'TXT'
Bilangan real adalah semua bilangan yang dapat diletakkan pada garis bilangan. Bilangan real terbagi menjadi bilangan rasional dan bilangan irasional.

Bilangan rasional adalah bilangan yang dapat ditulis sebagai a/b dengan a dan b bilangan bulat dan b tidak sama dengan nol. Contohnya 5 (sama dengan 5/1), -3/4, dan 0,75 (sama dengan 3/4). Bilangan rasional memiliki bentuk desimal yang berhenti atau berulang, misalnya 1/3 = 0,333...

Bilangan irasional tidak dapat ditulis sebagai pecahan bilangan bulat. Bentuk desimalnya tidak berhenti dan tidak berulang. Contohnya akar dari 2 (1,41421356...), pi (3,14159265...), dan bilangan Euler e (2,71828182...). Bilangan asli, bilangan cacah, bilangan bulat, dan bilangan rasional semuanya termasuk bilangan real.
TXT,
                    ],
                    [
                        'heading' => 'Sifat Operasi Hitung',
                        'body' => <<<'TXT'
Operasi penjumlahan dan perkalian pada bilangan real memiliki sifat berikut:
- Komutatif: a + b = b + a dan a × b = b × a. Urutan bilangan tidak mengubah hasil.
- Asosiatif: (a + b) + c = a + (b + c) dan (a × b) × c = a × (b × c). Pengelompokan tidak mengubah hasil.
- Distributif: a × (b + c) = (a × b) + (a × c). Sifat ini dipakai untuk mempermudah perhitungan, misalnya 7 × 25 + 7 × 75 = 7 × (25 + 75) = 700.
- Identitas: penjumlahan dengan 0 tidak mengubah nilai; perkalian dengan 1 tidak mengubah nilai.
- Invers: lawan dari a adalah -a karena a + (-a) = 0; kebalikan dari a (a tidak nol) adalah 1/a karena a × (1/a) = 1.

Sifat-sifat ini berlaku untuk bilangan real, termasuk pecahan dan desimal. Pengurangan dan pembagian tidak bersifat komutatif, sehingga urutan bilangan pada dua operasi itu harus diperhatikan.
TXT,
                    ],
                    [
                        'heading' => 'Urutan Operasi Hitung dan Nilai Mutlak',
                        'body' => <<<'TXT'
Operasi hitung campuran dikerjakan dengan urutan: (1) operasi di dalam tanda kurung, (2) pangkat atau akar, (3) perkalian dan pembagian dari kiri ke kanan, (4) penjumlahan dan pengurangan dari kiri ke kanan.

Contoh: 10 - 2 × 3 + 8 : 4 = 10 - 6 + 2 = 6. Perhatikan bahwa 2 × 3 dihitung lebih dulu daripada pengurangan.

Nilai mutlak suatu bilangan, ditulis |x|, adalah jarak bilangan itu dari nol pada garis bilangan. Karena jarak selalu tidak negatif, |x| selalu lebih dari atau sama dengan nol. Contoh: |-7| = 7, |5| = 5, dan |0| = 0. Sifat pentingnya: |a × b| = |a| × |b| dan |a - b| menyatakan jarak antara a dan b.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Bilangan real', 'definition' => 'Gabungan semua bilangan rasional dan irasional yang dapat ditempatkan pada garis bilangan.'],
                    ['term' => 'Bilangan rasional', 'definition' => 'Bilangan yang dapat ditulis sebagai pecahan a/b dengan a dan b bulat serta b bukan nol.'],
                    ['term' => 'Bilangan irasional', 'definition' => 'Bilangan real yang tidak dapat ditulis sebagai pecahan bilangan bulat, desimalnya tidak berhenti dan tidak berulang.'],
                    ['term' => 'Nilai mutlak', 'definition' => 'Jarak suatu bilangan dari nol pada garis bilangan, ditulis |x| dan selalu tidak negatif.'],
                ],
                'applications' => [
                    'Membaca suhu ruang penyimpanan makanan di bawah nol, misalnya -5 derajat Celsius, dan menghitung perubahan suhunya.',
                    'Menghitung kembalian belanjaan di kantin dengan beberapa barang berbeda harga.',
                    'Menentukan selisih ketinggian dua tempat atau jarak dua titik pada garis bilangan menggunakan nilai mutlak.',
                ],
                'examples' => [
                    [
                        'question' => 'Hitunglah 12 + 3 × (-4) - (-2)^2.',
                        'answer' => <<<'TXT'
Langkah 1: kerjakan pangkat. (-2)^2 = (-2) × (-2) = 4.
Langkah 2: kerjakan perkalian. 3 × (-4) = -12.
Langkah 3: tulis ulang operasinya: 12 + (-12) - 4.
Langkah 4: hitung dari kiri ke kanan: 12 - 12 = 0, lalu 0 - 4 = -4.
Jadi hasilnya -4.
TXT,
                    ],
                    [
                        'question' => 'Hitunglah (3/4 + 0,5) : 0,25.',
                        'answer' => <<<'TXT'
Ubah semua ke pecahan: 3/4 = 0,75; 0,5 = 1/2; 0,25 = 1/4.
3/4 + 1/2 = 3/4 + 2/4 = 5/4.
Lalu (5/4) : (1/4) = (5/4) × (4/1) = 20/4 = 5.
Jadi hasilnya 5.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Mengerjakan penjumlahan sebelum perkalian, misalnya menganggap 10 - 2 × 3 sama dengan (10 - 2) × 3 = 24, padahal hasil yang benar 4.',
                    'Salah tanda saat mengalikan dua bilangan negatif; ingat (-) × (-) = (+).',
                    'Mengira semua bilangan berakar adalah irasional; akar dari 9 sama dengan 3 yang merupakan bilangan bulat, jadi rasional.',
                ],
                'summary' => 'Bilangan real terdiri atas bilangan rasional dan irasional. Bilangan rasional dapat ditulis sebagai pecahan a/b, sedangkan irasional memiliki desimal yang tidak berhenti dan tidak berulang. Operasi hitung mengikuti sifat komutatif, asosiatif, distributif, identitas, dan invers. Urutan pengerjaan adalah kurung, pangkat atau akar, perkalian dan pembagian, lalu penjumlahan dan pengurangan. Nilai mutlak menyatakan jarak dari nol dan selalu tidak negatif.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Bilangan Real dan Operasi Hitung.',
                    'Wolfram MathWorld. Real Number. https://mathworld.wolfram.com/RealNumber.html',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Manakah di antara bilangan berikut yang merupakan bilangan irasional?',
                    'options' => ['0,75', '22/7', 'akar dari 9', 'pi'],
                    'correct_answer' => '3',
                    'explanation' => 'Pi = 3,14159265... memiliki desimal yang tidak berhenti dan tidak berulang sehingga irasional. Nilai 0,75 = 3/4 rasional, 22/7 rasional (pecahan), dan akar dari 9 = 3 rasional.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Hasil dari 1/2 + 1/3 adalah ....',
                    'options' => ['1/5', '2/5', '5/6', '2/6'],
                    'correct_answer' => '2',
                    'explanation' => 'Samakan penyebut menjadi 6: 1/2 = 3/6 dan 1/3 = 2/6. Jumlahnya 3/6 + 2/6 = 5/6. Penyebut tidak dijumlahkan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai dari 2^3 × 2^2 adalah ....',
                    'options' => ['16', '32', '64', '128'],
                    'correct_answer' => '1',
                    'explanation' => 'Dengan sifat bilangan berpangkat, 2^3 × 2^2 = 2^(3+2) = 2^5 = 32.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sifat a × (b + c) = (a × b) + (a × c) disebut sifat ....',
                    'options' => ['Komutatif', 'Asosiatif', 'Distributif', 'Invers'],
                    'correct_answer' => '2',
                    'explanation' => 'Sifat yang menyebarkan perkalian terhadap penjumlahan disebut distributif. Komutatif berkaitan dengan pertukaran urutan, asosiatif dengan pengelompokan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Hasil dari |-7| + |3| adalah ....',
                    'options' => ['-10', '-4', '4', '10'],
                    'correct_answer' => '3',
                    'explanation' => '|-7| = 7 dan |3| = 3 karena nilai mutlak selalu tidak negatif. Jadi 7 + 3 = 10.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Setiap bilangan bulat termasuk bilangan rasional.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Setiap bilangan bulat a dapat ditulis sebagai a/1, sehingga memenuhi definisi bilangan rasional.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Hasil dari 5/6 - 1/3 adalah .... (tulis dalam bentuk pecahan paling sederhana atau desimal).',
                    'correct_answer' => '1/2|0,5|0.5',
                    'explanation' => 'Samakan penyebut: 1/3 = 2/6. Maka 5/6 - 2/6 = 3/6 = 1/2 = 0,5.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan dengan bahasamu sendiri mengapa akar dari 2 merupakan bilangan irasional.',
                    'correct_answer' => 'Akar dari 2 tidak dapat dinyatakan sebagai pecahan a/b dengan a dan b bilangan bulat dan b bukan nol. Nilai desimalnya 1,41421356... tidak berhenti dan tidak berulang. Bila diandaikan akar 2 = a/b dalam bentuk paling sederhana, maka 2 = a^2/b^2 sehingga a^2 = 2b^2. Akibatnya a genap, misalnya a = 2k, sehingga 4k^2 = 2b^2 atau b^2 = 2k^2. Ini membuat b juga genap. Bertentangan dengan a/b yang sudah paling sederhana, jadi pengandaian salah.',
                    'explanation' => 'Jawaban yang baik memuat dua hal: (1) definisi irasional, yaitu tidak dapat ditulis sebagai pecahan bilangan bulat dan desimalnya tidak berhenti atau berulang; (2) alasan singkat bahwa nilai akar 2 = 1,41421356... memenuhi ciri tersebut. Pembuktian kontradiksi nilai tambah.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Ibu membeli 3 kg beras seharga Rp12.500 per kg dan 2 botol minyak seharga Rp15.000 per botol. Ia membayar dengan 2 lembar uang Rp50.000. Berapa uang kembalian yang diterima Ibu? Tuliskan langkah perhitungannya.',
                    'correct_answer' => 'Harga beras = 3 × 12.500 = 37.500. Harga minyak = 2 × 15.000 = 30.000. Total belanja = 37.500 + 30.000 = 67.500. Uang dibayar = 2 × 50.000 = 100.000. Kembalian = 100.000 - 67.500 = Rp32.500.',
                    'explanation' => 'Kerjakan perkalian lebih dulu, jumlahkan total belanja, lalu kurangkan dari uang yang dibayarkan. Jawaban benar adalah Rp32.500.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Suhu di dalam ruang pendingin mula-mula -5 derajat Celsius. Setelah pintu dibuka, suhu naik 12 derajat Celsius, kemudian turun lagi 3 derajat Celsius setelah pintu ditutup. Tuliskan operasi bilangan yang menyatakan keadaan ini dan tentukan suhu akhirnya.',
                    'correct_answer' => 'Operasi: -5 + 12 - 3 = 7 - 3 = 4. Suhu akhir ruang pendingin adalah 4 derajat Celsius.',
                    'explanation' => 'Kenaikan suhu berarti penjumlahan dan penurunan berarti pengurangan. Operasi -5 + 12 - 3 dikerjakan dari kiri ke kanan: -5 + 12 = 7, lalu 7 - 3 = 4, jadi suhu akhirnya 4 derajat Celsius.',
                ],
            ],
        ],
        [
            'slug' => 'pecahan-desimal-dan-persentase',
            'title' => 'Pecahan, Desimal, dan Persentase',
            'description' => 'Menyederhanakan pecahan, melakukan operasi pecahan dan desimal, serta mengubah bentuk pecahan, desimal, dan persentase untuk menghitung diskon dan bagian dari keseluruhan.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menyederhanakan pecahan menggunakan faktor persekutuan terbesar (FPB).',
                    'Melakukan operasi penjumlahan, pengurangan, perkalian, dan pembagian pecahan serta desimal.',
                    'Mengubah bentuk pecahan menjadi desimal dan persentase, serta sebaliknya.',
                    'Menghitung persentase, diskon, dan perubahan nilai dalam masalah sehari-hari.',
                ],
                'competencies' => [
                    'Menyelesaikan operasi hitung pecahan dan desimal dengan prosedur yang benar.',
                    'Mengonversi bentuk bilangan secara cepat dan tepat.',
                    'Menghitung persentase harga, diskon, dan bagian dari suatu jumlah.',
                ],
                'introduction' => 'Pecahan, desimal, dan persentase adalah tiga cara menulis bagian dari keseluruhan. Ketiganya sering muncul saat kita belanja diskon, membaca nilai rapor, mengikuti resep masakan, atau membandingkan data. Dengan menguasai konversinya, kamu dapat memilih bentuk yang paling mudah untuk suatu perhitungan.',
                'theory' => [
                    [
                        'heading' => 'Pecahan Senilai, FPB, dan KPK',
                        'body' => <<<'TXT'
Pecahan a/b menyatakan a bagian dari b bagian yang sama besar. Pecahan senilai memiliki nilai yang sama walaupun pembilang dan penyebutnya berbeda, misalnya 1/2 = 2/4 = 50/100. Pecahan senilai diperoleh dengan mengalikan atau membagi pembilang dan penyebut dengan bilangan yang sama (bukan nol).

Pecahan paling sederhana diperoleh dengan membagi pembilang dan penyebut dengan faktor persekutuan terbesar (FPB). Contoh: FPB dari 18 dan 24 adalah 6, sehingga 18/24 = 3/4.

Untuk menjumlahkan atau mengurangkan pecahan dengan penyebut berbeda, cari penyebut bersama, misalnya kelipatan persekutuan terkecil (KPK) dari penyebutnya. Contoh: untuk 2/3 dan 3/4, KPK dari 3 dan 4 adalah 12, sehingga 2/3 = 8/12 dan 3/4 = 9/12.
TXT,
                    ],
                    [
                        'heading' => 'Operasi Pecahan dan Desimal',
                        'body' => <<<'TXT'
Penjumlahan dan pengurangan pecahan: samakan penyebut, jumlahkan atau kurangkan pembilang, lalu sederhanakan bila perlu. Contoh: 2/3 + 3/4 = 8/12 + 9/12 = 17/12 = 1 5/12.

Perkalian pecahan: kalikan pembilang dengan pembilang dan penyebut dengan penyebut. Contoh: (2/5) × (3/4) = 6/20 = 3/10. Pembagian pecahan: kalikan dengan kebalikan pembaginya. Contoh: (3/4) : (2/5) = (3/4) × (5/2) = 15/8.

Pada desimal, penjumlahan dan pengurangan dilakukan dengan meluruskan tanda koma. Perkalian desimal dilakukan seperti bilangan bulat, lalu jumlah angka di belakang koma dihitung. Contoh: 0,25 × 1,2 = 0,3 karena 25 × 12 = 300 dan ada tiga angka di belakang koma (0,300). Untuk pembagian, bisa mengubah ke pecahan atau menggeser koma pada pembagi dan yang dibagi.
TXT,
                    ],
                    [
                        'heading' => 'Persentase dan Penerapannya',
                        'body' => <<<'TXT'
Persen berarti "per seratus". Persentase p% sama dengan p/100. Contoh: 25% = 25/100 = 1/4 = 0,25.

Cara mengubah pecahan ke persen: kalikan dengan 100%. Contoh: 3/5 × 100% = 60%. Cara mengubah desimal ke persen: kalikan dengan 100, misalnya 0,08 = 8%.

Menghitung persentase dari suatu nilai: hasil = (persen/100) × nilai. Contoh: 15% dari Rp80.000 = 0,15 × 80.000 = Rp12.000.

Diskon berarti potongan harga. Harga bayar = harga awal - diskon. Contoh: harga Rp150.000 dengan diskon 20% berarti diskon = 0,20 × 150.000 = Rp30.000, sehingga harga bayar Rp120.000. Diskon 20% sama artinya dengan membayar 80% dari harga awal.

Perubahan persentase dihitung dengan (nilai baru - nilai lama) / nilai lama × 100%. Hasil positif berarti kenaikan, hasil negatif berarti penurunan.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Pecahan senilai', 'definition' => 'Pecahan berbeda bentuk yang memiliki nilai sama, misalnya 1/2 dan 2/4.'],
                    ['term' => 'FPB', 'definition' => 'Faktor persekutuan terbesar, yaitu bilangan terbesar yang membagi habis dua bilangan atau lebih.'],
                    ['term' => 'KPK', 'definition' => 'Kelipatan persekutuan terkecil, yaitu kelipatan bersama terkecil dari dua bilangan atau lebih.'],
                    ['term' => 'Persentase', 'definition' => 'Bilangan yang menyatakan bagian dari seratus; p% berarti p/100.'],
                    ['term' => 'Diskon', 'definition' => 'Potongan harga yang biasanya dinyatakan dalam persen dari harga awal.'],
                ],
                'applications' => [
                    'Menghitung harga akhir pakaian saat toko memberi diskon 20% atau 30%.',
                    'Menyesuaikan takaran resep ketika memasak untuk setengah atau dua kali jumlah porsi.',
                    'Menghitung persentase kehadiran siswa selama satu semester dari jumlah hari hadir dibanding hari sekolah.',
                ],
                'examples' => [
                    [
                        'question' => 'Hitunglah 2/3 + 3/4, lalu tulis hasilnya dalam bentuk pecahan campuran.',
                        'answer' => <<<'TXT'
KPK dari 3 dan 4 adalah 12.
2/3 = 8/12 dan 3/4 = 9/12.
Jumlahnya 8/12 + 9/12 = 17/12.
Karena 17 = 1 × 12 + 5, maka 17/12 = 1 5/12.
Jadi hasilnya 1 5/12.
TXT,
                    ],
                    [
                        'question' => 'Sebuah tas berharga Rp150.000 mendapat diskon 20%. Berapa harga yang harus dibayar dan berapa besar potongannya?',
                        'answer' => <<<'TXT'
Diskon = 20% × 150.000 = 0,20 × 150.000 = 30.000.
Harga bayar = 150.000 - 30.000 = 120.000.
Cara lain: membayar 80% × 150.000 = 0,8 × 150.000 = 120.000.
Jadi potongannya Rp30.000 dan harga yang dibayar Rp120.000.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menjumlahkan penyebut saat menjumlahkan pecahan, misalnya menganggap 1/2 + 1/3 = 2/5. Penyebut harus disamakan lebih dulu sehingga hasilnya 5/6.',
                    'Mengira diskon 20% berarti harga dikurangi 20 rupiah, padahal 20% dari harga awal.',
                    'Lupa menyederhanakan hasil akhir, misalnya menulis 6/8 padahal bentuk paling sederhananya 3/4.',
                ],
                'summary' => 'Pecahan senilai diperoleh dengan mengalikan atau membagi pembilang dan penyebut dengan bilangan yang sama. Operasi pecahan memerlukan penyebut yang sama untuk penjumlahan dan pengurangan, sedangkan perkalian dan pembagian memakai aturan pembilang dan penyebut. Persen berarti per seratus sehingga mudah dikonversi dengan pecahan dan desimal. Persentase dipakai untuk menghitung diskon, bagian dari keseluruhan, dan perubahan nilai.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Pecahan, Desimal, dan Persentase.',
                    'National Council of Teachers of Mathematics (NCTM). Ratio, Proportion, and Percent Resources.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Bentuk paling sederhana dari pecahan 18/24 adalah ....',
                    'options' => ['2/3', '3/4', '4/5', '6/8'],
                    'correct_answer' => '1',
                    'explanation' => 'FPB dari 18 dan 24 adalah 6. Bagi keduanya dengan 6: 18 : 6 = 3 dan 24 : 6 = 4, sehingga bentuk sederhananya 3/4.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Hasil dari 2/5 × 3/4 adalah ....',
                    'options' => ['5/9', '6/20', '3/10', '8/15'],
                    'correct_answer' => '2',
                    'explanation' => 'Perkalian pecahan dilakukan dengan mengalikan pembilang dan penyebut: (2 × 3)/(5 × 4) = 6/20. Setelah disederhanakan dengan FPB 2, hasilnya 3/10.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Bentuk persen dari 0,08 adalah ....',
                    'options' => ['0,08%', '0,8%', '8%', '80%'],
                    'correct_answer' => '2',
                    'explanation' => 'Untuk mengubah desimal ke persen, kalikan dengan 100. Maka 0,08 × 100 = 8, sehingga 0,08 = 8%.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai 15% dari Rp80.000 adalah ....',
                    'options' => ['Rp8.000', 'Rp12.000', 'Rp15.000', 'Rp20.000'],
                    'correct_answer' => '1',
                    'explanation' => '15% = 0,15. Maka 0,15 × 80.000 = 12.000. Jadi nilainya Rp12.000.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Hasil dari 0,25 × 1,2 adalah ....',
                    'options' => ['0,03', '0,3', '3', '30'],
                    'correct_answer' => '1',
                    'explanation' => '25 × 12 = 300. Ada tiga angka di belakang koma (dua dari 0,25 dan satu dari 1,2), sehingga hasilnya 0,300 = 0,3.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Pecahan 3/5 sama nilainya dengan 60%.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. 3/5 × 100% = 300/5 % = 60%.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Hasil dari 3/4 : 1/2 adalah .... (tulis dalam bentuk pecahan atau desimal).',
                    'correct_answer' => '3/2|1,5|1 1/2|1 1/2',
                    'explanation' => 'Membagi dengan 1/2 sama dengan mengalikan dengan 2/1: (3/4) × (2/1) = 6/4 = 3/2 = 1,5.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan langkah mengubah pecahan 7/8 menjadi desimal dan persentase.',
                    'correct_answer' => 'Bagi 7 dengan 8: 7 : 8 = 0,875. Jadi bentuk desimalnya 0,875. Untuk persen, kalikan 0,875 dengan 100%, hasilnya 87,5%. Bisa juga dengan 7/8 × 100% = 700/8 % = 87,5%.',
                    'explanation' => 'Jawaban benar memuat hasil desimal 0,875 dan persen 87,5% beserta langkah pembagian atau perkalian 100%.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah toko sepatu memberi diskon 25% untuk sepatu seharga Rp240.000. Setelah diskon, harga sepatu naik lagi karena ada pajak sebesar 10% dari harga setelah diskon. Berapa harga akhir yang dibayar pembeli?',
                    'correct_answer' => 'Harga setelah diskon = 75% × 240.000 = 180.000. Pajak = 10% × 180.000 = 18.000. Harga akhir = 180.000 + 18.000 = Rp198.000.',
                    'explanation' => 'Diskon 25% berarti membayar 75% dari harga awal: Rp180.000. Pajak 10% dihitung dari harga setelah diskon, yaitu Rp18.000. Harga akhir Rp198.000. Kesalahan umum adalah menghitung pajak dari harga awal Rp240.000.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Resep bolu membutuhkan 3/4 cangkir gula untuk 1 resep. Kamu ingin membuat 2 1/2 resep. Berapa cangkir gula yang dibutuhkan?',
                    'correct_answer' => '2 1/2 = 5/2. Kebutuhan gula = 3/4 × 5/2 = 15/8 = 1 7/8 cangkir.',
                    'explanation' => 'Ubah pecahan campuran menjadi pecahan biasa, lalu kalikan: (3/4) × (5/2) = 15/8. Bentuk campurannya 1 7/8 cangkir. Jawaban juga boleh ditulis desimal 1,875 cangkir.',
                ],
            ],
        ],
        [
            'slug' => 'perbandingan-dan-skala',
            'title' => 'Perbandingan dan Skala',
            'description' => 'Memahami rasio, perbandingan senilai dan berbalik nilai, skala pada peta, serta kecepatan, jarak, dan waktu dalam masalah nyata.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menyatakan perbandingan dua besaran dalam bentuk paling sederhana.',
                    'Membedakan perbandingan senilai dan perbandingan berbalik nilai.',
                    'Menggunakan skala untuk menghitung jarak sebenarnya atau jarak pada peta.',
                    'Menyelesaikan masalah kecepatan, jarak, dan waktu dengan rumus yang sesuai.',
                ],
                'competencies' => [
                    'Menyelesaikan masalah perbandingan senilai dan berbalik nilai melalui tabel, perbandingan, atau perkalian silang.',
                    'Menentukan ukuran sebenarnya dari gambar berskala.',
                    'Menghitung kecepatan rata-rata, jarak, atau waktu tempuh.',
                ],
                'introduction' => 'Perbandingan dipakai saat kita membandingkan harga per buah, membaca peta, mencampur bahan, atau memperkirakan waktu perjalanan. Kunci utama untuk memilih cara hitung yang tepat adalah mengenali apakah dua besaran berubah searah atau berbanding terbalik. Bab ini membahas keduanya beserta penerapan skala dan kecepatan.',
                'theory' => [
                    [
                        'heading' => 'Rasio dan Perbandingan Senilai',
                        'body' => <<<'TXT'
Rasio menyatakan perbandingan dua besaran sejenis, misalnya banyak buku dibanding banyak pensil. Rasio 6 : 8 dapat disederhanakan dengan membagi keduanya dengan FPB 2 menjadi 3 : 4. Rasio dapat ditulis sebagai pecahan, misalnya 3/4, selama satuannya sama.

Perbandingan senilai terjadi bila kenaikan satu besaran diikuti kenaikan besaran lain dengan perbandingan yang tetap. Contoh: banyak buku dan total harga. Bila 3 buku berharga Rp30.000, maka 5 buku berharga (5/3) × 30.000 = Rp50.000.

Cara umum perbandingan senilai: a1/a2 = b1/b2. Perkalian silang menghasilkan a1 × b2 = a2 × b1. Perbandingan senilai juga dapat diselesaikan dengan mencari nilai satu satuan lebih dahulu.
TXT,
                    ],
                    [
                        'heading' => 'Perbandingan Berbalik Nilai',
                        'body' => <<<'TXT'
Perbandingan berbalik nilai terjadi bila kenaikan satu besaran menyebabkan penurunan besaran lain dengan hasil kali yang tetap. Contoh: jumlah pekerja dan lama waktu menyelesaikan pekerjaan. Bila 6 pekerja memerlukan 12 hari, maka 8 pekerja memerlukan waktu lebih singkat.

Rumusnya: a1 × b1 = a2 × b2. Pada contoh tadi, 6 × 12 = 8 × b2, sehingga b2 = 72/8 = 9 hari.

Perbedaan penting: pada senilai, hasil bagi tetap (a1/a2 = b1/b2); pada berbalik nilai, hasil kali tetap (a1 × b1 = a2 × b2). Selalu tanyakan: jika satu naik, apakah yang lain ikut naik atau justru turun?
TXT,
                    ],
                    [
                        'heading' => 'Skala serta Kecepatan, Jarak, dan Waktu',
                        'body' => <<<'TXT'
Skala adalah perbandingan antara jarak pada gambar (peta) dan jarak sebenarnya dengan satuan yang sama. Skala 1 : 500.000 berarti 1 cm pada peta mewakili 500.000 cm pada jarak sebenarnya. Karena 500.000 cm = 5 km, maka 1 cm mewakili 5 km.

Jarak sebenarnya = jarak pada peta × skala (penyebut skala). Jarak pada peta = jarak sebenarnya : penyebut skala. Contoh: peta berskala 1 : 500.000 dengan jarak 4 cm mewakili 4 × 500.000 cm = 2.000.000 cm = 20 km.

Kecepatan rata-rata = jarak : waktu. Jika kecepatan dan waktu diketahui, jarak = kecepatan × waktu. Jika jarak dan kecepatan diketahui, waktu = jarak : kecepatan. Pastikan satuan sesuai, misalnya km/jam dengan jam, atau m/s dengan detik.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Rasio', 'definition' => 'Perbandingan dua besaran sejenis yang dapat disederhanakan, misalnya 3 : 4.'],
                    ['term' => 'Perbandingan senilai', 'definition' => 'Perbandingan dua besaran yang berubah searah dengan hasil bagi tetap.'],
                    ['term' => 'Perbandingan berbalik nilai', 'definition' => 'Perbandingan dua besaran yang berubah berlawanan arah dengan hasil kali tetap.'],
                    ['term' => 'Skala', 'definition' => 'Perbandingan jarak pada gambar dengan jarak sebenarnya, misalnya 1 : 500.000.'],
                ],
                'applications' => [
                    'Membaca peta atau denah rumah untuk memperkirakan jarak sebenarnya.',
                    'Menghitung banyak bahan yang dibutuhkan saat membuat kopi atau kue untuk jumlah porsi yang berbeda.',
                    'Memperkirakan waktu tempuh ke sekolah berdasarkan jarak dan kecepatan perjalanan.',
                ],
                'examples' => [
                    [
                        'question' => 'Jarak dua kota pada peta berskala 1 : 500.000 adalah 4 cm. Berapa jarak sebenarnya kedua kota tersebut dalam kilometer?',
                        'answer' => <<<'TXT'
Jarak sebenarnya = jarak pada peta × penyebut skala = 4 × 500.000 = 2.000.000 cm.
Ubah ke kilometer: 2.000.000 cm : 100.000 = 20 km.
Jadi jarak sebenarnya 20 km.
TXT,
                    ],
                    [
                        'question' => 'Enam orang pekerja dapat menyelesaikan sebuah proyek dalam 12 hari. Jika pekerja ditambah menjadi 8 orang dengan kecepatan kerja yang sama, berapa hari proyek selesai?',
                        'answer' => <<<'TXT'
Banyak pekerja dan lama kerja berbanding berbalik nilai karena semakin banyak pekerja, semakin singkat waktunya.
Gunakan a1 × b1 = a2 × b2: 6 × 12 = 8 × b2.
72 = 8 × b2, sehingga b2 = 9.
Jadi proyek selesai dalam 9 hari.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Memakai rumus senilai (a1/a2 = b1/b2) untuk masalah berbalik nilai seperti jumlah pekerja dan waktu penyelesaian.',
                    'Lupa menyamakan satuan pada skala, misalnya langsung menganggap 4 cm pada peta berarti 4 × 500.000 km.',
                    'Menyederhanakan rasio dengan menambah atau mengurangi, bukan membagi kedua bilangan dengan FPB yang sama.',
                ],
                'summary' => 'Rasio membandingkan dua besaran sejenis dan dapat disederhanakan. Perbandingan senilai berlaku saat dua besaran berubah searah dengan hasil bagi tetap, sedangkan perbandingan berbalik nilai berlaku saat hasil kalinya tetap. Skala menyatakan perbandingan jarak gambar dengan jarak sebenarnya. Kecepatan rata-rata adalah jarak dibagi waktu, sehingga jarak dan waktu dapat dihitung bila dua besaran lainnya diketahui.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Rasio, Laju, dan Perbandingan.',
                    'Badan Informasi Geospasial. Pengetahuan Dasar Peta dan Skala.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Bentuk paling sederhana dari perbandingan 18 : 24 adalah ....',
                    'options' => ['2 : 3', '3 : 4', '4 : 5', '6 : 8'],
                    'correct_answer' => '1',
                    'explanation' => 'FPB dari 18 dan 24 adalah 6. Bagi keduanya: 18 : 6 = 3 dan 24 : 6 = 4, sehingga perbandingannya 3 : 4.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jarak dua tempat pada peta berskala 1 : 250.000 adalah 6 cm. Jarak sebenarnya kedua tempat itu adalah ....',
                    'options' => ['1,5 km', '15 km', '150 km', '1.500 km'],
                    'correct_answer' => '1',
                    'explanation' => 'Jarak sebenarnya = 6 × 250.000 = 1.500.000 cm. Karena 100.000 cm = 1 km, hasilnya 1.500.000 : 100.000 = 15 km.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sebuah mobil menempuh jarak 180 km dalam waktu 3 jam. Kecepatan rata-rata mobil tersebut adalah ....',
                    'options' => ['45 km/jam', '54 km/jam', '60 km/jam', '90 km/jam'],
                    'correct_answer' => '2',
                    'explanation' => 'Kecepatan rata-rata = jarak : waktu = 180 : 3 = 60 km/jam.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Bila 4 buku berharga Rp48.000, harga 7 buku yang sama adalah ....',
                    'options' => ['Rp72.000', 'Rp84.000', 'Rp96.000', 'Rp112.000'],
                    'correct_answer' => '1',
                    'explanation' => 'Harga 1 buku = 48.000 : 4 = Rp12.000. Harga 7 buku = 7 × 12.000 = Rp84.000.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Manakah pasangan besaran berikut yang merupakan perbandingan berbalik nilai?',
                    'options' => ['Banyak pensil dan total harga', 'Jarak dan waktu dengan kecepatan tetap', 'Kecepatan dan waktu untuk jarak tetap', 'Banyak porsi dan banyak bahan makanan'],
                    'correct_answer' => '2',
                    'explanation' => 'Untuk jarak yang tetap, semakin tinggi kecepatan semakin singkat waktu tempuhnya. Hasil kali kecepatan dan waktu sama dengan jarak (tetap), sehingga berbanding berbalik nilai.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Pada perbandingan senilai, hasil kali kedua besaran selalu tetap.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Pada perbandingan senilai yang tetap adalah hasil bagi (a1/a2 = b1/b2). Hasil kali tetap berlaku pada perbandingan berbalik nilai.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Skala 1 : 200 berarti 1 cm pada gambar mewakili ... cm pada ukuran sebenarnya.',
                    'correct_answer' => '200',
                    'explanation' => 'Skala 1 : 200 menyatakan perbandingan satu satuan pada gambar sama dengan 200 satuan sebenarnya. Jadi 1 cm mewakili 200 cm.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan perbandingan senilai dan perbandingan berbalik nilai, lalu berikan satu contoh masing-masing.',
                    'correct_answer' => 'Perbandingan senilai terjadi bila satu besaran naik, besaran lain ikut naik dengan perbandingan tetap, sehingga hasil bagi tetap. Contoh: banyak buku dan total harga; bila 3 buku Rp30.000 maka 6 buku Rp60.000. Perbandingan berbalik nilai terjadi bila satu besaran naik, besaran lain turun dengan hasil kali tetap. Contoh: banyak pekerja dan lama pengerjaan; 6 pekerja 12 hari setara dengan 8 pekerja 9 hari karena 6 × 12 = 8 × 9.',
                    'explanation' => 'Jawaban lengkap memuat ciri hasil bagi tetap untuk senilai dan hasil kali tetap untuk berbalik nilai, disertai contoh yang sesuai dan benar.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah bus menempuh perjalanan dari kota A ke kota B selama 2 jam 30 menit dengan kecepatan rata-rata 60 km/jam. Jika bus beristirahat 20 menit di tengah jalan, berapa jarak kota A ke kota B?',
                    'correct_answer' => 'Waktu tempuh di jalan = 2 jam 30 menit = 2,5 jam (waktu istirahat tidak dihitung dalam kecepatan rata-rata perjalanan). Jarak = kecepatan × waktu = 60 × 2,5 = 150 km. Jadi jarak kota A ke kota B adalah 150 km.',
                    'explanation' => 'Kecepatan rata-rata dihitung terhadap waktu bergerak di jalan, yaitu 2,5 jam. Jarak = 60 × 2,5 = 150 km. Waktu istirahat tidak menambah jarak tempuh.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Untuk membuat 4 gelas es teh, Ibu membutuhkan 6 sendok gula. Berapa sendok gula yang dibutuhkan untuk membuat 10 gelas es teh dengan resep yang sama?',
                    'correct_answer' => 'Banyak gelas dan gula berbanding senilai. Gula per gelas = 6 : 4 = 1,5 sendok. Untuk 10 gelas = 10 × 1,5 = 15 sendok gula. Cara lain: (10/4) × 6 = 15 sendok.',
                    'explanation' => 'Karena resep sama, kebutuhan gula sebanding dengan jumlah gelas. Hasilnya 15 sendok gula.',
                ],
            ],
        ],
    ],
];
