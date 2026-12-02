@extends('layouts.public')

@section('title', $photo->title)

@section('description', $photo->caption ?: 'Foto '.$photo->title.' dalam album '.$photo->album->name.' di Sekolah Dwiguna.')

@section('content')
    <section class="border-b border-line">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <nav class="flex flex-wrap items-center gap-2 text-xs text-muted">
                <a href="{{ route('home') }}" class="transition hover:text-brand-700">Beranda</a>
                <span>/</span>
                <a href="{{ route('gallery.index') }}" class="transition hover:text-brand-700">Galeri</a>
                <span>/</span>
                <a href="{{ route('gallery.show', $photo->album) }}" class="max-w-[12rem] truncate transition hover:text-brand-700">{{ $photo->album->name }}</a>
                <span>/</span>
                <span class="max-w-[12rem] truncate text-ink">{{ $photo->title }}</span>
            </nav>

            <div class="mt-9 grid gap-9 lg:grid-cols-[1.25fr_0.75fr] lg:gap-12">
                <figure>
                    <img src="{{ $photo->url() }}" alt="{{ $photo->title }}" class="w-full border border-line object-cover">
                    @if ($photo->caption)
                        <figcaption class="mt-3 text-sm leading-relaxed text-muted">
                            {{ $photo->caption }}
                        </figcaption>
                    @endif
                </figure>

                <div class="flex flex-col">
                    <p class="text-sm font-semibold text-brand-700">{{ $photo->album->category->label() }}</p>

                    <h1 class="mt-3 font-serif text-3xl leading-tight font-semibold text-ink sm:text-4xl">{{ $photo->title }}</h1>
                    <a href="{{ route('gallery.show', $photo->album) }}" class="mt-3 text-sm text-muted underline decoration-line underline-offset-4 transition hover:decoration-brand-600">
                        Dalam album: {{ $photo->album->name }}
                    </a>

                    <div class="mt-7 flex flex-wrap items-center gap-3 border-y border-line py-4">
                        <form action="{{ route('photos.like', $photo) }}" method="POST">
                            @csrf
                            <button type="submit" @class([
                                'inline-flex items-center rounded-sm border px-4 py-2 text-sm font-semibold transition',
                                'border-brand-600 bg-brand-50 text-brand-700' => $liked,
                                'border-line text-ink hover:border-brand-600 hover:text-brand-700' => ! $liked,
                            ]) aria-pressed="{{ $liked ? 'true' : 'false' }}">
                                {{ $liked ? 'Batalkan suka' : 'Suka foto ini' }}
                            </button>
                        </form>
                        <span class="font-serif text-lg text-ink">{{ $photo->likes_count }}</span>
                        <span class="text-xs text-muted">suka</span>
                        <a href="#komentar" class="ml-auto text-sm text-muted transition hover:text-brand-700">
                            {{ $photo->comments_count }} komentar
                        </a>
                    </div>

                    <div id="komentar" class="mt-7 scroll-mt-24">
                        <h2 class="font-serif text-xl font-semibold text-ink">Tinggalkan komentar</h2>
                        <p class="mt-2 text-sm leading-relaxed text-muted">
                            Komentar terbuka untuk publik. Nama Anda akan ditampilkan bersama komentar.
                        </p>

                        <form action="{{ route('photos.comment', $photo) }}" method="POST" class="mt-4 grid gap-3">
                            @csrf
                            <div>
                                <label for="author_name" class="field-label">Nama Anda</label>
                                <input id="author_name" name="name" type="text" maxlength="100" required
                                       value="{{ old('name', auth()->user()->name ?? '') }}"
                                       @auth readonly @endauth
                                       class="field-input @auth bg-paper-deep @endauth @error('name') border-brand-600 @enderror">
                                @error('name')
                                    <p class="mt-1 text-xs text-brand-700">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="body" class="sr-only">Komentar Anda</label>
                                <textarea id="body" name="body" rows="4" maxlength="1000"
                                          class="field-input @error('body') border-brand-600 @enderror"
                                          placeholder="Tulis komentar di sini...">{{ old('body') }}</textarea>
                                @error('body')
                                    <p class="mt-1 text-xs text-brand-700">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <button type="submit" class="btn-primary">Kirim Komentar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="border-b border-line pb-4">
            <h2 class="font-serif text-2xl font-semibold text-ink">Komentar <span class="text-muted">({{ $photo->comments_count }})</span></h2>
        </div>

        @if ($photo->comments->isNotEmpty())
            <div class="mt-7 grid gap-7 sm:grid-cols-2">
                @foreach ($photo->comments as $comment)
                    <article class="border-b border-line pb-5">
                        <div class="flex flex-wrap items-baseline gap-x-3">
                            <h3 class="font-semibold text-ink">{{ $comment->author_name }}</h3>
                            <time class="text-xs text-muted" datetime="{{ $comment->created_at->toIso8601String() }}">
                                {{ $comment->created_at->diffForHumans() }}
                            </time>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-muted">{{ $comment->body }}</p>
                    </article>
                @endforeach
            </div>
        @else
            <p class="mt-7 border border-line px-6 py-12 text-center text-sm text-muted">
                Belum ada komentar. Jadilah yang pertama berbagi kesan tentang foto ini.
            </p>
        @endif
    </section>

    @if ($relatedPhotos->isNotEmpty())
        <section class="border-t border-line bg-paper-deep py-12 lg:py-14">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <h2 class="font-serif text-2xl font-semibold text-ink">Foto lainnya dalam album</h2>
                <div class="mt-7 grid grid-cols-2 gap-x-4 gap-y-7 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($relatedPhotos as $related)
                        <a href="{{ route('photos.show', $related) }}" class="group">
                            <img src="{{ $related->url() }}" alt="{{ $related->title }}" loading="lazy"
                                 class="aspect-4/3 w-full border border-line object-cover transition group-hover:brightness-95">
                            <p class="mt-2 line-clamp-1 font-serif text-sm text-ink">{{ $related->title }}</p>
                            <p class="text-xs text-muted">{{ $related->likes_count }} suka &middot; {{ $related->comments_count }} komentar</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
