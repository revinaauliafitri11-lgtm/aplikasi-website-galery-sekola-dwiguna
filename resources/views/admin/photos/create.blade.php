@extends('layouts.admin')

@section('title', 'Unggah Foto')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.photos.index', $album) }}" class="text-sm font-semibold text-slate-500 transition hover:text-brand-600">&larr; Kembali ke kelola foto</a>
        <h2 class="mt-3 text-2xl font-bold text-slate-900">Unggah Foto</h2>
        <p class="mt-1 text-sm text-slate-500">Tambahkan foto ke album <span class="font-semibold text-slate-700">{{ $album->name }}</span>.</p>
    </div>

    <form action="{{ route('admin.photos.store', $album) }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
        @csrf

        <div class="card p-6 lg:col-span-2">
            <label for="photos" class="field-label">Pilih Foto <span class="text-rose-500">*</span></label>
            <label for="photos" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center transition hover:border-brand-400 hover:bg-brand-50/40">
                <span class="grid size-12 place-items-center rounded-xl bg-white text-brand-600 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-6">
                        <path d="M12 16V4m0 0L8 8m4-4 4 4M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <span class="mt-4 text-sm font-semibold text-slate-700">Klik untuk memilih foto</span>
                <span class="mt-1 text-xs text-slate-500">Maksimal 10 foto, masing-masing 5 MB (JPG, PNG, WebP)</span>
            </label>
            <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="sr-only">
            @error('photos') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
            @error('photos.*') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror

            <p data-upload-empty class="mt-6 rounded-xl border border-slate-200 px-4 py-5 text-center text-sm text-slate-400">
                Pratinjau dan judul foto akan muncul di sini setelah Anda memilih berkas.
            </p>
            <div data-upload-list class="mt-4 grid gap-4"></div>
        </div>

        <div class="card h-fit p-6">
            <h3 class="font-bold text-slate-900">Informasi</h3>
            <ul class="mt-4 space-y-3 text-sm text-slate-600">
                <li class="flex gap-2"><span class="text-brand-600">&bull;</span> Judul foto dapat diisi langsung pada pratinjau.</li>
                <li class="flex gap-2"><span class="text-brand-600">&bull;</span> Foto akan tersusun sesuai urutan unggahan.</li>
                <li class="flex gap-2"><span class="text-brand-600">&bull;</span> Sampul album otomatis digunakan jika belum ada.</li>
            </ul>
            <div class="mt-6 grid gap-3 border-t border-slate-100 pt-6">
                <button type="submit" class="btn-primary w-full">Unggah Foto</button>
                <a href="{{ route('admin.photos.index', $album) }}" class="btn-secondary w-full">Batal</a>
            </div>
        </div>
    </form>
@endsection
