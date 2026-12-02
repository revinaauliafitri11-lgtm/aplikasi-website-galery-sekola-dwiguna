@extends('layouts.public')

@section('title', 'Kontak')

@section('description', 'Hubungi Sekolah Dwiguna untuk informasi pendaftaran dan kunjungan sekolah.')

@section('content')
    <section class="border-b border-line">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <nav class="flex items-center gap-2 text-xs text-muted">
                <a href="{{ route('home') }}" class="transition hover:text-brand-700">Beranda</a>
                <span>/</span>
                <span class="text-ink">Kontak</span>
            </nav>

            <p class="mt-8 text-sm font-semibold text-brand-700">Kontak Sekolah Dwiguna</p>
            <h1 class="mt-3 font-serif text-4xl font-semibold text-ink sm:text-5xl">Hubungi kami</h1>
            <p class="mt-5 max-w-2xl leading-relaxed text-muted">
                Ada pertanyaan tentang Sekolah Dwiguna? Kami siap membantu dan menyambut Anda.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="grid gap-x-8 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Alamat', 'Jl. Pendidikan No. 12, Dwiguna'],
                ['Telepon', '(021) 555-0123'],
                ['Email', 'info@sekolahdwiguna.sch.id'],
                ['Jam Operasional', 'Senin &ndash; Jumat, 07.00 &ndash; 15.00'],
            ] as $contact)
                <div class="border-t border-line pt-4">
                    <h2 class="text-sm font-semibold text-ink">{{ $contact[0] }}</h2>
                    <p class="mt-2 text-lg text-ink">{!! $contact[1] !!}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 grid gap-9 lg:grid-cols-5 lg:gap-12">
            <figure class="lg:col-span-3">
                <img src="{{ asset('images/samples/school-20.jpg') }}"
                     alt="Gedung Sekolah Dwiguna"
                     class="aspect-16/10 w-full border border-line object-cover">
                <figcaption class="mt-3 text-xs leading-relaxed text-muted">
                    Lingkungan belajar di Sekolah Dwiguna.
                </figcaption>
            </figure>

            <div class="lg:col-span-2">
                <h2 class="font-serif text-2xl font-semibold text-ink">Kunjungi kami</h2>
                <p class="mt-4 leading-relaxed text-muted">
                    Kami menyambut kunjungan orang tua dan calon siswa. Hubungi kami terlebih dahulu untuk mengatur
                    jadwal kunjungan agar dapat dilayani dengan baik.
                </p>
                <div class="mt-6 flex flex-wrap gap-6">
                    <a href="https://www.google.com/maps/search/?api=1&query=Sekolah+Dwiguna" target="_blank" rel="noopener noreferrer"
                       class="text-sm font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700">
                        Buka di Google Maps
                    </a>
                    <a href="mailto:info@sekolahdwiguna.sch.id"
                       class="text-sm font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700">
                        Kirim Email
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
