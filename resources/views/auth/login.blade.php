<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Sekolah Dwiguna</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink">
    <div class="mx-auto flex min-h-screen max-w-6xl flex-col px-4 sm:px-6 lg:px-8">
        <header class="flex items-center justify-between border-b border-line py-6">
            <a href="{{ route('home') }}" class="font-serif text-xl font-semibold text-ink">
                Sekolah <span class="text-brand-700">Dwiguna</span>
            </a>
            <a href="{{ route('home') }}" class="text-sm text-muted transition hover:text-brand-700">Kembali ke galeri</a>
        </header>

        <main class="grid flex-1 items-center gap-12 py-12 lg:grid-cols-[0.85fr_1fr] lg:gap-20 lg:py-20">
            <div>
                <p class="text-sm font-semibold text-brand-700">Masuk ke galeri</p>
                <h1 class="mt-4 font-serif text-4xl leading-tight font-semibold text-ink sm:text-5xl">
                    Masuk ke Sekolah Dwiguna
                </h1>
                <p class="mt-5 max-w-md leading-relaxed text-muted">
                    Masuk agar nama Anda otomatis terisi saat berkomentar. Administrator juga dapat mengelola album dan foto dari halaman ini.
                </p>
                <figure class="mt-10 hidden max-w-sm lg:block">
                    <img src="{{ asset('images/samples/school-08.jpg') }}" alt="Kegiatan di Sekolah Dwiguna" class="aspect-4/3 w-full border border-line object-cover">
                    <figcaption class="mt-3 text-xs leading-relaxed text-muted">
                        Sekilas kegiatan di Sekolah Dwiguna.
                    </figcaption>
                </figure>
            </div>

            <div class="max-w-lg">
                @if (session('status'))
                    <div class="mb-6 border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="grid gap-5">
                    @csrf
                    <div>
                        <label for="email" class="field-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username"
                               placeholder="nama@email.com" class="field-input" required autofocus>
                    </div>
                    <div>
                        <label for="password" class="field-label">Kata Sandi</label>
                        <input id="password" name="password" type="password" autocomplete="current-password"
                               placeholder="Masukkan kata sandi" class="field-input" required>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-muted">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded-sm border-line accent-brand-700">
                        Ingat saya
                    </label>
                    <button type="submit" class="btn-primary w-full py-3">Masuk</button>
                </form>

                <p class="mt-6 text-sm text-muted">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700">Buat akun</a>
                    untuk menyimpan identitas Anda.
                </p>
                <p class="mt-6 border-t border-line pt-5 text-xs text-muted">
                    Akun admin demo: admin@sekolahdwiguna.sch.id &middot; kata sandi: password
                </p>
            </div>
        </main>

        <footer class="border-t border-line py-6 text-xs text-muted">
            &copy; {{ now()->year }} Sekolah Dwiguna
        </footer>
    </div>
</body>
</html>
