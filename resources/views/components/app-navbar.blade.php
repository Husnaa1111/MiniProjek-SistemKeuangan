@props(['user', 'active' => 'dashboard'])

<header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-6 sm:gap-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <x-brand-logo />
                <span class="text-lg font-bold tracking-tight text-slate-900">SakuKampus</span>
            </a>

            <nav class="hidden items-center gap-1.5 sm:flex" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}"
                   class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $active === 'dashboard' ? 'bg-[#ECFDF5] font-semibold text-[#047857]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Dashboard
                </a>
                <a href="{{ route('transactions.index') }}"
                   class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $active === 'history' ? 'bg-[#ECFDF5] font-semibold text-[#047857]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Riwayat Transaksi
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="rounded-lg px-3.5 py-2 text-sm font-medium transition-colors {{ $active === 'profile' ? 'bg-[#ECFDF5] font-semibold text-[#047857]' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Profil & Anggaran
                </a>
            </nav>
        </div>

        <div class="flex items-center gap-3">
            <div class="relative">
                <button id="user-menu-btn" type="button"
                        class="hidden items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100 md:inline-flex">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#086E4E] text-xs font-bold text-white">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                    <span>{{ $user->name }}</span>
                    <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div id="user-menu-panel" class="absolute right-0 mt-2 hidden w-56 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                    <div class="border-b border-slate-100 px-3 py-2">
                        <p class="truncate text-xs font-bold text-slate-900">{{ $user->name }}</p>
                        <p class="truncate text-[11px] text-slate-500">{{ $user->email }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="mt-1 block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                        Profil & Target Anggaran
                    </a>
                    <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                        Halaman Beranda
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-100 pt-1">
                        @csrf
                        <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-xs font-semibold text-[#BE123C] hover:bg-rose-50">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="md:hidden">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Mobile navigation bar --}}
    <div class="flex items-center gap-1.5 border-t border-slate-100 px-4 py-2 sm:hidden">
        <a href="{{ route('dashboard') }}"
           class="flex-1 rounded-lg py-1.5 text-center text-xs font-semibold {{ $active === 'dashboard' ? 'bg-[#ECFDF5] text-[#047857]' : 'text-slate-600' }}">
            Dashboard
        </a>
        <a href="{{ route('transactions.index') }}"
           class="flex-1 rounded-lg py-1.5 text-center text-xs font-semibold {{ $active === 'history' ? 'bg-[#ECFDF5] text-[#047857]' : 'text-slate-600' }}">
            Riwayat
        </a>
        <a href="{{ route('profile.edit') }}"
           class="flex-1 rounded-lg py-1.5 text-center text-xs font-semibold {{ $active === 'profile' ? 'bg-[#ECFDF5] text-[#047857]' : 'text-slate-600' }}">
            Profil
        </a>
    </div>
</header>
