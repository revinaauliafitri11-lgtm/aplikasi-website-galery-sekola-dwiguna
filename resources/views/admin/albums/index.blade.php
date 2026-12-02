@extends('layouts.admin')

@section('title', 'Kelola Album')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Daftar Album</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola album dan foto yang tampil di galeri sekolah.</p>
        </div>
        <a href="{{ route('admin.albums.create') }}" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4">
                <path d="M12 5v14M5 12h14" stroke-linecap="round" />
            </svg>
            Tambah Album
        </a>
    </div>

    <div class="card mt-8 overflow-hidden">
        @if ($albums->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Album</th>
                            <th class="px-6 py-3 font-semibold">Kategori</th>
                            <th class="px-6 py-3 font-semibold">Foto</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                            <th class="px-6 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($albums as $album)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $album->coverUrl() }}" alt="" class="size-12 rounded-lg object-cover">
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $album->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $album->formattedEventDate() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4"><span class="badge {{ $album->category->badgeClasses() }}">{{ $album->category->label() }}</span></td>
                                <td class="px-6 py-4 text-slate-600">{{ $album->photos_count }}</td>
                                <td class="px-6 py-4">
                                    <span class="badge {{ $album->is_published ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-100 text-slate-500 ring-slate-400/20' }}">
                                        {{ $album->is_published ? 'Terbit' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.photos.index', $album) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-brand-600 transition hover:bg-brand-50">Foto</a>
                                        <a href="{{ route('admin.albums.edit', $album) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">Edit</a>
                                        <form action="{{ route('admin.albums.destroy', $album) }}" method="POST" onsubmit="return confirm('Hapus album beserta seluruh fotonya? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($albums->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $albums->links() }}</div>
            @endif
        @else
            <div class="px-6 py-16 text-center">
                <p class="font-semibold text-slate-700">Belum ada album</p>
                <p class="mt-1 text-sm text-slate-500">Tambahkan album pertama untuk mulai mengisi galeri.</p>
                <a href="{{ route('admin.albums.create') }}" class="btn-primary mt-6">Tambah Album</a>
            </div>
        @endif
    </div>
@endsection
