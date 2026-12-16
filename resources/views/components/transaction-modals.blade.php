{{-- Detail Transaction Modal --}}
<div id="detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Detail Transaksi</span>
                <h3 id="detail-modal-title" class="mt-0.5 text-lg font-bold text-slate-900"><span id="detail-category">-</span></h3>
            </div>
            <button type="button" data-close-detail class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <div class="mt-5 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
            <div class="flex items-center justify-between gap-2">
                <span id="detail-type-badge" class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold">-</span>
                <span id="detail-amount" class="text-2xl font-bold tabular-nums">-</span>
            </div>
        </div>

        <dl class="mt-5 space-y-3 text-sm">
            <div class="flex justify-between gap-4 border-b border-slate-100 pb-2.5">
                <dt class="text-slate-500">Tanggal Transaksi</dt>
                <dd id="detail-date" class="font-medium text-slate-900 text-right">-</dd>
            </div>
            <div class="border-b border-slate-100 pb-2.5">
                <dt class="text-slate-500">Catatan</dt>
                <dd id="detail-note" class="mt-1 text-slate-800">-</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">Dicatat pada</dt>
                <dd id="detail-created" class="text-xs font-medium text-slate-600">-</dd>
            </div>
        </dl>

        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button type="button" data-close-detail class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Tutup
            </button>
            <a id="detail-edit-link" href="#" class="rounded-xl bg-[#086E4E] px-4 py-2 text-sm font-semibold text-white hover:bg-[#06593F]">
                Edit Transaksi
            </a>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
    <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-[#BE123C]">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
            </svg>
        </div>
        <h3 id="delete-modal-title" class="mt-4 text-base font-bold text-slate-900">Hapus transaksi ini?</h3>
        <p class="mt-1.5 text-sm text-slate-500">
            Transaksi <span id="delete-summary" class="font-semibold text-slate-800"></span> akan dihapus permanen dan saldo bulan ini akan dihitung ulang.
        </p>

        <form id="delete-modal-form" method="POST" action="#" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" data-close-delete class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </button>
            <button type="submit" class="rounded-xl bg-[#BE123C] px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>
