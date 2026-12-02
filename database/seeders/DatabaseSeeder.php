<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Photo;
use App\Models\PhotoLike;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@sekolah.test'],
            [
                'name' => 'Admin Sekolah',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $photos = [
            [
                'title' => 'Belajar Tanpa Dinding',
                'category' => 'Kegiatan Belajar',
                'image' => 'images/gallery/kelas.jpg',
                'description' => 'Diskusi kelompok di kelas XI: satu papan tulis, banyak sudut pandang. Guru berperan sebagai pemandu, siswa menyusun kesimpulannya sendiri.',
            ],
            [
                'title' => 'Praktikum di Lab Kimia',
                'category' => 'Kegiatan Belajar',
                'image' => 'images/gallery/laboratorium.jpg',
                'description' => 'Sesi praktikum rutin kelas XII. Setiap kelompok mencatat hasil pengamatan sebelum menyusun laporan akhir pekan.',
            ],
            [
                'title' => 'Ruang Komputer',
                'category' => 'Fasilitas',
                'image' => 'images/gallery/komputasi.jpg',
                'description' => 'Dua puluh empat unit komputer untuk kelas informatika, desain grafis, dan kegiatan ekstrakurikuler pemrograman.',
            ],
            [
                'title' => 'Perpustakaan Utama',
                'category' => 'Fasilitas',
                'image' => 'images/gallery/perpustakaan.jpg',
                'description' => 'Lebih dari 12.000 judul buku, ruang baca tenang, dan sudut diskusi untuk kerja kelompok setelah jam pelajaran.',
            ],
            [
                'title' => 'Kampung Hijau di Tengah Kota',
                'category' => 'Fasilitas',
                'image' => 'images/gallery/kampus.jpg',
                'description' => 'Tampak atas area sekolah: gedung belajar, lapangan upacara, dan taman yang dirawat bersama oleh kelas-kelas.',
            ],
            [
                'title' => 'Latihan Bola Basket',
                'category' => 'Ekstrakurikuler',
                'image' => 'images/gallery/basket.jpg',
                'description' => 'Latihan sore tim basket putra menjelang turnamen antarsekolah. Rutin tiga kali sepekan di lapangan utama.',
            ],
            [
                'title' => 'Pentas Tari Tradisional',
                'category' => 'Ekstrakurikuler',
                'image' => 'images/gallery/tari.jpg',
                'description' => 'Penampilan sanggar tari pada malam kesenian sekolah, diiringi gamelan yang dimainkan siswa kelas X dan XI.',
            ],
            [
                'title' => 'Juara Olimpiade Sains',
                'category' => 'Prestasi',
                'image' => 'images/gallery/piala.jpg',
                'description' => 'Tim olimpiade menerima piala dan sertifikat tingkat provinsi. Hasil dari bimbingan rutin setiap Sabtu pagi.',
            ],
            [
                'title' => 'Konseling Karir untuk Kelas XII',
                'category' => 'Kegiatan Belajar',
                'image' => 'images/gallery/konseling.jpg',
                'description' => 'Sesi konseling karir bersama alumnus dan perwakilan universitas. Siswa menelusuri minat, bakat, dan rencana setelah lulus.',
            ],
            [
                'title' => 'Sore Berkarya di Seni Rupa',
                'category' => 'Ekstrakurikuler',
                'image' => 'images/gallery/senirupa.jpg',
                'description' => 'Kelompok seni rupa membuat karya kolase dari bahan daur ulang. Karya ini akan dipajang di lobby sekolah bulan depan.',
            ],
            [
                'title' => 'Upacara Bendera HARI INI',
                'category' => 'Kegiatan Sekolah',
                'image' => 'images/gallery/upacara.jpg',
                'description' => 'Upacara bendera pagi untukperingatan hari nasional. seluruh siswa hadir dalam rapi dan disiplin waktu.',
            ],
            [
                'title' => 'Pondok Siswa Karyawan',
                'category' => 'Fasilitas',
                'image' => 'images/gallery/pondok.jpg',
                'description' => 'Asrama siswa karyawan dengan ruang belajar, ruang istirahat, dan dapur sederhana. Tempat bermula dan berlatih hidup mandiri.',
            ],
        ];

        foreach ($photos as $index => $photo) {
            $record = new Photo($photo);
            $record->created_at = now()->subDays(count($photos) - $index);
            $record->updated_at = $record->created_at;
            $record->save();

            if ($index % 2 === 0) {
                PhotoLike::create([
                    'photo_id' => $record->id,
                    'client_id' => 'contoh-pengunjung-'.($index + 1),
                ]);
            }
        }

        $comments = [
            ['photoIndex' => 0, 'name' => 'Rani, XI IPA 2', 'body' => 'Suasana kelasnya hangat sekali. Jadi ingin ikut diskusi!'],
            ['photoIndex' => 0, 'name' => 'Pak Damar', 'body' => 'Kerja kelompok yang rapi. Lanjutkan kebiasaan baik ini.'],
            ['photoIndex' => 1, 'name' => 'Sinta, XII MIPA 1', 'body' => 'Praktikum kimia semester ini tema laju reaksi. Senang bisa langsung mencoba.'],
            ['photoIndex' => 3, 'name' => 'Budi, X-1', 'body' => 'Perpustakaan ini kenyal dan sejuk. Sering balik setelah pulang sekolah.'],
            ['photoIndex' => 4, 'name' => 'Windi, XI B', 'body' => 'Taman sekolah jadi tempat juang tugas kelompok. Pokoknya nyaman.'],
            ['photoIndex' => 5, 'name' => 'Yoga, X-3', 'body' => 'Semangat tim basket! Tahun ini juara, ya.'],
            ['photoIndex' => 5, 'name' => 'Ibu Hanifah', 'body' => 'Bisa liat kondisi fisik anak sebelum pertandingan. Mantap.'],
            ['photoIndex' => 6, 'name' => 'Ibu Sari', 'body' => 'Pentas tari tahun ini paling meriah menurut saya.'],
            ['photoIndex' => 6, 'name' => 'Reza, XI Seni', 'body' => 'Gamelan dari siswa kelas X dan XI terdengar lebih matang than last year.'],
            ['photoIndex' => 7, 'name' => 'Maya, XII IPA 4', 'body' => 'Selamat tim olimpiade! Soal olimpiade itu berat, tapi hasilnya nomor satu.'],
            ['photoIndex' => 8, 'name' => 'Rizky, XII B', 'body' => 'Saya ragu pilih jurusan, sesi ini membantu. Terima kasih.'],
            ['photoIndex' => 9, 'name' => 'Alya, X-2', 'body' => 'Karya kolase dari sampah elektronik terlihat artistik. Inget sih kalau melihat.'],
            ['photoIndex' => 10, 'name' => 'Warga Kecil', 'body' => 'Bendera melambangkan persatuan. Upacara pagi jadi pengingat yang indah.'],
            ['photoIndex' => 11, 'name' => 'Siswa Karyawan', 'body' => 'Pondok kehidupan lebih asyik daripada yang kira. Teman-teman bisa datang.'],
        ];

        $photosById = Photo::query()->orderBy('id')->pluck('id');

        foreach ($comments as $comment) {
            $record = new Comment([
                'name' => $comment['name'],
                'body' => $comment['body'],
            ]);
            $record->photo_id = $photosById[$comment['photoIndex']] ?? $photosById[0];
            $record->created_at = now()->subHours(random_int(1, 70));
            $record->updated_at = $record->created_at;
            $record->save();
        }
    }
}
