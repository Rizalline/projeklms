<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('landing.blog');
    }

    public function show(?string $slug = null): View
    {
        $articles = [
            'kosakata-harian' => [
                'title' => 'Cara Meningkatkan Kosakata Setiap Hari',
                'image' => 'blog-1.jpg',
                'intro' => 'Menambah kosakata tidak harus dilakukan dengan menghafal banyak kata sekaligus. Pilih lima kata baru setiap hari, pahami artinya, lalu gunakan dalam kalimat yang berhubungan dengan aktivitas Anda.',
                'detail' => 'Catat kata baru dari buku, film, atau percakapan. Kelompokkan berdasarkan tema seperti pekerjaan, perjalanan, dan kegiatan rumah agar lebih mudah diingat.',
                'section' => '#2. Cara Mengingat Kosakata Lebih Lama',
                'paragraphs' => [
                    'Buat contoh kalimat sendiri untuk setiap kata dan ucapkan dengan suara keras. Pengulangan dalam konteks yang berbeda membantu otak memahami penggunaan kata secara alami.',
                    'Gunakan kembali kosakata tersebut saat menulis jurnal singkat atau mengobrol. Tinjau catatan setelah beberapa hari untuk memastikan kata itu tetap tersimpan dalam ingatan.',
                    'Jangan mengejar jumlah kata terlalu banyak. Kosakata yang sedikit tetapi sering digunakan akan lebih bermanfaat daripada daftar panjang yang tidak pernah dipraktikkan.',
                    'Dengan latihan rutin selama beberapa menit setiap hari, kemampuan memahami bacaan dan menyampaikan ide akan berkembang secara bertahap.',
                ],
            ],
            'speaking-pemula' => [
                'title' => 'Latihan Speaking untuk Pemula',
                'image' => 'blog-2.jpg',
                'intro' => 'Kemampuan speaking berkembang ketika Anda berani mulai berbicara, meskipun kalimatnya masih sederhana. Fokus pertama bukan kesempurnaan, melainkan menyampaikan pesan dengan jelas.',
                'detail' => 'Mulailah dengan memperkenalkan diri, menceritakan rutinitas, dan menjelaskan benda di sekitar. Topik sederhana membuat latihan terasa ringan dan mudah diulang.',
                'section' => '#2. Latihan Speaking yang Bisa Dilakukan di Rumah',
                'paragraphs' => [
                    'Rekam suara selama satu menit setiap hari. Dengarkan kembali untuk menemukan pengucapan yang perlu diperbaiki tanpa menyalahkan diri sendiri.',
                    'Gunakan teknik shadowing dengan menirukan kalimat dari video pendek. Perhatikan ritme, intonasi, dan jeda saat pembicara mengucapkan kalimat.',
                    'Simpan beberapa ungkapan siap pakai seperti meminta pendapat, menyetujui, dan menjelaskan alasan. Ungkapan ini membantu percakapan berjalan lebih lancar.',
                    'Kesalahan adalah bagian dari proses. Semakin sering berlatih, semakin cepat Anda menemukan cara berbicara yang nyaman dan percaya diri.',
                ],
            ],
            'persiapan-tes' => [
                'title' => 'Strategi Persiapan Tes Bahasa Inggris',
                'image' => 'blog-3.jpg',
                'intro' => 'Persiapan tes bahasa Inggris akan lebih efektif jika dimulai dengan mengetahui format ujian dan kemampuan awal. Dari hasil latihan pertama, Anda dapat menentukan bagian yang paling membutuhkan perhatian.',
                'detail' => 'Buat jadwal belajar yang membagi waktu untuk listening, reading, grammar, dan vocabulary. Setiap sesi sebaiknya memiliki target yang jelas agar kemajuan mudah diukur.',
                'section' => '#2. Membuat Jadwal Belajar yang Terukur',
                'paragraphs' => [
                    'Kerjakan latihan dengan batas waktu agar terbiasa menghadapi tekanan saat ujian. Setelah selesai, periksa bukan hanya jawaban yang salah, tetapi juga alasan kesalahannya.',
                    'Gunakan daftar kesalahan untuk melihat pola yang berulang. Pola tersebut dapat menjadi prioritas latihan pada sesi berikutnya.',
                    'Sisihkan waktu untuk simulasi lengkap setidaknya satu kali setiap minggu. Simulasi membantu Anda mengatur energi dan waktu antarbagian tes.',
                    'Evaluasi hasil secara rutin dan sesuaikan jadwal belajar. Strategi yang fleksibel membuat persiapan lebih realistis dan berkelanjutan.',
                ],
            ],
            'grammar-harian' => [
                'title' => 'Grammar yang Sering Dipakai Sehari-hari', 'image' => 'services-1.jpg',
                'intro' => 'Grammar membantu kita menyusun kalimat yang jelas. Pelajari pola yang sering digunakan agar komunikasi sehari-hari terdengar lebih alami.',
                'detail' => 'Mulai dari simple present, simple past, dan penggunaan kata tanya. Latih setiap pola melalui contoh yang dekat dengan rutinitas Anda.',
                'section' => '#2. Pola Grammar untuk Percakapan',
                'paragraphs' => ['Gunakan simple present untuk kebiasaan dan fakta. Buat kalimat tentang kegiatan pagi, pekerjaan, atau hobi agar polanya mudah dipahami.', 'Gunakan simple past saat menceritakan kegiatan yang sudah selesai. Perhatikan perubahan kata kerja dan keterangan waktu.', 'Latihan mengubah kalimat positif menjadi negatif dan pertanyaan akan membantu Anda memahami struktur dengan lebih cepat.', 'Grammar menjadi lebih mudah ketika langsung dipakai dalam tulisan dan percakapan, bukan hanya dipelajari sebagai rumus.'],
            ],
            'listening-film' => [
                'title' => 'Meningkatkan Listening dengan Film', 'image' => 'services-2.jpg',
                'intro' => 'Film dan video pendek dapat menjadi media latihan listening yang menyenangkan. Pilih adegan singkat dengan percakapan yang sesuai tingkat kemampuan.',
                'detail' => 'Tonton pertama kali dengan subtitle, lalu ulangi tanpa subtitle. Catat ungkapan yang terdengar dan bandingkan pengucapan Anda dengan dialog asli.',
                'section' => '#2. Teknik Menonton untuk Latihan Listening',
                'paragraphs' => ['Pilih durasi lima sampai sepuluh menit agar latihan tetap fokus. Jangan memaksakan diri memahami setiap kata pada percobaan pertama.', 'Ulangi bagian yang sulit beberapa kali dan dengarkan kata kunci dalam kalimat. Intonasi sering membantu memahami maksud pembicara.', 'Gunakan subtitle bahasa Inggris jika membutuhkan bantuan. Cara ini membantu menghubungkan suara dengan bentuk tulisan.', 'Latihan teratur membuat telinga terbiasa dengan kecepatan bicara dan variasi aksen yang berbeda.'],
            ],
            'email-profesional' => [
                'title' => 'Panduan Menulis Email Profesional', 'image' => 'services-3.jpg',
                'intro' => 'Email profesional harus singkat, sopan, dan memiliki tujuan yang jelas. Struktur yang rapi membantu penerima memahami pesan tanpa membaca berulang kali.',
                'detail' => 'Gunakan subjek yang spesifik, salam pembuka yang sesuai, lalu sampaikan tujuan pada paragraf pertama.',
                'section' => '#2. Struktur Email yang Efektif',
                'paragraphs' => ['Awali dengan subjek yang menjelaskan isi email. Hindari subjek terlalu umum seperti Hello atau Question.', 'Sampaikan informasi utama secara langsung dan gunakan paragraf pendek agar mudah dibaca.', 'Tutup email dengan ajakan atau informasi langkah berikutnya. Periksa kembali tata bahasa sebelum mengirim.', 'Bahasa yang jelas dan sopan menunjukkan profesionalisme serta mengurangi risiko salah memahami pesan.'],
            ],
            'kosakata-perjalanan' => [
                'title' => 'Kosakata Penting untuk Perjalanan', 'image' => 'services-4.jpg',
                'intro' => 'Kosakata perjalanan membantu Anda berkomunikasi saat berada di bandara, hotel, restoran, dan tempat wisata.',
                'detail' => 'Pelajari ungkapan untuk memesan kamar, bertanya arah, membeli tiket, dan meminta bantuan.',
                'section' => '#2. Ungkapan yang Berguna Saat Bepergian',
                'paragraphs' => ['Di bandara, pahami istilah check-in, boarding pass, gate, dan baggage claim. Istilah ini sering muncul pada petunjuk perjalanan.', 'Saat memesan hotel, Anda dapat menanyakan ketersediaan kamar, fasilitas, dan waktu check-out.', 'Gunakan kalimat sederhana saat bertanya arah. Sebutkan tujuan dengan jelas dan ulangi informasi penting jika diperlukan.', 'Latih dialog perjalanan sebelum berangkat agar Anda lebih siap menghadapi situasi nyata.'],
            ],
            'percaya-diri' => [
                'title' => 'Membangun Kepercayaan Diri Berbahasa Inggris', 'image' => 'services-5.jpg',
                'intro' => 'Kepercayaan diri tumbuh dari kebiasaan menggunakan bahasa Inggris, bukan dari menunggu sampai kemampuan sempurna.',
                'detail' => 'Tetapkan target kecil seperti berbicara satu menit atau menulis lima kalimat setiap hari.',
                'section' => '#2. Berlatih Tanpa Takut Salah',
                'paragraphs' => ['Kesalahan pengucapan dan grammar adalah bagian normal dari proses belajar. Catat kesalahan yang sering muncul, lalu perbaiki secara bertahap.', 'Berbicara dengan teman belajar membuat latihan terasa lebih aman. Saling memberi masukan membantu Anda berkembang.', 'Rayakan kemajuan kecil, seperti mampu memahami video atau menyampaikan pendapat tanpa menerjemahkan setiap kata.', 'Dengan latihan konsisten, rasa ragu berkurang dan Anda akan lebih nyaman menggunakan bahasa Inggris.'],
            ],
            'kebiasaan-belajar' => [
                'title' => 'Membangun Kebiasaan Belajar Konsisten', 'image' => 'services-6.jpg',
                'intro' => 'Kebiasaan belajar yang konsisten lebih penting daripada sesi belajar panjang yang jarang dilakukan.',
                'detail' => 'Tentukan waktu belajar yang realistis dan pilih materi yang sesuai dengan tujuan Anda.',
                'section' => '#2. Membuat Rutinitas Belajar',
                'paragraphs' => ['Mulai dengan waktu singkat, misalnya lima belas menit setiap hari. Jadwal yang ringan lebih mudah dipertahankan.', 'Gabungkan beberapa aktivitas seperti membaca, mendengarkan, dan menulis agar latihan tidak terasa monoton.', 'Simpan catatan kemajuan untuk melihat keterampilan yang sudah meningkat dan bagian yang perlu diulang.', 'Konsistensi terbentuk dari pengulangan. Tetap lanjutkan latihan meskipun hanya memiliki waktu sedikit.'],
            ],
        ];

        $article = $articles[$slug ?? 'kosakata-harian'] ?? abort(404);

        return view('landing.blog-single', compact('article'));
    }
}
