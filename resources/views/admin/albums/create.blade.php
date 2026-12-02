@extends('layouts.admin')

@section('title', 'Tambah Album')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.albums.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-brand-600">&larr; Kembali ke daftar album</a>
        <h2 class="mt-3 text-2xl font-bold text-slate-900">Tambah Album Baru</h2>
        <p class="mt-1 text-sm text-slate-500">Buat album baru untuk mengelompokkan foto kegiatan sekolah.</p>
    </div>

    @include('admin.albums._form', [
        'action' => route('admin.albums.store'),
        'submitLabel' => 'Simpan Album',
    ])
@endsection
