@extends('layouts.public')

@section('title', $album->name)

@section('description', $album->description ?: 'Album foto '.$album->name.' di Sekolah Dwiguna.')

@section('content')
    <section class="border-b border-line">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <nav class="flex flex-wrap items-center gap-2 text-xs text-muted">
                <a href="{{ route('home') }}" class="transition hover:text-brand-700">Beranda</a>
                <span>/</span>
                <a href="{{ route('gallery.index') }}" class="transition hover:text-brand-700">Galeri</a>
                <span>/</span>
                <span class="max-w-[12rem] truncate text-ink">{{ $album->name }}</span>
            </nav>

            <div class="mt-9 grid gap-9 lg:grid-cols-[1fr_0.8fr] lg:items-center lg:gap-14">
                <div>
                    <p class="text-sm font-semibold text-brand-700">{{ $album->category->label() }}</p>

                    <h1 class="mt-3 font-serif text-4xl leading-tight font-semibold text-ink sm:text-5xl">{{ $album->name }}</h1>
                    <p class="mt-4 max-w-xl leading-relaxed text-muted">{{ $album->description }}</p>

                    <p class="mt-6 text-sm text-muted">
                        {{ $album->formattedEventDate() }} &middot; {{ $album->photos->count() }} foto &middot;
                        <a href="{{ route('gallery.index') }}" class="font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700">
                            Kembali ke galeri
                        </a>
                    </p>
                </div>

                <img src="{{ $album->coverUrl() }}" alt="Sampul album {{ $album->name }}"
                     class="aspect-16/10 w-full border border-line object-cover lg:aspect-4/3">
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-4">
            <h2 class="font-serif text-2xl font-semibold text-ink">Foto dalam album</h2>
            <p class="text-xs text-muted">Klik foto untuk melihat detail, suka, dan komentar</p>
        </div>

        @if ($album->photos->isNotEmpty())
            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($album->photos as $photo)
                    <figure>
                        <a href="{{ route('photos.show', $photo) }}"
                           data-lightbox-item
                           data-full="{{ $photo->url() }}"
                           data-title="{{ $photo->title }}"
                           data-caption="{{ $photo->caption ?: $album->name }}"
                           data-detail="{{ route('photos.show', $photo) }}"
                           class="group block">
                            <img src="{{ $photo->url() }}" alt="{{ $photo->title }}" loading="lazy"
                                 class="aspect-4/3 w-full object-cover transition group-hover:brightness-95">
                        </a>
                        <figcaption class="mt-2 font-serif text-sm leading-snug text-ink">
                            <a href="{{ route('photos.show', $photo) }}" class="transition hover:text-brand-700">{{ $photo->title }}</a>
                        </figcaption>
                        @if ($photo->caption)
                            <p class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-muted">{{ $photo->caption }}</p>
                        @endif
                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                            <span>{{ $photo->likes_count }} suka</span>
                            <span>{{ $photo->comments_count }} komentar</span>
                            <a href="{{ route('photos.show', $photo) }}#komentar" class="font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700">
                                Beri komentar
                            </a>
                        </div>
                    </figure>
                @endforeach
            </div>
        @else
            <p class="mt-8 border border-line px-6 py-16 text-center text-sm text-muted">
                Belum ada foto dalam album ini.
            </p>
        @endif
    </section>

    @if ($relatedAlbums->isNotEmpty())
        <section class="border-t border-line bg-paper-deep py-12 lg:py-14">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <h2 class="font-serif text-2xl font-semibold text-ink">Album lainnya</h2>
                <div class="mt-8 grid gap-x-7 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedAlbums as $relatedAlbum)
                        <x-album-card :album="$relatedAlbum" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
