<footer class="mt-14 border-t border-slate-200/80 bg-white/80">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-6 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
        <div class="flex items-center gap-2">
            <x-brand-logo size="sm" />
            <span class="font-semibold text-slate-700">SakuKampus</span>
            <span>• Kelola Uang Saku Kuliah</span>
        </div>
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('home') }}" class="hover:text-slate-800">Beranda</a>
            <a href="{{ route('dashboard') }}" class="hover:text-slate-800">Dashboard</a>
            <a href="{{ route('transactions.index') }}" class="hover:text-slate-800">Riwayat</a>
            <a href="{{ route('profile.edit') }}" class="hover:text-slate-800">Profil</a>
            <span class="text-slate-400">Laravel • Supabase • Vercel</span>
        </div>
    </div>
</footer>
