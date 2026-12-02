@extends('layouts.public')

@section('title', 'Galeri Sekolah')

@section('description', 'Album foto kegiatan, prestasi, dan lingkungan Sekolah Dwiguna.')

@section('content')
    <section class="border-b border-line">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <nav class="flex items-center gap-2 text-xs text-muted">
                <a href="{{ route('home') }}" class="transition hover:text-brand-700">Beranda</a>
                <span>/</span>
                <span class="text-ink">Galeri</span>
            </nav>

            <div class="mt-8 flex flex-col gap-7 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <h1 class="font-serif text-4xl font-semibold text-ink sm:text-5xl">Galeri Sekolah</h1>
                    <p class="mt-4 leading-relaxed text-muted">
                        Album foto kegiatan, prestasi, dan lingkungan sekolah. Cari berdasarkan nama atau pilih kategori.
                    </p>
                </div>

                <form action="{{ route('gallery.index') }}" method="GET" class="flex w-full items-end gap-3 lg:w-auto">
                    @if ($activeCategory)
                        <input type="hidden" name="kategori" value="{{ $activeCategory->value }}">
                    @endif
                    <div class="min-w-0 flex-1 lg:w-72">
                        <label for="album-search" class="field-label">Cari album</label>
                        <input id="album-search" type="search" name="q" value="{{ $search }}" placeholder="Kata kunci..."
                               class="field-input" aria-label="Cari album">
                    </div>
                    <button type="submit" class="btn-primary shrink-0">Cari</button>
                </form>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
        <div class="flex flex-wrap items-center gap-x-6 gap-y-3 border-b border-line pb-3">
            <a href="{{ route('gallery.index', ['q' => $search ?: null]) }}"
               @class([
                   'pb-1 text-sm transition',
                   'font-semibold text-ink underline decoration-brand-600 underline-offset-4' => $activeCategory === null,
                   'text-muted hover:text-ink' => $activeCategory !== null,
               ])>
                Semua
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('gallery.index', ['kategori' => $category->value, 'q' => $search ?: null]) }}"
                   @class([
                       'inline-flex items-center gap-1.5 pb-1 text-sm transition',
                       'font-semibold text-ink underline decoration-brand-600 underline-offset-4' => $activeCategory === $category,
                       'text-muted hover:text-ink' => $activeCategory !== $category,
                   ])>
                    {{ $category->label() }}
                    <span class="text-xs text-muted">{{ $categoryCounts[$category->value] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        @if ($activeCategory)
            <p class="mt-5 text-sm text-muted">
                Menampilkan album dalam kategori <span class="font-semibold text-ink">{{ $activeCategory->label() }}</span>.
            </p>
        @endif

        <div class="mt-9 grid gap-x-7 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($albums as $album)
                <x-album-card :album="$album" />
            @empty
                <div class="col-span-full py-16 text-center">
                    <p class="font-serif text-2xl text-ink">Album tidak ditemukan</p>
                    <p class="mt-2 text-sm text-muted">Coba kata kunci atau kategori lain.</p>
                    <a href="{{ route('gallery.index') }}" class="mt-6 inline-block text-sm font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4">
                        Lihat semua album
                    </a>
                </div>
            @endforelse
        </div>

        @if ($albums->hasPages())
            <div class="mt-12 border-t border-line pt-6">{{ $albums->links() }}</div>
        @endif
    </section>
@endsection
