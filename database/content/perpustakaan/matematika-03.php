<?php

/**
 * Perpustakaan Materi — Matematika (bagian 3: bab 7-9).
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
            'slug' => 'persamaan-dan-fungsi-kuadrat',
            'title' => 'Persamaan dan Fungsi Kuadrat',
            'description' => 'Menyelesaikan persamaan kuadrat dengan faktorisasi, kuadrat sempurna, dan rumus abc, lalu mempelajari sifat grafik fungsi kuadrat beserta titik puncaknya.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menentukan akar-akar persamaan kuadrat dengan faktorisasi dan rumus abc.',
                    'Menghitung diskriminan dan menentukan sifat akar-akar persamaan kuadrat.',
                    'Menentukan sumbu simetri, titik puncak, dan arah grafik fungsi kuadrat.',
                    'Menyelesaikan masalah kontekstual yang dimodelkan dengan persamaan kuadrat.',
                ],
                'competencies' => [
                    'Memilih metode penyelesaian persamaan kuadrat yang sesuai.',
                    'Menggambar sketsa grafik fungsi kuadrat berdasarkan sifat-sifatnya.',
                    'Menerapkan persamaan kuadrat pada masalah luas, tinggi, dan lintasan benda.',
                ],
                'introduction' => 'Persamaan kuadrat muncul saat kita menghitung luas kebun dengan selisih panjang dan lebar tertentu, atau menghitung waktu benda mencapai ketinggian maksimum. Bab ini membahas cara mencari akar persamaan kuadrat dan membaca sifat grafiknya. Pemahaman ini juga menjadi bekal untuk materi fungsi, geometri, dan kalkulus.',
                'theory' => [
                    [
                        'heading' => 'Bentuk Umum dan Faktorisasi',
                        'body' => <<<'TXT'
Persamaan kuadrat adalah persamaan berbentuk ax^2 + bx + c = 0 dengan a, b, c bilangan real dan a tidak sama dengan nol. Contoh: x^2 - 5x + 6 = 0.

Nilai x yang memenuhi persamaan disebut akar atau penyelesaian. Salah satu cara mencari akar adalah faktorisasi. Untuk x^2 + bx + c = 0, cari dua bilangan yang hasil kalinya c dan jumlahnya b. Pada x^2 - 5x + 6 = 0, bilangan itu adalah -2 dan -3 karena (-2)(-3) = 2 dan -2 + (-3) = -5, sehingga x^2 - 5x + 6 = (x - 2)(x - 3) = 0. Dengan sifat hasil kali nol, x - 2 = 0 atau x - 3 = 0, jadi x = 2 atau x = 3.

Metode melengkapi kuadrat mengubah ax^2 + bx + c menjadi bentuk (x + p)^2 = q, lalu ditarik akarnya. Metode ini berguna ketika bentuk tidak mudah difaktorkan.
TXT,
                    ],
                    [
                        'heading' => 'Rumus abc, Diskriminan, dan Sifat Akar',
                        'body' => <<<'TXT'
Rumus abc (rumus kuadrat) menyatakan akar persamaan ax^2 + bx + c = 0 adalah:
x = (-b ± akar(b^2 - 4ac)) / (2a).

Diskriminan didefinisikan D = b^2 - 4ac. Nilai D menentukan sifat akar:
- D > 0: dua akar real berbeda.
- D = 0: dua akar real sama (akar kembar) x = -b/(2a).
- D < 0: tidak memiliki akar real.

Contoh: 2x^2 + 3x - 5 = 0 memiliki a = 2, b = 3, c = -5. Maka D = 9 - 4(2)(-5) = 9 + 40 = 49. Karena D > 0 ada dua akar real berbeda: x = (-3 ± 7)/4, sehingga x = 1 atau x = -5/2.

Sifat akar: jumlah akar x1 + x2 = -b/a, hasil kali akar x1 × x2 = c/a.
TXT,
                    ],
                    [
                        'heading' => 'Fungsi Kuadrat dan Grafiknya',
                        'body' => <<<'TXT'
Fungsi kuadrat berbentuk f(x) = ax^2 + bx + c dengan a tidak sama dengan nol. Grafiknya berupa parabola. Bila a > 0, parabola terbuka ke atas dan memiliki titik minimum; bila a < 0, parabola terbuka ke bawah dan memiliki titik maksimum.

Sumbu simetri parabola adalah garis x = -b/(2a). Titik puncak (titik balik) berada pada x = -b/(2a) dengan nilai y = f(-b/(2a)). Titik potong sumbu y adalah (0, c). Titik potong sumbu x (bila ada) adalah akar-akar persamaan f(x) = 0.

Contoh: f(x) = x^2 - 4x + 3. Sumbu simetri x = -(-4)/(2 × 1) = 2. Nilai minimum f(2) = 4 - 8 + 3 = -1, sehingga titik puncaknya (2, -1). Titik potong sumbu y adalah (0, 3). Akar-akarnya x = 1 dan x = 3 sehingga parabola memotong sumbu x di (1, 0) dan (3, 0).
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Persamaan kuadrat', 'definition' => 'Persamaan berbentuk ax^2 + bx + c = 0 dengan a bukan nol.'],
                    ['term' => 'Diskriminan', 'definition' => 'Nilai D = b^2 - 4ac yang menentukan banyak dan sifat akar persamaan kuadrat.'],
                    ['term' => 'Akar persamaan', 'definition' => 'Nilai x yang membuat persamaan kuadrat bernilai benar.'],
                    ['term' => 'Parabola', 'definition' => 'Bentuk grafik fungsi kuadrat, terbuka ke atas bila a > 0 dan ke bawah bila a < 0.'],
                    ['term' => 'Titik puncak', 'definition' => 'Titik tertinggi atau terendah parabola yang terletak pada sumbu simetri.'],
                ],
                'applications' => [
                    'Menentukan ukuran kebun persegi panjang bila luas dan selisih panjang-lebarnya diketahui.',
                    'Menghitung tinggi maksimum bola atau roket yang dilempar vertikal.',
                    'Menentukan waktu benda jatuh kembali ke tanah dari ketinggian tertentu.',
                ],
                'examples' => [
                    [
                        'question' => 'Selesaikan persamaan x^2 - 5x + 6 = 0 dengan faktorisasi.',
                        'answer' => <<<'TXT'
Cari dua bilangan yang hasil kalinya 6 dan jumlahnya -5, yaitu -2 dan -3.
Tulis x^2 - 5x + 6 = (x - 2)(x - 3).
Maka (x - 2)(x - 3) = 0, sehingga x - 2 = 0 atau x - 3 = 0.
Jadi akar-akarnya x = 2 atau x = 3.
TXT,
                    ],
                    [
                        'question' => 'Tentukan titik puncak dan arah grafik fungsi f(x) = x^2 - 4x + 3.',
                        'answer' => <<<'TXT'
Karena a = 1 > 0, parabola terbuka ke atas dan memiliki titik minimum.
Sumbu simetri: x = -b/(2a) = -(-4)/(2 × 1) = 2.
Nilai minimum: f(2) = 2^2 - 4(2) + 3 = 4 - 8 + 3 = -1.
Jadi titik puncaknya (2, -1) dan parabola terbuka ke atas.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menganggap D = 0 berarti tidak punya akar; yang benar D = 0 berarti akar kembar, sedangkan D < 0 berarti tidak punya akar real.',
                    'Menulis rumus abc dengan penyebut a, padahal seharusnya 2a.',
                    'Saat memfaktorkan x^2 + bx + c, memilih dua bilangan yang jumlahnya c dan hasil kalinya b (tertukar).',
                ],
                'summary' => 'Persamaan kuadrat ax^2 + bx + c = 0 dapat diselesaikan dengan faktorisasi, melengkapi kuadrat, atau rumus abc x = (-b ± akar(b^2 - 4ac))/(2a). Diskriminan D = b^2 - 4ac menentukan sifat akar: D > 0 dua akar berbeda, D = 0 akar kembar, D < 0 tidak memiliki akar real. Grafik fungsi kuadrat berupa parabola dengan sumbu simetri x = -b/(2a) dan titik puncak pada sumbu tersebut.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Persamaan dan Fungsi Kuadrat.',
                    'Larson, R., & Edwards, B. H. College Algebra (edisi 11). Cengage Learning.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Akar-akar persamaan x^2 - 7x + 12 = 0 adalah ....',
                    'options' => ['x = 2 atau x = 6', 'x = 3 atau x = 4', 'x = -3 atau x = -4', 'x = 1 atau x = 12'],
                    'correct_answer' => '1',
                    'explanation' => 'Cari dua bilangan yang hasil kalinya 12 dan jumlahnya 7, yaitu 3 dan 4. Maka (x - 3)(x - 4) = 0 sehingga x = 3 atau x = 4.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Diskriminan dari persamaan x^2 + 4x + 4 = 0 adalah ....',
                    'options' => ['-8', '0', '8', '16'],
                    'correct_answer' => '1',
                    'explanation' => 'D = b^2 - 4ac = 4^2 - 4(1)(4) = 16 - 16 = 0. Persamaan ini memiliki akar kembar x = -2.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sumbu simetri grafik fungsi f(x) = x^2 - 6x + 5 adalah ....',
                    'options' => ['x = -3', 'x = 3', 'x = 6', 'x = 5'],
                    'correct_answer' => '1',
                    'explanation' => 'Sumbu simetri x = -b/(2a) = -(-6)/(2 × 1) = 3.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Titik puncak grafik f(x) = x^2 - 2x - 3 adalah ....',
                    'options' => ['(1, -4)', '(-1, -4)', '(1, 4)', '(-1, 0)'],
                    'correct_answer' => '0',
                    'explanation' => 'Sumbu simetri x = -(-2)/(2) = 1. Nilai f(1) = 1 - 2 - 3 = -4. Jadi titik puncaknya (1, -4).',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jumlah akar-akar persamaan 2x^2 - 8x + 3 = 0 adalah ....',
                    'options' => ['-4', '3/2', '4', '8'],
                    'correct_answer' => '2',
                    'explanation' => 'Jumlah akar x1 + x2 = -b/a = -(-8)/2 = 4.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Persamaan kuadrat dengan diskriminan negatif tidak memiliki akar real.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Bila D < 0, akar dari D tidak real sehingga persamaan tidak memiliki akar real.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Diskriminan dari persamaan x^2 - 2x + 5 = 0 adalah ....',
                    'correct_answer' => '-16',
                    'explanation' => 'D = b^2 - 4ac = (-2)^2 - 4(1)(5) = 4 - 20 = -16. Karena negatif, persamaan tidak memiliki akar real.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Selesaikan persamaan x^2 + 2x - 8 = 0 dan tuliskan langkahnya.',
                    'correct_answer' => 'Cari dua bilangan yang hasil kalinya -8 dan jumlahnya 2, yaitu 4 dan -2. Maka x^2 + 2x - 8 = (x + 4)(x - 2) = 0. Sehingga x + 4 = 0 atau x - 2 = 0, jadi x = -4 atau x = 2. Bisa juga memakai rumus abc: D = 4 - 4(1)(-8) = 36, x = (-2 ± 6)/2, menghasilkan x = 2 atau x = -4.',
                    'explanation' => 'Akar yang benar adalah x = -4 dan x = 2. Jawaban diterima bila faktorisasi atau rumus abc ditulis dengan langkah yang benar.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah bola dilempar ke atas dan ketinggiannya setelah t detik dinyatakan h(t) = -5t^2 + 20t meter. Berapa ketinggian maksimum bola dan pada detik ke berapa bola mencapai ketinggian itu?',
                    'correct_answer' => 'Fungsi h(t) = -5t^2 + 20t memiliki a = -5 < 0 sehingga berbentuk parabola terbuka ke bawah dengan nilai maksimum. Waktu puncak t = -b/(2a) = -20/(2 × -5) = 2 detik. Ketinggian maksimum h(2) = -5(2)^2 + 20(2) = -20 + 40 = 20 meter. Jadi bola mencapai ketinggian maksimum 20 meter pada t = 2 detik.',
                    'explanation' => 'Gunakan rumus sumbu simetri t = -b/(2a) = 2, lalu substitusi ke fungsi untuk memperoleh tinggi maksimum 20 meter.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebuah persegi panjang memiliki panjang 2 cm lebih dari lebarnya dan luas 24 cm^2. Tentukan ukuran persegi panjang tersebut.',
                    'correct_answer' => 'Misalkan lebar = x cm, maka panjang = x + 2 cm. Luas: x(x + 2) = 24 sehingga x^2 + 2x - 24 = 0. Faktorkan: (x + 6)(x - 4) = 0, sehingga x = -6 atau x = 4. Panjang tidak boleh negatif, jadi x = 4 cm. Lebar = 4 cm dan panjang = 6 cm. Periksa: 6 × 4 = 24 cm^2.',
                    'explanation' => 'Terbentuk persamaan kuadrat x^2 + 2x - 24 = 0 dengan akar 4 dan -6. Akar negatif ditolak karena panjang harus positif, sehingga ukurannya 6 cm × 4 cm.',
                ],
            ],
        ],
        [
            'slug' => 'fungsi-dan-grafik',
            'title' => 'Fungsi dan Grafik',
            'description' => 'Memahami relasi dan fungsi, domain, kodomain, range, notasi fungsi, gradien garis lurus, serta cara menggambar grafik fungsi linear dan kuadrat.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Membedakan relasi yang merupakan fungsi dan yang bukan fungsi.',
                    'Menentukan domain, kodomain, dan range dari suatu fungsi.',
                    'Menghitung nilai fungsi dan menentukan gradien garis lurus.',
                    'Menggambar grafik fungsi linear dari tabel nilai serta menentukan persamaan garis.',
                ],
                'competencies' => [
                    'Menyajikan fungsi dalam diagram panah, himpunan pasangan berurutan, tabel, dan grafik.',
                    'Menentukan persamaan garis melalui satu titik dengan gradien diketahui.',
                    'Menggunakan konsep gradien untuk mengenali garis sejajar dan tegak lurus.',
                ],
                'introduction' => 'Fungsi menghubungkan setiap anggota suatu himpunan dengan tepat satu anggota himpunan lain. Konsep ini dipakai dalam rumus tarif, konversi satuan, grafik perjalanan, dan pemrograman komputer. Bab ini membahas cara mengenali fungsi, menentukan nilainya, serta membaca dan menggambar grafiknya.',
                'theory' => [
                    [
                        'heading' => 'Relasi, Fungsi, Domain, dan Range',
                        'body' => <<<'TXT'
Relasi adalah aturan yang memasangkan anggota himpunan A (domain) dengan anggota himpunan B (kodomain). Relasi disebut fungsi bila setiap anggota domain dipasangkan dengan tepat satu anggota kodomain. Contoh: relasi "anak dari" bukan fungsi karena satu orang tua bisa memiliki lebih dari satu anak.

Notasi fungsi ditulis f: x → f(x) atau y = f(x), dengan x adalah anggota domain. Nilai f(a) diperoleh dengan mengganti x dengan a. Contoh: f(x) = 2x + 1, maka f(3) = 2(3) + 1 = 7.

Range (daerah hasil) adalah himpunan semua nilai f(x) yang diperoleh dari domain. Contoh: untuk f(x) = 2x + 1 dengan x ∈ {1, 2, 3}, range-nya {3, 5, 7}. Pada grafik, uji garis vertikal dapat dipakai: bila sebuah garis vertikal memotong grafik lebih dari satu titik, maka grafik itu bukan fungsi.
TXT,
                    ],
                    [
                        'heading' => 'Fungsi Linear dan Gradien',
                        'body' => <<<'TXT'
Fungsi linear memiliki bentuk f(x) = mx + c atau y = mx + c. Grafiknya garis lurus. Bilangan m disebut gradien (kemiringan), sedangkan c adalah nilai y saat x = 0 (titik potong sumbu y).

Gradien garis melalui dua titik (x1, y1) dan (x2, y2) adalah m = (y2 - y1)/(x2 - x1). Contoh: melalui (1, 2) dan (4, 11), m = (11 - 2)/(4 - 1) = 9/3 = 3. Gradien positif berarti garis naik dari kiri ke kanan; gradien negatif berarti garis turun; gradien nol berarti mendatar.

Dua garis sejajar memiliki gradien sama (m1 = m2). Dua garis tegak lurus memiliki hasil kali gradien -1 (m1 × m2 = -1). Persamaan garis melalui titik (x1, y1) dengan gradien m adalah y - y1 = m(x - x1).
TXT,
                    ],
                    [
                        'heading' => 'Menggambar Grafik Fungsi',
                        'body' => <<<'TXT'
Langkah menggambar grafik: (1) buat tabel nilai x dan f(x), (2) gambar titik-titik (x, f(x)) pada bidang koordinat, (3) hubungkan titik-titik sesuai bentuk fungsi. Untuk fungsi linear, dua titik sudah cukup karena grafiknya garis lurus. Pilih titik potong sumbu bila mudah, misalnya x = 0 dan y = 0.

Contoh: y = 2x + 1. Saat x = 0, y = 1 → titik (0, 1). Saat y = 0, x = -1/2 → titik (-1/2, 0). Hubungkan kedua titik dengan garis lurus.

Untuk fungsi kuadrat f(x) = ax^2 + bx + c, grafiknya parabola. Tentukan titik puncak, titik potong sumbu y (0, c), dan titik potong sumbu x dari akar persamaan, lalu hubungkan dengan kurva mulus. Semakin banyak titik bantu, semakin halus grafiknya.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Domain', 'definition' => 'Himpunan semua nilai masukan (x) yang boleh dimasukkan ke dalam fungsi.'],
                    ['term' => 'Kodomain', 'definition' => 'Himpunan tujuan tempat nilai fungsi dipetakan.'],
                    ['term' => 'Range', 'definition' => 'Himpunan nilai hasil f(x) yang muncul dari domain.'],
                    ['term' => 'Gradien', 'definition' => 'Ukuran kemiringan garis, dihitung dari perubahan y dibagi perubahan x.'],
                    ['term' => 'Fungsi linear', 'definition' => 'Fungsi berbentuk y = mx + c yang grafiknya berupa garis lurus.'],
                ],
                'applications' => [
                    'Menghitung biaya sewa kendaraan yang terdiri atas biaya tetap dan tarif per jam.',
                    'Membaca grafik perjalanan untuk mengetahui kecepatan dan jarak tempuh.',
                    'Menentukan hubungan antara jumlah barang dan total harga untuk keperluan anggaran.',
                ],
                'examples' => [
                    [
                        'question' => 'Diketahui f(x) = 3x - 2 dengan domain {1, 2, 3, 4}. Tentukan range fungsi tersebut.',
                        'answer' => <<<'TXT'
Hitung nilai fungsi untuk setiap anggota domain:
f(1) = 3(1) - 2 = 1
f(2) = 3(2) - 2 = 4
f(3) = 3(3) - 2 = 7
f(4) = 3(4) - 2 = 10
Jadi range-nya {1, 4, 7, 10}.
TXT,
                    ],
                    [
                        'question' => 'Tentukan gradien dan persamaan garis yang melalui titik (2, 5) dengan gradien 3.',
                        'answer' => <<<'TXT'
Gradien m = 3.
Gunakan y - y1 = m(x - x1) dengan (x1, y1) = (2, 5):
y - 5 = 3(x - 2)
y - 5 = 3x - 6
y = 3x - 1.
Jadi persamaan garisnya y = 3x - 1.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menganggap semua relasi adalah fungsi; padahal fungsi mensyaratkan setiap anggota domain punya tepat satu pasangan.',
                    'Menukar rumus gradien menjadi (x2 - x1)/(y2 - y1); yang benar perubahan y dibagi perubahan x.',
                    'Salah menentukan domain dari bentuk akar atau penyebut; ingat penyebut tidak boleh nol dan isi akar tidak boleh negatif.',
                ],
                'summary' => 'Relasi menghubungkan dua himpunan, sedangkan fungsi menghubungkan setiap anggota domain dengan tepat satu anggota kodomain. Domain adalah daerah asal, kodomain daerah tujuan, dan range daerah hasil. Fungsi linear berbentuk y = mx + c dengan gradien m yang mengukur kemiringan garis. Garis sejajar memiliki gradien sama, garis tegak lurus memiliki hasil kali gradien -1. Grafik fungsi digambar dengan membuat tabel nilai lalu menghubungkan titik-titiknya.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Fungsi dan Grafik.',
                    'Stewart, J. Precalculus: Mathematics for Calculus (edisi 8). Cengage Learning.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Diketahui f(x) = 3x - 2. Nilai f(4) adalah ....',
                    'options' => ['8', '10', '12', '14'],
                    'correct_answer' => '1',
                    'explanation' => 'Substitusi x = 4: f(4) = 3(4) - 2 = 12 - 2 = 10.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Domain alami dari fungsi f(x) = akar(x - 3) adalah ....',
                    'options' => ['x > 3', 'x ≥ 3', 'x ≤ 3', 'semua bilangan real'],
                    'correct_answer' => '1',
                    'explanation' => 'Isi akar kuadrat tidak boleh negatif, sehingga x - 3 ≥ 0 atau x ≥ 3.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Range fungsi f(x) = 2x + 1 untuk domain {1, 2, 3} adalah ....',
                    'options' => ['{1, 2, 3}', '{2, 4, 6}', '{3, 5, 7}', '{4, 6, 8}'],
                    'correct_answer' => '2',
                    'explanation' => 'f(1) = 3, f(2) = 5, dan f(3) = 7, sehingga range-nya {3, 5, 7}.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Gradien garis yang melalui titik (2, 1) dan (6, 9) adalah ....',
                    'options' => ['1/2', '2', '4', '8'],
                    'correct_answer' => '1',
                    'explanation' => 'm = (y2 - y1)/(x2 - x1) = (9 - 1)/(6 - 2) = 8/4 = 2.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Garis yang tegak lurus dengan garis bergradien 2 memiliki gradien ....',
                    'options' => ['2', '-2', '1/2', '-1/2'],
                    'correct_answer' => '3',
                    'explanation' => 'Dua garis tegak lurus memenuhi m1 × m2 = -1. Maka m2 = -1/2.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Setiap fungsi adalah relasi.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Fungsi adalah relasi khusus yang memasangkan setiap anggota domain dengan tepat satu anggota kodomain.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Diketahui f(x) = x^2 - 1. Nilai f(3) adalah ....',
                    'correct_answer' => '8',
                    'explanation' => 'f(3) = 3^2 - 1 = 9 - 1 = 8.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan relasi dan fungsi, lalu berikan satu contoh relasi yang bukan fungsi.',
                    'correct_answer' => 'Relasi adalah aturan pemasangan antara anggota himpunan A dan himpunan B. Fungsi adalah relasi khusus yang memasangkan setiap anggota A dengan tepat satu anggota B. Contoh relasi yang bukan fungsi: relasi "ibu dari" dari himpunan anak ke himpunan ibu, karena satu anak hanya punya satu ibu, tetapi bila arahnya dibalik "anak dari" maka satu ibu dapat memiliki lebih dari satu anak sehingga bukan fungsi. Contoh lain: relasi "kurang dari" pada bilangan, karena 2 kurang dari 3 dan juga kurang dari 4 (satu anggota dipasangkan ke lebih dari satu).',
                    'explanation' => 'Jawaban benar menekankan syarat "tepat satu" pasangan untuk setiap anggota domain dan contoh yang melanggar syarat itu.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah penyewaan sepeda memungut biaya tetap Rp10.000 ditambah Rp5.000 untuk setiap jam pemakaian. Tuliskan fungsi biaya B(x) untuk x jam, lalu hitung biaya sewa 4 jam.',
                    'correct_answer' => 'Fungsi biaya: B(x) = 10.000 + 5.000x. Untuk x = 4: B(4) = 10.000 + 5.000(4) = 10.000 + 20.000 = Rp30.000. Jadi biaya sewa 4 jam adalah Rp30.000.',
                    'explanation' => 'Biaya tetap menjadi konstanta dan tarif per jam menjadi koefisien x. Substitusi x = 4 menghasilkan Rp30.000.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebuah garis melalui titik (1, 4) dan sejajar dengan garis y = 2x + 3. Tentukan persamaan garis tersebut.',
                    'correct_answer' => 'Garis sejajar memiliki gradien sama, sehingga m = 2. Gunakan y - y1 = m(x - x1) dengan (1, 4): y - 4 = 2(x - 1), sehingga y - 4 = 2x - 2 dan y = 2x + 2. Jadi persamaan garisnya y = 2x + 2.',
                    'explanation' => 'Karena sejajar, gradiennya 2. Substitusi titik (1, 4) ke bentuk y - y1 = m(x - x1) menghasilkan y = 2x + 2.',
                ],
            ],
        ],
        [
            'slug' => 'eksponen-dan-logaritma',
            'title' => 'Eksponen dan Logaritma',
            'description' => 'Memahami sifat bilangan berpangkat, bentuk akar, definisi logaritma, dan sifat-sifatnya untuk menyelesaikan persamaan sederhana serta masalah pertumbuhan.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menerapkan sifat-sifat eksponen dalam menyederhanakan bentuk bilangan berpangkat.',
                    'Merasionalkan penyebut bentuk akar sederhana.',
                    'Mengubah bentuk eksponen ke logaritma dan sebaliknya.',
                    'Menggunakan sifat logaritma untuk menyederhanakan dan menghitung nilai logaritma.',
                ],
                'competencies' => [
                    'Menyederhanakan operasi bilangan berpangkat dan bentuk akar.',
                    'Menyelesaikan persamaan eksponen dan logaritma sederhana.',
                    'Menerapkan eksponen pada masalah pertumbuhan dan peluruhan.',
                ],
                'introduction' => 'Eksponen dipakai untuk menulis perkalian berulang secara singkat, seperti pertumbuhan bakteri atau bunga majemuk. Logaritma adalah kebalikan dari eksponen dan membantu kita mencari pangkat yang belum diketahui. Keduanya banyak dipakai dalam sains, teknologi, dan ekonomi.',
                'theory' => [
                    [
                        'heading' => 'Sifat-sifat Eksponen',
                        'body' => <<<'TXT'
Untuk bilangan real a dan bilangan bulat m, n, berlaku sifat-sifat berikut:
- a^m × a^n = a^(m+n)
- a^m : a^n = a^(m-n)
- (a^m)^n = a^(m × n)
- (ab)^n = a^n × b^n
- a^0 = 1 untuk a tidak sama dengan 0
- a^(-n) = 1/a^n
- a^(m/n) = akar pangkat n dari a^m

Contoh: (2^3 × 2^4)/2^5 = 2^(3+4-5) = 2^2 = 4. Contoh lain: 5^(-2) = 1/5^2 = 1/25.

Untuk menyelesaikan persamaan eksponen sederhana, samakan basis kedua ruas. Contoh: 2^x = 8, karena 8 = 2^3, maka 2^x = 2^3 sehingga x = 3.
TXT,
                    ],
                    [
                        'heading' => 'Bentuk Akar dan Merasionalkan Penyebut',
                        'body' => <<<'TXT'
Bentuk akar adalah bilangan irasional yang dinyatakan dengan tanda akar, misalnya akar 2 atau akar 12. Sifat penting: akar(a × b) = akar a × akar b dan akar(a/b) = akar a / akar b (untuk a, b ≥ 0). Contoh: akar 12 = akar(4 × 3) = 2 akar 3.

Merasionalkan penyebut berarti menghilangkan akar dari penyebut pecahan. Bila penyebutnya akar b, kalikan pembilang dan penyebut dengan akar b. Contoh: 3/akar 2 = (3 × akar 2)/(akar 2 × akar 2) = 3 akar 2 / 2.

Bila penyebut berbentuk a + akar b, kalikan dengan bentuk konjugatnya a - akar b karena (a + akar b)(a - akar b) = a^2 - b.
TXT,
                    ],
                    [
                        'heading' => 'Logaritma dan Sifat-sifatnya',
                        'body' => <<<'TXT'
Logaritma adalah kebalikan dari eksponen. Untuk a > 0, a tidak sama dengan 1, dan c > 0 berlaku: a^b = c sama dengan a-log c = b. Contoh: 2^5 = 32 sama dengan 2-log 32 = 5.

Sifat logaritma yang sering dipakai (dengan basis a > 0, a ≠ 1):
- a-log(xy) = a-log x + a-log y
- a-log(x/y) = a-log x - a-log y
- a-log(x^n) = n × a-log x
- a-log 1 = 0 dan a-log a = 1
- a-log b = (c-log b)/(c-log a) (sifat perubahan basis)

Contoh menyederhanakan: 2-log 8 + 2-log 4 = 2-log(8 × 4) = 2-log 32 = 5. Contoh lain: log 50 + log 2 = log(50 × 2) = log 100 = 2 (untuk basis 10).

Persamaan logaritma sederhana diselesaikan dengan mengubah ke bentuk eksponen. Contoh: 3-log x = 2 berarti x = 3^2 = 9.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Eksponen', 'definition' => 'Bilangan yang menunjukkan banyaknya faktor yang sama dalam perkalian berulang, misalnya 3 pada 2^3.'],
                    ['term' => 'Bentuk akar', 'definition' => 'Penulisan bilangan irasional dengan tanda akar, misalnya akar 2.'],
                    ['term' => 'Logaritma', 'definition' => 'Operasi kebalikan eksponen yang mencari pangkat suatu basis agar menghasilkan bilangan tertentu.'],
                    ['term' => 'Basis logaritma', 'definition' => 'Bilangan pokok pada logaritma, misalnya 2 pada 2-log 8, dan harus positif serta tidak sama dengan 1.'],
                ],
                'applications' => [
                    'Menghitung pertumbuhan bakteri yang membelah diri setiap selang waktu tertentu.',
                    'Menghitung bunga majemuk tabungan di bank.',
                    'Mengukur intensitas bunyi atau kekuatan gempa yang memakai skala logaritma.',
                ],
                'examples' => [
                    [
                        'question' => 'Sederhanakan (2^3 × 2^4) / 2^5 lalu hitung nilainya.',
                        'answer' => <<<'TXT'
Gunakan sifat eksponen:
(2^3 × 2^4) / 2^5 = 2^(3 + 4) / 2^5 = 2^7 / 2^5 = 2^(7 - 5) = 2^2 = 4.
Jadi bentuk sederhananya 2^2 dan nilainya 4.
TXT,
                    ],
                    [
                        'question' => 'Selesaikan persamaan 3-log x = 2 dan hitung 2-log 8 + 2-log 4.',
                        'answer' => <<<'TXT'
3-log x = 2 berarti x = 3^2 = 9.
Untuk 2-log 8 + 2-log 4, gunakan sifat penjumlahan: 2-log(8 × 4) = 2-log 32.
Karena 32 = 2^5, maka 2-log 32 = 5.
Jadi x = 9 dan nilai 2-log 8 + 2-log 4 = 5.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menganggap a^m × a^n = a^(m×n); yang benar pangkatnya dijumlahkan menjadi a^(m+n).',
                    'Menulis a^0 = 0; padahal untuk a tidak nol, a^0 = 1.',
                    'Mengira logaritma dapat dihitung untuk bilangan negatif atau nol; syarat numerus logaritma harus positif.',
                ],
                'summary' => 'Eksponen memiliki sifat penjumlahan pangkat saat perkalian, pengurangan pangkat saat pembagian, perkalian pangkat saat dipangkatkan lagi, serta aturan a^0 = 1 dan a^(-n) = 1/a^n. Bentuk akar dapat disederhanakan dan dirasionalkan penyebutnya. Logaritma adalah kebalikan eksponen dengan definisi a^b = c sama dengan a-log c = b. Sifat logaritma memudahkan perhitungan perkalian, pembagian, dan perpangkatan menjadi penjumlahan, pengurangan, dan perkalian.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Eksponen dan Logaritma.',
                    'Stewart, J. Precalculus: Mathematics for Calculus (edisi 8). Cengage Learning.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Hasil dari 3^2 × 3^3 adalah ....',
                    'options' => ['27', '81', '243', '729'],
                    'correct_answer' => '2',
                    'explanation' => '3^2 × 3^3 = 3^(2+3) = 3^5 = 243.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai dari (2^3)^2 adalah ....',
                    'options' => ['32', '64', '128', '256'],
                    'correct_answer' => '1',
                    'explanation' => '(2^3)^2 = 2^(3×2) = 2^6 = 64.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai dari 5^(-1) adalah ....',
                    'options' => ['-5', '1/5', '5', '25'],
                    'correct_answer' => '1',
                    'explanation' => 'Berdasarkan sifat eksponen negatif, 5^(-1) = 1/5^1 = 1/5.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jika 2-log 64 = x, maka nilai x adalah ....',
                    'options' => ['4', '5', '6', '8'],
                    'correct_answer' => '2',
                    'explanation' => '2-log 64 = x berarti 2^x = 64. Karena 2^6 = 64, maka x = 6.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai dari 2-log 8 + 2-log 4 adalah ....',
                    'options' => ['3', '5', '7', '12'],
                    'correct_answer' => '1',
                    'explanation' => '2-log 8 = 3 dan 2-log 4 = 2, sehingga 3 + 2 = 5. Bisa juga 2-log(8 × 4) = 2-log 32 = 5.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Untuk a > 0 dan a ≠ 1, nilai a-log 1 adalah 0.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Karena a^0 = 1 untuk a tidak nol, maka a-log 1 = 0.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Jika a-log 81 = 4, maka nilai a adalah ....',
                    'correct_answer' => '3',
                    'explanation' => 'a-log 81 = 4 berarti a^4 = 81. Karena 3^4 = 81, maka a = 3.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Sederhanakan log 50 + log 2 dan jelaskan sifat logaritma yang kamu gunakan.',
                    'correct_answer' => 'Gunakan sifat logaritma log(xy) = log x + log y, sehingga log 50 + log 2 = log(50 × 2) = log 100. Untuk logaritma basis 10, log 100 = 2 karena 10^2 = 100. Jadi hasilnya 2.',
                    'explanation' => 'Jawaban benar menyebut sifat penjumlahan logaritma untuk perkalian, menggabungkan menjadi log 100, lalu menghitung nilainya 2 (basis 10).',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Seorang peneliti mengamati 100 bakteri di sebuah wadah. Setiap 20 menit, jumlah bakteri menjadi dua kali lipat. Berapa jumlah bakteri setelah 2 jam?',
                    'correct_answer' => '2 jam = 120 menit, sehingga banyak periode pembelahan = 120 : 20 = 6 kali. Jumlah bakteri = 100 × 2^6 = 100 × 64 = 6.400. Jadi setelah 2 jam terdapat 6.400 bakteri.',
                    'explanation' => 'Banyak pembelahan dihitung dari 120 menit : 20 menit = 6. Gunakan bentuk eksponen awal × 2^6 = 100 × 64 = 6.400 bakteri.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Harga sebuah ponsel menyusut menjadi setengahnya setiap tahun. Jika harga awal Rp800.000, berapa harganya setelah 3 tahun?',
                    'correct_answer' => 'Harga setelah 3 tahun = 800.000 × (1/2)^3 = 800.000 × 1/8 = 100.000. Jadi harga ponsel setelah 3 tahun adalah Rp100.000.',
                    'explanation' => 'Penyusutan setengah setiap tahun berarti mengalikan harga dengan (1/2) sebanyak 3 kali. Hasilnya Rp100.000.',
                ],
            ],
        ],
    ],
];
