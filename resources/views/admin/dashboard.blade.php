@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">Selamat datang di panel galeri sekolah.</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-900">Ringkasan Galeri</h2>
        </div>
        <a href="{{ route('admin.albums.create') }}" class="btn-primary">
            <svg xmlns="c:\Users\Komputer Sekolah\Downloads\20230904_093102-scaled-e1704201280124-768x512.jpgopencodeopen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4">
                <path d="M12 5v14M5 12h14" stroke-linecap="round" />
            </svg>
            Tambah Album
        </a>

        <div class="flex flex-col gap-2 p-4 rounded-xl border border-slate-200 bg-white min-w-[260px]">
            <div class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-full bg-brand-600 text-white text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-500 truncate uppercase">Administrator</p>
                </div>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <div class="mt-8 card p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="grid size-14 place-items-center rounded-2xl bg-brand-600 text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Profil Admin</h3>
                    <p class="text-sm text-slate-500">Halo, {{ auth()->user()->name }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <p class="flex items-center gap-2 text-slate-600">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="size-4">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-linecap="round" stroke-linejoin="round" />
                        <circle cx="12" cy="7" r="4" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Nama: {{ auth()->user()->name }}
                </p>
                <p class="flex items-center gap-2 text-slate-600">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="size-4">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke-linecap="round" stroke-linejoin="round" />
                        <polyline points="22,6 12,13 2,6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Email: {{ auth()->user()->email }}
                </p>
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'Total Album', 'value' => $totalAlbums, 'icon' => '<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21" stroke-linecap="round" stroke-linejoin="round"/>', 'color' => 'bg-brand-50 text-brand-600'],
            ['label' => 'Total Foto', 'value' => $totalPhotos, 'icon' => '<path d="M4 6h16v13H4z"/><circle cx="9" cy="11" r="2"/><path d="m4 17 5-5 4 4 3-3 4 4" stroke-linecap="round" stroke-linejoin="round"/>', 'color' => 'bg-amber-50 text-amber-600'],
            ['label' => 'Album Terbit', 'value' => $publishedAlbums, 'icon' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>', 'color' => 'bg-emerald-50 text-emerald-600'],
            ['label' => 'Kategori', 'value' => count($categories), 'icon' => '<path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" stroke-linejoin="round"/>', 'color' => 'bg-sky-50 text-sky-600'],
        ] as $stat)
            <div class="card p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stat['value'] }}</p>
                    </div>
                    <span class="grid size-11 place-items-center rounded-xl {{ $stat['color'] }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5">
                            {!! $stat['icon'] !!}
                        </svg>
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <div class="card overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h3 class="font-bold text-slate-900">Album Terbaru</h3>
                <a href="{{ route('admin.albums.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">Lihat semua</a>
            </div>
            @if ($recentAlbums->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3 font-semibold">Album</th>
                                <th class="px-6 py-3 font-semibold">Kategori</th>
                                <th class="px-6 py-3 font-semibold">Foto</th>
                                <th class="px-6 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentAlbums as $album)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $album->coverUrl() }}" alt="" class="size-10 rounded-lg object-cover">
                                            <div>
                                                <p class="font-semibold text-slate-800">{{ $album->name }}</p>
                                                <p class="text-xs text-slate-400">{{ $album->formattedEventDate() }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4"><span class="badge {{ $album->category->badgeClasses() }}">{{ $album->category->label() }}</span></td>
                                    <td class="px-6 py-4 text-slate-600">{{ $album->photos_count }} foto</td>
                                    <td class="px-6 py-4">
                                        <span class="badge {{ $album->is_published ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-100 text-slate-500 ring-slate-400/20' }}">
                                            {{ $album->is_published ? 'Terbit' : 'Draft' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="p-10 text-center text-sm text-slate-500">Belum ada album. Mulai dengan menambahkan album baru.</p>
            @endif
        </div>

        <div class="card p-6">
            <h3 class="font-bold text-slate-900">Aksi Cepat</h3>
            <div class="mt-5 grid gap-3">
                <a href="{{ route('admin.albums.create') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-brand-300 hover:bg-brand-50">
                    <span class="grid size-9 place-items-center rounded-lg bg-brand-100 text-brand-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4"><path d="M12 5v14M5 12h14" stroke-linecap="round"/></svg>
                    </span>
                    <span class="text-sm font-semibold text-slate-700">Buat album baru</span>
                </a>
                <a href="{{ route('admin.albums.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-brand-300 hover:bg-brand-50">
                    <span class="grid size-9 place-items-center rounded-lg bg-amber-100 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4"><rect x="3" y="5" width="18" height="15" rx="2"/><path d="M8 5V3h8v2m-8 9 3-3 3 3 4-4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="text-sm font-semibold text-slate-700">Kelola foto album</span>
                </a>
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-brand-300 hover:bg-brand-50">
                    <span class="grid size-9 place-items-center rounded-lg bg-sky-100 text-sky-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4"><path d="M7 17 17 7M8 7h9v9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="text-sm font-semibold text-slate-700">Lihat website publik</span>
                </a>
            </div>
        </div>
    </div>
@endsection
