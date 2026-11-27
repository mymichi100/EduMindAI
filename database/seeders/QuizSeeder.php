<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizSubject;
use App\Models\QuizTopic;
use Illuminate\Database\Seeder;

/**
 * Bank soal Latihan Soal. Semua soal dan pembahasan tersimpan di database
 * (tidak memakai layanan AI eksternal).
 *
 * Seeder aman dijalankan berulang: kuis yang sudah punya soal dilewati.
 */
class QuizSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->catalog() as $subjectIndex => $subjectData) {
            $subject = QuizSubject::updateOrCreate(
                ['slug' => $subjectData['slug']],
                [
                    'name' => $subjectData['name'],
                    'description' => $subjectData['description'],
                    'icon' => $subjectData['icon'],
                    'color' => $subjectData['color'],
                    'sort_order' => $subjectIndex,
                    'is_active' => true,
                ],
            );

            foreach ($subjectData['topics'] as $topicIndex => $topicData) {
                $topic = QuizTopic::updateOrCreate(
                    ['quiz_subject_id' => $subject->id, 'name' => $topicData['name']],
                    [
                        'description' => $topicData['description'] ?? null,
                        'sort_order' => $topicIndex,
                    ],
                );

                foreach ($topicData['quizzes'] as $difficulty => $questions) {
                    $quiz = Quiz::updateOrCreate(
                        ['quiz_topic_id' => $topic->id, 'difficulty' => $difficulty],
                        [
                            'quiz_subject_id' => $subject->id,
                            'title' => 'Latihan '.$topic->name.' — '.Quiz::DIFFICULTIES[$difficulty],
                            'description' => $topicData['description'] ?? null,
                            'seconds_per_question' => match ($difficulty) {
                                Quiz::DIFFICULTY_EASY => 45,
                                Quiz::DIFFICULTY_HARD => 75,
                                default => 60,
                            },
                            'is_active' => true,
                        ],
                    );

                    if ($quiz->questions()->exists()) {
                        continue;
                    }

                    foreach ($questions as $position => $row) {
                        /** @var Question $question */
                        $question = $quiz->questions()->create([
                            'body' => $row[0],
                            'explanation' => $row[3],
                            'position' => $position,
                        ]);

                        foreach ($row[1] as $optionIndex => $optionBody) {
                            $question->options()->create([
                                'label' => chr(65 + $optionIndex),
                                'body' => $optionBody,
                                'is_correct' => $optionIndex === $row[2],
                                'position' => $optionIndex,
                            ]);
                        }
                    }
                }
            }
        }
    }

    /**
     * Format soal: [pertanyaan, [pilihan A, B, C, D], indeks jawaban benar, pembahasan].
     *
     * @return list<array<string, mixed>>
     */
    private function catalog(): array
    {
        return [
            [
                'name' => 'Matematika',
                'slug' => 'matematika',
                'icon' => 'calculator',
                'color' => 'brand',
                'description' => 'Aljabar, persamaan, dan operasi bilangan.',
                'topics' => [
                    [
                        'name' => 'Aljabar',
                        'description' => 'Persamaan linear, pemfaktoran, dan barisan bilangan.',
                        'quizzes' => [
                            'mudah' => [
                                ['Nilai x yang memenuhi 2x + 5 = 13 adalah ...', ['3', '4', '5', '6'], 1, '2x = 13 - 5 = 8, sehingga x = 4.'],
                                ['Penyelesaian dari 3x - 7 = 14 adalah ...', ['5', '6', '7', '8'], 2, '3x = 21 sehingga x = 7.'],
                                ['Bentuk sederhana dari 4a + 3b - 2a + b adalah ...', ['2a + 4b', '2a + 2b', '6a + 4b', '2a + 3b'], 0, 'Gabungkan suku sejenis: (4a - 2a) + (3b + b) = 2a + 4b.'],
                                ['Hasil dari -6 + 15 adalah ...', ['-9', '9', '21', '-21'], 1, '-6 + 15 = 9 karena bilangan positif lebih besar.'],
                                ['Hasil dari 5² - 3² adalah ...', ['4', '8', '16', '34'], 2, '25 - 9 = 16.'],
                                ['Koefisien x pada bentuk 7x - 4 adalah ...', ['-4', '4', '7', 'x'], 2, 'Koefisien adalah angka yang mengalikan variabel, yaitu 7.'],
                                ['Jika 2(x + 3) = 14, maka x = ...', ['3', '4', '5', '6'], 1, 'x + 3 = 7 sehingga x = 4.'],
                                ['Nilai dari 3x untuk x = -2 adalah ...', ['-6', '-5', '5', '6'], 0, '3 × (-2) = -6.'],
                                ['Hasil dari 12 : (-4) adalah ...', ['-4', '-3', '3', '4'], 1, 'Bilangan positif dibagi negatif menghasilkan negatif: -3.'],
                                ['Penyelesaian x/3 = 9 adalah ...', ['3', '6', '27', '12'], 2, 'Kalikan kedua ruas dengan 3 sehingga x = 27.'],
                            ],
                            'sedang' => [
                                ['Akar-akar persamaan x² - 5x + 6 = 0 adalah ...', ['1 dan 6', '2 dan 3', '-2 dan -3', '-1 dan 6'], 1, 'x² - 5x + 6 = (x - 2)(x - 3), sehingga x = 2 atau x = 3.'],
                                ['Himpunan penyelesaian 2x - 3 < 7 untuk x bilangan asli adalah ...', ['{1, 2, 3, 4}', '{1, 2, 3, 4, 5}', '{5, 6, 7}', '{4, 5}'], 0, '2x < 10 sehingga x < 5. Bilangan asli yang memenuhi adalah 1, 2, 3, 4.'],
                                ['Jika a = 3 dan b = -2, nilai a² - 2ab adalah ...', ['3', '9', '15', '21'], 3, '9 - 2(3)(-2) = 9 + 12 = 21.'],
                                ['Faktor dari x² - 9 adalah ...', ['(x - 3)(x + 3)', '(x - 9)(x + 1)', '(x - 3)²', '(x + 9)(x - 1)'], 0, 'Selisih dua kuadrat: x² - 9 = (x - 3)(x + 3).'],
                                ['Gradien garis y = 3x - 5 adalah ...', ['-5', '3', '5', '-3'], 1, 'Pada bentuk y = mx + c, gradien m = 3.'],
                                ['Titik potong garis y = 2x + 1 dengan sumbu Y adalah ...', ['(0, 1)', '(1, 0)', '(0, 2)', '(-1, 0)'], 0, 'Saat x = 0, y = 1, jadi titiknya (0, 1).'],
                                ['Hasil dari (2x + 3)(x - 1) adalah ...', ['2x² + x - 3', '2x² - x + 3', '2x² + 5x - 3', '2x² + x + 3'], 0, '2x² - 2x + 3x - 3 = 2x² + x - 3.'],
                                ['Nilai maksimum fungsi f(x) = -x² + 4x - 3 adalah ...', ['-3', '1', '3', '5'], 1, 'Puncak di x = 2, f(2) = -4 + 8 - 3 = 1.'],
                                ['Penyelesaian sistem x + y = 10 dan x - y = 4 adalah ...', ['x = 7, y = 3', 'x = 3, y = 7', 'x = 6, y = 4', 'x = 8, y = 2'], 0, 'Jumlahkan kedua persamaan: 2x = 14 → x = 7, lalu y = 3.'],
                                ['Bentuk sederhana dari √72 adalah ...', ['6√2', '4√3', '8√2', '3√8'], 0, '√72 = √(36 × 2) = 6√2.'],
                            ],
                            'sulit' => [
                                ['Jumlah dua bilangan adalah 30 dan selisihnya 6. Bilangan terbesar adalah ...', ['12', '15', '18', '24'], 2, 'x + y = 30 dan x - y = 6 → 2x = 36 → x = 18.'],
                                ['Akar-akar persamaan 2x² - 7x + 3 = 0 adalah ...', ['1/2 dan 3', '1/3 dan 2', '-1/2 dan 3', '2/3 dan 3'], 0, '(2x - 1)(x - 3) = 0 sehingga x = 1/2 atau x = 3.'],
                                ['Suku ke-10 barisan aritmetika 3, 7, 11, ... adalah ...', ['35', '39', '43', '47'], 1, 'a = 3, b = 4 → U10 = 3 + 9(4) = 39.'],
                                ['Bentuk sederhana (x - 2)/(x² - 4) untuk x ≠ 2 adalah ...', ['1/(x + 2)', '1/(x - 2)', 'x + 2', 'x - 2'], 0, 'x² - 4 = (x - 2)(x + 2) sehingga hasilnya 1/(x + 2).'],
                                ['Nilai x yang memenuhi 2^(x + 1) = 32 adalah ...', ['2', '3', '4', '5'], 2, '32 = 2⁵ sehingga x + 1 = 5 dan x = 4.'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Bahasa Indonesia',
                'slug' => 'bahasa-indonesia',
                'icon' => 'book-marked',
                'color' => 'sky',
                'description' => 'Membaca, kosakata, dan kebahasaan.',
                'topics' => [
                    [
                        'name' => 'Membaca & Kebahasaan',
                        'description' => 'Ide pokok, kalimat efektif, dan kosakata.',
                        'quizzes' => [
                            'mudah' => [
                                ['Antonim dari kata "tinggi" adalah ...', ['besar', 'rendah', 'panjang', 'luas'], 1, 'Antonim adalah lawan kata; lawan "tinggi" adalah "rendah".'],
                                ['Sinonim dari kata "pandai" adalah ...', ['rajin', 'cerdas', 'malas', 'hemat'], 1, '"Pandai" bersinonim dengan "cerdas".'],
                                ['Kata "sekolah" termasuk kelas kata ...', ['verba', 'nomina', 'adjektiva', 'adverbia'], 1, '"Sekolah" adalah nomina (kata benda).'],
                                ['Penulisan huruf kapital yang benar adalah ...', ['saya tinggal di bandung.', 'Saya tinggal di Bandung.', 'Saya Tinggal di bandung.', 'saya Tinggal di Bandung.'], 1, 'Huruf kapital dipakai di awal kalimat dan pada nama kota.'],
                                ['Kalimat yang memiliki subjek dan predikat adalah ...', ['Di perpustakaan sekolah.', 'Dina membaca buku.', 'Sangat menyenangkan.', 'Karena hujan deras.'], 1, '"Dina" adalah subjek dan "membaca" adalah predikat.'],
                            ],
                            'sedang' => [
                                ['"Tanaman hidroponik tidak memerlukan tanah. Media tanamnya berupa air kaya nutrisi." Ide pokok kalimat tersebut adalah ...', ['Cara membuat nutrisi', 'Hidroponik tidak memerlukan tanah', 'Jenis tanaman air', 'Harga media tanam'], 1, 'Kalimat utama menyatakan bahwa hidroponik tidak memerlukan tanah.'],
                                ['Kalimat efektif yang tepat adalah ...', ['Para siswa-siswa berkumpul di lapangan.', 'Siswa berkumpul di lapangan.', 'Para siswa berkumpul di lapangan-lapangan.', 'Banyak para siswa hadir semua.'], 1, 'Kalimat hemat dan tidak berlebihan disebut efektif.'],
                                ['Kata baku yang benar adalah ...', ['apotik', 'jaman', 'izin', 'praktek'], 2, 'Bentuk baku menurut KBBI adalah "izin".'],
                                ['Kalimat yang menggunakan konjungsi sebab-akibat adalah ...', ['Dia belajar, lalu tidur.', 'Dia terlambat karena bangun kesiangan.', 'Dia belajar sambil mendengarkan musik.', 'Dia belajar atau bermain.'], 1, 'Konjungsi "karena" menyatakan hubungan sebab-akibat.'],
                                ['Majas pada kalimat "Angin berbisik lembut di telingaku" adalah ...', ['hiperbola', 'personifikasi', 'metafora', 'ironi'], 1, 'Personifikasi memberi sifat manusia pada benda, yaitu angin yang "berbisik".'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Bahasa Inggris',
                'slug' => 'bahasa-inggris',
                'icon' => 'languages',
                'color' => 'amber',
                'description' => 'Grammar dan kosakata dasar.',
                'topics' => [
                    [
                        'name' => 'Grammar & Vocabulary',
                        'description' => 'Tenses, preposition, dan word choice.',
                        'quizzes' => [
                            'mudah' => [
                                ['She ... to school every day.', ['go', 'goes', 'going', 'gone'], 1, 'Simple present untuk subjek orang ketiga tunggal memakai "goes".'],
                                ['The opposite of "expensive" is ...', ['cheap', 'rich', 'heavy', 'large'], 0, 'Kebalikan "expensive" (mahal) adalah "cheap" (murah).'],
                                ['I have lived here ... 2020.', ['since', 'for', 'in', 'at'], 0, '"Since" dipakai untuk titik waktu tertentu.'],
                                ['There ... many books on the table.', ['is', 'are', 'was', 'be'], 1, 'Subjek "many books" berbentuk jamak, jadi memakai "are".'],
                                ['My brother ... a new bicycle yesterday.', ['buy', 'buys', 'bought', 'buying'], 2, 'Kata "yesterday" menandakan past tense: "bought".'],
                            ],
                            'sedang' => [
                                ['If it rains tomorrow, we ... the match.', ['cancel', 'will cancel', 'cancelled', 'have cancelled'], 1, 'Conditional type 1: if + present, main clause memakai "will".'],
                                ['The assignment ... by the students right now.', ['is being done', 'is doing', 'has done', 'does'], 0, 'Kalimat pasif present continuous: "is being done".'],
                                ['She asked me where I ... from.', ['come', 'came', 'am coming', 'have come'], 1, 'Reported speech menggeser tense ke past: "came".'],
                                ['The word "brief" is closest in meaning to ...', ['short', 'bright', 'brave', 'boring'], 0, '"Brief" berarti singkat atau "short".'],
                                ['We arrived ... the airport at 7 a.m.', ['at', 'in', 'on', 'to'], 0, 'Preposition "at" dipakai untuk tempat tertentu seperti bandara.'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'IPA',
                'slug' => 'ipa',
                'icon' => 'flask-conical',
                'color' => 'emerald',
                'description' => 'Biologi, fisika, dan kimia dasar.',
                'topics' => [
                    [
                        'name' => 'Sains Dasar',
                        'description' => 'Konsep dasar makhluk hidup, energi, dan zat.',
                        'quizzes' => [
                            'mudah' => [
                                ['Organ tumbuhan yang menyerap air dan mineral adalah ...', ['daun', 'akar', 'batang', 'bunga'], 1, 'Akar menyerap air dan mineral dari dalam tanah.'],
                                ['Satuan gaya dalam SI adalah ...', ['joule', 'newton', 'watt', 'pascal'], 1, 'Gaya diukur dalam newton (N).'],
                                ['Wujud air pada suhu 100 °C pada tekanan normal adalah ...', ['padat', 'cair', 'gas', 'plasma'], 2, 'Air mendidih pada 100 °C dan berubah menjadi uap (gas).'],
                                ['Fotosintesis pada tumbuhan membutuhkan ...', ['oksigen', 'karbon dioksida', 'nitrogen', 'hidrogen'], 1, 'Tumbuhan menyerap karbon dioksida untuk fotosintesis.'],
                                ['Bagian sel yang menjadi tempat terjadinya respirasi sel adalah ...', ['ribosom', 'mitokondria', 'nukleus', 'vakuola'], 1, 'Mitokondria adalah tempat respirasi sel menghasilkan energi.'],
                            ],
                            'sedang' => [
                                ['Sebuah benda massanya 2 kg bergerak dengan percepatan 3 m/s². Gaya yang bekerja adalah ...', ['1,5 N', '5 N', '6 N', '9 N'], 2, 'F = m × a = 2 × 3 = 6 N.'],
                                ['Larutan yang memiliki pH kurang dari 7 bersifat ...', ['basa', 'asam', 'netral', 'garam'], 1, 'pH di bawah 7 menunjukkan larutan bersifat asam.'],
                                ['Perubahan energi pada kipas angin adalah ...', ['listrik menjadi gerak', 'gerak menjadi listrik', 'kimia menjadi listrik', 'cahaya menjadi panas'], 0, 'Kipas angin mengubah energi listrik menjadi energi gerak.'],
                                ['Proses perubahan wujud dari gas menjadi cair disebut ...', ['menyublim', 'menguap', 'mengembun', 'membeku'], 2, 'Mengembun adalah perubahan gas menjadi cair.'],
                                ['Kelompok hewan mamalia adalah ...', ['ayam, bebek, burung', 'kucing, sapi, lumba-lumba', 'katak, ular, ikan', 'cicak, kadal, buaya'], 1, 'Mamalia menyusui anaknya; kucing, sapi, dan lumba-lumba termasuk mamalia.'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'IPS',
                'slug' => 'ips',
                'icon' => 'globe-2',
                'color' => 'sky',
                'description' => 'Geografi, sejarah, dan ekonomi dasar.',
                'topics' => [
                    [
                        'name' => 'Geografi & Sejarah',
                        'description' => 'Iklim, letak wilayah, dan peristiwa sejarah Indonesia.',
                        'quizzes' => [
                            'sedang' => [
                                ['Indonesia terletak di antara dua benua, yaitu ...', ['Asia dan Australia', 'Afrika dan Eropa', 'Amerika dan Asia', 'Eropa dan Asia'], 0, 'Indonesia berada di antara Benua Asia dan Australia.'],
                                ['Proklamasi Kemerdekaan Indonesia dibacakan pada ...', ['17 Agustus 1945', '28 Oktober 1928', '1 Juni 1945', '10 November 1945'], 0, 'Proklamasi dibacakan pada 17 Agustus 1945 oleh Soekarno dan Hatta.'],
                                ['Iklim Indonesia sebagian besar adalah ...', ['subtropis', 'tropis', 'gurun', 'sedang'], 1, 'Indonesia berada di wilayah khatulistiwa sehingga beriklim tropis.'],
                                ['Organisasi pergerakan nasional pertama di Indonesia adalah ...', ['Sarekat Islam', 'Budi Utomo', 'Indische Partij', 'PNI'], 1, 'Budi Utomo berdiri pada 20 Mei 1908.'],
                                ['Kegiatan menghasilkan barang dan jasa disebut ...', ['distribusi', 'konsumsi', 'produksi', 'investasi'], 2, 'Produksi adalah kegiatan menghasilkan barang atau jasa.'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Informatika',
                'slug' => 'informatika',
                'icon' => 'cpu',
                'color' => 'brand',
                'description' => 'Dasar komputer, internet, dan algoritma.',
                'topics' => [
                    [
                        'name' => 'Dasar Komputer & Algoritma',
                        'description' => 'Perangkat keras, jaringan, dan logika pemrograman.',
                        'quizzes' => [
                            'mudah' => [
                                ['Perangkat yang berfungsi memproses data pada komputer adalah ...', ['monitor', 'CPU', 'keyboard', 'printer'], 1, 'CPU (Central Processing Unit) memproses instruksi dan data.'],
                                ['Bilangan biner hanya terdiri dari angka ...', ['0 dan 1', '0 sampai 9', '1 dan 2', '0 sampai 7'], 0, 'Sistem bilangan biner memakai dua simbol: 0 dan 1.'],
                                ['Nama lain perangkat lunak adalah ...', ['hardware', 'software', 'brainware', 'firmware'], 1, 'Perangkat lunak disebut software.'],
                                ['Alamat unik sebuah perangkat di jaringan disebut ...', ['URL', 'IP address', 'HTTP', 'DNS'], 1, 'Setiap perangkat di jaringan memiliki alamat IP.'],
                                ['Tombol pintas untuk menyalin teks adalah ...', ['Ctrl + V', 'Ctrl + C', 'Ctrl + X', 'Ctrl + Z'], 1, 'Ctrl + C menyalin (copy) teks.'],
                            ],
                            'sedang' => [
                                ['Algoritma adalah ...', ['bahasa pemrograman', 'urutan langkah penyelesaian masalah', 'jenis perangkat keras', 'nama aplikasi'], 1, 'Algoritma adalah urutan langkah logis untuk menyelesaikan masalah.'],
                                ['Struktur data yang menerapkan prinsip LIFO adalah ...', ['queue', 'stack', 'array', 'tree'], 1, 'Stack menerapkan Last In First Out.'],
                                ['Perulangan yang jumlahnya sudah diketahui biasanya memakai ...', ['while', 'for', 'if', 'switch'], 1, 'Perulangan "for" dipakai saat jumlah iterasi sudah diketahui.'],
                                ['HTTP berfungsi untuk ...', ['mengenkripsi file', 'mentransfer data di web', 'menyimpan gambar', 'mengompres video'], 1, 'HTTP adalah protokol transfer data halaman web.'],
                                ['Nilai 1010 pada biner sama dengan ...', ['8', '10', '12', '14'], 1, '1×8 + 0×4 + 1×2 + 0×1 = 10.'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Pendidikan Pancasila',
                'slug' => 'pendidikan-pancasila',
                'icon' => 'flag',
                'color' => 'amber',
                'description' => 'Pancasila, hak, dan kewajiban warga negara.',
                'topics' => [
                    [
                        'name' => 'Pancasila & Kewarganegaraan',
                        'description' => 'Sila Pancasila, norma, dan hak-kewajiban.',
                        'quizzes' => [
                            'sedang' => [
                                ['Sila keempat Pancasila dilambangkan dengan ...', ['bintang', 'rantai', 'kepala banteng', 'pohon beringin'], 2, 'Sila keempat dilambangkan kepala banteng.'],
                                ['Musyawarah mufakat mencerminkan sila ke- ...', ['1', '2', '4', '5'], 2, 'Musyawarah adalah pengamalan sila keempat.'],
                                ['Contoh hak siswa di sekolah adalah ...', ['membolos', 'mendapat pembelajaran', 'merusak fasilitas', 'mengabaikan tugas'], 1, 'Setiap siswa berhak memperoleh pembelajaran.'],
                                ['Norma yang bersumber dari hati nurani manusia adalah norma ...', ['hukum', 'agama', 'kesusilaan', 'kesopanan'], 2, 'Norma kesusilaan bersumber dari hati nurani.'],
                                ['Semboyan "Bhinneka Tunggal Ika" berarti ...', ['berbeda tetapi satu', 'satu untuk semua', 'bersatu melawan musuh', 'semua sama'], 0, 'Bhinneka Tunggal Ika berarti berbeda-beda tetapi tetap satu.'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Mata Pelajaran Lainnya',
                'slug' => 'lainnya',
                'icon' => 'shapes',
                'color' => 'emerald',
                'description' => 'Penalaran umum dan kemampuan dasar.',
                'topics' => [
                    [
                        'name' => 'Penalaran Umum',
                        'description' => 'Pola, analogi, dan logika dasar.',
                        'quizzes' => [
                            'sedang' => [
                                ['Lanjutan pola 2, 6, 12, 20, ... adalah ...', ['28', '30', '32', '36'], 1, 'Selisih bertambah 2: +4, +6, +8, lalu +10 → 30.'],
                                ['Jika semua A adalah B dan semua B adalah C, maka ...', ['semua C adalah A', 'semua A adalah C', 'tidak ada A yang C', 'sebagian A bukan C'], 1, 'Relasi himpunan bersifat transitif: semua A adalah C.'],
                                ['Analogi: panas : api = dingin : ...', ['angin', 'salju', 'air', 'hujan'], 1, 'Panas berasal dari api, dingin berkaitan dengan salju.'],
                                ['Semua siswa wajib mengikuti upacara. Rani adalah siswa. Maka ...', ['Rani tidak ikut upacara', 'Rani wajib ikut upacara', 'Rani boleh tidak ikut', 'Rani bukan siswa'], 1, 'Kesimpulan silogisme: Rani wajib mengikuti upacara.'],
                                ['Bilangan yang tidak termasuk kelompok: 4, 9, 16, 20, 25 adalah ...', ['4', '9', '20', '25'], 2, '4, 9, 16, 25 adalah kuadrat sempurna, sedangkan 20 bukan.'],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
