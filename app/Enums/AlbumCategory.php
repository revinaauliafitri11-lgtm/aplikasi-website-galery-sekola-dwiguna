<?php

namespace App\Enums;

enum AlbumCategory: string
{
    case Kegiatan = 'kegiatan';
    case Ekstrakurikuler = 'ekstrakurikuler';
    case Prestasi = 'prestasi';
    case Fasilitas = 'fasilitas';
    case Lingkungan = 'lingkungan';

    public function label(): string
    {
        return match ($this) {
            self::Kegiatan => 'Kegiatan Sekolah',
            self::Ekstrakurikuler => 'Ekstrakurikuler',
            self::Prestasi => 'Prestasi',
            self::Fasilitas => 'Fasilitas',
            self::Lingkungan => 'Lingkungan',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Kegiatan => 'Momen pembelajaran dan kegiatan sekolah sehari-hari.',
            self::Ekstrakurikuler => 'Bakat dan minat siswa di luar jam pelajaran.',
            self::Prestasi => 'Kejar ilmu dan raih prestasi untuk Sekolah Dwiguna.',
            self::Fasilitas => 'Sarana dan prasarana yang mendukung pembelajaran.',
            self::Lingkungan => 'Kebersihan dan kelestarian lingkungan sekolah.',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Kegiatan => 'bg-teal-50 text-teal-700 ring-teal-600/20',
            self::Ekstrakurikuler => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::Prestasi => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            self::Fasilitas => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            self::Lingkungan => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $category) {
            $options[$category->value] = $category->label();
        }

        return $options;
    }
}
