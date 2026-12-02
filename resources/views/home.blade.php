@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <section class="border-b border-line">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-14">
                <div>
                    <p class="text-sm font-semibold text-brand-700">Galeri Sekolah Dwiguna</p>

                    <h1 class="mt-4 font-serif text-4xl leading-[1.15] font-semibold text-ink sm:text-5xl">
                        Foto kegiatan sekolah, dikumpulkan di sini.
                    </h1>
                    <p class="mt-5 max-w-xl leading-relaxed text-muted">
                        Dokumentasi kegiatan belajar, prestasi, dan keseharian warga sekolah. Lihat album, beri suka,
                        atau tulis komentar.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <a href="{{ route('gallery.index') }}" class="btn-primary">Lihat album</a>
                        <a href="{{ route('about') }}" class="text-link">Tentang sekolah</a>
                    </div>

                    <p class="mt-8 text-xs text-muted">
                        {{ $totalAlbums }} album &middot; {{ $totalPhotos }} foto &middot; diperbarui oleh admin sekolah
                    </p>
                </div>

                <div>
                    <figure class="border border-line bg-white p-2">
                        <img src="{{ asset('images/samples/school-16.jpg') }}"
                             alt="Kegiatan siswa di Sekolah Dwiguna"
                             class="aspect-4/3 w-full object-cover sm:aspect-16/11">
                        <figcaption class="px-1 pt-2 text-xs text-muted">
                            Kegiatan siswa Sekolah Dwiguna.
                        </figcaption>
                    </figure>

                    <div class="mt-3 flex items-start gap-3">
                        <img src="{{ asset('images/samples/school-18.jpg') }}"
                             alt="Dokumentasi kegiatan Sekolah Dwiguna"
                             class="h-20 w-28 shrink-0 border border-line object-cover">
                        <p class="text-xs leading-relaxed text-muted">
                            Foto lain dari dokumentasi sekolah.
                            <a href="{{ route('gallery.index') }}" class="font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700">Lihat semuanya</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <h2 class="font-serif text-2xl font-semibold text-ink sm:text-3xl">Kategori Galeri</h2>
        <p class="mt-2 text-sm text-muted">Album dikelompokkan berdasarkan kegiatan sekolah.</p>

        <div class="mt-8 grid gap-x-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $category)
                <a href="{{ route('gallery.index', ['kategori' => $category->value]) }}" class="group border-t border-line py-4">
                    <span class="block font-serif text-lg font-semibold text-ink transition group-hover:text-brand-700">
                        {{ $category->label() }}
                    </span>
                    <span class="mt-1 block text-sm leading-relaxed text-muted">{{ $category->description() }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="border-y border-line bg-paper-deep py-14 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-serif text-2xl font-semibold text-ink sm:text-3xl">Album terbaru</h2>
                    <p class="mt-2 text-sm text-muted">Album yang baru ditambahkan ke galeri.</p>
                </div>
                <a href="{{ route('gallery.index') }}" class="text-sm font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700">
                    Semua album
                </a>
            </div>

            <div class="mt-8 grid gap-x-7 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($albums as $album)
                    <x-album-card :album="$album" />
                @empty
                    <p class="col-span-full border border-line px-6 py-12 text-center text-sm text-muted">
                        Belum ada album yang diterbitkan.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($latestPhotos->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <h2 class="font-serif text-2xl font-semibold text-ink sm:text-3xl">Foto terakhir</h2>
            <p class="mt-2 text-sm text-muted">Klik foto untuk melihat detail dan komentar.</p>

            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-7 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($latestPhotos as $photo)
                    <figure>
                        <a href="{{ route('photos.show', $photo) }}"
                           data-lightbox-item
                           data-full="{{ $photo->url() }}"
                           data-title="{{ $photo->title }}"
                           data-caption="{{ $photo->album->name }}"
                           data-detail="{{ route('photos.show', $photo) }}"
                           class="group block">
                            <img src="{{ $photo->url() }}" alt="{{ $photo->title }}" loading="lazy"
                                 class="aspect-4/3 w-full object-cover transition group-hover:brightness-95">
                        </a>
                        <figcaption class="mt-2 font-serif text-sm text-ink">
                            <a href="{{ route('photos.show', $photo) }}" class="transition hover:text-brand-700">{{ $photo->title }}</a>
                        </figcaption>
                        <p class="text-xs text-muted">{{ $photo->album->name }}</p>
                        <p class="mt-1 text-xs text-muted">{{ $photo->likes_count }} suka &middot; {{ $photo->comments_count }} komentar</p>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-6xl px-4 pb-14 sm:px-6 lg:px-8 lg:pb-16">
        <div class="flex flex-col gap-4 border-t border-line pt-8 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-serif text-2xl font-semibold text-ink">Tentang Sekolah Dwiguna</h2>
                <p class="mt-2 text-sm text-muted">Profil sekolah, visi misi, dan informasi kontak.</p>
            </div>
            <div class="flex gap-5 text-sm">
                <a href="{{ route('about') }}" class="text-link">Profil sekolah</a>
                <a href="{{ route('contact') }}" class="text-link">Kontak</a>
            </div>
        </div>
    </section>

    <section class="border-t border-line bg-paper-deep py-14 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-serif text-2xl font-semibold text-ink sm:text-3xl">Lokasi Sekolah</h2>
                    <p class="mt-2 text-sm text-muted">Kami berada di SMK TI Dwiguna, Jl. Pendidikan No. 12, Dwiguna.</p>
                </div>
            </div>
            <div class="mt-8 rounded-xl border border-line overflow-hidden shadow-sm aspect-video sm:aspect-[16/9] lg:h-80">
                <iframe
                    src="https://www.google.com/maps?q=SMK%20TI%20Dwiguna,%20Jl.%20Pendidikan%20No.%2012,%20Dwiguna&output=embed"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="w-full h-full border-0"
                    allowfullscreen=""
                    loading="lazy"
                ></iframe>
            </div>
        </div>
    </section>
@endsection
