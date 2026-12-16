@extends('layouts.app')

@section('title', ($isEdit ? 'Edit Transaksi' : 'Catat Transaksi Baru') . ' — SakuKampus')

@section('content')
@php
    $selectedType = old('type', $transaction->type ?? 'income');
    $backRoute = request()->query('from') === 'history' ? route('transactions.index') : route('dashboard');
    $formAction = $isEdit ? route('transactions.update', $transaction) : route('transactions.store');
@endphp

<header class="border-b border-slate-200/80 bg-white">
    <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4 sm:px-6">
        <a href="{{ $backRoute }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-slate-900">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            <span>{{ request()->query('from') === 'history' ? 'Kembali ke Riwayat' : 'Kembali ke Dashboard' }}</span>
        </a>

        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
            <x-brand-logo />
            <span class="text-base font-bold tracking-tight text-slate-900">SakuKampus</span>
        </a>
    </div>
</header>

<main class="mx-auto max-w-xl px-4 py-10 sm:py-12">
    <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs sm:p-8">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                {{ $isEdit ? 'Edit Transaksi' : 'Catat Transaksi Baru' }}
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Catat pemasukan atau pengeluaran agar sisa saldo tetap terpantau.
            </p>
        </div>

        <form method="POST" action="{{ $formAction }}" class="mt-6 space-y-5 border-t border-slate-100 pt-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
                @if (request()->query('from') === 'history')
                    <input type="hidden" name="redirect_to" value="history">
                @endif
            @endif

            {{-- Jenis Transaksi Segmented Selector --}}
            <div>
                <span class="block text-sm font-semibold text-slate-800">Jenis Transaksi</span>
                <div class="mt-2 grid grid-cols-2 gap-3">
                    <label id="type-card-income"
                           class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold transition">
                        <input type="radio" name="type" value="income" class="sr-only" @checked($selectedType === 'income')>
                        <span>↓</span>
                        <span>Pemasukan</span>
                    </label>

                    <label id="type-card-expense"
                           class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold transition">
                        <input type="radio" name="type" value="expense" class="sr-only" @checked($selectedType === 'expense')>
                        <span>↑</span>
                        <span>Pengeluaran</span>
                    </label>
                </div>
                @error('type')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori + Quick Chips --}}
            <div>
                <label for="category" class="block text-sm font-semibold text-slate-800">Kategori</label>
                <input id="category" name="category" type="text" required maxlength="80"
                       value="{{ old('category', $transaction->category) }}"
                       placeholder="Contoh: Kiriman Ortu, Makan Siang, Print Tugas"
                       class="mt-1.5 block w-full rounded-xl border {{ $errors->has('category') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-[#086E4E] focus:ring-[#086E4E]/15' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-4 focus:outline-none">
                @error('category')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror

                <div id="category-chips" class="mt-2.5 flex flex-wrap gap-1.5"></div>
            </div>

            {{-- Nominal & Tanggal --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="amount" class="block text-sm font-semibold text-slate-800">Nominal</label>
                    <div class="mt-1.5 flex overflow-hidden rounded-xl border {{ $errors->has('amount') ? 'border-rose-400 focus-within:border-rose-500 focus-within:ring-rose-500/20' : 'border-slate-200 focus-within:border-[#086E4E] focus-within:ring-[#086E4E]/15' }} bg-white focus-within:ring-4">
                        <span class="flex items-center border-r border-slate-200 bg-slate-50 px-3.5 text-sm font-semibold text-slate-600">Rp</span>
                        <input id="amount" name="amount" type="number" min="1" step="1" required
                               value="{{ old('amount', $transaction->amount) }}"
                               placeholder="50000"
                               class="block w-full bg-white px-3 py-2.5 text-sm font-medium text-slate-900 tabular-nums placeholder:text-slate-400 focus:outline-none">
                    </div>
                    <p id="amount-preview" class="mt-1 text-xs text-slate-400"></p>
                    @error('amount')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="transaction_date" class="block text-sm font-semibold text-slate-800">Tanggal</label>
                    <input id="transaction_date" name="transaction_date" type="date" required
                           value="{{ old('transaction_date', $transaction->transaction_date?->format('Y-m-d') ?? now('Asia/Jakarta')->format('Y-m-d')) }}"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('transaction_date') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-[#086E4E] focus:ring-[#086E4E]/15' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:ring-4 focus:outline-none">
                    @error('transaction_date')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Catatan --}}
            <div>
                <label for="note" class="block text-sm font-semibold text-slate-800">Catatan</label>
                <textarea id="note" name="note" rows="3" maxlength="500"
                          placeholder="Tambahkan keterangan singkat transaksi (opsional)..."
                          class="mt-1.5 block w-full rounded-xl border {{ $errors->has('note') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-[#086E4E] focus:ring-[#086E4E]/15' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-4 focus:outline-none">{{ old('note', $transaction->note) }}</textarea>
                @error('note')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ $backRoute }}"
                   class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-[#086E4E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#06593F] focus:ring-4 focus:ring-[#086E4E]/20 focus:outline-none">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Transaksi' }}
                </button>
            </div>
        </form>
    </div>
</main>
@endsection

@push('scripts')
<script>
    (() => {
        const presets = @json($categoryPresets);
        const radios = document.querySelectorAll('input[name="type"]');
        const incomeCard = document.getElementById('type-card-income');
        const expenseCard = document.getElementById('type-card-expense');
        const chipsBox = document.getElementById('category-chips');
        const categoryInput = document.getElementById('category');
        const amountInput = document.getElementById('amount');
        const amountPreview = document.getElementById('amount-preview');

        const activeIncome = 'border-[#086E4E] bg-[#ECFDF5] text-[#047857]';
        const activeExpense = 'border-[#BE123C] bg-[#FFF1F2] text-[#BE123C]';
        const inactive = 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50';

        const renderTypeUI = (type) => {
            incomeCard.className = `flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold transition ${type === 'income' ? activeIncome : inactive}`;
            expenseCard.className = `flex cursor-pointer items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold transition ${type === 'expense' ? activeExpense : inactive}`;

            const list = presets[type] || [];
            chipsBox.innerHTML = '';
            list.forEach((label) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = label;
                btn.className = 'rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-600 transition hover:border-[#086E4E] hover:bg-[#ECFDF5] hover:text-[#047857]';
                btn.addEventListener('click', () => {
                    categoryInput.value = label;
                    categoryInput.focus();
                });
                chipsBox.appendChild(btn);
            });
        };

        const updateAmountPreview = () => {
            const val = parseInt(amountInput.value || '0', 10);
            if (!val || val <= 0) {
                amountPreview.textContent = '';
                return;
            }
            amountPreview.textContent = 'Terbaca: Rp ' + val.toLocaleString('id-ID');
        };

        radios.forEach((radio) => {
            radio.addEventListener('change', (e) => renderTypeUI(e.target.value));
        });

        amountInput?.addEventListener('input', updateAmountPreview);

        const checked = document.querySelector('input[name="type"]:checked');
        renderTypeUI(checked ? checked.value : 'income');
        updateAmountPreview();
    })();
</script>
@endpush
