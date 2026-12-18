@props(['user', 'active' => 'dashboard'])

@php
    $navItems = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => route('dashboard'), 'icon' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'],
        ['key' => 'history', 'label' => 'Riwayat Transaksi', 'route' => route('transactions.index'), 'icon' => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/>'],
        ['key' => 'profile', 'label' => 'Profil & Anggaran', 'route' => route('profile.edit'), 'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/>'],
    ];
    $initials = collect(preg_split('/\s+/', trim($user->name)))->map(fn ($word) => mb_substr($word, 0, 1))->take(2)->implode('');
@endphp

<header class="glass sticky top-0 z-40 border-b border-line">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-6 sm:gap-8">
            <a href="{{ route('dashboard') }}" class="group flex items-center gap-2.5" aria-label="SakuKampus — Dashboard">
                <x-brand-logo class="transition group-hover:rotate-6" />
                <span class="hidden text-[17px] font-extrabold tracking-tight text-ink sm:block">Saku<span class="text-brand-ink">Kampus</span></span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                @foreach ($navItems as $item)
                    <a href="{{ $item['route'] }}"
                       @class(['inline-flex items-center gap-2 rounded-xl px-3 py-2 text-[13px] font-semibold transition',
                           $active === $item['key'] ? 'bg-brand-soft text-brand-ink shadow-xs' : 'text-muted hover:bg-surface-soft hover:text-ink'])>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            {!! $item['icon'] !!}
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" data-open-command
                    class="hidden items-center gap-2 rounded-xl border border-line bg-surface px-3 py-2 text-xs font-medium text-muted transition hover:border-brand hover:text-ink lg:inline-flex"
                    aria-label="Buka palet perintah">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/><line x1="20" y1="20" x2="16.5" y2="16.5"/>
                </svg>
                <span>Cari cepat</span>
                <kbd class="rounded border border-line bg-surface-soft px-1.5 py-0.5 text-[10px] font-bold">⌘K</kbd>
            </button>

            <x-theme-toggle />

            <div class="relative">
                <button id="user-menu-btn" type="button" aria-expanded="false" aria-haspopup="true"
                        class="hidden items-center gap-2 rounded-xl border border-line bg-surface py-1.5 pr-2 pl-1.5 text-sm font-semibold text-ink transition hover:border-brand md:inline-flex">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-brand to-brand-strong text-[11px] font-extrabold text-white">
                        {{ mb_strtoupper($initials) }}
                    </span>
                    <span class="max-w-32 truncate">{{ $user->name }}</span>
                    <svg class="h-3.5 w-3.5 text-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div id="user-menu-panel" class="card absolute right-0 mt-2 hidden w-60 p-1.5 shadow-lg">
                    <div class="flex items-center gap-3 border-b border-line px-3 py-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-xs font-extrabold text-brand-ink">
                            {{ mb_strtoupper($initials) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-ink">{{ $user->name }}</p>
                            <p class="truncate text-[11px] text-muted">{{ $user->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="mt-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-semibold text-ink transition hover:bg-surface-soft">
                        <svg class="h-4 w-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/></svg>
                        Profil & Target Anggaran
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-semibold text-ink transition hover:bg-surface-soft">
                        <svg class="h-4 w-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l9-7 9 7v10a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1z"/></svg>
                        Halaman Beranda
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-line pt-1">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-bold text-danger transition hover:bg-danger-soft">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <a href="{{ route('transactions.create') }}" class="btn btn-primary hidden sm:inline-flex">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Catat Transaksi
            </a>
        </div>
    </div>

    {{-- Mobile bottom navigation --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface/95 px-3 pt-1.5 pb-[max(0.5rem,env(safe-area-inset-bottom))] backdrop-blur-xl sm:hidden" aria-label="Navigasi bawah">
        <div class="mx-auto flex max-w-md items-end justify-around">
            @foreach ($navItems as $item)
                <a href="{{ $item['route'] }}" @class(['flex w-16 flex-col items-center gap-0.5 rounded-xl py-1.5 text-[10px] font-bold transition', $active === $item['key'] ? 'text-brand-ink' : 'text-muted'])>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! $item['icon'] !!}
                    </svg>
                    {{ $item['key'] === 'history' ? 'Riwayat' : ($item['key'] === 'profile' ? 'Profil' : 'Dashboard') }}
                </a>
            @endforeach
            <a href="{{ route('transactions.create') }}" class="flex w-16 flex-col items-center gap-0.5 py-1.5 text-[10px] font-bold text-brand-ink" aria-label="Catat transaksi">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-brand to-brand-strong text-white shadow-md shadow-brand/25">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </span>
                Catat
            </a>
        </div>
    </nav>
</header>

<x-command-palette />
