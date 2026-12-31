<?php

/**
 * Perpustakaan Materi — Produktif Kejuruan (SMK) (2 bab).
 * Konten ikut tersimpan di repository dan diimpor secara idempoten oleh
 * LibrarySeeder / php artisan library:import.
 */

return [
    'subject' => [
        'slug' => 'produktif-kejuruan-smk',
        'name' => 'Produktif Kejuruan (SMK)',
        'description' => 'Kompetensi keahlian dasar, keselamatan kerja, dan praktik kerja SMK.',
        'icon' => 'briefcase',
        'color' => 'brand',
        'version' => 1,
        'sort_order' => 8,
    ],
    'chapters' => [
        [
            'slug' => 'keselamatan-dan-kesehatan-kerja',
            'title' => 'Keselamatan dan Kesehatan Kerja di Bengkel',
            'description' => 'Memahami prinsip K3, identifikasi bahaya, alat pelindung diri, dan prosedur kerja aman di bengkel atau laboratorium.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan pengertian dan tujuan Keselamatan dan Kesehatan Kerja (K3).',
                    'Mengidentifikasi bahaya dan risiko di bengkel atau laboratorium.',
                    'Menyebutkan fungsi dan cara memakai alat pelindung diri (APD).',
                    'Menerapkan prosedur kerja aman sesuai standar.',
                ],
                'competencies' => [
                    'Mengenali potensi bahaya sebelum memulai pekerjaan praktik.',
                    'Memilih alat pelindung diri yang sesuai dengan jenis pekerjaan.',
                    'Menerapkan langkah pencegahan kecelakaan dan penanganan awal saat terjadi insiden.',
                ],
                'introduction' => 'Bengkel dan laboratorium adalah tempat belajar praktik yang menyenangkan, tetapi juga menyimpan risiko kecelakaan. Keselamatan dan Kesehatan Kerja (K3) bukan sekadar aturan tambahan, melainkan bagian dari cara kerja profesional. Dengan memahami bahaya dan memakai pelindung yang tepat, siswa dapat bekerja aman dan produktif.',
                'theory' => [
                    [
                        'heading' => 'Pengertian dan Prinsip K3',
                        'body' => <<<'TXT'
Keselamatan dan Kesehatan Kerja (K3) adalah upaya melindungi pekerja, siswa, dan orang lain dari kecelakaan kerja serta penyakit akibat kerja. Di bengkel sekolah, K3 bertujuan mencegah kerugian materi, cedera, dan kerusakan alat.

Prinsip dasar K3:
- Kenali bahaya di lingkungan kerja sebelum mulai bekerja.
- Hilangkan atau kurangi risiko bila memungkinkan.
- Gunakan pelindung diri sebagai lapisan terakhir.
- Ikuti prosedur yang benar dan jangan bekerja melebihi batas kemampuan.
- Laporkan segera kondisi tidak aman kepada guru atau pembimbing.

Penyebab kecelakaan kerja umumnya berasal dari tiga hal: faktor manusia seperti kurang konsentrasi atau tidak memakai APD, faktor alat yang rusak atau tidak layak, serta faktor lingkungan seperti penerangan kurang atau lantai licin. Karena itu, pemeriksaan sebelum kerja sangat penting.
TXT,
                    ],
                    [
                        'heading' => 'Bahaya dan Alat Pelindung Diri',
                        'body' => <<<'TXT'
Jenis bahaya yang sering ditemui di bengkel:
- Bahaya mekanis: bagian mesin berputar, gerinda, dan benda tajam.
- Bahaya listrik: kabel terkelupas, sambungan lepas, dan peralatan tanpa grounding.
- Bahaya kebakaran: bahan mudah terbakar, percikan api saat mengelas.
- Bahaya kimia: uap pelarut, debu, dan cairan berbahaya.
- Bahaya ergonomis: mengangkat beban terlalu berat atau posisi kerja tidak wajar.

Alat Pelindung Diri (APD) yang umum:
- Kacamata pelindung: melindungi mata dari serpihan dan percikan.
- Masker atau respirator: melindungi saluran pernapasan dari debu dan uap.
- Sarung tangan: melindungi tangan sesuai jenis pekerjaan; untuk mesin berputar gunakan sarung tangan yang tidak mudah tersangkut.
- Sepatu keselamatan: melindungi kaki dari benda jatuh dan tajam.
- Pelindung telinga: mengurangi kebisingan mesin.
- Pelindung wajah atau helm las: untuk pekerjaan mengelas.
- Pakaian kerja yang pas dan tidak longgar agar tidak tersangkut mesin.

APD harus dipakai sebelum mulai bekerja, diperiksa kondisinya, dan disimpan serta dirawat dengan benar setelah digunakan.
TXT,
                    ],
                    [
                        'heading' => 'Prosedur Kerja Aman dan Penanganan Insiden',
                        'body' => <<<'TXT'
Langkah kerja aman yang umum diterapkan:
1. Gunakan pakaian kerja yang rapi dan sesuai; ikat rambut panjang dan lepas aksesori yang mudah tersangkut.
2. Periksa alat dan bahan sebelum digunakan; jangan memakai alat yang rusak.
3. Pastikan area kerja bersih, terang, dan tidak licin.
4. Pahami letak tombol darurat, alat pemadam api, dan kotak P3K.
5. Ikuti urutan kerja sesuai petunjuk guru atau SOP.
6. Matikan dan rapikan alat setelah selesai.

Jika terjadi insiden seperti luka ringan, hentikan pekerjaan, beri pertolongan pertama menggunakan kotak P3K, dan segera lapor kepada guru. Untuk luka berat, listrik, atau kebakaran, utamakan keselamatan diri, panggil bantuan, dan jangan mencoba menangani sendiri kejadian yang berisiko.

Budaya K3 dibangun dengan kebiasaan: saling mengingatkan, tidak bercanda saat bekerja dengan alat berbahaya, dan berani melaporkan kondisi tidak aman.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'K3', 'definition' => 'Keselamatan dan Kesehatan Kerja, yaitu upaya mencegah kecelakaan dan penyakit akibat kerja.'],
                    ['term' => 'APD', 'definition' => 'Alat Pelindung Diri yang dipakai untuk melindungi diri dari bahaya pekerjaan.'],
                    ['term' => 'Bahaya', 'definition' => 'Sumber atau keadaan yang berpotensi menyebabkan cedera atau kerugian.'],
                    ['term' => 'Risiko', 'definition' => 'Kemungkinan terjadinya cedera atau kerugian akibat suatu bahaya.'],
                    ['term' => 'SOP', 'definition' => 'Prosedur operasional standar yang menjadi panduan langkah kerja aman.'],
                    ['term' => 'P3K', 'definition' => 'Pertolongan Pertama pada Kecelakaan, bantuan awal sebelum penanganan medis.'],
                ],
                'applications' => [
                    'Memeriksa alat pelindung diri sebelum praktik mengelas.',
                    'Menata kabel listrik agar tidak melintang di jalan orang.',
                    'Membuat rambu peringatan sederhana di area kerja berbahaya.',
                ],
                'examples' => [
                    [
                        'question' => 'Saat praktik menggerinda, apa saja APD yang wajib dipakai dan mengapa?',
                        'answer' => <<<'TXT'
APD yang wajib dipakai antara lain kacamata atau pelindung wajah untuk melindungi mata dari serpihan logam dan percikan api, sarung tangan yang sesuai untuk melindungi tangan, pakaian kerja yang rapi agar tidak tersangkut, serta pelindung telinga bila suara mesin keras. Masker dipakai bila pekerjaan menghasilkan debu atau partikel halus.
TXT,
                    ],
                    [
                        'question' => 'Bagaimana langkah yang benar bila menemukan kabel listrik terkelupas di area praktik?',
                        'answer' => <<<'TXT'
Jangan menyentuh kabel atau alat yang terhubung, jangan mencoba menempel atau membungkus kabel dengan bahan sembarangan, dan segera laporkan kepada guru atau teknisi. Beri tanda peringatan agar orang lain tidak mendekat sampai kabel diperbaiki oleh orang yang berwenang.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Memakai sarung tangan longgar saat bekerja dengan mesin berputar sehingga dapat tersangkut.',
                    'Melepas kacamata pelindung karena dianggap mengganggu penglihatan.',
                    'Menganggap K3 hanya perlu saat ada pengawas.',
                    'Menangani kebakaran listrik dengan air.',
                ],
                'summary' => 'K3 adalah upaya mencegah kecelakaan dan penyakit akibat kerja. Prinsipnya mengenali bahaya, mengurangi risiko, memakai APD, mengikuti prosedur, dan melaporkan kondisi tidak aman. Bahaya di bengkel dapat berupa bahaya mekanis, listrik, kebakaran, kimia, dan ergonomis. APD seperti kacamata, masker, sarung tangan, sepatu keselamatan, dan pelindung telinga perlu dipakai sesuai jenis pekerjaan.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa SMK Bidang Teknologi dan Rekayasa.',
                    'Undang-Undang Nomor 1 Tahun 1970 tentang Keselamatan Kerja.',
                    'Internasional Labour Organization. Keselamatan dan Kesehatan Kerja untuk Siswa SMK.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Alat pelindung diri yang berfungsi melindungi mata dari serpihan logam adalah ....',
                    'options' => ['sarung tangan', 'kacamata pelindung', 'masker', 'sepatu keselamatan'],
                    'correct_answer' => '1',
                    'explanation' => 'Kacamata pelindung atau pelindung wajah melindungi mata dari serpihan dan percikan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Berikut yang termasuk bahaya listrik di bengkel adalah ....',
                    'options' => ['lantai licin', 'kabel terkelupas', 'suara mesin keras', 'debu kayu'],
                    'correct_answer' => '1',
                    'explanation' => 'Kabel terkelupas dapat menimbulkan sengatan listrik atau korsleting.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Tujuan utama K3 adalah ....',
                    'options' => [
                        'mempercepat pekerjaan tanpa aturan',
                        'mencegah kecelakaan dan penyakit akibat kerja',
                        'menambah biaya produksi',
                        'membuat pekerjaan lebih sulit',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'K3 bertujuan melindungi pekerja dan siswa dari kecelakaan serta penyakit akibat kerja.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Saat bekerja dengan mesin berputar, sarung tangan yang dipakai sebaiknya ....',
                    'options' => [
                        'longgar dan panjang',
                        'pas dan tidak mudah tersangkut',
                        'tidak perlu dipakai',
                        'berbahan kain tipis',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Sarung tangan longgar dapat tersangkut bagian mesin yang berputar sehingga berbahaya.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jika terjadi kebakaran akibat hubungan pendek listrik, langkah pertama yang tepat adalah ....',
                    'options' => [
                        'menyiram dengan air',
                        'memutus aliran listrik bila aman dan memanggil bantuan',
                        'meniup api',
                        'mengabaikannya',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Untuk kebakaran listrik, air tidak boleh dipakai. Putuskan aliran listrik bila aman dan gunakan alat pemadam yang sesuai.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'APD harus dipakai sebelum mulai bekerja dan diperiksa kondisinya.',
                    'correct_answer' => 'benar',
                    'explanation' => 'Benar. APD perlu dipakai sebelum bekerja dan kondisinya diperiksa agar berfungsi dengan baik.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Kotak yang berisi perlengkapan pertolongan pertama pada kecelakaan disebut kotak ....',
                    'correct_answer' => 'p3k|pertolongan pertama|pertolongan pertama pada kecelakaan',
                    'explanation' => 'Kotak P3K berisi perlengkapan untuk pertolongan pertama pada kecelakaan.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan lima langkah kerja aman yang perlu dilakukan sebelum dan selama praktik di bengkel.',
                    'correct_answer' => 'Contoh langkah: menggunakan pakaian kerja yang rapi dan mengikat rambut panjang, memeriksa alat dan bahan sebelum dipakai, memastikan area kerja bersih dan terang, memahami letak tombol darurat dan alat pemadam api, mengikuti prosedur kerja sesuai arahan guru, serta mematikan dan merapikan alat setelah selesai.',
                    'explanation' => 'Jawaban lengkap menyebut persiapan diri, pemeriksaan alat, kebersihan area, prosedur kerja, dan penutupan pekerjaan.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Seorang siswa melihat temannya bekerja tanpa kacamata pelindung saat menggerinda. Apa yang sebaiknya dilakukan siswa tersebut?',
                    'correct_answer' => 'Siswa sebaiknya mengingatkan temannya dengan sopan untuk memakai kacamata pelindung sebelum melanjutkan pekerjaan, karena serpihan logam dapat melukai mata. Jika teman tetap tidak mematuhi, siswa perlu melaporkan kepada guru agar ditegur dan pekerjaan berjalan aman.',
                    'explanation' => 'Jawaban baik menunjukkan sikap saling mengingatkan dan melaporkan kepada guru sebagai pembimbing.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Sebutkan APD yang diperlukan untuk pekerjaan mengelas dan jelaskan fungsi masing-masing.',
                    'correct_answer' => 'Helm atau pelindung wajah las melindungi wajah dan mata dari sinar dan percikan las. Sarung tangan las melindungi tangan dari panas dan percikan. Pakaian kerja lengan panjang atau jaket kulit melindungi tubuh. Sepatu keselamatan melindungi kaki dari percikan dan benda panas. Respirator diperlukan bila pengelasan menghasilkan asap berbahaya.',
                    'explanation' => 'Jawaban baik menyebut APD yang relevan dengan las beserta fungsinya.',
                ],
            ],
        ],
        [
            'slug' => 'alat-ukur-dan-penggunaan-dasar',
            'title' => 'Alat Ukur dan Penggunaan Dasar',
            'description' => 'Mengenal alat ukur dasar di bengkel, cara membaca skalanya, dan pentingnya ketelitian pengukuran.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Mengidentifikasi jenis alat ukur dasar dan fungsinya.',
                    'Membaca skala alat ukur dengan benar.',
                    'Menjelaskan cara merawat alat ukur agar tetap akurat.',
                    'Menerapkan ketelitian pengukuran dalam pekerjaan praktik.',
                ],
                'competencies' => [
                    'Memilih alat ukur yang sesuai dengan besaran yang diukur.',
                    'Membaca hasil pengukuran jangka sorong dan penggaris dengan teliti.',
                    'Menjaga dan menyimpan alat ukur sesuai prosedur.',
                ],
                'introduction' => 'Pekerjaan bengkel yang baik selalu dimulai dengan pengukuran yang tepat. Salah ukur dapat membuat komponen tidak pas, boros bahan, atau bahkan merusak alat. Bab ini memperkenalkan alat ukur dasar, cara membaca skala, dan kebiasaan kerja yang mendukung ketelitian.',
                'theory' => [
                    [
                        'heading' => 'Jenis Alat Ukur Dasar',
                        'body' => <<<'TXT'
Beberapa alat ukur yang umum digunakan di bengkel:

- Penggaris atau mistar: mengukur panjang dan lebar dengan ketelitian sekitar 1 mm atau 0,5 mm.
- Meteran: mengukur panjang benda yang lebih besar, misalnya kayu atau pipa.
- Jangka sorong: mengukur diameter luar, diameter dalam, kedalaman, dan panjang dengan ketelitian 0,1 mm atau 0,05 mm.
- Mikrometer sekrup: mengukur ketebalan atau diameter benda kecil dengan ketelitian 0,01 mm.
- Busur derajat: mengukur besar sudut.
- Stopwatch atau timer: mengukur waktu.
- Multimeter: mengukur tegangan, arus, dan hambatan listrik.

Pemilihan alat ukur harus sesuai dengan jenis besaran, ukuran benda, dan tingkat ketelitian yang dibutuhkan. Alat ukur yang terlalu kasar dapat menghasilkan kesalahan besar, sedangkan alat yang terlalu halus untuk benda besar dapat merusak benda atau alat.
TXT,
                    ],
                    [
                        'heading' => 'Membaca Skala Jangka Sorong',
                        'body' => <<<'TXT'
Jangka sorong terdiri atas rahang tetap dengan skala utama dan rahang geser dengan skala nonius. Skala utama menunjukkan satuan sentimeter atau milimeter, sedangkan skala nonius menunjukkan pecahan.

Langkah membaca jangka sorong:
1. Pastikan rahang tertutup rapat sebelum mengukur dan skala menunjukkan nol.
2. Letakkan benda di antara rahang yang sesuai.
3. Baca skala utama sebelum angka nol skala nonius.
4. Cari garis skala nonius yang paling lurus dengan garis skala utama.
5. Jumlahkan hasil skala utama dan hasil skala nonius.

Contoh: skala utama menunjukkan 2,4 cm dan garis nonius yang lurus berada di angka 5 dengan ketelitian 0,01 cm. Hasilnya 2,4 cm + (5 x 0,01 cm) = 2,45 cm.

Selain jangka sorong, penggaris dibaca dengan melihat garis skala terdekat. Untuk mengurangi kesalahan paralaks, posisikan mata tegak lurus terhadap skala.
TXT,
                    ],
                    [
                        'heading' => 'Ketelitian dan Perawatan Alat Ukur',
                        'body' => <<<'TXT'
Ketelitian pengukuran dipengaruhi oleh beberapa hal:
- Posisi mata saat membaca skala (kesalahan paralaks).
- Kondisi alat ukur yang sudah aus atau terkalibrasi.
- Suhu benda dan alat ukur, terutama untuk pengukuran presisi.
- Cara memegang dan menempatkan benda ukur.

Kebiasaan kerja yang mendukung ketelitian:
- Ukur benda lebih dari satu kali untuk memastikan hasil konsisten.
- Catat hasil dengan satuan yang jelas.
- Jangan menjatuhkan atau membanting alat ukur presisi.
- Bersihkan alat ukur setelah dipakai dan simpan di tempat kering.
- Jangan memakai alat ukur presisi untuk membuka baut atau mencongkel benda.

Alat ukur yang rusak atau tidak akurat harus dilaporkan kepada guru agar tidak dipakai dalam pekerjaan presisi.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Alat ukur', 'definition' => 'Perangkat yang digunakan untuk menentukan besaran panjang, sudut, waktu, atau besaran listrik.'],
                    ['term' => 'Jangka sorong', 'definition' => 'Alat ukur presisi dengan rahang tetap dan geser untuk mengukur diameter, kedalaman, dan panjang.'],
                    ['term' => 'Skala nonius', 'definition' => 'Skala geser pada jangka sorong yang menunjukkan pecahan hasil pengukuran.'],
                    ['term' => 'Ketelitian', 'definition' => 'Nilai terkecil yang dapat dibaca pada alat ukur.'],
                    ['term' => 'Kesalahan paralaks', 'definition' => 'Kesalahan baca akibat posisi mata tidak tegak lurus terhadap skala.'],
                    ['term' => 'Kalibrasi', 'definition' => 'Proses memeriksa dan menyesuaikan alat ukur agar menunjukkan nilai yang benar.'],
                ],
                'applications' => [
                    'Mengukur diameter pipa sebelum dipasang.',
                    'Mengukur ketebalan pelat logam dengan mikrometer.',
                    'Mengukur sudut potongan kayu dengan busur derajat.',
                ],
                'examples' => [
                    [
                        'question' => 'Skala utama jangka sorong menunjukkan 3,1 cm dan skala nonius yang lurus menunjukkan angka 4 dengan ketelitian 0,01 cm. Berapa hasil pengukurannya?',
                        'answer' => <<<'TXT'
Hasil = skala utama + (skala nonius x ketelitian) = 3,1 cm + (4 x 0,01 cm) = 3,1 cm + 0,04 cm = 3,14 cm.
Jadi hasil pengukurannya 3,14 cm.
TXT,
                    ],
                    [
                        'question' => 'Mengapa jangka sorong tidak boleh dipakai untuk mencongkel atau membuka baut?',
                        'answer' => <<<'TXT'
Jangka sorong adalah alat ukur presisi yang rahang dan skalanya mudah berubah posisi bila dipakai dengan gaya besar. Mencongkel atau membuka baut dapat membengkokkan rahang, menggeser skala, atau merusak mekanisme geser sehingga hasil ukur tidak akurat lagi.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Membaca skala dengan posisi mata miring sehingga terjadi kesalahan paralaks.',
                    'Mengira jangka sorong dapat mengukur dengan ketelitian 0,01 mm; ketelitian umumnya 0,1 mm atau 0,05 mm.',
                    'Menutup rahang terlalu kuat hingga benda penyok.',
                    'Menyimpan alat ukur presisi bersama alat berat sehingga tergores atau bentur.',
                ],
                'summary' => 'Alat ukur dasar di bengkel meliputi penggaris, meteran, jangka sorong, mikrometer sekrup, busur derajat, dan multimeter. Pemilihan alat harus sesuai besaran dan ketelitian yang dibutuhkan. Jangka sorong dibaca dengan menjumlahkan skala utama dan skala nonius. Ketelitian dipengaruhi posisi mata, kondisi alat, dan cara memakai, sehingga alat ukur perlu dirawat dan dikalibrasi.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa SMK Bidang Teknologi dan Rekayasa.',
                    'Standar Nasional Indonesia. Alat Ukur Panjang dan Kalibrasi.',
                    'Mitutoyo. Panduan Penggunaan Jangka Sorong dan Mikrometer.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Alat ukur yang tepat untuk mengukur ketebalan pelat logam dengan ketelitian 0,01 mm adalah ....',
                    'options' => ['penggaris', 'meteran', 'mikrometer sekrup', 'busur derajat'],
                    'correct_answer' => '2',
                    'explanation' => 'Mikrometer sekrup memiliki ketelitian 0,01 mm dan cocok untuk benda kecil atau tipis.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Skala utama jangka sorong 2,4 cm dan skala nonius yang lurus 6 dengan ketelitian 0,01 cm. Hasil pengukuran adalah ....',
                    'options' => ['2,40 cm', '2,46 cm', '2,64 cm', '2,406 cm'],
                    'correct_answer' => '1',
                    'explanation' => 'Hasil = 2,4 + (6 x 0,01) = 2,4 + 0,06 = 2,46 cm.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Kesalahan pembacaan skala karena posisi mata tidak tegak lurus disebut ....',
                    'options' => ['kesalahan kalibrasi', 'kesalahan paralaks', 'kesalahan acak', 'kesalahan alat'],
                    'correct_answer' => '1',
                    'explanation' => 'Kesalahan paralaks terjadi saat mata melihat skala dari sudut miring.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Alat ukur yang digunakan untuk mengukur besar sudut adalah ....',
                    'options' => ['jangka sorong', 'busur derajat', 'multimeter', 'stopwatch'],
                    'correct_answer' => '1',
                    'explanation' => 'Busur derajat digunakan untuk mengukur besar sudut.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Sebelum memakai jangka sorong, langkah pertama yang harus dilakukan adalah ....',
                    'options' => [
                        'membuka rahang sejauh mungkin',
                        'memastikan rahang tertutup rapat dan skala menunjukkan nol',
                        'meneteskan oli pada skala',
                        'menekan rahang kuat-kuat',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Pemeriksaan nol penting untuk memastikan alat tidak memiliki kesalahan awal.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Jangka sorong boleh digunakan untuk membuka baut yang keras.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Jangka sorong adalah alat ukur presisi dan dapat rusak bila dipakai untuk membuka baut atau mencongkel.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Skala geser pada jangka sorong yang menunjukkan pecahan hasil ukur disebut skala ....',
                    'correct_answer' => 'nonius|vernier|vernier caliper',
                    'explanation' => 'Skala nonius atau vernier adalah skala geser pada jangka sorong.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan cara membaca jangka sorong dengan benar.',
                    'correct_answer' => 'Pastikan rahang tertutup dan skala menunjukkan nol. Letakkan benda di antara rahang yang sesuai, lalu baca skala utama sebelum angka nol skala nonius. Cari garis skala nonius yang paling lurus dengan garis skala utama. Jumlahkan hasil skala utama dengan hasil skala nonius dikalikan ketelitian alat. Posisikan mata tegak lurus agar tidak terjadi kesalahan paralaks.',
                    'explanation' => 'Jawaban lengkap memuat pemeriksaan nol, pembacaan skala utama dan nonius, penjumlahan, serta posisi mata.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Seorang siswa mengukur panjang meja dua kali dan mendapat hasil 120,1 cm dan 120,3 cm. Apa yang sebaiknya dilakukan siswa tersebut?',
                    'correct_answer' => 'Siswa sebaiknya mengukur ulang untuk memastikan hasil, memeriksa posisi penggaris dan mata agar tegak lurus, lalu mencatat hasil dengan ketelitian alat. Perbedaan kecil dapat terjadi karena kesalahan paralaks. Bila selisih tetap besar, periksa apakah penggaris rusak atau benda bergeser, lalu laporkan bila perlu.',
                    'explanation' => 'Jawaban baik menekankan pengukuran ulang, pemeriksaan cara membaca, dan pelaporan bila ada kecurigaan alat rusak.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Kamu akan membuat lubang pada pipa dengan diameter dalam 2,5 cm. Alat ukur apa yang kamu pilih dan mengapa?',
                    'correct_answer' => 'Pilih jangka sorong karena dapat mengukur diameter dalam pipa dengan ketelitian 0,1 mm atau 0,05 mm serta memiliki rahang khusus untuk mengukur bagian dalam. Penggaris biasa kurang tepat untuk mengukur diameter dalam pipa karena sulit menentukan titik terlebar secara akurat.',
                    'explanation' => 'Jawaban baik memilih jangka sorong dengan alasan kemampuan mengukur diameter dalam dan ketelitiannya.',
                ],
            ],
        ],
    ],
];
