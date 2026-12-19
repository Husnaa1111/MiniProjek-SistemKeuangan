{{-- Global command palette — opened with Ctrl/Cmd + K --}}
<div id="command-palette" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-label="Palet perintah" aria-hidden="true">
    <div class="modal-panel card w-full max-w-lg overflow-hidden">
        <div class="flex items-center gap-3 border-b border-line px-4 py-3.5">
            <svg class="h-5 w-5 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/><line x1="20" y1="20" x2="16.5" y2="16.5"/>
            </svg>
            <input id="command-search" type="text" autocomplete="off" placeholder="Cari halaman atau aksi cepat..."
                   class="w-full bg-transparent text-sm text-ink outline-none placeholder:text-faint" aria-label="Cari perintah">
            <kbd class="rounded-md border border-line bg-surface-soft px-1.5 py-0.5 text-[10px] font-bold text-muted">ESC</kbd>
        </div>

        <div class="max-h-80 overflow-y-auto p-2">
            <p class="px-3 py-2 text-[10px] font-extrabold uppercase tracking-[0.16em] text-faint">Navigasi cepat</p>

            <a href="{{ route('dashboard') }}" data-command-item data-command-label="Dashboard" data-command-keywords="beranda ringkasan saldo"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink transition">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand-ink">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                </span>
                <span>Dashboard</span>
                <span class="ml-auto text-[10px] text-faint">D</span>
            </a>

            <a href="{{ route('transactions.index') }}" data-command-item data-command-label="Riwayat Transaksi" data-command-keywords="history filter export csv"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink transition">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-info-soft text-info">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                </span>
                <span>Riwayat Transaksi</span>
            </a>

            <a href="{{ route('transactions.create', ['type' => 'income']) }}" data-command-item data-command-label="Catat Pemasukan" data-command-keywords="tambah income uang masuk"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink transition">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-success-soft text-success">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                </span>
                <span>Catat Pemasukan</span>
            </a>

            <a href="{{ route('transactions.create', ['type' => 'expense']) }}" data-command-item data-command-label="Catat Pengeluaran" data-command-keywords="tambah expense uang keluar belanja"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink transition">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-danger-soft text-danger">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                </span>
                <span>Catat Pengeluaran</span>
            </a>

            <a href="{{ route('profile.edit') }}" data-command-item data-command-label="Profil & Anggaran" data-command-keywords="pengaturan budget password akun"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink transition">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-warning-soft text-warning">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/></svg>
                </span>
                <span>Profil & Anggaran</span>
            </a>

            <a href="{{ route('home') }}" data-command-item data-command-label="Halaman Beranda" data-command-keywords="landing home"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink transition">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-surface-soft text-muted">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l9-7 9 7v10a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1z"/></svg>
                </span>
                <span>Halaman Beranda</span>
            </a>
        </div>

        <div class="flex items-center gap-2 border-t border-line px-4 py-2.5 text-[11px] text-muted">
            <kbd class="rounded border border-line px-1 font-bold">↑</kbd>
            <kbd class="rounded border border-line px-1 font-bold">↓</kbd>
            <span>untuk navigasi</span>
            <kbd class="ml-auto rounded border border-line px-1.5 font-bold">⌘ K</kbd>
            <span>buka kapan saja</span>
        </div>
    </div>
</div>
