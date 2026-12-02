<?php

namespace Database\Seeders;

use App\Enums\AlbumCategory;
use App\Models\Album;
use App\Models\Photo;
use App\Models\PhotoComment;
use App\Models\PhotoLike;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sekolahdwiguna.sch.id'],
            [
                'name' => 'Administrator Sekolah Dwiguna',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ],
        );

        $member = User::updateOrCreate(
            ['email' => 'warga@sekolahdwiguna.sch.id'],
            [
                'name' => 'Warga Sekolah Dwiguna',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ],
        );

        foreach ($this->albums() as $index => $albumData) {
            $album = Album::updateOrCreate(
                ['slug' => Str::slug($albumData['name'])],
                [
                    'name' => $albumData['name'],
                    'category' => $albumData['category'],
                    'description' => $albumData['description'],
                    'cover_path' => 'images/samples/school-'.str_pad((string) $albumData['images'][0], 2, '0', STR_PAD_LEFT).'.jpg',
                    'event_date' => $albumData['date'],
                    'is_published' => true,
                    'sort_order' => $index,
                ],
            );

            foreach ($albumData['images'] as $photoIndex => $imageNumber) {
                $path = 'images/samples/school-'.str_pad((string) $imageNumber, 2, '0', STR_PAD_LEFT).'.jpg';

                Photo::updateOrCreate(
                    ['album_id' => $album->id, 'path' => $path],
                    [
                        'title' => $albumData['titles'][$photoIndex] ?? 'Dokumentasi Kegiatan',
                        'caption' => $albumData['description'],
                        'sort_order' => $photoIndex,
                    ],
                );
            }
        }

        $this->seedInteractions($member);
    }

    private function seedInteractions(User $member): void
    {
        $photos = Photo::query()->orderBy('id')->limit(4)->get();

        foreach ($photos as $index => $photo) {
            PhotoLike::firstOrCreate(
                [
                    'photo_id' => $photo->id,
                    'visitor_id' => 'demo-visitor-'.($index + 1),
                ],
                ['ip_address' => '127.0.0.1'],
            );
        }

        $comments = [
            'Foto ini membuat saya bangga menjadi bagian dari Sekolah Dwiguna.',
            'Dokumentasi kegiatannya sangat bagus, terima kasih sudah dibagikan.',
            'Anak saya ikut kegiatan ini. Senang bisa melihat momennya di sini.',
        ];

        foreach ($comments as $index => $body) {
            $photo = $photos->get($index);

            if ($photo) {
                PhotoComment::firstOrCreate([
                    'photo_id' => $photo->id,
                    'user_id' => $member->id,
                    'author_name' => $member->name,
                    'body' => $body,
                ]);
            }
        }
    }

    /**
     * @return array<int, array{name: string, category: AlbumCategory, description: string, date: string, images: array<int, int>, titles: array<int, string>}>
     */
    private function albums(): array
    {
        return [
            [
                'name' => 'Upacara Bendera Mingguan',
                'category' => AlbumCategory::Kegiatan,
                'description' => 'Momen khidmatnya upacara bendera yang diikuti seluruh siswa dan guru setiap minggu.',
                'date' => '2026-10-12',
                'images' => [1, 2, 3, 4],
                'titles' => ['Barisan Siswa', 'Pengibaran Bendera', 'Menyanyikan Lagu Indonesia Raya', 'Pembacaan Pancasila'],
            ],
            [
                'name' => 'Kegiatan Belajar Mengajar',
                'category' => AlbumCategory::Kegiatan,
                'description' => 'Suasana pembelajaran yang aktif dan menyenangkan di ruang kelas Sekolah Dwiguna.',
                'date' => '2026-10-05',
                'images' => [5, 6, 7, 8],
                'titles' => ['Diskusi Kelompok', 'Siswa Memperhatikan Pelajaran', 'Sesi Tanya Jawab', 'Pekerjaan Mandiri'],
            ],
            [
                'name' => 'Praktik Laboratorium IPA',
                'category' => AlbumCategory::Kegiatan,
                'description' => 'Siswa melakukan percobaan sains untuk mengasah kemampuan observasi dan analisis.',
                'date' => '2026-09-22',
                'images' => [9, 10, 11],
                'titles' => ['Menyiapkan Alat Peraga', 'Melakukan Percobaan', 'Mencatat Hasil Observasi'],
            ],
            [
                'name' => 'Ekstrakurikuler Pramuka',
                'category' => AlbumCategory::Ekstrakurikuler,
                'description' => 'Latihan kepanduan yang menumbuhkan disiplin, kerja sama, dan jiwa kepemimpinan.',
                'date' => '2026-09-14',
                'images' => [12, 13, 14],
                'titles' => ['Latihan Baris Berbaris', 'Kegiatan di Alam Terbuka', 'Membangun Kerja Sama Tim'],
            ],
            [
                'name' => 'Ekstrakurikuler Olahraga',
                'category' => AlbumCategory::Ekstrakurikuler,
                'description' => 'Pelatihan dan pertandingan olahraga yang melahirkan siswa yang sehat dan kompetitif.',
                'date' => '2026-08-30',
                'images' => [15, 16, 17],
                'titles' => ['Latihan Sepak Bola', 'Pemanasan Bersama', 'Pertandingan Persahabatan'],
            ],
            [
                'name' => 'Pementasan Seni Budaya',
                'category' => AlbumCategory::Ekstrakurikuler,
                'description' => 'Aksi panggung siswa dalam acara pentas seni tahunan Sekolah Dwiguna.',
                'date' => '2026-08-08',
                'images' => [18, 19, 20],
                'titles' => ['Penampilan Tari', 'Penyajian Musik', 'Sorak Siswa Penonton'],
            ],
            [
                'name' => 'Prestasi Olimpiade Sains',
                'category' => AlbumCategory::Prestasi,
                'description' => 'Dokumentasi perjalanan siswa meraih prestasi di ajang olimpiade sains.',
                'date' => '2026-07-19',
                'images' => [3, 7, 13],
                'titles' => ['Persiapan Final', 'Sesi Presentasi', 'Momen Pengumuman Pemenang'],
            ],
            [
                'name' => 'Wisata Edukasi ke Museum',
                'category' => AlbumCategory::Kegiatan,
                'description' => 'Kunjungan belajar ke museum yang memperluas wawasan sejarah dan budaya siswa.',
                'date' => '2026-06-27',
                'images' => [2, 6, 10],
                'titles' => ['Tiba di Museum', 'Mengamati Koleksi', 'Belajar Bersama Pemandu'],
            ],
            [
                'name' => 'Perpustakaan Sekolah',
                'category' => AlbumCategory::Fasilitas,
                'description' => 'Ruang baca yang nyaman sebagai pusat sumber belajar seluruh warga sekolah.',
                'date' => '2026-05-16',
                'images' => [4, 8, 14],
                'titles' => ['Rak Buku', 'Siswa Membaca', 'Sudut Baca Nyaman'],
            ],
            [
                'name' => 'Kebun dan Lingkungan Sekolah',
                'category' => AlbumCategory::Lingkungan,
                'description' => 'Kebun sekolah dan kegiatan hijau yang menanamkan cinta terhadap lingkungan.',
                'date' => '2026-04-11',
                'images' => [11, 16, 19],
                'titles' => ['Kebun Sekolah', 'Perawatan Tanaman', 'Area Hijau Sekolah'],
            ],
        ];
    }
}
