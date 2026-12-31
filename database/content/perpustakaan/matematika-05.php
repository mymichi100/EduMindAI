<?php

/**
 * Perpustakaan Materi — Matematika (bagian 5: bab 13-15).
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
            'slug' => 'trigonometri',
            'title' => 'Trigonometri',
            'description' => 'Mengenal perbandingan sinus, kosinus, dan tangen pada segitiga siku-siku, nilai sudut istimewa, identitas dasar, aturan sinus dan kosinus, serta penerapan sudut elevasi.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menentukan nilai sinus, kosinus, dan tangen suatu sudut pada segitiga siku-siku.',
                    'Menghafal dan menggunakan nilai perbandingan trigonometri sudut istimewa.',
                    'Menerapkan identitas dasar trigonometri dan aturan sinus atau kosinus.',
                    'Menyelesaikan masalah tinggi dan jarak menggunakan sudut elevasi atau depresi.',
                ],
                'competencies' => [
                    'Menentukan panjang sisi segitiga siku-siku dengan perbandingan trigonometri.',
                    'Menggunakan nilai sudut istimewa untuk menghitung secara tepat.',
                    'Memodelkan masalah nyata menjadi perhitungan trigonometri.',
                ],
                'introduction' => 'Trigonometri mempelajari hubungan antara sudut dan panjang sisi pada segitiga. Konsep ini dipakai untuk mengukur tinggi menara dari jarak tertentu, menghitung kemiringan tangga, hingga navigasi. Kita mulai dari segitiga siku-siku agar dasar pemahamannya kuat.',
                'theory' => [
                    [
                        'heading' => 'Perbandingan Trigonometri Segitiga Siku-siku',
                        'body' => <<<'TXT'
Pada segitiga siku-siku dengan sudut lancip A, terdapat tiga sisi: sisi depan sudut A, sisi samping sudut A, dan sisi miring (hipotenusa). Tiga perbandingan dasar didefinisikan sebagai:
- sin A = sisi depan / sisi miring
- cos A = sisi samping / sisi miring
- tan A = sisi depan / sisi samping

Contoh: pada segitiga siku-siku dengan sisi depan 3, sisi samping 4, dan sisi miring 5, diperoleh sin A = 3/5, cos A = 4/5, dan tan A = 3/4.

Kebalikan dari ketiga perbandingan itu adalah cosecan (csc A = 1/sin A), secan (sec A = 1/cos A), dan cotangen (cot A = 1/tan A). Ingat bahwa sisi miring selalu sisi terpanjang dan berada di hadapan sudut siku-siku.
TXT,
                    ],
                    [
                        'heading' => 'Sudut Istimewa dan Identitas Dasar',
                        'body' => <<<'TXT'
Nilai perbandingan trigonometri untuk sudut istimewa:
- sin 0° = 0; sin 30° = 1/2; sin 45° = 1/2 akar 2; sin 60° = 1/2 akar 3; sin 90° = 1.
- cos 0° = 1; cos 30° = 1/2 akar 3; cos 45° = 1/2 akar 2; cos 60° = 1/2; cos 90° = 0.
- tan 0° = 0; tan 30° = 1/3 akar 3; tan 45° = 1; tan 60° = akar 3; tan 90° tidak terdefinisi.

Contoh: sin 30° + cos 60° = 1/2 + 1/2 = 1. Contoh lain: tan 45° × sin 90° = 1 × 1 = 1.

Identitas trigonometri dasar: sin^2 A + cos^2 A = 1 dan tan A = sin A / cos A (untuk cos A tidak sama dengan 0). Identitas ini berlaku untuk setiap sudut lancip A.
TXT,
                    ],
                    [
                        'heading' => 'Aturan Sinus, Aturan Kosinus, dan Sudut Elevasi',
                        'body' => <<<'TXT'
Untuk segitiga sembarang ABC dengan sisi a di hadapan sudut A, b di hadapan sudut B, dan c di hadapan sudut C, berlaku aturan sinus: a/sin A = b/sin B = c/sin C.

Aturan kosinus menghubungkan ketiga sisi dengan satu sudut: c^2 = a^2 + b^2 - 2ab cos C. Aturan ini dipakai bila diketahui dua sisi dan sudut di antaranya, atau ketiga sisinya. Luas segitiga sembarang dapat dihitung dengan L = 1/2 × a × b × sin C.

Sudut elevasi adalah sudut pandang ke atas dari garis horizontal, sedangkan sudut depresi adalah sudut pandang ke bawah. Untuk mengukur tinggi menara: tinggi = jarak horizontal × tan(sudut elevasi) (bila mata pengamat dianggap setara dasar menara). Contoh: dari jarak 20 m, sudut elevasi puncak menara 45°, maka tinggi menara = 20 × tan 45° = 20 m.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Sinus (sin)', 'definition' => 'Perbandingan panjang sisi depan sudut dengan sisi miring pada segitiga siku-siku.'],
                    ['term' => 'Kosinus (cos)', 'definition' => 'Perbandingan panjang sisi samping sudut dengan sisi miring pada segitiga siku-siku.'],
                    ['term' => 'Tangen (tan)', 'definition' => 'Perbandingan panjang sisi depan sudut dengan sisi samping pada segitiga siku-siku.'],
                    ['term' => 'Sudut elevasi', 'definition' => 'Sudut antara garis pandang ke atas dan garis horizontal.'],
                    ['term' => 'Aturan sinus', 'definition' => 'Perbandingan sisi dengan sinus sudut di hadapannya yang bernilai sama untuk semua sisi pada segitiga.'],
                ],
                'applications' => [
                    'Menghitung tinggi menara, pohon, atau gedung dari jarak dan sudut elevasi tertentu.',
                    'Menentukan kemiringan tangga atau atap bangunan.',
                    'Menghitung jarak antar titik pada navigasi dan pemetaan.',
                ],
                'examples' => [
                    [
                        'question' => 'Pada segitiga siku-siku, panjang sisi depan sudut A adalah 6 cm dan sisi miringnya 10 cm. Tentukan sin A, cos A, dan tan A.',
                        'answer' => <<<'TXT'
Sisi samping dicari dengan Pythagoras: samping = akar(10^2 - 6^2) = akar(100 - 36) = akar 64 = 8 cm.
sin A = depan/miring = 6/10 = 3/5.
cos A = samping/miring = 8/10 = 4/5.
tan A = depan/samping = 6/8 = 3/4.
Jadi sin A = 3/5, cos A = 4/5, dan tan A = 3/4.
TXT,
                    ],
                    [
                        'question' => 'Dari jarak 20 m di tanah, seorang siswa melihat puncak menara dengan sudut elevasi 45°. Berapa tinggi menara tersebut (anggap tinggi mata diabaikan)?',
                        'answer' => <<<'TXT'
Gambar segitiga siku-siku dengan jarak horizontal 20 m sebagai sisi samping dan tinggi menara sebagai sisi depan.
tan 45° = tinggi / jarak
1 = tinggi / 20
tinggi = 20 × 1 = 20 m.
Jadi tinggi menara tersebut 20 meter.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Tertukar menempatkan sisi depan dan sisi samping karena sudut acuan tidak diperhatikan dengan benar.',
                    'Mengira tan 90° = 0; padahal tan 90° tidak terdefinisi karena cos 90° = 0 sehingga pembaginya nol.',
                    'Menggunakan aturan kosinus tanpa memperhatikan bahwa sudut C harus sudut yang diapit sisi a dan b.',
                ],
                'summary' => 'Perbandingan trigonometri dasar pada segitiga siku-siku adalah sin = depan/miring, cos = samping/miring, dan tan = depan/samping. Nilai sudut istimewa 0°, 30°, 45°, 60°, dan 90° perlu dihafal. Identitas dasar sin^2 A + cos^2 A = 1 dan tan A = sin A/cos A. Aturan sinus a/sin A = b/sin B = c/sin C dan aturan kosinus c^2 = a^2 + b^2 - 2ab cos C dipakai untuk segitiga sembarang, sedangkan sudut elevasi membantu menghitung tinggi benda.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Trigonometri Dasar.',
                    'Stewart, J. Precalculus: Mathematics for Calculus (edisi 8). Cengage Learning.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Pada segitiga siku-siku, panjang sisi depan sudut A adalah 6 cm dan sisi miringnya 10 cm. Nilai sin A adalah ....',
                    'options' => ['3/5', '4/5', '3/4', '4/3'],
                    'correct_answer' => '0',
                    'explanation' => 'sin A = sisi depan / sisi miring = 6/10 = 3/5.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai tan 45° adalah ....',
                    'options' => ['0', '1/2', '1', 'akar 3'],
                    'correct_answer' => '2',
                    'explanation' => 'Pada segitiga siku-siku sama kaki, sisi depan dan sisi samping sama panjang, sehingga tan 45° = 1.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Nilai cos 60° adalah ....',
                    'options' => ['1/2', '1/2 akar 2', '1/2 akar 3', '1'],
                    'correct_answer' => '0',
                    'explanation' => 'Nilai sudut istimewa: cos 60° = 1/2.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sebuah segitiga siku-siku memiliki sisi samping 4 cm dan sudut 45°. Panjang sisi depannya adalah ....',
                    'options' => ['2 cm', '4 cm', '4 akar 2 cm', '8 cm'],
                    'correct_answer' => '1',
                    'explanation' => 'tan 45° = depan/samping = 1, sehingga depan = samping = 4 cm.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Segitiga ABC memiliki sisi a = 3, b = 5, dan sudut C = 60°. Panjang sisi c adalah ....',
                    'options' => ['akar 19', 'akar 34', 'akar 49', '7'],
                    'correct_answer' => '0',
                    'explanation' => 'Aturan kosinus: c^2 = a^2 + b^2 - 2ab cos C = 9 + 25 - 2(3)(5)(1/2) = 34 - 15 = 19, sehingga c = akar 19.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Nilai sin 90° sama dengan 1.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Pada sudut 90°, sisi depan berimpit dengan sisi miring sehingga sin 90° = 1.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Nilai dari sin 30° + cos 60° adalah ....',
                    'correct_answer' => '1',
                    'explanation' => 'sin 30° = 1/2 dan cos 60° = 1/2, sehingga jumlahnya 1/2 + 1/2 = 1.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan definisi sinus, kosinus, dan tangen pada segitiga siku-siku, lalu tuliskan identitas trigonometri dasar yang menghubungkan sinus dan kosinus.',
                    'correct_answer' => 'Pada segitiga siku-siku, sinus suatu sudut adalah perbandingan panjang sisi depan sudut dengan sisi miring; kosinus adalah perbandingan sisi samping dengan sisi miring; tangen adalah perbandingan sisi depan dengan sisi samping. Identitas dasar yang menghubungkan sinus dan kosinus adalah sin^2 A + cos^2 A = 1 untuk setiap sudut A. Identitas ini berasal dari teorema Pythagoras pada segitiga siku-siku dengan hipotenusa 1.',
                    'explanation' => 'Jawaban benar memuat ketiga definisi perbandingan sisi serta identitas sin^2 A + cos^2 A = 1.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Sebuah tangga sepanjang 5 m bersandar pada dinding dan membentuk sudut 60° dengan tanah. Berapa tinggi ujung tangga di dinding? (gunakan sin 60° = 1/2 akar 3 dan akar 3 = 1,73)',
                    'correct_answer' => 'Tinggi ujung tangga adalah sisi depan sudut 60°, sedangkan panjang tangga 5 m adalah sisi miring. Maka tinggi = 5 × sin 60° = 5 × (1/2 akar 3) = 2,5 akar 3 ≈ 2,5 × 1,73 = 4,325 m. Jadi tinggi ujung tangga di dinding sekitar 4,33 m.',
                    'explanation' => 'Gunakan sin = depan/miring, sehingga depan = miring × sin 60° = 5 × 1/2 akar 3 ≈ 4,33 m.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Seorang petugas melihat puncak sebuah pohon dengan sudut elevasi 45° dari jarak 15 m. Jika tinggi mata petugas 1,5 m, berapa tinggi pohon tersebut?',
                    'correct_answer' => 'Tinggi pohon di atas garis mata = jarak × tan 45° = 15 × 1 = 15 m. Ditambah tinggi mata 1,5 m, tinggi pohon = 15 + 1,5 = 16,5 m. Jadi tinggi pohon sekitar 16,5 meter.',
                    'explanation' => 'Sudut elevasi diukur dari garis mata yang horizontal setinggi 1,5 m. Bagian pohon di atas garis mata 15 m karena tan 45° = 1, lalu tambahkan tinggi mata menjadi 16,5 m.',
                ],
            ],
        ],
        [
            'slug' => 'statistika',
            'title' => 'Statistika',
            'description' => 'Menyajikan data dan menghitung ukuran pemusatan (mean, median, modus) serta ukuran penyebaran (jangkauan dan kuartil) untuk membaca informasi dengan tepat.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menghitung mean, median, dan modus dari data tunggal.',
                    'Menentukan kuartil dan jangkauan suatu kumpulan data.',
                    'Menafsirkan ukuran statistik untuk mengambil kesimpulan sederhana.',
                    'Menyelesaikan masalah sehari-hari yang berkaitan dengan rata-rata dan sebaran data.',
                ],
                'competencies' => [
                    'Menyusun data secara terurut dan menentukan ukuran pemusatan.',
                    'Memilih ukuran pemusatan yang paling mewakili suatu data.',
                    'Menggunakan ukuran penyebaran untuk menilai keragaman data.',
                ],
                'introduction' => 'Statistika membantu kita meringkas banyak angka menjadi informasi yang mudah dipahami. Nilai rapor, harga barang di beberapa toko, atau jumlah pengunjung harian dapat diringkas dengan rata-rata, median, dan modus. Bab ini membahas cara menghitung dan menafsirkannya dengan benar.',
                'theory' => [
                    [
                        'heading' => 'Mean, Median, dan Modus Data Tunggal',
                        'body' => <<<'TXT'
Mean (rata-rata) adalah jumlah seluruh data dibagi banyaknya data: mean = jumlah data / n. Contoh: data 6, 7, 8, 9, 10 memiliki jumlah 40 dan n = 5, sehingga mean = 40/5 = 8.

Median adalah nilai tengah setelah data diurutkan dari kecil ke besar. Bila banyak data ganjil, median adalah data yang tepat di tengah. Bila banyak data genap, median adalah rata-rata dua data tengah. Contoh: 5, 6, 7, 7, 8, 9 (n = 6) memiliki dua data tengah 7 dan 7, sehingga median = 7.

Modus adalah data yang paling sering muncul. Data dapat tidak memiliki modus (bila semua nilai muncul sama sering) atau memiliki lebih dari satu modus. Contoh: data 3, 4, 4, 5, 6, 4 memiliki modus 4 karena muncul tiga kali.
TXT,
                    ],
                    [
                        'heading' => 'Kuartil dan Jangkauan',
                        'body' => <<<'TXT'
Jangkauan (range) adalah selisih data terbesar dan terkecil: jangkauan = data terbesar - data terkecil. Contoh: data 12, 15, 11, 18, 14 memiliki jangkauan 18 - 11 = 7.

Kuartil membagi data terurut menjadi empat bagian sama banyak. Q1 (kuartil bawah) adalah median data bagian bawah, Q2 adalah median seluruh data, dan Q3 (kuartil atas) adalah median data bagian atas. Untuk data 2, 4, 5, 7, 8, 9 (n = 6): bagian bawah 2, 4, 5 sehingga Q1 = 4; Q2 = (5 + 7)/2 = 6; bagian atas 7, 8, 9 sehingga Q3 = 8.

Jangkauan interkuartil = Q3 - Q1 dan simpangan kuartil = 1/2 × (Q3 - Q1). Pada contoh tadi, jangkauan interkuartil = 8 - 4 = 4 dan simpangan kuartil = 2. Ukuran ini menunjukkan seberapa menyebar data di sekitar tengahnya.
TXT,
                    ],
                    [
                        'heading' => 'Menafsirkan Data dan Data Berkelompok',
                        'body' => <<<'TXT'
Mean mudah dihitung tetapi sangat dipengaruhi nilai pencilan (data yang jauh dari yang lain). Contoh: data 5, 6, 7, 8, 100 memiliki mean 25,2 yang tidak mewakili sebagian besar data. Median lebih tahan terhadap pencilan, sedangkan modus berguna untuk data kategori atau untuk mengetahui nilai yang paling umum.

Pada data berkelompok yang disajikan dalam tabel frekuensi, mean dihitung dengan mean = jumlah(fi × xi) / jumlah fi, dengan fi frekuensi kelas ke-i dan xi titik tengah kelas ke-i.

Penyajian data dapat dilakukan dalam tabel frekuensi, diagram batang, diagram garis, atau diagram lingkaran. Pilih bentuk yang paling jelas untuk pesan yang ingin disampaikan: diagram batang untuk membandingkan kategori, diagram garis untuk perubahan waktu, dan diagram lingkaran untuk bagian dari keseluruhan.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Mean', 'definition' => 'Rata-rata, yaitu jumlah semua data dibagi banyaknya data.'],
                    ['term' => 'Median', 'definition' => 'Nilai tengah data setelah diurutkan dari kecil ke besar.'],
                    ['term' => 'Modus', 'definition' => 'Nilai data yang paling sering muncul.'],
                    ['term' => 'Jangkauan', 'definition' => 'Selisih data terbesar dan data terkecil.'],
                    ['term' => 'Kuartil', 'definition' => 'Nilai yang membagi data terurut menjadi empat bagian sama banyak (Q1, Q2, Q3).'],
                ],
                'applications' => [
                    'Menghitung rata-rata nilai ulangan untuk mengetahui capaian belajar.',
                    'Menentukan harga jual yang wajar dari beberapa harga di pasar.',
                    'Membandingkan jumlah pengunjung harian suatu tempat wisata dengan diagram garis.',
                ],
                'examples' => [
                    [
                        'question' => 'Tentukan mean, median, dan modus dari data 5, 6, 7, 7, 8, 9.',
                        'answer' => <<<'TXT'
Banyak data n = 6 dan jumlahnya = 5 + 6 + 7 + 7 + 8 + 9 = 42.
Mean = 42 / 6 = 7.
Data sudah terurut: 5, 6, 7, 7, 8, 9. Dua data tengah adalah 7 dan 7, sehingga median = (7 + 7)/2 = 7.
Nilai yang paling sering muncul adalah 7 (dua kali), sehingga modus = 7.
Jadi mean = 7, median = 7, dan modus = 7.
TXT,
                    ],
                    [
                        'question' => 'Tentukan Q1, Q2, Q3, dan jangkauan dari data 2, 4, 5, 7, 8, 9.',
                        'answer' => <<<'TXT'
Data terurut: 2, 4, 5, 7, 8, 9 (n = 6).
Q2 (median) = (5 + 7)/2 = 6.
Bagian bawah: 2, 4, 5 → Q1 = 4 (nilai tengahnya).
Bagian atas: 7, 8, 9 → Q3 = 8 (nilai tengahnya).
Jangkauan = 9 - 2 = 7.
Jadi Q1 = 4, Q2 = 6, Q3 = 8, dan jangkauan = 7.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menghitung median tanpa mengurutkan data lebih dahulu.',
                    'Menganggap modus selalu ada; padahal bila semua nilai muncul sama banyak, data tidak memiliki modus.',
                    'Mengira mean selalu mewakili data dengan baik; bila ada pencilan, median sering lebih tepat.',
                ],
                'summary' => 'Ukuran pemusatan meliputi mean (jumlah data dibagi banyak data), median (nilai tengah setelah diurutkan), dan modus (nilai paling sering muncul). Ukuran penyebaran meliputi jangkauan (data terbesar dikurangi terkecil) serta kuartil Q1, Q2, Q3 yang membagi data terurut menjadi empat bagian. Mean peka terhadap pencilan, sedangkan median lebih tahan. Data dapat disajikan dalam tabel frekuensi, diagram batang, garis, atau lingkaran sesuai kebutuhan.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Badan Pusat Statistik. Statistik Indonesia: Penyajian Data Statistik.',
                    'Khan Academy Indonesia. Materi Statistika dan Data.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Mean dari data 6, 7, 8, 9, 10 adalah ....',
                    'options' => ['7', '7,5', '8', '8,5'],
                    'correct_answer' => '2',
                    'explanation' => 'Jumlah data = 6 + 7 + 8 + 9 + 10 = 40. Banyak data 5, sehingga mean = 40/5 = 8.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Median dari data 3, 5, 7, 9 adalah ....',
                    'options' => ['5', '6', '7', '8'],
                    'correct_answer' => '1',
                    'explanation' => 'Banyak data 4 (genap), dua data tengah adalah 5 dan 7, sehingga median = (5 + 7)/2 = 6.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Modus dari data 2, 3, 3, 4, 5, 3 adalah ....',
                    'options' => ['2', '3', '4', '5'],
                    'correct_answer' => '1',
                    'explanation' => 'Nilai 3 muncul tiga kali, lebih sering daripada nilai lain, sehingga modusnya 3.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jangkauan dari data 12, 15, 11, 18, 14 adalah ....',
                    'options' => ['4', '5', '6', '7'],
                    'correct_answer' => '3',
                    'explanation' => 'Data terbesar 18 dan terkecil 11, sehingga jangkauan = 18 - 11 = 7.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kuartil bawah (Q1) dari data 2, 4, 5, 7, 8, 9 adalah ....',
                    'options' => ['2', '4', '5', '7'],
                    'correct_answer' => '1',
                    'explanation' => 'Data terurut: 2, 4, 5, 7, 8, 9. Bagian bawah 2, 4, 5 memiliki nilai tengah 4, sehingga Q1 = 4.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Mean sangat dipengaruhi oleh adanya data pencilan (nilai yang jauh berbeda dari data lain).',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Karena mean memakai jumlah semua data, satu nilai yang sangat besar atau kecil dapat menggeser nilai rata-rata secara berarti.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Mean dari data 5, 6, 7, 8, 9 adalah ....',
                    'correct_answer' => '7',
                    'explanation' => 'Jumlah = 5 + 6 + 7 + 8 + 9 = 35. Banyak data 5, sehingga mean = 35/5 = 7.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan mean, median, dan modus, lalu sebutkan kapan median lebih tepat dipakai daripada mean.',
                    'correct_answer' => 'Mean adalah rata-rata dari seluruh data, dihitung dengan menjumlahkan semua data lalu membaginya dengan banyak data. Median adalah nilai tengah setelah data diurutkan. Modus adalah nilai yang paling sering muncul. Median lebih tepat dipakai ketika data memiliki pencilan atau nilai ekstrem, karena median tidak terpengaruh besarnya nilai ekstrem tersebut, sedangkan mean dapat bergeser jauh.',
                    'explanation' => 'Jawaban benar menjelaskan definisi ketiganya dan alasan median lebih tahan terhadap pencilan dibanding mean.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Nilai enam siswa adalah 70, 80, 75, 90, 85, dan 80. Tentukan mean, median, dan modus data tersebut.',
                    'correct_answer' => 'Jumlah data = 70 + 80 + 75 + 90 + 85 + 80 = 480. Mean = 480/6 = 80. Data terurut: 70, 75, 80, 80, 85, 90. Median = (80 + 80)/2 = 80. Modus = 80 karena muncul dua kali. Jadi mean, median, dan modus semuanya 80.',
                    'explanation' => 'Urutkan data untuk median, jumlahkan untuk mean, dan hitung kemunculan untuk modus. Hasil ketiganya 80.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Rata-rata nilai empat ulangan Andi adalah 78. Agar rata-rata menjadi 80 setelah ulangan kelima, berapa nilai yang harus diperoleh Andi pada ulangan kelima?',
                    'correct_answer' => 'Total nilai empat ulangan = 4 × 78 = 312. Total nilai yang dibutuhkan untuk lima ulangan = 5 × 80 = 400. Nilai ulangan kelima = 400 - 312 = 88. Jadi Andi harus mendapat nilai 88.',
                    'explanation' => 'Gunakan hubungan mean = total : banyak data. Total yang dibutuhkan 400, sedangkan total yang sudah ada 312, sehingga selisihnya 88.',
                ],
            ],
        ],
        [
            'slug' => 'peluang',
            'title' => 'Peluang',
            'description' => 'Memahami ruang sampel, menghitung peluang kejadian tunggal dan majemuk, serta menentukan frekuensi harapan dalam percobaan sederhana.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menentukan ruang sampel dan banyak anggota suatu kejadian.',
                    'Menghitung peluang teoretis suatu kejadian sederhana.',
                    'Menghitung peluang kejadian majemuk yang saling lepas dan saling bebas.',
                    'Menentukan frekuensi harapan suatu kejadian dalam banyak percobaan.',
                ],
                'competencies' => [
                    'Menyusun ruang sampel percobaan sederhana secara sistematis.',
                    'Menggunakan rumus peluang, komplemen, dan kejadian majemuk dengan benar.',
                    'Menafsirkan peluang untuk memperkirakan kejadian dalam kehidupan sehari-hari.',
                ],
                'introduction' => 'Peluang membantu kita memperkirakan kemungkinan suatu kejadian terjadi, misalnya munculnya angka pada dadu, turunnya hujan, atau peluang menang dalam undian. Nilainya berada antara 0 (mustahil) dan 1 (pasti). Bab ini membahas cara menghitung peluang secara sistematis melalui ruang sampel.',
                'theory' => [
                    [
                        'heading' => 'Ruang Sampel dan Peluang Kejadian Tunggal',
                        'body' => <<<'TXT'
Ruang sampel (S) adalah himpunan semua hasil yang mungkin dari suatu percobaan. Banyak anggota ruang sampel ditulis n(S). Contoh: ruang sampel pelemparan satu dadu adalah S = {1, 2, 3, 4, 5, 6} dengan n(S) = 6. Ruang sampel pelemparan dua koin adalah {AA, AG, GA, GG} dengan n(S) = 4.

Kejadian (A) adalah himpunan bagian dari ruang sampel. Peluang teoretis kejadian A adalah P(A) = n(A) / n(S), dengan 0 ≤ P(A) ≤ 1.

Contoh: peluang muncul mata dadu genap adalah P = 3/6 = 1/2 karena anggota kejadiannya {2, 4, 6}. Peluang muncul mata dadu lebih dari 4 adalah 2/6 = 1/3. Peluang kejadian mustahil = 0, sedangkan peluang kejadian pasti = 1.

Komplemen kejadian A, ditulis A', adalah kejadian "bukan A", dengan P(A') = 1 - P(A). Contoh: peluang tidak muncul angka 6 pada dadu = 1 - 1/6 = 5/6.
TXT,
                    ],
                    [
                        'heading' => 'Kejadian Majemuk',
                        'body' => <<<'TXT'
Dua kejadian A dan B disebut saling lepas bila tidak dapat terjadi bersamaan, yaitu A ∩ B = himpunan kosong. Untuk kejadian saling lepas: P(A ∪ B) = P(A) + P(B). Contoh: pada satu dadu, muncul angka 2 dan muncul angka 5 tidak dapat terjadi bersamaan, sehingga peluang muncul 2 atau 5 = 1/6 + 1/6 = 1/3.

Bila tidak saling lepas: P(A ∪ B) = P(A) + P(B) - P(A ∩ B). Contoh: peluang muncul angka genap atau kelipatan 3 pada dadu. Genap {2, 4, 6}, kelipatan 3 {3, 6}, irisan {6}, sehingga P = 3/6 + 2/6 - 1/6 = 4/6 = 2/3.

Dua kejadian disebut saling bebas bila terjadinya satu kejadian tidak memengaruhi kejadian lain, dengan P(A ∩ B) = P(A) × P(B). Contoh: peluang muncul angka pada koin pertama dan angka pada koin kedua = 1/2 × 1/2 = 1/4.
TXT,
                    ],
                    [
                        'heading' => 'Frekuensi Harapan dan Peluang Empiris',
                        'body' => <<<'TXT'
Frekuensi harapan adalah perkiraan banyaknya suatu kejadian muncul dalam sejumlah percobaan. Rumusnya: frekuensi harapan = P(A) × banyak percobaan.

Contoh: sebuah dadu dilempar 120 kali. Frekuensi harapan muncul mata dadu bernilai lebih dari 4 (yaitu 5 atau 6) adalah P = 2/6 = 1/3, sehingga frekuensi harapan = 1/3 × 120 = 40 kali.

Peluang empiris adalah peluang yang dihitung dari hasil percobaan nyata: peluang empiris = banyak kejadian muncul / banyak percobaan. Nilai peluang empiris dapat berbeda dari peluang teoretis, tetapi makin banyak percobaan dilakukan, nilainya cenderung mendekati peluang teoretis.

Peluang dipakai untuk mengambil keputusan yang masuk akal, misalnya memperkirakan jumlah produk cacat atau banyak penonton yang hadir. Ingat, peluang tidak menjamin hasil satu percobaan tunggal.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Ruang sampel', 'definition' => 'Himpunan semua hasil yang mungkin dari suatu percobaan.'],
                    ['term' => 'Kejadian', 'definition' => 'Himpunan bagian dari ruang sampel yang kita amati kemunculannya.'],
                    ['term' => 'Peluang teoretis', 'definition' => 'Peluang yang dihitung dengan membagi banyak anggota kejadian dengan banyak anggota ruang sampel.'],
                    ['term' => 'Komplemen kejadian', 'definition' => 'Kejadian "bukan A" dengan peluang 1 dikurangi peluang A.'],
                    ['term' => 'Frekuensi harapan', 'definition' => 'Perkiraan banyak kemunculan kejadian dalam sejumlah percobaan, yaitu peluang dikali banyak percobaan.'],
                ],
                'applications' => [
                    'Memperkirakan banyak hadiah yang akan menang dalam undian berhadiah.',
                    'Menghitung peluang kejadian hujan atau tidak hujan dari data cuaca sederhana.',
                    'Memperkirakan banyak produk cacat dalam satu gelombang produksi.',
                ],
                'examples' => [
                    [
                        'question' => 'Sebuah dadu dilempar satu kali. Tentukan peluang muncul mata dadu bilangan prima.',
                        'answer' => <<<'TXT'
Ruang sampel dadu: {1, 2, 3, 4, 5, 6}, sehingga n(S) = 6.
Bilangan prima pada dadu: {2, 3, 5}, sehingga n(A) = 3.
P(A) = n(A)/n(S) = 3/6 = 1/2.
Jadi peluang muncul bilangan prima adalah 1/2.
TXT,
                    ],
                    [
                        'question' => 'Dua dadu dilempar bersamaan. Tentukan peluang jumlah kedua mata dadu adalah 7.',
                        'answer' => <<<'TXT'
Banyak ruang sampel dua dadu: n(S) = 6 × 6 = 36.
Pasangan yang jumlahnya 7: (1,6), (2,5), (3,4), (4,3), (5,2), (6,1), sehingga n(A) = 6.
P(A) = 6/36 = 1/6.
Jadi peluang jumlah kedua mata dadu 7 adalah 1/6.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Mengira peluang kejadian selalu dalam persen; peluang dapat ditulis sebagai pecahan, desimal, atau persen, misalnya 1/4 = 0,25 = 25%.',
                    'Menjumlahkan peluang dua kejadian yang tidak saling lepas tanpa mengurangi peluang irisannya.',
                    'Menganggap peluang 1/2 berarti dalam dua percobaan pasti muncul satu kali; peluang hanya memperkirakan kecenderungan jangka panjang.',
                ],
                'summary' => 'Peluang teoretis suatu kejadian adalah P(A) = n(A)/n(S), dengan nilai antara 0 dan 1. Komplemen kejadian memiliki peluang 1 - P(A). Kejadian saling lepas menggunakan P(A ∪ B) = P(A) + P(B), kejadian tidak saling lepas mengurangi P(A ∩ B), dan kejadian saling bebas memakai P(A ∩ B) = P(A) × P(B). Frekuensi harapan dihitung dengan mengalikan peluang dengan banyak percobaan.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Matematika SMA/SMK (Kurikulum Merdeka).',
                    'Khan Academy Indonesia. Materi Peluang dan Kombinatorika Dasar.',
                    'Ross, S. A First Course in Probability (edisi 10). Pearson.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sebuah dadu dilempar satu kali. Peluang muncul mata dadu bilangan genap adalah ....',
                    'options' => ['1/6', '1/3', '1/2', '2/3'],
                    'correct_answer' => '2',
                    'explanation' => 'Bilangan genap pada dadu adalah 2, 4, dan 6 (3 anggota) dari 6 anggota ruang sampel, sehingga peluangnya 3/6 = 1/2.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Dua koin dilempar bersamaan. Peluang muncul satu angka dan satu gambar adalah ....',
                    'options' => ['1/4', '1/3', '1/2', '3/4'],
                    'correct_answer' => '2',
                    'explanation' => 'Ruang sampel {AA, AG, GA, GG}. Kejadian satu angka satu gambar adalah {AG, GA} (2 dari 4), sehingga peluangnya 2/4 = 1/2.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Dari satu set kartu remi (52 kartu), peluang terambil kartu As adalah ....',
                    'options' => ['1/52', '1/13', '1/4', '4/13'],
                    'correct_answer' => '1',
                    'explanation' => 'Terdapat 4 kartu As dari 52 kartu, sehingga peluangnya 4/52 = 1/13.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Dua dadu dilempar bersamaan. Peluang jumlah kedua mata dadu adalah 7 adalah ....',
                    'options' => ['1/12', '1/8', '1/6', '1/4'],
                    'correct_answer' => '2',
                    'explanation' => 'Ruang sampel dua dadu ada 36. Pasangan berjumlah 7 ada 6, yaitu (1,6), (2,5), (3,4), (4,3), (5,2), (6,1). Peluangnya 6/36 = 1/6.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sebuah dadu dilempar 90 kali. Frekuensi harapan muncul mata dadu lebih dari 4 adalah ....',
                    'options' => ['15 kali', '25 kali', '30 kali', '45 kali'],
                    'correct_answer' => '2',
                    'explanation' => 'Mata dadu lebih dari 4 adalah 5 dan 6, sehingga peluangnya 2/6 = 1/3. Frekuensi harapan = 1/3 × 90 = 30 kali.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Nilai peluang suatu kejadian selalu berada di antara 0 dan 1.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. Peluang kejadian mustahil 0 dan kejadian pasti 1, sehingga semua peluang berada pada rentang 0 ≤ P(A) ≤ 1.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Sebuah koin dilempar satu kali. Peluang muncul bukan gambar adalah ....',
                    'correct_answer' => '1/2|0,5',
                    'explanation' => 'Peluang muncul gambar 1/2, sehingga peluang bukan gambar = 1 - 1/2 = 1/2.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan pengertian dua kejadian saling lepas dan berikan satu contohnya beserta cara menghitung peluang gabungannya.',
                    'correct_answer' => 'Dua kejadian disebut saling lepas bila keduanya tidak dapat terjadi pada waktu yang sama (tidak memiliki anggota irisan). Untuk kejadian saling lepas, peluang gabungannya P(A ∪ B) = P(A) + P(B). Contoh: pada pelemparan satu dadu, kejadian muncul angka 2 dan kejadian muncul angka 5 saling lepas. Peluang muncul 2 atau 5 = 1/6 + 1/6 = 2/6 = 1/3.',
                    'explanation' => 'Jawaban benar mendefinisikan saling lepas sebagai tidak dapat terjadi bersamaan, menuliskan rumus P(A ∪ B) = P(A) + P(B), dan memberi contoh yang tepat.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Di sebuah kelas terdapat 30 siswa, 18 di antaranya perempuan dan sisanya laki-laki. Jika seorang siswa dipilih secara acak, berapa peluang yang terpilih adalah siswa laki-laki?',
                    'correct_answer' => 'Banyak siswa laki-laki = 30 - 18 = 12 orang. Banyak seluruh siswa = 30. Peluang terpilih laki-laki = 12/30 = 2/5. Jadi peluangnya 2/5 (atau 0,4 atau 40%).',
                    'explanation' => 'Tentukan dulu banyak siswa laki-laki dengan pengurangan, lalu bagi dengan total siswa: 12/30 disederhanakan menjadi 2/5.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebuah undian menjual 200 tiket dan menyediakan 8 hadiah. Jika kamu membeli tepat satu tiket, berapa peluang kamu memenangkan hadiah?',
                    'correct_answer' => 'Banyak tiket hadiah = 8 dan seluruh tiket = 200. Peluang menang = 8/200 = 1/25. Jadi peluang memenangkan hadiah adalah 1/25 (atau 0,04 atau 4%).',
                    'explanation' => 'Peluang = banyak tiket berhadiah dibagi seluruh tiket = 8/200 = 1/25 = 4%.',
                ],
            ],
        ],
    ],
];
