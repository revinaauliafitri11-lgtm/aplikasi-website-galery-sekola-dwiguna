<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun | Sekolah Dwiguna</title>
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
                <p class="text-sm font-semibold text-brand-700">Buat akun</p>
                <h1 class="mt-4 font-serif text-4xl leading-tight font-semibold text-ink sm:text-5xl">
                    Buat akun galeri
                </h1>
                <p class="mt-5 max-w-md leading-relaxed text-muted">
                    Buat akun agar nama Anda otomatis terisi saat memberi komentar. Komentar juga bisa dikirim tanpa akun. Akun Anda tidak memiliki akses ke panel admin.
                </p>
                <p class="mt-8 border-l-2 border-brand-600 pl-4 text-sm leading-relaxed text-muted">
                    Galeri ini adalah ruang bersama untuk mengenang setiap kegiatan Sekolah Dwiguna.
                </p>
            </div>

            <div class="max-w-lg">
                @if ($errors->any())
                    <div class="mb-6 border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                @php($redirect = request('redirect'))

                <form action="{{ $redirect ? route('register', ['redirect' => $redirect]) : route('register') }}" method="POST" class="grid gap-5">
                    @csrf
                    <div>
                        <label for="name" class="field-label">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name"
                               placeholder="Nama Anda" class="field-input" required autofocus>
                    </div>
                    <div>
                        <label for="email" class="field-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username"
                               placeholder="nama@email.com" class="field-input" required>
                    </div>
                    <div>
                        <label for="password" class="field-label">Kata Sandi</label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                               placeholder="Minimal 8 karakter" class="field-input" required>
                    </div>
                    <div>
                        <label for="password_confirmation" class="field-label">Ulangi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                               placeholder="Masukkan kembali kata sandi" class="field-input" required>
                    </div>
                    <button type="submit" class="btn-primary w-full py-3">Buat Akun</button>
                </form>

                <p class="mt-6 text-sm text-muted">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700">Masuk</a>
                </p>
            </div>
        </main>

        <footer class="border-t border-line py-6 text-xs text-muted">
            &copy; {{ now()->year }} Sekolah Dwiguna
        </footer>
    </div>
</body>
</html>
