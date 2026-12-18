{{-- Detail transaction modal --}}
<div id="detail-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title" aria-hidden="true">
    <div class="modal-panel card w-full max-w-md overflow-hidden">
        <div class="flex items-start justify-between gap-4 border-b border-line px-6 py-5">
            <div class="min-w-0">
                <p class="eyebrow">Detail transaksi</p>
                <h3 id="detail-modal-title" class="mt-1 truncate text-lg font-extrabold text-ink"><span id="detail-category">-</span></h3>
            </div>
            <button type="button" data-close-modal class="btn btn-ghost h-8 w-8 p-0" aria-label="Tutup detail">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <div class="px-6 py-5">
            <div class="card-soft flex flex-wrap items-center justify-between gap-3 p-4">
                <span id="detail-type-badge" class="badge badge-neutral">-</span>
                <span id="detail-amount" class="text-2xl font-extrabold tabular-nums text-ink">-</span>
            </div>

            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between gap-4 border-b border-line pb-3">
                    <dt class="text-muted">Tanggal transaksi</dt>
                    <dd id="detail-date" class="text-right font-bold text-ink">-</dd>
                </div>
                <div class="border-b border-line pb-3">
                    <dt class="text-muted">Catatan</dt>
                    <dd id="detail-note" class="mt-1 leading-relaxed text-ink">-</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted">Dicatat pada</dt>
                    <dd id="detail-created" class="text-right text-xs font-semibold text-muted">-</dd>
                </div>
            </dl>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" data-close-modal class="btn btn-secondary">Tutup</button>
                <a id="detail-edit-link" href="#" class="btn btn-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/>
                    </svg>
                    Edit Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Delete confirmation modal --}}
<div id="delete-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title" aria-hidden="true">
    <div class="modal-panel card w-full max-w-sm p-6">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-danger-soft text-danger">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
            </svg>
        </span>
        <h3 id="delete-modal-title" class="mt-4 text-lg font-extrabold text-ink">Hapus transaksi ini?</h3>
        <p class="mt-1.5 text-sm leading-relaxed text-muted">
            Transaksi <span id="delete-summary" class="font-bold text-ink"></span> akan dihapus permanen dan saldo bulan ini dihitung ulang.
        </p>

        <form id="delete-modal-form" method="POST" action="#" data-loading-text="Menghapus..." class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" data-close-modal class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </form>
    </div>
</div>
