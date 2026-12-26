<?php

namespace App\Support;

/**
 * Bahan data dummy yang realistis untuk akun target MyMichi.
 * Semua data di sini dipakai oleh TargetAccountDummyService dan hanya
 * disimpan dengan user_id akun target.
 */
final class MyMichiDummyCatalog
{
    /**
     * @return list<array{name: string, color: string}>
     */
    public static function subjects(): array
    {
        return [
            ['name' => 'Matematika', 'color' => 'brand'],
            ['name' => 'IPA', 'color' => 'sky'],
            ['name' => 'Bahasa Inggris', 'color' => 'emerald'],
            ['name' => 'Bahasa Indonesia', 'color' => 'amber'],
            ['name' => 'Informatika', 'color' => 'rose'],
        ];
    }

    /**
     * @return list<array{subject: string, title: string, priority: string, status: string, done_days_ago: int|null, due_offset: int|null}>
     */
    public static function tasks(): array
    {
        return [
            ['subject' => 'Matematika', 'title' => 'Mengerjakan 20 soal persamaan kuadrat', 'priority' => 'high', 'status' => 'done', 'done_days_ago' => 1, 'due_offset' => -1],
            ['subject' => 'IPA', 'title' => 'Merangkum bab ekosistem dan rantai makanan', 'priority' => 'medium', 'status' => 'done', 'done_days_ago' => 2, 'due_offset' => -2],
            ['subject' => 'Bahasa Inggris', 'title' => 'Latihan simple present tense', 'priority' => 'medium', 'status' => 'done', 'done_days_ago' => 3, 'due_offset' => -3],
            ['subject' => 'Bahasa Indonesia', 'title' => 'Membaca ulang teks argumentasi', 'priority' => 'low', 'status' => 'done', 'done_days_ago' => 4, 'due_offset' => -4],
            ['subject' => 'Matematika', 'title' => 'Menyelesaikan latihan aljabar dasar', 'priority' => 'high', 'status' => 'done', 'done_days_ago' => 6, 'due_offset' => -6],
            ['subject' => 'Informatika', 'title' => 'Latihan algoritma dan flowchart', 'priority' => 'medium', 'status' => 'done', 'done_days_ago' => 9, 'due_offset' => -9],
            ['subject' => 'IPA', 'title' => 'Latihan soal zat dan perubahannya', 'priority' => 'low', 'status' => 'done', 'done_days_ago' => 12, 'due_offset' => -12],
            ['subject' => 'Bahasa Inggris', 'title' => 'Menghafal 25 kosakata baru', 'priority' => 'low', 'status' => 'done', 'done_days_ago' => 15, 'due_offset' => -15],
            ['subject' => 'IPA', 'title' => 'Membuat peta konsep rantai makanan', 'priority' => 'medium', 'status' => 'in_progress', 'done_days_ago' => null, 'due_offset' => 2],
            ['subject' => 'Bahasa Indonesia', 'title' => 'Menyusun kerangka teks eksposisi', 'priority' => 'medium', 'status' => 'in_progress', 'done_days_ago' => null, 'due_offset' => 3],
            ['subject' => 'Matematika', 'title' => 'Latihan persamaan linear dua variabel', 'priority' => 'high', 'status' => 'todo', 'done_days_ago' => null, 'due_offset' => 1],
            ['subject' => 'Informatika', 'title' => 'Membuat flowchart sederhana', 'priority' => 'medium', 'status' => 'todo', 'done_days_ago' => null, 'due_offset' => 4],
            ['subject' => 'Bahasa Inggris', 'title' => 'Menulis descriptive text', 'priority' => 'low', 'status' => 'todo', 'done_days_ago' => null, 'due_offset' => 6],
            ['subject' => 'Bahasa Indonesia', 'title' => 'Latihan soal teks eksposisi', 'priority' => 'low', 'status' => 'todo', 'done_days_ago' => null, 'due_offset' => null],
        ];
    }

    /**
     * @return list<array{offset: int, start: string, end: string, subject: string, title: string, description: string}>
     */
    public static function schedules(): array
    {
        return [
            ['offset' => -7, 'start' => '16:00:00', 'end' => '17:00:00', 'subject' => 'Matematika', 'title' => 'Review aljabar dasar', 'description' => 'Mengulang operasi bilangan dan bentuk aljabar.'],
            ['offset' => -5, 'start' => '19:00:00', 'end' => '20:00:00', 'subject' => 'IPA', 'title' => 'Membaca bab ekosistem', 'description' => 'Memahami komponen ekosistem dan aliran energi.'],
            ['offset' => -3, 'start' => '16:30:00', 'end' => '17:30:00', 'subject' => 'Bahasa Inggris', 'title' => 'Latihan grammar', 'description' => 'Latihan simple present tense dalam kalimat sehari-hari.'],
            ['offset' => -1, 'start' => '19:00:00', 'end' => '20:00:00', 'subject' => 'Matematika', 'title' => 'Latihan persamaan kuadrat', 'description' => 'Mengerjakan soal pemfaktoran dan rumus abc.'],
            ['offset' => 0, 'start' => '16:00:00', 'end' => '17:00:00', 'subject' => 'Matematika', 'title' => 'Belajar persamaan linear', 'description' => 'Memahami konsep persamaan linear satu variabel.'],
            ['offset' => 0, 'start' => '19:00:00', 'end' => '20:00:00', 'subject' => 'IPA', 'title' => 'Latihan soal zat dan perubahannya', 'description' => 'Mengulang perubahan fisika dan perubahan kimia.'],
            ['offset' => 1, 'start' => '16:00:00', 'end' => '17:00:00', 'subject' => 'Bahasa Indonesia', 'title' => 'Membaca teks eksposisi', 'description' => 'Mengidentifikasi struktur dan gagasan utama teks.'],
            ['offset' => 2, 'start' => '15:30:00', 'end' => '17:00:00', 'subject' => 'IPA', 'title' => 'Praktikum rantai makanan', 'description' => 'Menyusun peta konsep rantai makanan di ekosistem sekolah.'],
            ['offset' => 4, 'start' => '19:00:00', 'end' => '20:00:00', 'subject' => 'Bahasa Inggris', 'title' => 'Latihan descriptive text', 'description' => 'Menulis deskripsi singkat tentang benda di sekitar.'],
            ['offset' => 6, 'start' => '16:00:00', 'end' => '17:30:00', 'subject' => 'Informatika', 'title' => 'Belajar algoritma', 'description' => 'Membuat langkah-langkah algoritma sederhana.'],
        ];
    }

    /**
     * Target belajar; current_value dihitung ulang oleh StudyGoalProgress.
     *
     * @return list<array{subject: string|null, title: string, description: string, type: string, period: string, target: int, unit: string, start_offset: int, end_offset: int}>
     */
    public static function goals(): array
    {
        return [
            ['subject' => 'Matematika', 'title' => 'Belajar Matematika hari ini', 'description' => 'Target durasi belajar Matematika hari ini.', 'type' => 'duration', 'period' => 'harian', 'target' => 30, 'unit' => 'menit', 'start_offset' => 0, 'end_offset' => 0],
            ['subject' => null, 'title' => 'Target belajar mingguan', 'description' => 'Akumulasi durasi fokus selama pekan ini.', 'type' => 'duration', 'period' => 'mingguan', 'target' => 180, 'unit' => 'menit', 'start_offset' => 0, 'end_offset' => 0],
            ['subject' => null, 'title' => 'Selesaikan tugas mingguan', 'description' => 'Jumlah tugas selesai selama pekan ini.', 'type' => 'task', 'period' => 'mingguan', 'target' => 4, 'unit' => 'tugas', 'start_offset' => 0, 'end_offset' => 0],
            ['subject' => null, 'title' => 'Target belajar bulanan', 'description' => 'Akumulasi durasi fokus selama bulan ini.', 'type' => 'duration', 'period' => 'bulanan', 'target' => 600, 'unit' => 'menit', 'start_offset' => 0, 'end_offset' => 0],
            ['subject' => null, 'title' => 'Tuntaskan tugas bulan ini', 'description' => 'Jumlah tugas selesai selama bulan ini.', 'type' => 'task', 'period' => 'bulanan', 'target' => 8, 'unit' => 'tugas', 'start_offset' => 0, 'end_offset' => 0],
        ];
    }

    /**
     * @return list<array{category: string, title: string, topic: string, description: string, grade_level: string, class_level: string, depth: string, days_ago: int, content: array<string, mixed>}>
     */
    public static function studyMaterials(): array
    {
        return [
            [
                'category' => 'Matematika',
                'title' => 'Persamaan Kuadrat dan Grafiknya',
                'topic' => 'Persamaan kuadrat',
                'description' => 'Materi ringkas tentang bentuk umum persamaan kuadrat, cara menyelesaikan, dan membaca grafiknya.',
                'grade_level' => 'sma',
                'class_level' => '10',
                'depth' => 'standar',
                'days_ago' => 10,
                'content' => [
                    'objectives' => ['Menentukan akar persamaan kuadrat dengan pemfaktoran dan rumus abc.', 'Membaca titik puncak dan arah grafik fungsi kuadrat.'],
                    'sections' => [
                        ['heading' => 'Bentuk Umum', 'body' => 'Persamaan kuadrat memiliki bentuk ax^2 + bx + c = 0 dengan a tidak sama dengan nol. Nilai a menentukan arah grafik: a positif membuka ke atas, a negatif membuka ke bawah.'],
                        ['heading' => 'Cara Menyelesaikan', 'body' => 'Ada tiga cara utama: pemfaktoran, melengkapkan kuadrat sempurna, dan rumus abc. Rumus abc berlaku untuk semua bentuk karena x = (-b ± akar(b^2 - 4ac)) / 2a.'],
                    ],
                    'examples' => [
                        ['question' => 'Selesaikan x^2 - 5x + 6 = 0.', 'answer' => 'Cari dua bilangan yang hasil kalinya 6 dan jumlahnya -5, yaitu -2 dan -3. Jadi (x - 2)(x - 3) = 0 sehingga x = 2 atau x = 3.'],
                    ],
                    'applications' => ['Menghitung lintasan bola yang dilempar di udara.', 'Menentukan ukuran taman persegi panjang dengan luas tertentu.'],
                    'key_points' => ['Diskriminan b^2 - 4ac menentukan banyaknya akar real.', 'Titik puncak berada di x = -b / 2a.'],
                    'conclusion' => 'Persamaan kuadrat dapat diselesaikan dengan pemfaktoran, melengkapkan kuadrat, atau rumus abc. Grafiknya berbentuk parabola.',
                ],
            ],
            [
                'category' => 'IPA',
                'title' => 'Ekosistem dan Rantai Makanan',
                'topic' => 'Ekosistem',
                'description' => 'Materi tentang komponen ekosistem, aliran energi, dan peran setiap makhluk hidup dalam rantai makanan.',
                'grade_level' => 'sma',
                'class_level' => '10',
                'depth' => 'ringkas',
                'days_ago' => 7,
                'content' => [
                    'objectives' => ['Menjelaskan komponen biotik dan abiotik penyusun ekosistem.', 'Menggambarkan alur energi dalam rantai makanan.'],
                    'sections' => [
                        ['heading' => 'Komponen Ekosistem', 'body' => 'Ekosistem terdiri dari komponen biotik (makhluk hidup) dan abiotik (cahaya, air, tanah, dan suhu). Keduanya saling bergantung agar keseimbangan terjaga.'],
                        ['heading' => 'Rantai Makanan', 'body' => 'Energi mengalir dari produsen ke konsumen lalu ke pengurai. Tumbuhan sebagai produsen memanfaatkan energi matahari melalui fotosintesis.'],
                    ],
                    'examples' => [
                        ['question' => 'Mengapa jumlah produsen harus lebih banyak dari konsumen puncak?', 'answer' => 'Karena energi dari satu tingkat trofik hanya sebagian kecil yang berpindah ke tingkat berikutnya, sehingga jumlah makhluk di tingkat bawah harus lebih besar.'],
                    ],
                    'applications' => ['Menjaga keseimbangan ekosistem sawah dengan tidak membunuh semua tikus.', 'Memahami dampak pencemaran air terhadap rantai makanan sungai.'],
                    'key_points' => ['Produsen berada di dasar rantai makanan.', 'Pengurai mengembalikan nutrisi ke tanah.'],
                    'conclusion' => 'Ekosistem seimbang bila hubungan antar komponen dan aliran energi berjalan wajar.',
                ],
            ],
            [
                'category' => 'Bahasa Inggris',
                'title' => 'Simple Present Tense dalam Kehidupan Sehari-hari',
                'topic' => 'Simple present tense',
                'description' => 'Ringkasan pola simple present tense, penggunaan, dan contoh kalimat sehari-hari.',
                'grade_level' => 'sma',
                'class_level' => '10',
                'depth' => 'ringkas',
                'days_ago' => 4,
                'content' => [
                    'objectives' => ['Menggunakan simple present tense untuk rutinitas dan fakta umum.', 'Membedakan bentuk subjek tunggal dan jamak.'],
                    'sections' => [
                        ['heading' => 'Pola Kalimat', 'body' => 'Pola dasar: Subject + verb 1 (+ -s/-es untuk orang ketiga tunggal) + object. Untuk negatif dan tanya dipakai do/does.'],
                        ['heading' => 'Waktu Penggunaan', 'body' => 'Gunakan simple present untuk kebiasaan, jadwal tetap, dan fakta umum seperti air mendidih pada 100 derajat Celsius.'],
                    ],
                    'examples' => [
                        ['question' => 'Ubah kalimat "Rina study in the library" menjadi bentuk yang benar.', 'answer' => 'Karena Rina orang ketiga tunggal, kata kerja menjadi studies, sehingga kalimatnya "Rina studies in the library."'],
                    ],
                    'applications' => ['Mendeskripsikan rutinitas harian dalam cerita pendek.', 'Menulis jadwal kelas dalam bahasa Inggris.'],
                    'key_points' => ['Tambahkan -s atau -es untuk he, she, it.', 'Gunakan does not untuk kalimat negatif orang ketiga tunggal.'],
                    'conclusion' => 'Simple present tense dipakai untuk fakta, kebiasaan, dan rutinitas dengan pola yang cukup sederhana.',
                ],
            ],
        ];
    }

    /**
     * @return list<array{title: string, subject: string, length: string, days_ago: int, source_text: string, summary: string, key_points: list<string>, concepts: list<array{title: string, explanation: string}>, terms: list<array{term: string, definition: string}>, conclusion: string}>
     */
    public static function aiSummaries(): array
    {
        return [
            [
                'title' => 'Rangkuman Persamaan Linear Dua Variabel',
                'subject' => 'Matematika',
                'length' => 'sedang',
                'days_ago' => 5,
                'source_text' => 'Sistem persamaan linear dua variabel adalah kumpulan dua persamaan linear dengan dua variabel yang dicari penyelesaian bersama. Metode penyelesaiannya meliputi substitusi, eliminasi, dan grafik. Penyelesaian sistem merupakan titik potong kedua garis.',
                'summary' => 'Sistem persamaan linear dua variabel (SPLDV) memuat dua persamaan dengan dua variabel yang dicari nilai bersamanya. Penyelesaian dapat dicari dengan substitusi, eliminasi, atau menggambar grafik.',
                'key_points' => ['SPLDV terdiri dari dua persamaan linear dengan dua variabel.', 'Metode eliminasi menghilangkan satu variabel dengan menyamakan koefisien.', 'Titik potong kedua garis adalah penyelesaian sistem.'],
                'concepts' => [['title' => 'Substitusi', 'explanation' => 'Nyatakan satu variabel dari satu persamaan lalu masukkan ke persamaan lain.'], ['title' => 'Eliminasi', 'explanation' => 'Samakan koefisien salah satu variabel, lalu jumlahkan atau kurangkan kedua persamaan.']],
                'terms' => [['term' => 'Variabel', 'definition' => 'Simbol yang mewakili nilai yang belum diketahui.'], ['term' => 'Sistem persamaan', 'definition' => 'Kumpulan persamaan yang harus dipenuhi secara bersamaan.']],
                'conclusion' => 'Dengan substitusi, eliminasi, atau grafik, nilai dua variabel pada SPLDV dapat ditentukan secara konsisten.',
            ],
            [
                'title' => 'Rangkuman Ekosistem dan Aliran Energi',
                'subject' => 'IPA',
                'length' => 'singkat',
                'days_ago' => 2,
                'source_text' => 'Ekosistem tersusun atas komponen biotik dan abiotik yang saling berinteraksi. Energi masuk ke ekosistem melalui cahaya matahari dan dimanfaatkan produsen untuk fotosintesis. Energi kemudian berpindah ke konsumen melalui rantai makanan dan kembali ke lingkungan melalui pengurai.',
                'summary' => 'Ekosistem adalah hubungan timbal balik antara makhluk hidup dan lingkungannya. Energi masuk melalui cahaya matahari, diteruskan oleh produsen, lalu berpindah ke konsumen dan pengurai.',
                'key_points' => ['Komponen biotik dan abiotik saling memengaruhi.', 'Produsen memulai rantai makanan melalui fotosintesis.', 'Pengurai mengembalikan nutrisi ke tanah.'],
                'concepts' => [['title' => 'Produsen', 'explanation' => 'Organisme yang membuat makanan sendiri dari cahaya matahari.'], ['title' => 'Pengurai', 'explanation' => 'Organisme yang menguraikan sisa makhluk hidup menjadi nutrisi sederhana.']],
                'terms' => [['term' => 'Biotik', 'definition' => 'Komponen ekosistem yang berupa makhluk hidup.'], ['term' => 'Abiotik', 'definition' => 'Komponen tak hidup seperti air, tanah, dan cahaya.']],
                'conclusion' => 'Keseimbangan ekosistem terjaga bila aliran energi dan daur nutrisi berjalan baik.',
            ],
        ];
    }

    /**
     * @return list<array{title: string, days_ago: int, hour: int, messages: list<array{role: string, content: string}>}>
     */
    public static function conversations(): array
    {
        return [
            [
                'title' => 'Menjelaskan konsep persamaan kuadrat',
                'days_ago' => 3,
                'hour' => 19,
                'messages' => [
                    ['role' => 'user', 'content' => 'Kak, aku masih bingung membedakan akar-akar persamaan kuadrat. Boleh dijelaskan dengan cara sederhana?'],
                    ['role' => 'assistant', 'content' => 'Tentu. Akar persamaan kuadrat adalah nilai x yang membuat ax^2 + bx + c = 0 bernilai nol. Cara termudah adalah memfaktorkan: cari dua bilangan yang kalau dikali hasilnya c dan kalau dijumlah hasilnya b. Contoh x^2 - 5x + 6 = 0 menjadi (x - 2)(x - 3) = 0, jadi akarnya 2 dan 3.'],
                    ['role' => 'user', 'content' => 'Kalau tidak bisa difaktorkan bagaimana?'],
                    ['role' => 'assistant', 'content' => 'Gunakan rumus abc: x = (-b ± akar(b^2 - 4ac)) / 2a. Hitung diskriminan b^2 - 4ac lebih dulu untuk melihat banyaknya akar. Kalau diskriminan positif ada dua akar real berbeda, nol berarti satu akar kembar, dan negatif berarti tidak ada akar real.'],
                    ['role' => 'user', 'content' => 'Oke, jadi aku harus cek diskriminan dulu sebelum pakai rumus abc ya?'],
                    ['role' => 'assistant', 'content' => 'Betul. Mengecek diskriminan membantu kamu tahu bentuk jawaban sebelum menghitung. Setelah itu tinggal substitusi nilai a, b, dan c ke rumus abc dengan teliti.'],
                ],
            ],
            [
                'title' => 'Tips menyusun jadwal belajar',
                'days_ago' => 1,
                'hour' => 20,
                'messages' => [
                    ['role' => 'user', 'content' => 'Bagaimana cara membuat jadwal belajar yang tidak membosankan?'],
                    ['role' => 'assistant', 'content' => 'Mulai dari target kecil yang terukur. Misalnya 30 sampai 45 menit fokus per sesi, lalu ganti mata pelajaran agar tidak jenuh. Sisipkan istirahat pendek 5 menit setelah setiap sesi.'],
                    ['role' => 'user', 'content' => 'Apakah harus belajar setiap hari?'],
                    ['role' => 'assistant', 'content' => 'Belum tentu setiap hari penuh. Yang penting konsisten, misalnya 5 hari belajar dan 2 hari untuk mengulang ringan. Kamu bisa memakai fitur Study Planner untuk mencatat jadwal dan memantau target mingguan.'],
                ],
            ],
        ];
    }
}
