@extends('layouts.admin')

@section('title', 'Kelola Foto')

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.albums.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-brand-600">&larr; Kembali ke daftar album</a>
        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ $album->coverUrl() }}" alt="" class="size-14 rounded-xl object-cover">
                <div>
                    <p class="text-sm text-slate-500">Album: <span class="font-semibold text-slate-700">{{ $album->category->label() }}</span></p>
                    <h2 class="text-2xl font-bold text-slate-900">{{ $album->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $album->photos->count() }} foto dalam album ini</p>
                </div>
            </div>
            <a href="{{ route('admin.photos.create', $album) }}" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                </svg>
                Tambah Foto
            </a>
        </div>
    </div>

    @if ($album->photos->isNotEmpty())
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
            @foreach ($album->photos as $photo)
                <div class="card overflow-hidden">
                    <div class="relative aspect-4/3 overflow-hidden bg-slate-100">
                        <img src="{{ $photo->url() }}" alt="{{ $photo->title }}" class="size-full object-cover">
                        <span class="absolute left-3 top-3 rounded-full bg-slate-950/70 px-2.5 py-1 text-xs font-semibold text-white backdrop-blur">
                            #{{ $photo->sort_order }}
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="truncate font-semibold text-slate-800">{{ $photo->title }}</h3>
                        <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $photo->caption ?: 'Tanpa keterangan' }}</p>
                        <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3">
                            <a href="{{ route('admin.photos.edit', [$album, $photo]) }}" class="flex-1 rounded-lg bg-slate-100 px-3 py-2 text-center text-xs font-semibold text-slate-700 transition hover:bg-slate-200">Edit</a>
                            <form action="{{ route('admin.photos.destroy', [$album, $photo]) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-100">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card px-6 py-20 text-center">
            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-brand-50 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-7">
                    <rect x="3" y="5" width="18" height="15" rx="2" />
                    <circle cx="9" cy="10" r="2" />
                    <path d="m3 18 5-5 4 4 3-3 6 6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
            <p class="mt-4 font-semibold text-slate-800">Album ini belum memiliki foto</p>
            <p class="mt-1 text-sm text-slate-500">Unggah foto pertama untuk menampilkan album ini di galeri.</p>
            <a href="{{ route('admin.photos.create', $album) }}" class="btn-primary mt-6">Unggah Foto</a>
        </div>
    @endif
@endsection
