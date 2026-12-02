@extends('layouts.public')

@section('title', 'Tentang Sekolah')

@section('description', 'Profil, visi, dan misi Sekolah Dwiguna.')

@section('content')
    <section class="border-b border-line">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <nav class="flex items-center gap-2 text-xs text-muted">
                <a href="{{ route('home') }}" class="transition hover:text-brand-700">Beranda</a>
                <span>/</span>
                <span class="text-ink">Tentang</span>
            </nav>

            <p class="mt-8 text-sm font-semibold text-brand-700">Tentang Sekolah Dwiguna</p>
            <h1 class="mt-3 max-w-3xl font-serif text-4xl leading-tight font-semibold text-ink sm:text-5xl">
                Tentang Sekolah Dwiguna
            </h1>
            <p class="mt-5 max-w-2xl leading-relaxed text-muted">
                Sekolah Dwiguna adalah tempat di mana setiap anak diberi ruang untuk belajar, berekspresi, dan menjadi
                versi terbaik dari dirinya.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid items-start gap-10 lg:grid-cols-2 lg:gap-14">
            <figure>
                <img src="{{ asset('images/samples/school-05.jpg') }}"
                     alt="Suasana belajar di Sekolah Dwiguna"
                     class="aspect-4/3 w-full border border-line object-cover">
                <figcaption class="mt-3 text-xs leading-relaxed text-muted">
                    Suasana belajar di ruang kelas Sekolah Dwiguna.
                </figcaption>
            </figure>

            <div>
                <p class="text-sm font-semibold text-brand-700">Profil sekolah</p>
                <h2 class="mt-3 font-serif text-3xl leading-snug font-semibold text-ink">
                    Belajar hari ini untuk esok yang lebih baik
                </h2>
                <div class="mt-5 space-y-4 leading-relaxed text-muted">
                    <p>
                        Sekolah Dwiguna berkomitmen menyelenggarakan pendidikan yang berkualitas, inklusif, dan penuh
                        perhatian pada perkembangan karakter setiap siswa. Kami percaya bahwa pendidikan bukan sekadar
                        transfer ilmu, melainkan proses membentuk manusia yang bermanfaat.
                    </p>
                    <p>
                        Dengan dukungan tenaga pendidik yang berpengalaman dan lingkungan belajar yang kondusif, kami
                        mengajak siswa untuk terus bereksplorasi, berpikir kritis, dan tumbuh bersama teman-teman mereka.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-paper-deep py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-9 lg:grid-cols-2 lg:gap-14">
                <div class="lg:border-r lg:border-line lg:pr-12">
                    <h2 class="font-serif text-2xl font-semibold text-ink">Visi kami</h2>
                    <p class="mt-4 leading-relaxed text-muted">
                        Menjadi sekolah yang membentuk generasi cerdas, berkarakter, dan berguna bagi agama, bangsa,
                        dan negara melalui pembelajaran yang menyenangkan dan bermakna.
                    </p>
                </div>
                <div>
                    <h2 class="font-serif text-2xl font-semibold text-ink">Misi kami</h2>
                    <ul class="mt-4 grid gap-3 leading-relaxed text-muted">
                        <li class="flex gap-3"><span class="text-brand-600">&mdash;</span>Menyelenggarakan pembelajaran yang aktif, kreatif, dan menyenangkan.</li>
                        <li class="flex gap-3"><span class="text-brand-600">&mdash;</span>Menanamkan nilai disiplin, tanggung jawab, dan kerja sama.</li>
                        <li class="flex gap-3"><span class="text-brand-600">&mdash;</span>Mengembangkan potensi dan bakat siswa melalui kegiatan ekstrakurikuler.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <h2 class="font-serif text-2xl font-semibold text-ink sm:text-3xl">Nilai yang kami junjung</h2>
        <div class="mt-8 grid gap-x-12 sm:grid-cols-2">
            @foreach ([
                ['Disiplin', 'Membangun kebiasaan tertib dan bertanggung jawab dalam setiap tindakan.'],
                ['Kreativitas', 'Memberi ruang bagi ide dan ekspresi untuk tumbuh tanpa batas.'],
                ['Kerja Sama', 'Belajar bersama dan saling mendukung satu sama lain.'],
                ['Integritas', 'Berlaku jujur dan konsisten dalam kata maupun perbuatan.'],
            ] as $value)
                <div class="border-t border-line py-5">
                    <h3 class="font-serif text-lg font-semibold text-ink">{{ $value[0] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $value[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
