@extends('layouts.app')

@section('title', ($isEdit ? 'Edit Transaksi' : 'Catat Transaksi Baru') . ' — SakuKampus')

@section('content')
@php
    $selectedType = old('type', $transaction->type ?? 'income');
    $backRoute = request()->query('from') === 'history' ? route('transactions.index') : route('dashboard');
    $formAction = $isEdit ? route('transactions.update', $transaction) : route('transactions.store');
@endphp

<header class="glass border-b border-line">
    <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4 sm:px-6">
        <a href="{{ $backRoute }}" class="btn btn-ghost text-sm">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            {{ request()->query('from') === 'history' ? 'Kembali ke Riwayat' : 'Kembali ke Dashboard' }}
        </a>

        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
            <x-brand-logo size="sm" />
            <span class="text-sm font-extrabold tracking-tight text-ink">Saku<span class="text-brand-ink">Kampus</span></span>
        </a>
    </div>
</header>

<main id="main-content" class="mx-auto max-w-xl px-4 py-10 sm:py-14">
    <div class="reveal mb-6">
        <p class="eyebrow">{{ $isEdit ? 'Perbarui data' : 'Transaksi baru' }}</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
            {{ $isEdit ? 'Edit Transaksi' : 'Catat Transaksi Baru' }}
        </h1>
        <p class="mt-2 text-sm text-muted">Catat pemasukan atau pengeluaran agar sisa saldo tetap terpantau.</p>
    </div>

    <form method="POST" action="{{ $formAction }}" class="card reveal p-6 sm:p-8" style="animation-delay: 60ms">
        @csrf
        @if ($isEdit)
            @method('PUT')
            @if (request()->query('from') === 'history')
                <input type="hidden" name="redirect_to" value="history">
            @endif
        @endif

        <div class="space-y-6">
            {{-- Type selector --}}
            <div>
                <span class="mb-2 block text-sm font-bold text-ink">Jenis Transaksi</span>
                <div class="grid grid-cols-2 gap-3">
                    <label id="type-card-income" class="type-card flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-bold transition">
                        <input type="radio" name="type" value="income" class="sr-only" @checked($selectedType === 'income')>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                        Pemasukan
                    </label>
                    <label id="type-card-expense" class="type-card flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-bold transition">
                        <input type="radio" name="type" value="expense" class="sr-only" @checked($selectedType === 'expense')>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                        Pengeluaran
                    </label>
                </div>
                @error('type')
                    <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category" class="mb-1.5 block text-sm font-bold text-ink">Kategori</label>
                <input id="category" name="category" type="text" required maxlength="80"
                       value="{{ old('category', $transaction->category) }}"
                       placeholder="Contoh: Kiriman Ortu, Makan Siang, Print Tugas"
                       class="field @error('category') field-invalid @enderror">
                @error('category')
                    <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                @enderror
                <div class="mt-3 flex items-center gap-2">
                    <span class="text-[11px] font-bold text-faint uppercase">Saran cepat</span>
                    <div id="category-chips" class="flex flex-wrap gap-1.5"></div>
                </div>
            </div>

            {{-- Amount & date --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="amount" class="mb-1.5 block text-sm font-bold text-ink">Nominal</label>
                    <div class="field-group @error('amount') field-invalid @enderror">
                        <span class="field-prefix">Rp</span>
                        <input id="amount" name="amount" type="number" min="1" step="1" required
                               value="{{ old('amount', $transaction->amount) }}" placeholder="50000">
                    </div>
                    <p id="amount-preview" class="mt-1.5 text-xs font-semibold text-brand-ink"></p>
                    @error('amount')
                        <p class="mt-1 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="transaction_date" class="mb-1.5 block text-sm font-bold text-ink">Tanggal</label>
                    <input id="transaction_date" name="transaction_date" type="date" required
                           value="{{ old('transaction_date', $transaction->transaction_date?->format('Y-m-d') ?? now('Asia/Jakarta')->format('Y-m-d')) }}"
                           class="field @error('transaction_date') field-invalid @enderror">
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <button type="button" data-date-preset="today" class="chip">Hari ini</button>
                        <button type="button" data-date-preset="yesterday" class="chip">Kemarin</button>
                        <button type="button" data-date-preset="month-start" class="chip">Awal bulan</button>
                    </div>
                    @error('transaction_date')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Note --}}
            <div>
                <label for="note" class="mb-1.5 block text-sm font-bold text-ink">Catatan</label>
                <textarea id="note" name="note" rows="3" maxlength="500"
                          placeholder="Tambahkan keterangan singkat transaksi (opsional)..."
                          class="field @error('note') field-invalid @enderror">{{ old('note', $transaction->note) }}</textarea>
                @error('note')
                    <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-7 flex items-center justify-end gap-3 border-t border-line pt-6">
            <a href="{{ $backRoute }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                </svg>
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Transaksi' }}
            </button>
        </div>
    </form>
</main>
@endsection

@push('scripts')
<script>
    (() => {
        const presets = @json($categoryPresets);
        const incomeCard = document.getElementById('type-card-income');
        const expenseCard = document.getElementById('type-card-expense');
        const chipsBox = document.getElementById('category-chips');
        const categoryInput = document.getElementById('category');
        const amountInput = document.getElementById('amount');
        const amountPreview = document.getElementById('amount-preview');
        const dateInput = document.getElementById('transaction_date');

        const renderTypeUI = (type) => {
            const apply = (card, active, activeClass) => {
                card.className = `type-card flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-bold transition ${active ? activeClass : 'border-line bg-surface text-muted hover:border-brand hover:text-ink'}`;
            };
            apply(incomeCard, type === 'income', 'border-success bg-success-soft text-success');
            apply(expenseCard, type === 'expense', 'border-danger bg-danger-soft text-danger');

            chipsBox.replaceChildren();
            (presets[type] || []).forEach((label) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'chip';
                button.textContent = label;
                button.addEventListener('click', () => {
                    categoryInput.value = label;
                    categoryInput.focus();
                });
                chipsBox.appendChild(button);
            });
        };

        const renderAmount = () => {
            const value = Number.parseInt(amountInput.value || '0', 10);
            amountPreview.textContent = value > 0 ? `Terbaca: Rp ${value.toLocaleString('id-ID')}` : '';
        };

        document.querySelectorAll('input[name="type"]').forEach((radio) => {
            radio.addEventListener('change', (event) => renderTypeUI(event.target.value));
        });

        amountInput.addEventListener('input', renderAmount);

        document.querySelectorAll('[data-date-preset]').forEach((button) => {
            button.addEventListener('click', () => {
                const today = new Date();
                const offset = { today: 0, yesterday: 1, 'month-start': today.getDate() - 1 }[button.dataset.datePreset] ?? 0;
                const selected = new Date(today);
                selected.setDate(today.getDate() - offset);
                const localDate = new Date(selected.getTime() - selected.getTimezoneOffset() * 60000);
                dateInput.value = localDate.toISOString().slice(0, 10);
            });
        });

        renderTypeUI(document.querySelector('input[name="type"]:checked')?.value || 'income');
        renderAmount();
    })();
</script>
@endpush
