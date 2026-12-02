@extends('layouts.admin')

@section('title', 'Edit Foto')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.photos.index', $album) }}" class="text-sm font-semibold text-slate-500 transition hover:text-brand-600">&larr; Kembali ke kelola foto</a>
        <h2 class="mt-3 text-2xl font-bold text-slate-900">Edit Foto</h2>
        <p class="mt-1 text-sm text-slate-500">Perbarui judul dan keterangan foto dalam album {{ $album->name }}.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card overflow-hidden lg:col-span-2">
            <img src="{{ $photo->url() }}" alt="{{ $photo->title }}" class="aspect-4/3 w-full object-cover">
        </div>

        <form action="{{ route('admin.photos.update', [$album, $photo]) }}" method="POST" class="card h-fit space-y-5 p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="field-label">Judul Foto <span class="text-rose-500">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $photo->title) }}" class="field-input @error('title') border-rose-400 @enderror" required>
                @error('title') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="caption" class="field-label">Keterangan</label>
                <textarea id="caption" name="caption" rows="4" class="field-input @error('caption') border-rose-400 @enderror">{{ old('caption', $photo->caption) }}</textarea>
                @error('caption') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="sort_order" class="field-label">Urutan</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $photo->sort_order) }}" class="field-input @error('sort_order') border-rose-400 @enderror" required>
                @error('sort_order') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-3 border-t border-slate-100 pt-5">
                <button type="submit" class="btn-primary w-full">Simpan Perubahan</button>
                <a href="{{ route('admin.photos.index', $album) }}" class="btn-secondary w-full">Batal</a>
            </div>
        </form>
    </div>
@endsection
