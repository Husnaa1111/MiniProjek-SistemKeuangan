@extends('layouts.app')

@section('title', 'Riwayat Transaksi — SakuKampus')

@section('content')
<x-app-navbar :user="$user" active="history" />

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Riwayat Transaksi</h1>
            <p class="mt-1 text-sm text-slate-500">
                Cari, saring berdasarkan bulan, jenis, atau kategori, lalu ekspor catatan keuanganmu.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('transactions.export', request()->query()) }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Export CSV</span>
            </a>

            <a href="{{ route('transactions.create') }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-[#086E4E] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#06593F]">
                <span>+ Catat Transaksi</span>
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('transactions.index') }}"
          class="mt-6 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-3">
                <label for="search" class="sr-only">Cari transaksi</label>
                <input id="search" name="search" type="text" value="{{ $filters['search'] }}"
                       placeholder="Cari kategori atau catatan..."
                       class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
            </div>

            <div class="lg:col-span-2">
                <label for="type" class="sr-only">Jenis Transaksi</label>
                <select id="type" name="type"
                        class="block w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                    <option value="all" @selected($filters['type'] === 'all')>Semua Jenis</option>
                    <option value="income" @selected($filters['type'] === 'income')>↓ Pemasukan</option>
                    <option value="expense" @selected($filters['type'] === 'expense')>↑ Pengeluaran</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="category-filter" class="sr-only">Kategori</label>
                <select id="category-filter" name="category"
                        class="block w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                    <option value="all" @selected($filters['category'] === 'all')>Semua Kategori</option>
                    @foreach ($availableCategories as $cat)
                        <option value="{{ $cat }}" @selected($filters['category'] === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="month" class="sr-only">Bulan</label>
                <select id="month" name="month"
                        class="block w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                    <option value="all" @selected($filters['month'] === 'all')>Semua Bulan</option>
                    @foreach ($availableMonths as $m)
                        <option value="{{ $m['key'] }}" @selected($filters['month'] === $m['key'])>
                            {{ $m['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="sort" class="sr-only">Urutkan</label>
                <select id="sort" name="sort"
                        class="block w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                    <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                    <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                    <option value="highest" @selected($filters['sort'] === 'highest')>Nominal Terbesar</option>
                    <option value="lowest" @selected($filters['sort'] === 'lowest')>Nominal Terkecil</option>
                </select>
            </div>

            <div class="flex items-center gap-1.5 lg:col-span-1">
                <button type="submit"
                        class="w-full rounded-xl bg-slate-900 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Filter
                </button>
            </div>
        </div>

        @if ($filters['search'] !== '' || $filters['type'] !== 'all' || $filters['month'] !== 'all' || $filters['category'] !== 'all' || $filters['sort'] !== 'latest')
            <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2.5 text-xs">
                <span class="text-slate-500">Filter aktif diterapkan ({{ $filteredStats['count'] }} transaksi cocok)</span>
                <a href="{{ route('transactions.index') }}" class="font-semibold text-[#086E4E] hover:underline">
                    Reset semua filter
                </a>
            </div>
        @endif
    </form>

    {{-- Filtered Stats Strip --}}
    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3">
            <span class="text-xs font-medium text-slate-500">Pemasukan (Hasil Filter)</span>
            <span class="text-sm font-bold text-[#047857] tabular-nums">+Rp {{ number_format($filteredStats['income'], 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3">
            <span class="text-xs font-medium text-slate-500">Pengeluaran (Hasil Filter)</span>
            <span class="text-sm font-bold text-[#BE123C] tabular-nums">-Rp {{ number_format($filteredStats['expense'], 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3">
            <span class="text-xs font-medium text-slate-500">Total Data ({{ $filteredStats['count'] }} transaksi)</span>
            @php $net = $filteredStats['net']; @endphp
            <span class="text-sm font-bold tabular-nums {{ $net < 0 ? 'text-[#BE123C]' : 'text-[#0369A1]' }}">
                {{ $net < 0 ? '-Rp ' : 'Rp ' }}{{ number_format(abs($net), 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- Table --}}
    <div class="mt-5">
        <x-transaction-table :transactions="$transactions" redirect-to="history" />
    </div>

    @if ($transactions->hasPages())
        <div class="mt-5">
            {{ $transactions->links() }}
        </div>
    @endif
</main>

<x-app-footer />
<x-transaction-modals />
@endsection
