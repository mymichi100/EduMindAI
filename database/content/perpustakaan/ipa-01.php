<?php

/**
 * Perpustakaan Materi — IPA (2 bab).
 * Konten ikut tersimpan di repository dan diimpor secara idempoten oleh
 * LibrarySeeder / php artisan library:import.
 */

return [
    'subject' => [
        'slug' => 'ipa',
        'name' => 'IPA',
        'description' => 'Ilmu Pengetahuan Alam terpadu: makhluk hidup, ekosistem, materi, dan energi untuk jenjang SMP/SMA.',
        'icon' => 'flask-conical',
        'color' => 'rose',
        'version' => 1,
        'sort_order' => 5,
    ],
    'chapters' => [
        [
            'slug' => 'ekosistem-dan-rantai-makanan',
            'title' => 'Ekosistem dan Rantai Makanan',
            'description' => 'Memahami komponen ekosistem, aliran energi, rantai dan jaring makanan, serta keseimbangan lingkungan.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan pengertian ekosistem dan komponen penyusunnya.',
                    'Membedakan produsen, konsumen, dan pengurai.',
                    'Menyusun rantai makanan dan jaring makanan dari suatu ekosistem.',
                    'Menjelaskan akibat gangguan terhadap keseimbangan ekosistem.',
                ],
                'competencies' => [
                    'Mengidentifikasi komponen biotik dan abiotik dalam ekosistem.',
                    'Menentukan arah aliran energi dalam rantai makanan.',
                    'Menganalisis dampak perubahan populasi terhadap keseimbangan ekosistem.',
                ],
                'introduction' => 'Ekosistem adalah hubungan timbal balik antara makhluk hidup dan lingkungannya. Di dalam ekosistem terjadi aliran energi melalui interaksi makan dan dimakan. Memahami ekosistem membantu kita melihat mengapa setiap makhluk hidup memiliki peran dan mengapa gangguan pada satu komponen dapat memengaruhi komponen lainnya.',
                'theory' => [
                    [
                        'heading' => 'Komponen Ekosistem',
                        'body' => <<<'TXT'
Ekosistem terdiri atas dua komponen utama.

1. Komponen biotik: semua makhluk hidup di dalam ekosistem, misalnya tumbuhan, hewan, jamur, dan bakteri. Berdasarkan perannya, komponen biotik dibagi menjadi:
- Produsen: organisme yang dapat membuat makanan sendiri melalui fotosintesis, terutama tumbuhan hijau.
- Konsumen: organisme yang memakan organisme lain. Konsumen tingkat I memakan produsen, konsumen tingkat II memakan konsumen tingkat I, dan seterusnya.
- Pengurai (dekomposer): organisme yang menguraikan sisa makhluk hidup, misalnya jamur dan bakteri. Pengurai mengembalikan zat hara ke tanah.

2. Komponen abiotik: komponen tak hidup seperti cahaya matahari, air, udara, tanah, suhu, dan kelembapan.

Cahaya matahari menjadi sumber energi utama bagi ekosistem. Tumbuhan memanfaatkan energi cahaya untuk fotosintesis, kemudian energi berpindah ke konsumen dan pengurai melalui makanan.
TXT,
                    ],
                    [
                        'heading' => 'Rantai dan Jaring Makanan',
                        'body' => <<<'TXT'
Rantai makanan adalah urutan perpindahan energi melalui peristiwa makan dan dimakan. Contoh rantai makanan di sawah: padi (produsen) dimakan belalang (konsumen I), belalang dimakan katak (konsumen II), katak dimakan ular (konsumen III), lalu ular diuraikan pengurai.

Arah panah pada rantai makanan menunjukkan arah aliran energi, yaitu dari organisme yang dimakan menuju organisme yang memakan.

Jaring makanan adalah kumpulan rantai makanan yang saling berhubungan dalam satu ekosistem. Jaring makanan lebih menggambarkan keadaan nyata karena satu organisme dapat memakan beberapa jenis makanan dan dimakan beberapa predator.

Semakin panjang rantai makanan, semakin sedikit energi yang sampai ke tingkat trofik berikutnya. Hanya sebagian energi makanan yang berpindah ke konsumen; sebagian hilang sebagai panas, dipakai untuk aktivitas tubuh, atau terurai.
TXT,
                    ],
                    [
                        'heading' => 'Keseimbangan dan Gangguan Ekosistem',
                        'body' => <<<'TXT'
Ekosistem dikatakan seimbang bila komponen biotik dan abiotik bekerja secara wajar sehingga populasi makhluk hidup tetap stabil. Keseimbangan dapat terganggu oleh faktor alami maupun kegiatan manusia.

Contoh gangguan dan akibatnya:
- Penangkapan predator berlebihan membuat populasi herbivor meningkat sehingga tanaman produsen berkurang.
- Pembakaran dan penebangan hutan menghilangkan habitat dan produsen sehingga aliran energi terganggu.
- Pencemaran air dapat membunuh produsen akuatik seperti fitoplankton dan mengurangi oksigen terlarut.

Kerusakan produsen berdampak paling luas karena semua konsumen bergantung pada produsen. Oleh karena itu, pelestarian tumbuhan dan habitat menjadi kunci menjaga keseimbangan ekosistem.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Ekosistem', 'definition' => 'Hubungan timbal balik antara makhluk hidup dan lingkungannya.'],
                    ['term' => 'Biotik', 'definition' => 'Komponen ekosistem yang berupa makhluk hidup.'],
                    ['term' => 'Abiotik', 'definition' => 'Komponen ekosistem yang tak hidup, misalnya air, tanah, cahaya, dan suhu.'],
                    ['term' => 'Produsen', 'definition' => 'Organisme yang membuat makanan sendiri melalui fotosintesis.'],
                    ['term' => 'Dekomposer', 'definition' => 'Organisme pengurai sisa makhluk hidup seperti jamur dan bakteri.'],
                    ['term' => 'Rantai makanan', 'definition' => 'Urutan perpindahan energi melalui peristiwa makan dan dimakan.'],
                ],
                'applications' => [
                    'Menentukan peran tumbuhan dan hewan di kebun sekolah.',
                    'Menganalisis dampak penebangan pohon terhadap satwa di sekitar.',
                    'Membuat poster pelestarian ekosistem sungai.',
                ],
                'examples' => [
                    [
                        'question' => 'Tuliskan satu rantai makanan di ekosistem laut dan sebutkan produsen serta konsumen tingkat II.',
                        'answer' => <<<'TXT'
Contoh: fitoplankton (produsen) dimakan zooplankton (konsumen I), zooplankton dimakan ikan kecil (konsumen II), ikan kecil dimakan ikan besar (konsumen III), lalu diuraikan bakteri pengurai.
Produsen: fitoplankton. Konsumen tingkat II: ikan kecil.
TXT,
                    ],
                    [
                        'question' => 'Apa yang terjadi bila seluruh ular di sawah diburu habis?',
                        'answer' => <<<'TXT'
Populasi katak sebagai konsumen tingkat II akan meningkat karena tidak ada predator utama. Katak yang banyak akan memakan lebih banyak belalang sehingga populasi belalang menurun. Akibatnya padi sebagai produsen dapat tumbuh lebih baik atau justru keseimbangan berubah dan mungkin muncul organisme lain yang mengambil peran ular. Gangguan pada satu populasi memengaruhi rantai makanan secara keseluruhan.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Mengira panah pada rantai makanan menunjukkan siapa yang memakan, padahal arah panah menunjukkan aliran energi ke pemakan.',
                    'Menyebut jamur sebagai produsen; jamur adalah dekomposer karena tidak berfotosintesis.',
                    'Menganggap semua hewan adalah konsumen tingkat I.',
                    'Mengira ekosistem hanya berisi makhluk hidup tanpa memperhitungkan air, tanah, dan cahaya.',
                ],
                'summary' => 'Ekosistem terdiri atas komponen biotik dan abiotik. Komponen biotik meliputi produsen, konsumen, dan dekomposer. Energi matahari masuk ke ekosistem melalui fotosintesis produsen, lalu berpindah melalui rantai dan jaring makanan. Gangguan pada satu komponen, terutama produsen, dapat memengaruhi keseimbangan seluruh ekosistem.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa IPA SMP (Kurikulum Merdeka).',
                    'Campbell, N. A. Biology: A Global Approach. Pearson.',
                    'Kementerian Lingkungan Hidup dan Kehutanan. Materi Ekosistem dan Keanekaragaman Hayati.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Organisme yang dapat membuat makanan sendiri melalui fotosintesis disebut ....',
                    'options' => ['konsumen', 'produsen', 'dekomposer', 'predator'],
                    'correct_answer' => '1',
                    'explanation' => 'Produsen seperti tumbuhan hijau menghasilkan makanan sendiri melalui fotosintesis.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Arah panah pada rantai makanan menunjukkan ....',
                    'options' => ['arah aliran energi', 'urutan penguraian', 'arah angin', 'banyaknya populasi'],
                    'correct_answer' => '0',
                    'explanation' => 'Panah menunjukkan arah perpindahan energi dari organisme yang dimakan ke organisme yang memakan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Berikut yang termasuk komponen abiotik adalah ....',
                    'options' => ['jamur', 'bakteri', 'tanah', 'rumput'],
                    'correct_answer' => '2',
                    'explanation' => 'Tanah adalah komponen tak hidup (abiotik), sedangkan jamur, bakteri, dan rumput adalah biotik.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Jamur dan bakteri berperan sebagai ....',
                    'options' => ['produsen', 'dekomposer', 'konsumen tingkat I', 'komponen abiotik'],
                    'correct_answer' => '1',
                    'explanation' => 'Jamur dan bakteri menguraikan sisa makhluk hidup sehingga disebut dekomposer atau pengurai.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Rantai makanan yang tepat di ekosistem sawah adalah ....',
                    'options' => [
                        'padi, belalang, katak, ular',
                        'belalang, padi, ular, katak',
                        'katak, padi, belalang, ular',
                        'ular, katak, padi, belalang',
                    ],
                    'correct_answer' => '0',
                    'explanation' => 'Padi (produsen) dimakan belalang, belalang dimakan katak, katak dimakan ular.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Semakin panjang rantai makanan, semakin banyak energi yang sampai ke konsumen tingkat terakhir.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Sebagian energi hilang sebagai panas dan dipakai untuk aktivitas tubuh, sehingga energi yang sampai ke tingkat berikutnya semakin sedikit.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Kumpulan rantai makanan yang saling berhubungan dalam satu ekosistem disebut ....',
                    'correct_answer' => 'jaring jaring makanan|jaring makanan|jaring-jaring makanan',
                    'explanation' => 'Jaring makanan adalah kumpulan rantai makanan yang saling terhubung.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan peran produsen, konsumen, dan dekomposer dalam ekosistem.',
                    'correct_answer' => 'Produsen membuat makanan sendiri melalui fotosintesis dan menjadi sumber energi utama. Konsumen memakan organisme lain dan memindahkan energi melalui rantai makanan. Dekomposer menguraikan sisa makhluk hidup dan mengembalikan zat hara ke tanah sehingga dapat dipakai produsen lagi.',
                    'explanation' => 'Jawaban lengkap menyebut fungsi ketiga kelompok biotik dan hubungannya dalam aliran energi.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Di sebuah kolam, populasi ikan pemakan tumbuhan tiba-tiba menurun karena penyakit. Jelaskan dua kemungkinan dampaknya terhadap ekosistem kolam.',
                    'correct_answer' => 'Pertama, tumbuhan air dapat tumbuh berlebihan karena pemakannya berkurang sehingga menutupi permukaan kolam dan mengganggu cahaya bagi tumbuhan lain. Kedua, populasi ikan predator yang bergantung pada ikan pemakan tumbuhan dapat menurun karena kekurangan makanan. Keduanya menunjukkan gangguan satu populasi memengaruhi keseimbangan ekosistem.',
                    'explanation' => 'Jawaban baik menunjukkan hubungan makan-dimakan dan dampak berantai pada populasi lain.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Buatlah satu jaring makanan sederhana dengan tiga rantai makanan yang memuat padi, belalang, tikus, katak, ular, dan elang.',
                    'correct_answer' => 'Contoh rantai: (1) padi, belalang, katak, ular, elang; (2) padi, tikus, ular, elang; (3) padi, belalang, katak, elang. Ketiganya membentuk jaring makanan karena ular dan elang memakan lebih dari satu jenis organisme.',
                    'explanation' => 'Jaring makanan yang baik memuat beberapa rantai yang saling berbagi organisme dan menunjukkan aliran energi yang masuk akal.',
                ],
            ],
        ],
        [
            'slug' => 'zat-dan-perubahannya',
            'title' => 'Zat dan Perubahannya',
            'description' => 'Memahami wujud zat, perubahan fisika dan kimia, serta pemisahan campuran sederhana dalam kehidupan sehari-hari.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan sifat zat berdasarkan partikelnya.',
                    'Membedakan perubahan fisika dan perubahan kimia.',
                    'Mengidentifikasi campuran homogen dan heterogen.',
                    'Menentukan cara pemisahan campuran yang sesuai.',
                ],
                'competencies' => [
                    'Mengklasifikasikan perubahan zat menjadi fisika atau kimia.',
                    'Menjelaskan sifat larutan, koloid, dan suspensi dengan contoh.',
                    'Memilih metode pemisahan campuran berdasarkan sifat komponennya.',
                ],
                'introduction' => 'Semua benda di sekitar kita tersusun atas zat. Zat dapat berubah wujud dan berubah jenis melalui proses tertentu. Mengenali perbedaan perubahan fisika dan kimia penting untuk memahami peristiwa sehari-hari, mulai dari es yang mencair sampai besi yang berkarat.',
                'theory' => [
                    [
                        'heading' => 'Wujud Zat dan Perubahan Wujud',
                        'body' => <<<'TXT'
Zat memiliki tiga wujud utama: padat, cair, dan gas.

- Zat padat memiliki bentuk dan volume tetap karena partikelnya tersusun rapat dan teratur.
- Zat cair memiliki volume tetap tetapi bentuk mengikuti wadah karena partikelnya lebih renggang dan dapat bergerak.
- Zat gas tidak memiliki bentuk dan volume tetap karena partikelnya sangat renggang dan bergerak bebas.

Perubahan wujud zat terjadi karena penambahan atau pengurangan kalor (panas). Contoh perubahan wujud:
- Mencair: padat menjadi cair, misalnya es mencair.
- Membeku: cair menjadi padat, misalnya air menjadi es.
- Menguap: cair menjadi gas, misalnya air mendidih.
- Mengembun: gas menjadi cair, misalnya titik air di gelas dingin.
- Menyublim: padat menjadi gas, misalnya kamper yang mengecil.
- Mengkristal atau deposisi: gas menjadi padat.

Perubahan wujud termasuk perubahan fisika karena jenis zatnya tidak berubah.
TXT,
                    ],
                    [
                        'heading' => 'Perubahan Fisika dan Perubahan Kimia',
                        'body' => <<<'TXT'
Perubahan fisika adalah perubahan yang tidak menghasilkan zat baru. Bentuk, ukuran, atau wujud dapat berubah, tetapi susunan zat tetap. Contoh: es mencair, kertas disobek, gula larut dalam air, dan kawat dibengkokkan.

Perubahan kimia adalah perubahan yang menghasilkan zat baru dengan sifat yang berbeda dari zat semula. Tanda-tandanya antara lain terbentuknya gas, endapan, perubahan warna, perubahan suhu, dan timbulnya bau baru. Contoh: kertas dibakar menjadi abu dan asap, besi berkarat, makanan membusuk, dan singkong difermentasi menjadi tape.

Perubahan kimia umumnya tidak mudah dikembalikan seperti semula, sedangkan perubahan fisika sering dapat dibalik. Namun pembeda utama tetap ada atau tidaknya zat baru.

Contoh perbedaan: air yang menguap hanya berubah wujud menjadi uap air, sehingga termasuk perubahan fisika. Kayu yang dibakar berubah menjadi abu, gas, dan arang yang sifatnya berbeda, sehingga termasuk perubahan kimia.
TXT,
                    ],
                    [
                        'heading' => 'Campuran dan Pemisahannya',
                        'body' => <<<'TXT'
Campuran terdiri atas dua zat atau lebih yang bergabung tanpa membentuk zat baru. Campuran dibagi menjadi:
- Campuran homogen (larutan): komponennya merata dan tidak dapat dibedakan, misalnya air gula dan air garam.
- Campuran heterogen: komponennya masih dapat dibedakan, misalnya air berminyak dan kopi dengan ampas.

Pemisahan campuran memanfaatkan perbedaan sifat komponennya:
- Filtrasi (penyaringan): memisahkan padatan dari cairan, misalnya menyaring air keruh.
- Evaporasi (penguapan): mengambil zat terlarut dengan menguapkan pelarut, misalnya membuat garam dari air laut.
- Distilasi (penyulingan): memisahkan cairan berdasarkan perbedaan titik didih, misalnya memurnikan air.
- Sublimasi: memisahkan zat yang menyublim, misalnya kapur barus dari pengotor.
- Kromatografi: memisahkan zat warna berdasarkan perbedaan kecepatan perpindahan, misalnya tinta.

Pemilihan metode harus sesuai dengan sifat komponen yang dipisahkan.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Zat', 'definition' => 'Sesuatu yang memiliki massa dan menempati ruang.'],
                    ['term' => 'Perubahan fisika', 'definition' => 'Perubahan zat yang tidak menghasilkan zat baru.'],
                    ['term' => 'Perubahan kimia', 'definition' => 'Perubahan zat yang menghasilkan zat baru dengan sifat berbeda.'],
                    ['term' => 'Larutan', 'definition' => 'Campuran homogen yang komponennya merata sehingga tidak dapat dibedakan.'],
                    ['term' => 'Filtrasi', 'definition' => 'Metode pemisahan padatan dari cairan dengan penyaring.'],
                    ['term' => 'Distilasi', 'definition' => 'Metode pemisahan cairan berdasarkan perbedaan titik didih.'],
                ],
                'applications' => [
                    'Menjelaskan mengapa gelas berisi es memiliki titik air di bagian luar.',
                    'Memilih cara memurnikan air keruh di rumah.',
                    'Mengenali perubahan kimia pada makanan yang membusuk.',
                ],
                'examples' => [
                    [
                        'question' => 'Kelompokkan peristiwa berikut ke perubahan fisika atau kimia: (a) lilin yang menyala, (b) gula larut dalam air, (c) besi berkarat.',
                        'answer' => <<<'TXT'
(a) Lilin menyala: perubahan kimia karena sumbu dan bahan bakar terbakar menghasilkan gas, panas, dan zat baru.
(b) Gula larut dalam air: perubahan fisika karena bentuk berubah menjadi larutan tetapi zat gula masih ada dan dapat diambil kembali dengan penguapan.
(c) Besi berkarat: perubahan kimia karena terbentuk besi oksida yang sifatnya berbeda dari besi.
TXT,
                    ],
                    [
                        'question' => 'Bagaimana cara memisahkan garam dari air laut? Jelaskan prinsipnya.',
                        'answer' => <<<'TXT'
Garam dipisahkan dari air laut menggunakan evaporasi atau penguapan. Air laut dipanaskan atau dijemur di bawah matahari sehingga air menguap dan garam tertinggal sebagai padatan. Prinsipnya memanfaatkan perbedaan titik didih: air menguap pada suhu sekitar 100 derajat Celsius, sedangkan garam tidak menguap.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Menganggap es mencair sebagai perubahan kimia karena bentuknya berubah, padahal hanya perubahan wujud (perubahan fisika).',
                    'Menyebut air gula sebagai campuran heterogen; seharusnya homogen karena komponennya merata.',
                    'Mengira semua perubahan kimia selalu menghasilkan gas; perubahan kimia juga dapat berupa perubahan warna atau endapan.',
                    'Menyaring larutan untuk memisahkan garam dari air; garam terlarut sehingga melewati saringan.',
                ],
                'summary' => 'Zat berwujud padat, cair, atau gas dan dapat berubah wujud karena kalor. Perubahan wujud termasuk perubahan fisika. Perubahan fisika tidak menghasilkan zat baru, sedangkan perubahan kimia menghasilkan zat baru dengan tanda seperti gas, endapan, warna baru, atau bau. Pemisahan campuran seperti filtrasi, evaporasi, dan distilasi memanfaatkan perbedaan sifat komponen.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa IPA SMP (Kurikulum Merdeka).',
                    'Petrucci, R. H. General Chemistry: Principles and Modern Applications. Pearson.',
                    'Khan Academy. States of Matter and Mixtures.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Perubahan wujud dari padat menjadi gas disebut ....',
                    'options' => ['mencair', 'menguap', 'menyublim', 'mengembun'],
                    'correct_answer' => '2',
                    'explanation' => 'Menyublim adalah perubahan wujud dari padat langsung menjadi gas, misalnya kapur barus.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Peristiwa berikut yang merupakan perubahan kimia adalah ....',
                    'options' => ['es mencair', 'kertas disobek', 'besi berkarat', 'gula larut dalam air'],
                    'correct_answer' => '2',
                    'explanation' => 'Besi berkarat menghasilkan zat baru berupa besi oksida sehingga termasuk perubahan kimia.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Campuran yang komponennya merata dan tidak dapat dibedakan disebut ....',
                    'options' => ['suspensi', 'koloid', 'campuran heterogen', 'larutan'],
                    'correct_answer' => '3',
                    'explanation' => 'Larutan adalah campuran homogen yang komponennya merata.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Metode pemisahan cairan berdasarkan perbedaan titik didih disebut ....',
                    'options' => ['filtrasi', 'distilasi', 'sublimasi', 'kromatografi'],
                    'correct_answer' => '1',
                    'explanation' => 'Distilasi memisahkan cairan berdasarkan perbedaan titik didih.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Partikel zat gas memiliki ciri ....',
                    'options' => [
                        'tersusun rapat dan teratur',
                        'bergerak bebas dan sangat renggang',
                        'hanya bergetar di tempat',
                        'mengikuti bentuk wadah tetapi volume tetap',
                    ],
                    'correct_answer' => '1',
                    'explanation' => 'Partikel gas sangat renggang dan bergerak bebas sehingga gas tidak memiliki bentuk dan volume tetap.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Perubahan wujud zat termasuk perubahan kimia.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Perubahan wujud seperti mencair dan menguap tidak menghasilkan zat baru, sehingga termasuk perubahan fisika.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Perubahan wujud dari gas menjadi cair disebut ....',
                    'correct_answer' => 'mengembun|pengembunan|kondensasi',
                    'explanation' => 'Mengembun adalah perubahan gas menjadi cair, misalnya titik-titik air di gelas dingin.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Jelaskan perbedaan perubahan fisika dan perubahan kimia beserta dua contoh masing-masing.',
                    'correct_answer' => 'Perubahan fisika tidak menghasilkan zat baru, contohnya es mencair dan kertas disobek. Perubahan kimia menghasilkan zat baru yang sifatnya berbeda, contohnya besi berkarat dan kertas dibakar. Tanda perubahan kimia dapat berupa gas, endapan, perubahan warna, suhu, atau bau.',
                    'explanation' => 'Jawaban lengkap memuat perbedaan utama (ada tidaknya zat baru) dan contoh yang tepat.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Seorang siswa mencampur pasir dan air, lalu ingin memisahkan keduanya. Metode apa yang tepat? Jelaskan langkahnya dan prinsip yang dipakai.',
                    'correct_answer' => 'Metode yang tepat adalah filtrasi (penyaringan). Campuran dituang melalui kertas saring atau kain penyaring. Pasir yang tidak larut tertahan di saringan, sedangkan air melewati saringan. Prinsipnya memisahkan padatan yang tidak larut dari cairan.',
                    'explanation' => 'Filtrasi tepat karena pasir tidak larut dalam air dan berukuran partikel lebih besar dari pori penyaring.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Mengapa gelas berisi air es memiliki titik-titik air di bagian luar gelas? Jelaskan dengan konsep perubahan wujud.',
                    'correct_answer' => 'Uap air di udara di sekitar gelas bersuhu lebih tinggi daripada permukaan gelas yang dingin. Uap air tersebut kehilangan kalor saat menyentuh gelas, lalu berubah menjadi titik air. Peristiwa gas menjadi cair ini disebut mengembun atau kondensasi.',
                    'explanation' => 'Jawaban baik menyebut perpindahan kalor dari uap air ke gelas dingin dan proses pengembunan.',
                ],
            ],
        ],
    ],
];
