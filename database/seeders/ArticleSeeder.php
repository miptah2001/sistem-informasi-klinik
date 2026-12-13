<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();

        $articles = [
            [
                'judul' => '5 Tips Menjaga Kesehatan di Musim Pancaroba',
                'kategori' => 'Tips Kesehatan',
                'ringkasan' => 'Musim pancaroba sering membuat tubuh rentan terhadap penyakit. Berikut 5 tips menjaga kesehatan Anda.',
                'konten' => "Musim pancaroba adalah masa peralihan antara musim hujan dan musim kemarau. Pada masa ini, perubahan cuaca yang tidak menentu seringkali membuat tubuh rentan terhadap berbagai penyakit seperti flu, batuk, demam, hingga gangguan pencernaan.\n\nBerikut 5 tips yang bisa Anda lakukan untuk menjaga kesehatan di musim pancaroba:\n\n1. **Perbanyak Konsumsi Air Putih** - Minimal 8 gelas per hari untuk menjaga hidrasi tubuh.\n\n2. **Konsumsi Makanan Bergizi** - Perbanyak buah dan sayur yang kaya vitamin C untuk meningkatkan imunitas.\n\n3. **Istirahat Cukup** - Tidur minimal 7-8 jam per hari agar tubuh memiliki waktu untuk regenerasi.\n\n4. **Rajin Cuci Tangan** - Cuci tangan dengan sabun setelah beraktivitas untuk mencegah penyebaran kuman.\n\n5. **Olahraga Rutin** - Lakukan olahraga ringan seperti jalan kaki atau senam minimal 30 menit per hari.",
            ],
            [
                'judul' => 'Mengenal Diabetes Melitus dan Cara Pencegahannya',
                'kategori' => 'Penyakit',
                'ringkasan' => 'Diabetes melitus merupakan penyakit kronis yang perlu diwaspadai. Kenali gejala dan cara pencegahannya.',
                'konten' => "Diabetes melitus adalah penyakit kronis yang ditandai dengan tingginya kadar gula darah. Penyakit ini terjadi karena tubuh tidak dapat memproduksi insulin secara cukup atau tidak dapat menggunakan insulin secara efektif.\n\n**Gejala Diabetes:**\n- Sering merasa haus dan lapar\n- Sering buang air kecil, terutama di malam hari\n- Mudah lelah\n- Penurunan berat badan drastis\n- Luka sulit sembuh\n\n**Cara Pencegahan:**\n1. Jaga berat badan ideal\n2. Rutin berolahraga\n3. Konsumsi makanan bergizi seimbang\n4. Hindari makanan tinggi gula dan lemak\n5. Rutin cek gula darah, terutama jika memiliki riwayat keluarga diabetes",
            ],
            [
                'judul' => 'Pentingnya Imunisasi Dasar Lengkap untuk Anak',
                'kategori' => 'Kesehatan Anak',
                'ringkasan' => 'Imunisasi dasar lengkap melindungi anak dari berbagai penyakit berbahaya. Simak jadwal dan manfaatnya.',
                'konten' => "Imunisasi adalah salah satu cara paling efektif untuk melindungi anak dari penyakit berbahaya. Di Indonesia, ada 5 imunisasi dasar yang wajib diberikan pada anak sebelum usia 1 tahun.\n\n**Jadwal Imunisasi Dasar:**\n- **Hepatitis B** - 0-7 hari setelah lahir\n- **BCG** - 1 bulan\n- **Polio** - 1, 2, 3, 4 bulan\n- **DPT** - 2, 3, 4 bulan\n- **Campak** - 9 bulan\n\n**Manfaat Imunisasi:**\n1. Melindungi anak dari penyakit berbahaya\n2. Mencegah penyebaran penyakit ke orang lain\n3. Membantu mencapai kekebalan kelompok (herd immunity)",
            ],
            [
                'judul' => 'Cara Mengatasi Stres di Tempat Kerja',
                'kategori' => 'Kesehatan Mental',
                'ringkasan' => 'Stres di tempat kerja bisa berdampak buruk bagi kesehatan. Pelajari cara mengatasinya dengan efektif.',
                'konten' => "Stres di tempat kerja adalah hal yang wajar, namun jika dibiarkan berlarut-larut dapat berdampak buruk pada kesehatan fisik dan mental.\n\n**Tips Mengatasi Stres Kerja:**\n\n1. **Atur Waktu dengan Baik** - Buat prioritas tugas dan hindari multitasking yang berlebihan.\n\n2. **Istirahat Teratur** - Ambil jeda 5-10 menit setiap 1-2 jam untuk meregangkan badan.\n\n3. **Komunikasi dengan Baik** - Bicarakan masalah dengan atasan atau rekan kerja yang dipercaya.\n\n4. **Olahraga Rutin** - Olahraga melepas endorfin yang membuat suasana hati lebih baik.\n\n5. **Kelola Emosi** - Latih teknik relaksasi seperti meditasi atau pernapasan dalam.\n\n6. **Work-Life Balance** - Jaga keseimbangan antara pekerjaan dan kehidupan pribadi.",
            ],
            [
                'judul' => 'Manfaat Sarapan Sehat untuk Tubuh',
                'kategori' => 'Nutrisi',
                'ringkasan' => 'Sarapan sehat memberikan energi dan nutrisi yang dibutuhkan tubuh untuk memulai aktivitas. Berikut manfaatnya.',
                'konten' => "Sarapan adalah waktu makan terpenting dalam sehari. Setelah tidur 7-8 jam, tubuh membutuhkan asupan energi untuk memulai aktivitas.\n\n**Manfaat Sarapan Sehat:**\n\n1. **Memberikan Energi** - Sarapan menyediakan glukosa yang dibutuhkan otak dan tubuh untuk beraktivitas.\n\n2. **Meningkatkan Konsentrasi** - Anak-anak dan orang dewasa yang sarapan memiliki konsentrasi lebih baik.\n\n3. **Membantu Mengontrol Berat Badan** - Orang yang sarapan cenderung tidak makan berlebihan di siang hari.\n\n4. **Menjaga Metabolisme** - Sarapan membantu menjaga metabolisme tubuh tetap optimal.\n\n5. **Mencegah Penyakit Kronis** - Sarapan sehat dapat menurunkan risiko diabetes, jantung, dan obesitas.\n\n**Contoh Menu Sarapan Sehat:**\n- Nasi + telur + sayur\n- Oatmeal + buah\n- Roti gandum + selai kacang\n- Smoothie buah + yogurt",
            ],
            [
                'judul' => 'Pentingnya Cuci Tangan untuk Mencegah Penyakit',
                'kategori' => 'Tips Kesehatan',
                'ringkasan' => 'Cuci tangan adalah langkah sederhana namun efektif untuk mencegah berbagai penyakit menular.',
                'konten' => "Cuci tangan adalah salah satu cara paling sederhana dan efektif untuk mencegah penyebaran kuman dan penyakit. Meski terlihat sepele, banyak orang masih belum menerapkan kebiasaan ini dengan benar.\n\n**Waktu yang Tepat untuk Cuci Tangan:**\n- Sebelum dan sesudah makan\n- Setelah menggunakan toilet\n- Setelah batuk atau bersin\n- Sebelum dan sesudah merawat orang sakit\n- Setelah menyentuh hewan\n- Setelah membuang sampah\n\n**Langkah Cuci Tangan yang Benar:**\n1. Basahi tangan dengan air mengalir\n2. Gunakan sabun secukupnya\n3. Gosok telapak tangan, punggung tangan, sela-sela jari\n4. Gosok ujung jari, jempol, dan kuku\n5. Bilas dengan air bersih\n6. Keringkan dengan handuk bersih atau hand dryer\n\nDurasi cuci tangan yang tepat adalah minimal 20 detik.",
            ],
        ];

        foreach ($articles as $i => $a) {
            Article::create([
                'judul' => $a['judul'],
                'slug' => Str::slug($a['judul']),
                'ringkasan' => $a['ringkasan'],
                'konten' => $a['konten'],
                'kategori' => $a['kategori'],
                'author_id' => $admin?->id,
                'status' => 'published',
                'published_at' => now()->subDays($i * 3),
                'views' => rand(50, 500),
            ]);
        }

        $this->command->info('✅ ' . count($articles) . ' artikel berhasil dibuat.');
    }
}