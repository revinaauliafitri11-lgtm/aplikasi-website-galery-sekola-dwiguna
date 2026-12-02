<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin Sekolah Dwiguna</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink">
    @php
        $adminLinks = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'],
            ['label' => 'Album', 'route' => 'admin.albums.index', 'pattern' => 'admin.albums.*', 'icon' => '<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21" stroke-linecap="round" stroke-linejoin="round"/>'],
        ];
    @endphp

    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 flex-col bg-ink lg:flex">
            <div class="flex h-16 items-center gap-3 border-b border-white/10 px-6">
                <span class="grid size-9 place-items-center rounded-xl bg-brand-600 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5">
                        <path d="M12 3 2 8l10 5 10-5-10-5Z" stroke-linejoin="round" />
                        <path d="M6 10.5V16c0 1.1 2.7 3 6 3s6-1.9 6-3v-5.5" stroke-linecap="round" />
                    </svg>
                </span>
                <div class="leading-tight">
                    <p class="text-sm font-bold text-white">Sekolah Dwiguna</p>
                </div>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-6" aria-label="Navigasi admin">
                @foreach ($adminLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       @class([
                           'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                           'bg-brand-600 text-white' => request()->routeIs($link['pattern']),
                           'text-slate-400 hover:bg-white/5 hover:text-white' => ! request()->routeIs($link['pattern']),
                       ])>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5">
                            {!! $link['icon'] !!}
                        </svg>
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5">
                        <path d="M7 17 17 7M8 7h9v9" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Lihat Website
                </a>
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3 mb-4">
                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-[11px] text-slate-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex items-center gap-2 lg:hidden">
                    <span class="grid size-8 place-items-center rounded-lg bg-brand-600 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4">
                            <path d="M12 3 2 8l10 5 10-5-10-5Z" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span class="text-sm font-bold text-slate-900">Admin</span>
                </div>
                <h1 class="hidden text-lg font-bold text-slate-900 lg:block">@yield('title')</h1>
                <div class="relative flex items-center gap-3">
                    <details id="adminProfileDropdown">
                        <summary class="list-none flex items-center gap-3 cursor-default focus:outline-none select-none">
                            <span class="hidden text-sm text-slate-500 sm:block">{{ auth()->user()->name }}</span>
                            <span class="grid size-9 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        </summary>
                        <div class="absolute right-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white shadow-xl py-2 z-50">
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                Profil Administrator
                            </a>
                            <div class="px-4 py-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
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
                            var d = document.getElementById('adminProfileDropdown');
                            if (d && !d.contains(e.target)) d.removeAttribute('open');
                        });
                    </script>
                </div>
            </header>

            <nav class="flex gap-2 overflow-x-auto border-b border-slate-200 bg-white px-4 py-2 lg:hidden" aria-label="Navigasi admin seluler">
                @foreach ($adminLinks as $link)
                    <a href="{{ route($link['route']) }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-semibold {{ request()->routeIs($link['pattern']) ? 'bg-brand-50 text-brand-700' : 'text-slate-500' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('home') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-500">Lihat Website</a>
            </nav>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 size-4 shrink-0">
                            <path d="m5 13 4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        <p class="font-semibold">Terdapat kesalahan pada formulir:</p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
