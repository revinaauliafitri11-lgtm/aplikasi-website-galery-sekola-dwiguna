<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
    @csrf
    @if ($album->exists)
        @method('PUT')
    @endif

    <div class="card p-6 lg:col-span-2">
        <h3 class="font-bold text-slate-900">Informasi Album</h3>

        <div class="mt-6 grid gap-5">
            <div>
                <label for="name" class="field-label">Nama Album <span class="text-rose-500">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $album->name) }}" class="field-input @error('name') border-rose-400 @enderror" placeholder="Contoh: Upacara Bendera Mingguan" required>
                @error('name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="field-label">Slug URL</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $album->slug) }}" class="field-input @error('slug') border-rose-400 @enderror" placeholder="Dibuat otomatis dari nama album">
                <p class="mt-1.5 text-xs text-slate-400">Gunakan huruf kecil, angka, dan tanda hubung. Kosongkan untuk membuat otomatis.</p>
                @error('slug') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category" class="field-label">Kategori <span class="text-rose-500">*</span></label>
                <select id="category" name="category" class="field-input @error('category') border-rose-400 @enderror" required>
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}" @selected(old('category', $album->category?->value) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="field-label">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="field-input @error('description') border-rose-400 @enderror" placeholder="Ceritakan singkat tentang album ini...">{{ old('description', $album->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="event_date" class="field-label">Tanggal Kegiatan</label>
                    <input id="event_date" name="event_date" type="date" value="{{ old('event_date', $album->event_date?->format('Y-m-d')) }}" class="field-input @error('event_date') border-rose-400 @enderror">
                    @error('event_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="sort_order" class="field-label">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $album->sort_order ?? 0) }}" class="field-input @error('sort_order') border-rose-400 @enderror">
                    <p class="mt-1.5 text-xs text-slate-400">Angka kecil tampil lebih awal.</p>
                    @error('sort_order') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-4">
                <input type="checkbox" name="is_published" value="1" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500" @checked((bool) old('is_published', $album->exists ? $album->is_published : true))>
                <span>
                    <span class="block text-sm font-semibold text-slate-800">Terbitkan album</span>
                    <span class="block text-xs text-slate-500">Album yang tidak diterbitkan hanya terlihat di panel admin.</span>
                </span>
            </label>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card p-6">
            <h3 class="font-bold text-slate-900">Sampul Album</h3>
            <img data-cover-preview src="{{ $album->coverUrl() }}" alt="Pratinjau sampul" class="mt-4 aspect-4/3 w-full rounded-xl object-cover {{ $album->exists && $album->cover_path ? '' : 'hidden' }}">
            <div class="mt-4">
                <label for="cover" class="field-label">Ganti gambar sampul</label>
                <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" class="field-input @error('cover') border-rose-400 @enderror">
                <p class="mt-1.5 text-xs text-slate-400">JPG, PNG, atau WebP, maksimal 4 MB.</p>
                @error('cover') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="card p-6">
            <div class="flex flex-col gap-3">
                <button type="submit" class="btn-primary w-full">{{ $submitLabel }}</button>
                <a href="{{ route('admin.albums.index') }}" class="btn-secondary w-full">Batal</a>
            </div>
        </div>
    </div>
</form>
