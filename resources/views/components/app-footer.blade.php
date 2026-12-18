<footer class="mt-10 border-t border-line">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-5 px-4 py-8 sm:flex-row sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <x-brand-logo variant="soft" size="sm" />
            <div>
                <p class="text-sm font-extrabold text-ink">Saku<span class="text-brand-ink">Kampus</span></p>
                <p class="text-[11px] text-muted">Kelola Uang Saku Kuliah</p>
            </div>
        </div>

        <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs font-semibold text-muted" aria-label="Tautan footer">
            <a href="{{ route('home') }}" class="transition hover:text-brand-ink">Beranda</a>
            <a href="{{ route('dashboard') }}" class="transition hover:text-brand-ink">Dashboard</a>
            <a href="{{ route('transactions.index') }}" class="transition hover:text-brand-ink">Riwayat</a>
            <a href="{{ route('profile.edit') }}" class="transition hover:text-brand-ink">Profil</a>
        </nav>

        <p class="text-center text-[11px] text-faint">
            © {{ date('Y') }} SakuKampus • Laravel · Supabase · Vercel
        </p>
    </div>
</footer>
