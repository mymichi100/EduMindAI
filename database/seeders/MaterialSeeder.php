<?php

namespace Database\Seeders;

use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\QuizSubject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Kategori Materi Belajar + beberapa materi resmi contoh. Aman dijalankan
 * berulang: data dicocokkan lewat slug, bukan diduplikasi.
 */
class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Matematika', 'calculator', 'Bilangan, aljabar, geometri, statistika, dan penalaran matematis.'],
            ['Bahasa Indonesia', 'book-open-text', 'Membaca, menulis, sastra, dan keterampilan berbahasa.'],
            ['Bahasa Inggris', 'languages', 'Grammar, kosakata, reading, writing, dan speaking.'],
            ['Informatika', 'cpu', 'Algoritma, pemrograman, jaringan, dan literasi digital.'],
            ['IPA', 'flask-conical', 'Ilmu Pengetahuan Alam terpadu untuk jenjang SMP.'],
            ['IPS', 'globe-2', 'Geografi, ekonomi, sosiologi, dan sejarah sosial.'],
            ['Pendidikan Pancasila', 'scale', 'Nilai Pancasila, kewarganegaraan, dan hukum dasar.'],
            ['Sejarah', 'landmark', 'Peristiwa penting Indonesia dan dunia beserta maknanya.'],
            ['Fisika', 'atom', 'Mekanika, energi, gelombang, listrik, dan magnet.'],
            ['Kimia', 'flask-conical', 'Struktur materi, reaksi kimia, dan stoikiometri.'],
            ['Biologi', 'dna', 'Sel, genetika, ekosistem, dan makhluk hidup.'],
            ['Ekonomi', 'trending-up', 'Permintaan, penawaran, pasar, dan kebijakan ekonomi.'],
            ['Produktif Kejuruan (SMK)', 'briefcase', 'Kompetensi keahlian dan praktik kerja SMK.'],
        ];

        foreach ($categories as $index => [$name, $icon, $description]) {
            MaterialCategory::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'icon' => $icon,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }

        $materials = [
            [
                'title' => 'Persamaan Linear Dua Variabel',
                'category' => 'Matematika',
                'grade_level' => 'sma',
                'description' => 'Mengenal bentuk persamaan linear dua variabel, cara menggambar grafiknya, dan menyelesaikan sistem persamaan dengan substitusi serta eliminasi.',
                'content' => "Persamaan linear dua variabel adalah persamaan yang memuat dua variabel berpangkat satu, misalnya 2x + 3y = 12. Setiap pasangan nilai (x, y) yang memenuhi persamaan disebut penyelesaian.\n\nGrafik dari persamaan linear dua variabel berupa garis lurus. Dua persamaan linear yang digabung membentuk sistem persamaan linear dua variabel (SPLDV). Penyelesaian SPLDV adalah titik potong kedua garis.\n\nMetode substitusi dilakukan dengan menyatakan salah satu variabel dari persamaan pertama, lalu menggantikannya pada persamaan kedua. Metode eliminasi dilakukan dengan menyamakan koefisien salah satu variabel lalu mengurangkan atau menjumlahkan kedua persamaan.\n\nContoh: Selesaikan x + y = 7 dan 2x - y = 2. Dengan menjumlahkan kedua persamaan diperoleh 3x = 9, sehingga x = 3. Substitusi x = 3 ke x + y = 7 menghasilkan y = 4. Jadi penyelesaiannya (3, 4).\n\nLangkah penting: periksa kembali nilai yang diperoleh dengan memasukkannya ke kedua persamaan asli. Bila keduanya benar, penyelesaian sudah tepat.",
            ],
            [
                'title' => 'Struktur dan Ciri Teks Argumentasi',
                'category' => 'Bahasa Indonesia',
                'grade_level' => 'sma',
                'description' => 'Memahami struktur teks argumentasi serta cara menyusun argumen yang logis dan didukung bukti.',
                'content' => "Teks argumentasi bertujuan meyakinkan pembaca agar menerima pandangan penulis. Argumen yang baik disusun secara logis dan didukung bukti yang relevan.\n\nStruktur teks argumentasi terdiri dari pendapat (tesis), alasan atau bukti, dan penegasan ulang. Tesis memuat pandangan utama penulis. Bagian alasan menjelaskan mengapa pandangan itu masuk akal, disertai data, fakta, atau contoh. Penegasan ulang menutup teks dengan menguatkan kembali tesis.\n\nCiri kebahasaan teks argumentasi antara lain penggunaan konjungsi kausalitas seperti karena, sebab, dan oleh karena itu; kata kerja mental seperti berpendapat dan menyimpulkan; serta kalimat yang efektif dan tidak bertele-tele.\n\nKesalahan umum adalah menyampaikan opini tanpa bukti atau memakai data yang tidak relevan. Karena itu, setiap klaim sebaiknya diperiksa kembali sumbernya. Bila data tidak tersedia, tulis dengan jujur bahwa hal itu masih perlu dibuktikan.",
            ],
            [
                'title' => 'Simple Present Tense untuk Kegiatan Sehari-hari',
                'category' => 'Bahasa Inggris',
                'grade_level' => 'smp',
                'description' => 'Belajar pola simple present tense, penggunaan kata kerja bantu, dan latihan membuat kalimat tentang rutinitas.',
                'content' => "Simple present tense digunakan untuk menyatakan kebiasaan, fakta umum, dan kegiatan yang terjadi berulang. Contoh: I study every evening. She lives in Bandung.\n\nUntuk subjek I, you, we, dan they, kata kerja memakai bentuk dasar. Untuk subjek he, she, dan it, kata kerja ditambah -s atau -es. Contoh: He studies every night. She watches the news.\n\nKalimat negatif memakai do not (don't) atau does not (doesn't). Contoh: They do not play football on Monday. He does not like coffee.\n\nKalimat tanya dimulai dengan Do atau Does. Contoh: Do you understand the lesson? Does she go to school by bus?\n\nKata keterangan waktu yang sering dipakai adalah always, usually, often, sometimes, never, every day, dan on Sundays. Perhatikan bahwa kata kerja setelah does tidak lagi memakai -s, misalnya Does he study? bukan Does he studies?",
            ],
            [
                'title' => 'Dasar Algoritma dan Flowchart',
                'category' => 'Informatika',
                'grade_level' => 'sma',
                'description' => 'Mengenal algoritma, simbol flowchart, dan cara menyusun langkah penyelesaian masalah secara runtut.',
                'content' => "Algoritma adalah urutan langkah yang jelas dan terbatas untuk menyelesaikan suatu masalah. Algoritma yang baik bersifat runtut, tidak ambigu, dan berhenti setelah tujuan tercapai.\n\nFlowchart adalah gambar yang mewakili algoritma. Simbol umum yang dipakai: oval untuk mulai dan selesai, persegi panjang untuk proses, belah ketupat untuk keputusan, dan jajar genjang untuk input atau output. Garis panah menunjukkan arah alur.\n\nContoh sederhana: menentukan bilangan genap atau ganjil. Mulai, masukkan bilangan, bagi bilangan dengan 2, jika sisa bagi sama dengan 0 maka tampilkan genap, jika tidak tampilkan ganjil, lalu selesai.\n\nDalam pemrograman, algoritma dapat diterjemahkan menjadi kode. Struktur dasar yang perlu dipahami adalah urutan (sequence), percabangan (selection), dan pengulangan (iteration). Ketiga struktur ini cukup untuk membangun banyak program sederhana.\n\nSebelum menulis kode, biasakan menuliskan algoritma dalam bahasa sehari-hari atau flowchart. Cara ini membantu menemukan langkah yang hilang lebih cepat.",
            ],
            [
                'title' => 'Ekosistem dan Rantai Makanan',
                'category' => 'IPA',
                'grade_level' => 'smp',
                'description' => 'Memahami komponen ekosistem, peran produsen dan konsumen, serta alur energi dalam rantai makanan.',
                'content' => "Ekosistem adalah hubungan timbal balik antara makhluk hidup dan lingkungannya. Komponen ekosistem dibagi menjadi biotik (makhluk hidup) dan abiotik (tanah, air, udara, cahaya).\n\nTumbuhan hijau berperan sebagai produsen karena membuat makanan sendiri melalui fotosintesis. Konsumen memakan produsen atau konsumen lain. Pengurai seperti jamur dan bakteri menguraikan sisa makhluk hidup menjadi zat yang dapat dipakai tumbuhan.\n\nRantai makanan menggambarkan perpindahan energi dari satu makhluk hidup ke makhluk hidup lain. Contoh: padi dimakan tikus, tikus dimakan ular, ular dimakan elang. Setiap tahap disebut tingkat trofik.\n\nJaring-jaring makanan terbentuk dari beberapa rantai makanan yang saling berhubungan. Semakin beragam organisme dalam suatu ekosistem, biasanya semakin stabil ekosistem tersebut.\n\nGangguan pada satu bagian ekosistem dapat memengaruhi bagian lain. Karena itu, menjaga kelestarian lingkungan termasuk menjaga keseimbangan ekosistem.",
            ],
            [
                'title' => 'Proklamasi Kemerdekaan Indonesia',
                'category' => 'Sejarah',
                'grade_level' => 'sma',
                'description' => 'Latar belakang, peristiwa, dan makna Proklamasi 17 Agustus 1945 bagi bangsa Indonesia.',
                'content' => "Proklamasi Kemerdekaan Indonesia dibacakan pada 17 Agustus 1945 di Jalan Pegangsaan Timur Nomor 56, Jakarta. Teks proklamasi dibacakan oleh Soekarno didampingi Mohammad Hatta.\n\nLatar belakang peristiwa ini adalah kekalahan Jepang dalam Perang Dunia II dan adanya kekosongan kekuasaan di Indonesia. Golongan muda mendesak agar kemerdekaan segera diproklamasikan tanpa menunggu Jepang.\n\nTeks proklamasi disusun dalam pertemuan di rumah Laksamana Maeda. Naskah ditulis tangan oleh Soekarno, diketik oleh Sayuti Melik, dan disepakati setelah melalui perdebatan mengenai isi serta siapa yang menandatangani.\n\nPada pagi 17 Agustus, bendera Merah Putih dikibarkan setelah teks proklamasi dibacakan. Berita proklamasi menyebar melalui radio, surat kabar, dan utusan ke berbagai daerah.\n\nMakna proklamasi antara lain sebagai pernyataan resmi kemerdekaan, titik balik perjuangan dari pergerakan menjadi negara merdeka, serta pengingat tanggung jawab setiap generasi untuk menjaga persatuan.",
            ],
            [
                'title' => 'Konsep Permintaan dan Penawaran',
                'category' => 'Ekonomi',
                'grade_level' => 'sma',
                'description' => 'Hukum permintaan dan penawaran, faktor yang memengaruhinya, serta terbentuknya harga keseimbangan pasar.',
                'content' => "Permintaan adalah jumlah barang yang ingin dan mampu dibeli konsumen pada tingkat harga tertentu. Hukum permintaan menyatakan bahwa ketika harga naik, jumlah yang diminta cenderung turun, dan sebaliknya, dengan asumsi hal lain tetap.\n\nPenawaran adalah jumlah barang yang ingin dan mampu dijual produsen pada tingkat harga tertentu. Hukum penawaran menyatakan bahwa ketika harga naik, jumlah yang ditawarkan cenderung naik.\n\nHarga keseimbangan terbentuk ketika jumlah yang diminta sama dengan jumlah yang ditawarkan. Pada harga di atas keseimbangan terjadi kelebihan penawaran, sedangkan pada harga di bawah keseimbangan terjadi kelebihan permintaan.\n\nPermintaan dipengaruhi pendapatan, selera, harga barang lain, dan jumlah pembeli. Penawaran dipengaruhi biaya produksi, teknologi, harga bahan baku, dan jumlah penjual.\n\nPemahaman tentang permintaan dan penawaran membantu menjelaskan perubahan harga di pasar, termasuk pada kebutuhan sehari-hari.",
            ],
            [
                'title' => 'Keselamatan Kerja di Bengkel',
                'category' => 'Produktif Kejuruan (SMK)',
                'grade_level' => 'sma',
                'description' => 'Prinsip keselamatan dan kesehatan kerja (K3) dasar yang wajib diterapkan siswa SMK saat praktik di bengkel.',
                'content' => "Keselamatan dan kesehatan kerja (K3) adalah upaya melindungi pekerja dari risiko kecelakaan dan penyakit akibat kerja. Di bengkel, K3 wajib diterapkan sejak sebelum praktik dimulai.\n\nAlat pelindung diri (APD) dasar meliputi pakaian kerja, sepatu safety, kacamata pelindung, dan sarung tangan sesuai jenis pekerjaan. APD harus dipakai dengan benar, bukan hanya dibawa.\n\nSebelum bekerja, periksa kondisi alat dan area kerja. Pastikan mesin dalam keadaan aman, kabel tidak rusak, dan area sekitar tidak licin. Ikuti prosedur operasi standar setiap alat.\n\nHal penting lain adalah menjaga kebersihan tempat kerja, tidak bercanda saat menggunakan alat berbahaya, dan segera melaporkan kerusakan atau kejadian hampir celaka kepada pembimbing.\n\nSaat terjadi kecelakaan, utamakan keselamatan diri, hubungi pembimbing, dan berikan pertolongan pertama sesuai kemampuan. Jangan mengobati luka berat tanpa bantuan tenaga ahli.\n\nKebiasaan disiplin K3 yang dibangun di sekolah akan terbawa saat bekerja di industri.",
            ],
        ];

        foreach ($materials as $index => $item) {
            $subject = QuizSubject::query()->firstOrCreate(
                ['slug' => Str::slug($item['category'])],
                [
                    'name' => $item['category'],
                    'icon' => 'book-open',
                    'color' => 'brand',
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );

            $category = MaterialCategory::query()
                ->where('slug', Str::slug($item['category']))
                ->orWhere('name', $item['category'])
                ->first();

            LearningMaterial::query()->updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'quiz_subject_id' => $subject->id,
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'category' => $category?->name ?? $item['category'],
                    'material_category_id' => $category?->id,
                    'grade_level' => $item['grade_level'],
                    'content' => $item['content'],
                    'status' => LearningMaterial::STATUS_PUBLISHED,
                ],
            );
        }
    }
}
