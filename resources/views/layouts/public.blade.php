<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'Galeri resmi Sekolah Dwiguna — dokumentasi kegiatan, prestasi, dan lingkungan sekolah.')">
    <title>@yield('title', 'Galeri Sekolah') | Sekolah Dwiguna</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink">
    @php
        $navLinks = [
            ['label' => 'Beranda', 'route' => 'home', 'pattern' => 'home'],
            ['label' => 'Galeri', 'route' => 'gallery.index', 'pattern' => 'gallery.*'],
            ['label' => 'Tentang', 'route' => 'about', 'pattern' => 'about'],
            ['label' => 'Kontak', 'route' => 'contact', 'pattern' => 'contact'],
        ];
    @endphp

    <div class="border-b border-line bg-paper-deep py-1.5 text-[11px] text-muted">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <span>Jl. Pendidikan No. 12, Dwiguna</span>
            <span class="hidden sm:inline">Senin &ndash; Jumat, 07.00 &ndash; 15.00</span>
        </div>
    </div>

    <header class="sticky top-0 z-40 border-b border-line bg-paper">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-baseline gap-2.5">
                <span class="font-serif text-xl font-semibold text-ink sm:text-2xl">Sekolah Dwiguna</span>
                <span class="hidden text-xs text-muted md:inline">Galeri kegiatan</span>
            </a>

            <nav class="hidden items-center gap-7 md:flex" aria-label="Navigasi utama">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       @class([
                           'py-1 text-sm transition',
                           'font-semibold text-ink underline decoration-brand-600 underline-offset-4' => request()->routeIs($link['pattern']),
                           'text-muted hover:text-ink' => ! request()->routeIs($link['pattern']),
                       ])>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-4">
                @auth
                    <details id="userProfileDropdown">
                        <summary class="list-none flex items-center gap-3 cursor-default focus:outline-none select-none">
                            <span class="hidden text-sm text-ink sm:block">{{ auth()->user()->name }}</span>
                            <span class="grid size-9 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        </summary>
                        <div class="absolute right-0 mt-2 w-56 rounded-xl border border-line bg-white shadow-xl py-2 z-50">
                            <a href="{{ route('home') }}" class="block px-4 py-3 text-sm font-semibold text-ink hover:bg-paper-deep">
                                Profil Administrator
                            </a>
                            <div class="px-4 py-2 text-[11px] font-semibold uppercase tracking-wider text-muted">
                                Administrator Sekolah Dwiguna
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="block">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-semibold text-rose-600 hover:bg-rose-50 text-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke-linecap="round" stroke-linejoin="round" />
                                        <polyline points="16 17 21 12 16 7" stroke-linecap="round" stroke-linejoin="round" />
                                        <line x1="21" y1="12" x2="9" y2="12" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </details>
                    <script>
                        document.addEventListener('click', function (e) {
                            var d = document.getElementById('userProfileDropdown');
                            if (d && !d.contains(e.target)) d.removeAttribute('open');
                        });
                    </script>
                @else
                    <a href="{{ route('login') }}" class="hidden text-sm font-medium text-muted transition hover:text-brand-700 sm:inline">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="hidden text-sm font-semibold text-brand-700 underline decoration-brand-300 underline-offset-4 transition hover:decoration-brand-700 sm:inline">
                        Daftar
                    </a>
                @endauth
                <button type="button" data-mobile-menu-toggle class="grid size-9 place-items-center text-ink md:hidden" aria-label="Buka menu">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
        </div>

        <div data-mobile-menu-panel class="hidden border-t border-line bg-paper px-4 py-3 md:hidden">
            <nav class="grid gap-1" aria-label="Navigasi seluler">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}" class="border-b border-line/70 py-2.5 text-sm font-medium text-ink last:border-0">
                        {{ $link['label'] }}
                    </a>
                @endforeach
                @auth
                    <details id="userProfileDropdownMobile" class="open">
                        <summary class="list-none flex items-center gap-3 cursor-default focus:outline-none select-none py-2.5">
                            <span class="hidden text-sm text-ink sm:block">{{ auth()->user()->name }}</span>
                            <span class="grid size-9 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        </summary>
                        <div class="border-b border-line/70 py-2 text-[11px] font-semibold uppercase tracking-wider text-muted last:border-0">
                            Administrator Sekolah Dwiguna
                        </div>
                        <a href="{{ route('home') }}" class="block border-b border-line/70 px-4 py-2.5 text-sm font-semibold text-ink last:border-0 hover:bg-paper-deep">
                            Profil Administrator
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="block border-t border-line/70 pt-2.5 mt-2">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50 text-left">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke-linecap="round" stroke-linejoin="round" />
                                    <polyline points="16 17 21 12 16 7" stroke-linecap="round" stroke-linejoin="round" />
                                    <line x1="21" y1="12" x2="9" y2="12" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </details>
                    <script>
                        document.addEventListener('click', function (e) {
                            var d = document.getElementById('userProfileDropdownMobile');
                            if (d && !d.contains(e.target)) d.removeAttribute('open');
                        });
                    </script>
                @else
                    <a href="{{ route('login') }}" class="border-b border-line/70 py-2.5 text-sm font-medium text-ink">Masuk</a>
                    <a href="{{ route('register') }}" class="py-2.5 text-sm font-semibold text-brand-700">Buat akun</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="border-b border-line bg-paper-deep px-4 py-3 text-center text-sm text-ink">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-line bg-paper-deep">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="font-serif text-lg font-semibold text-ink">Sekolah Dwiguna</p>
                    <p class="mt-2 max-w-xs text-sm leading-relaxed text-muted">
                        Galeri dokumentasi kegiatan, prestasi, dan keseharian warga sekolah.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-ink">Tautan</h3>
                    <ul class="mt-3 grid gap-2 text-sm text-muted">
                        @foreach ($navLinks as $link)
                            <li><a href="{{ route($link['route']) }}" class="transition hover:text-brand-700">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-ink">Kontak</h3>
                    <ul class="mt-3 grid gap-2 text-sm text-muted">
                        <li>Jl. Pendidikan No. 12, Dwiguna</li>
                        <li>(021) 555-0123</li>
                        <li>info@sekolahdwiguna.sch.id</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-2 border-t border-line pt-5 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ now()->year }} Sekolah Dwiguna.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
