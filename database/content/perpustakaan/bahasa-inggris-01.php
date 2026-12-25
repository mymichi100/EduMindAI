<?php

/**
 * Perpustakaan Materi — Bahasa Inggris (2 bab).
 * Konten ikut tersimpan di repository dan diimpor secara idempoten oleh
 * LibrarySeeder / php artisan library:import.
 */

return [
    'subject' => [
        'slug' => 'bahasa-inggris',
        'name' => 'Bahasa Inggris',
        'description' => 'Grammar, kosakata, reading, writing, dan speaking untuk siswa SMA/SMK.',
        'icon' => 'languages',
        'color' => 'amber',
        'version' => 1,
        'sort_order' => 3,
    ],
    'chapters' => [
        [
            'slug' => 'simple-present-tense',
            'title' => 'Simple Present Tense',
            'description' => 'Memahami pola simple present tense untuk kebiasaan, fakta umum, dan rutinitas sehari-hari beserta kalimat negatif dan tanya.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan fungsi simple present tense.',
                    'Menerapkan penambahan -s atau -es pada kata kerja untuk subjek he, she, dan it.',
                    'Menyusun kalimat negatif dan pertanyaan dengan do atau does.',
                    'Menggunakan simple present tense dalam teks tentang rutinitas dan fakta umum.',
                ],
                'competencies' => [
                    'Menggunakan bentuk kata kerja yang tepat sesuai subjek dalam kalimat simple present tense.',
                    'Membentuk kalimat negatif dan tanya dengan pola yang benar.',
                    'Menulis paragraf pendek tentang kegiatan sehari-hari.',
                ],
                'introduction' => 'Simple present tense adalah salah satu tense yang paling sering dipakai dalam bahasa Inggris. Kita memakainya untuk menyatakan kebiasaan, rutinitas, fakta umum, dan jadwal tetap. Karena itu, penguasaan tense ini sangat penting untuk berbicara dan menulis tentang kehidupan sehari-hari.',
                'theory' => [
                    [
                        'heading' => 'Fungsi Simple Present Tense',
                        'body' => <<<'TXT'
Simple present tense dipakai untuk beberapa tujuan berikut:

1. Menyatakan kebiasaan atau rutinitas. Contoh: I study every evening. She goes to school by bus.
2. Menyatakan fakta umum atau kebenaran ilmiah. Contoh: Water boils at 100 degrees Celsius. The sun rises in the east.
3. Menyatakan jadwal tetap. Contoh: The train leaves at seven o'clock.
4. Menyatakan keadaan atau perasaan saat ini dengan kata kerja tertentu. Contoh: I like coffee. She knows the answer.

Keterangan waktu yang sering dipakai adalah every day, every week, always, usually, often, sometimes, never, on Sundays, dan in the morning.
TXT,
                    ],
                    [
                        'heading' => 'Bentuk Kalimat Positif',
                        'body' => <<<'TXT'
Rumus kalimat positif: Subject + verb (bentuk dasar) + object/adverb.

Untuk subjek I, you, we, dan they, kata kerja memakai bentuk dasar. Contoh: We play football after school. They live in Bandung.

Untuk subjek he, she, dan it (atau nama orang dan benda tunggal), kata kerja ditambah -s atau -es. Aturan penambahannya:
- Umumnya tambah -s: work menjadi works, read menjadi reads.
- Kata kerja berakhiran -s, -sh, -ch, -x, -o tambah -es: watch menjadi watches, go menjadi goes, do menjadi does.
- Kata kerja berakhiran konsonan + y, ubah y menjadi -ies: study menjadi studies, carry menjadi carries.
- Kata kerja berakhiran vokal + y hanya tambah -s: play menjadi plays.

Contoh: She studies every night. He watches the news. My father works in a hospital.
TXT,
                    ],
                    [
                        'heading' => 'Kalimat Negatif dan Tanya',
                        'body' => <<<'TXT'
Kalimat negatif memakai do not (do not) atau does not (does not). Rumus: Subject + do/does + not + verb dasar.

Contoh: They do not play football on Monday. She does not like coffee. He does not go to school on Sunday.

Ingat, setelah does, kata kerja kembali ke bentuk dasar tanpa -s. Tulis "Does she study?" bukan "Does she studies?".

Kalimat tanya diawali Do atau Does. Rumus: Do/Does + subject + verb dasar + ...?

Contoh: Do you understand the lesson? Does she go to school by bus? What does he do every weekend?

Jawaban pendek memakai do/does: Yes, I do. No, she does not. Untuk pertanyaan dengan kata tanya seperti what, where, when, who, dan how, letakkan kata tanya di depan do/does.

Contoh kesalahan umum: "He don't like coffee" seharusnya "He doesn't like coffee".
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Simple present tense', 'definition' => 'Bentuk kalimat bahasa Inggris untuk kebiasaan, fakta umum, dan jadwal tetap.'],
                    ['term' => 'Verb', 'definition' => 'Kata kerja; dalam simple present tense memakai bentuk dasar atau ditambah -s/-es sesuai subjek.'],
                    ['term' => 'Auxiliary verb', 'definition' => 'Kata kerja bantu do/does yang dipakai untuk kalimat negatif dan tanya.'],
                    ['term' => 'Adverb of frequency', 'definition' => 'Kata keterangan frekuensi seperti always, usually, often, sometimes, dan never.'],
                    ['term' => 'Routine', 'definition' => 'Kegiatan yang dilakukan secara berulang atau menjadi kebiasaan.'],
                ],
                'applications' => [
                    'Menulis jadwal harian sendiri dalam bahasa Inggris.',
                    'Menjelaskan proses atau fakta sains sederhana, misalnya siklus air.',
                    'Membuat percakapan tentang kegiatan akhir pekan dengan teman.',
                ],
                'examples' => [
                    [
                        'question' => 'Change the sentence into negative and interrogative: "She plays badminton every Sunday."',
                        'answer' => <<<'TXT'
Negative: She does not play badminton every Sunday.
Interrogative: Does she play badminton every Sunday?
Perhatikan bahwa setelah does, kata kerja plays berubah menjadi play tanpa -s.
TXT,
                    ],
                    [
                        'question' => 'Fill in the blanks: "My brother ... (go) to the office by motorcycle. He ... (not, like) taking the bus."',
                        'answer' => <<<'TXT'
My brother goes to the office by motorcycle. He does not like taking the bus.
Subjek my brother setara dengan he, sehingga go menjadi goes. Setelah does not, kata kerja memakai bentuk dasar like.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Lupa menambahkan -s atau -es pada kata kerja untuk subjek he, she, dan it.',
                    'Menulis does not studies; seharusnya does not study.',
                    'Menggunakan do untuk subjek tunggal, misalnya he do it; seharusnya he does it.',
                    'Menambah -s pada kata kerja setelah does dalam kalimat tanya.',
                ],
                'summary' => 'Simple present tense dipakai untuk kebiasaan, fakta umum, dan jadwal. Subjek I, you, we, dan they memakai kata kerja bentuk dasar, sedangkan he, she, dan it memakai kata kerja ditambah -s atau -es. Kalimat negatif dan tanya memakai do atau does, lalu kata kerja kembali berbentuk dasar. Keterangan frekuensi seperti always, usually, dan every day sering menyertai tense ini.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Bahasa Inggris SMA/SMK (Kurikulum Merdeka).',
                    'Cambridge Dictionary. Present Simple. https://dictionary.cambridge.org',
                    'British Council LearnEnglish. Present Simple.',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'She ... to school by bus every day.',
                    'options' => ['go', 'goes', 'going', 'gone'],
                    'correct_answer' => '1',
                    'explanation' => 'Subjek She memakai kata kerja ditambah -es/-s. Go berakhiran -o sehingga menjadi goes.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Which sentence is correct?',
                    'options' => [
                        'He do not like coffee.',
                        'He does not likes coffee.',
                        'He does not like coffee.',
                        'He not like coffee.',
                    ],
                    'correct_answer' => '2',
                    'explanation' => 'Kalimat negatif untuk he memakai does not diikuti kata kerja bentuk dasar, yaitu like.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => '... you understand the lesson?',
                    'options' => ['Do', 'Does', 'Are', 'Is'],
                    'correct_answer' => '0',
                    'explanation' => 'Subjek you pada simple present tense memakai kata bantu tanya Do.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'My sister ... in Bandung with our grandparents.',
                    'options' => ['live', 'lives', 'living', 'lived'],
                    'correct_answer' => '1',
                    'explanation' => 'Subjek My sister adalah orang ketiga tunggal, sehingga live menjadi lives.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Water ... at 100 degrees Celsius.',
                    'options' => ['boil', 'boils', 'boiling', 'boiled'],
                    'correct_answer' => '1',
                    'explanation' => 'Fakta umum memakai simple present tense. Subjek Water tunggal sehingga kata kerja menjadi boils.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'The sentence "Does she studies English every night?" is correct.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Setelah does, kata kerja kembali ke bentuk dasar sehingga seharusnya "Does she study English every night?".',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'Complete: "They ... (watch) television after dinner." Write only the correct verb.',
                    'correct_answer' => 'watch',
                    'explanation' => 'Subjek They memakai kata kerja bentuk dasar, yaitu watch.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Explain the difference in verb form between "She writes a letter" and "They write a letter".',
                    'correct_answer' => 'Pada kalimat pertama, subjek She adalah orang ketiga tunggal sehingga kata kerja ditambah -s menjadi writes. Pada kalimat kedua, subjek They adalah orang ketiga jamak sehingga kata kerja memakai bentuk dasar write.',
                    'explanation' => 'Jawaban lengkap menyebut perbedaan subjek he/she/it dengan I/you/we/they dan aturan penambahan -s.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Read this text and answer the question. "Andi is a student. He wakes up at five o\'clock. He takes a shower, then he has breakfast with his family. At six thirty, he goes to school." Question: What does Andi do after he takes a shower?',
                    'correct_answer' => 'Setelah mandi, Andi sarapan bersama keluarganya. Dalam teks dinyatakan "He takes a shower, then he has breakfast with his family."',
                    'explanation' => 'Jawaban diambil dari urutan kegiatan dalam teks: wakes up, takes a shower, has breakfast, goes to school.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Write three sentences about your daily routine using simple present tense. Use one sentence with a negative form.',
                    'correct_answer' => 'Contoh: "I wake up at five thirty every day. I go to school by bicycle. I do not watch television on school nights."',
                    'explanation' => 'Kalimat dinilai baik bila memakai kata kerja bentuk dasar untuk subjek I, tidak ada kesalahan -s, dan kalimat negatif memakai do not.',
                ],
            ],
        ],
        [
            'slug' => 'descriptive-text',
            'title' => 'Descriptive Text',
            'description' => 'Memahami struktur dan ciri descriptive text serta cara mendeskripsikan orang, tempat, dan benda secara jelas.',
            'version' => 1,
            'content' => [
                'objectives' => [
                    'Menjelaskan tujuan dan struktur descriptive text.',
                    'Mengidentifikasi ciri kebahasaan descriptive text.',
                    'Menulis descriptive text tentang orang, tempat, atau benda.',
                    'Menggunakan adjective dan simple present tense secara tepat.',
                ],
                'competencies' => [
                    'Menganalisis identification dan description dalam teks deskriptif.',
                    'Menyusun teks deskriptif yang runtut dan jelas.',
                    'Memilih kosakata sifat yang tepat untuk menggambarkan objek.',
                ],
                'introduction' => 'Descriptive text adalah teks yang menggambarkan suatu objek secara khusus, misalnya orang, tempat, benda, atau hewan. Tujuan utamanya adalah membuat pembaca membayangkan objek tersebut seolah-olah melihatnya sendiri. Teks ini sering muncul dalam soal reading, buku wisata, dan kartu produk.',
                'theory' => [
                    [
                        'heading' => 'Purpose and Structure of Descriptive Text',
                        'body' => <<<'TXT'
The purpose of descriptive text is to describe a particular person, place, or thing clearly or to help the reader imagine the object.

Struktur descriptive text terdiri atas:

1. Identification. Bagian ini memperkenalkan objek yang akan dideskripsikan. Contoh: "Mount Bromo is one of the most famous volcanoes in East Java."

2. Description. Bagian ini menjelaskan ciri-ciri objek secara rinci. Boleh terdiri atas beberapa paragraf. Contoh: "It is about 2,329 meters high. The crater is wide and surrounded by a sea of sand. Visitors usually come early in the morning to watch the sunrise."

Sebagian teks juga memiliki concluding sentence atau penilaian singkat di akhir, tetapi tidak selalu ada.

Descriptive text dapat berupa descriptive of a person, descriptive of a place, atau descriptive of an object. Semua memiliki pola yang sama: identification lalu description.
TXT,
                    ],
                    [
                        'heading' => 'Language Features',
                        'body' => <<<'TXT'
Ciri kebahasaan descriptive text meliputi:

- Menggunakan simple present tense. Contoh: "The room is clean and bright."
- Menggunakan adjective untuk menjelaskan ciri. Contoh: "a tall building", "a friendly teacher", "a small wooden table".
- Menggunakan kata benda khusus untuk objek yang dideskripsikan. Contoh: "My favourite park", "our school library".
- Menggunakan relating verb seperti is, are, has, have, dan looks.
- Menggunakan adverb of manner untuk menggambarkan cara. Contoh: "It smells good."

Untuk memperjelas deskripsi, penulis dapat menjelaskan bagian-bagian objek dari luar ke dalam atau dari umum ke khusus. Hindari pengulangan kata sifat yang sama.

Contoh kalimat kurang tepat: "The school is big. The school is very big." Lebih baik: "The school is large. It has a wide courtyard and a two-storey library."
TXT,
                    ],
                    [
                        'heading' => 'Writing a Descriptive Text',
                        'body' => <<<'TXT'
Langkah menulis descriptive text:

1. Pilih satu objek yang benar-benar dikenal atau dapat diamati.
2. Tulis identification: nama, jenis, dan letak atau peran objek.
3. Amati ciri-ciri objek: bentuk, ukuran, warna, bagian-bagian, fungsi, dan kesan.
4. Kelompokkan ciri menjadi beberapa kalimat yang runtut.
5. Gunakan adjective dan simple present tense.
6. Baca ulang untuk memeriksa ejaan, tanda baca, dan kejelasan.

Contoh descriptive text singkat:
"My School Library
My school library is in the center of the school building. It is a large, bright room with large windows.
The library has more than five thousand books. There are long tables and comfortable chairs for reading. Students can borrow books for one week. The librarian is friendly and always helps students find books."

Perhatikan bahwa setiap kalimat memakai simple present tense dan memberi informasi yang jelas tentang objek.
TXT,
                    ],
                ],
                'key_terms' => [
                    ['term' => 'Descriptive text', 'definition' => 'Teks yang menggambarkan objek tertentu secara rinci agar pembaca dapat membayangkannya.'],
                    ['term' => 'Identification', 'definition' => 'Bagian awal descriptive text yang memperkenalkan objek yang dideskripsikan.'],
                    ['term' => 'Description', 'definition' => 'Bagian descriptive text yang menjelaskan ciri-ciri objek secara terperinci.'],
                    ['term' => 'Adjective', 'definition' => 'Kata sifat yang menjelaskan kata benda, misalnya large, friendly, dan clean.'],
                    ['term' => 'Relating verb', 'definition' => 'Kata kerja penghubung yang menghubungkan subjek dengan deskripsi, misalnya is, are, dan has.'],
                ],
                'applications' => [
                    'Mendeskripsikan tempat wisata di daerah sendiri untuk brosur pariwisata.',
                    'Menulis review singkat tentang produk atau tempat makan.',
                    'Menggambarkan tokoh favorit dalam tugas speaking.',
                ],
                'examples' => [
                    [
                        'question' => 'Identify the identification and description in this text: "My Cat Mochi is a Persian cat. She has long white fur and round blue eyes. She is quiet and likes to sleep on the sofa."',
                        'answer' => <<<'TXT'
Identification: My Cat Mochi is a Persian cat.
Description: She has long white fur and round blue eyes. She is quiet and likes to sleep on the sofa.
Bagian pertama menyebut objek (kucing bernama Mochi), bagian berikutnya menjelaskan ciri fisik dan sifatnya.
TXT,
                    ],
                    [
                        'question' => 'Rewrite the sentence using a better adjective: "The classroom is nice." Make it more specific.',
                        'answer' => <<<'TXT'
Contoh perbaikan: "The classroom is clean, bright, and spacious."
Kalimat baru lebih jelas karena memakai adjective spesifik yang menggambarkan keadaan ruangan.
TXT,
                    ],
                ],
                'common_mistakes' => [
                    'Memakai simple past tense untuk mendeskripsikan ciri objek yang umum, misalnya "The library was large" padahal ciri umum.',
                    'Hanya memakai adjective "good", "nice", atau "beautiful" tanpa rincian ciri.',
                    'Melupakan identification sehingga pembaca tidak tahu objek yang dibahas.',
                    'Mencampur deskripsi dengan cerita pengalaman pribadi yang tidak relevan.',
                ],
                'summary' => 'Descriptive text bertujuan menggambarkan objek tertentu secara rinci. Strukturnya adalah identification dan description. Teks ini memakai simple present tense, adjective, kata benda khusus, dan relating verb seperti is, are, dan has. Penulis perlu memilih ciri yang spesifik dan menyusunnya secara runtut.',
                'references' => [
                    'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. Buku Siswa Bahasa Inggris SMA/SMK (Kurikulum Merdeka).',
                    'British Council LearnEnglish. Descriptive Texts.',
                    'Cambridge Dictionary. Adjectives. https://dictionary.cambridge.org',
                ],
            ],
            'questions' => [
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'The first part of a descriptive text that introduces the object is called ....',
                    'options' => ['orientation', 'identification', 'complication', 'reorientation'],
                    'correct_answer' => '1',
                    'explanation' => 'Identification memperkenalkan objek yang akan dideskripsikan.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Which tense is mostly used in descriptive text?',
                    'options' => ['Simple past tense', 'Simple present tense', 'Present continuous tense', 'Future tense'],
                    'correct_answer' => '1',
                    'explanation' => 'Descriptive text umumnya memakai simple present tense untuk menggambarkan ciri objek.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'My school ... a large library and a sports field.',
                    'options' => ['have', 'has', 'having', 'had'],
                    'correct_answer' => '1',
                    'explanation' => 'Subjek My school adalah tunggal sehingga memakai has.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'Which word is an adjective?',
                    'options' => ['quickly', 'beautiful', 'run', 'library'],
                    'correct_answer' => '1',
                    'explanation' => 'Beautiful adalah kata sifat (adjective). Quickly adalah adverb, run adalah verb, dan library adalah noun.',
                ],
                [
                    'type' => 'pilihan_ganda',
                    'question' => 'The best sentence to describe a place specifically is ....',
                    'options' => [
                        'The beach is nice.',
                        'The beach was very good yesterday.',
                        'The beach has white sand and clear blue water.',
                        'I went to the beach last week.',
                    ],
                    'correct_answer' => '2',
                    'explanation' => 'Pilihan C memakai simple present tense dan adjective spesifik tentang ciri pantai.',
                ],
                [
                    'type' => 'benar_salah',
                    'question' => 'Descriptive text aims to tell a sequence of events in the past.',
                    'correct_answer' => 'salah',
                    'explanation' => 'Salah. Tujuan descriptive text adalah menggambarkan objek secara rinci, bukan menceritakan urutan peristiwa masa lalu seperti recount text.',
                ],
                [
                    'type' => 'isian_singkat',
                    'question' => 'The part of descriptive text that explains the details of the object is called ....',
                    'correct_answer' => 'description|deskripsi',
                    'explanation' => 'Setelah identification, bagian description menjelaskan ciri-ciri objek secara terperinci.',
                ],
                [
                    'type' => 'uraian',
                    'question' => 'Explain the structure of a descriptive text and give an example of its identification part.',
                    'correct_answer' => 'Descriptive text consists of identification and description. Identification introduces the object, while description explains its characteristics in detail. Example identification: "My favourite place is the city park near my house."',
                    'explanation' => 'Jawaban lengkap menyebut identification dan description beserta contoh identification yang sesuai.',
                ],
                [
                    'type' => 'studi_kasus',
                    'question' => 'Read the text: "Rina is my classmate. She is tall and has long black hair. She always smiles and helps other students with their homework." Based on the text, mention two physical characteristics and one personality characteristic of Rina.',
                    'correct_answer' => 'Ciri fisik Rina: tinggi dan berambut hitam panjang. Ciri kepribadiannya: selalu tersenyum dan suka membantu teman mengerjakan tugas.',
                    'explanation' => 'Jawaban diambil langsung dari kalimat deskripsi: tall, has long black hair, always smiles, helps other students.',
                ],
                [
                    'type' => 'penerapan',
                    'question' => 'Write a short descriptive text (3-4 sentences) about your favourite place. Include identification and description.',
                    'correct_answer' => 'Contoh: "My Favourite Place is the village library near my house. It is a small, quiet building with wooden shelves and bright windows. It has many storybooks and comics. I usually read there on Sunday afternoon."',
                    'explanation' => 'Teks dinilai baik bila memuat identification objek dan beberapa kalimat description dengan simple present tense serta adjective.',
                ],
            ],
        ],
    ],
];
