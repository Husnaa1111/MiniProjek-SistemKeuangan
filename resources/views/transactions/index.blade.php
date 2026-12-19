@extends('layouts.app')

@section('title', 'Riwayat Transaksi — SakuKampus')

@section('content')
<x-app-navbar :user="$user" active="history" />

<main id="main-content" class="mx-auto max-w-6xl px-4 pt-8 pb-28 sm:px-6 lg:px-8">
    <div class="reveal flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Arsip keuangan</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Riwayat Transaksi</h1>
            <p class="mt-2 max-w-xl text-sm text-muted">
                Cari, saring berdasarkan bulan, jenis, atau kategori, lalu ekspor catatan keuanganmu.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('transactions.export', request()->query()) }}" class="btn btn-secondary">
                <svg class="h-4 w-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Export CSV
            </a>
            <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Catat Transaksi
            </a>
        </div>
    </div>

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('transactions.index') }}" class="card reveal mt-6 p-4 sm:p-5" style="animation-delay: 60ms">
        <div class="mb-3 flex items-center gap-2">
            <svg class="h-4 w-4 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
            </svg>
            <span class="text-xs font-extrabold tracking-wide text-ink uppercase">Filter data</span>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-3">
                <label for="search" class="sr-only">Cari transaksi</label>
                <input id="search" name="search" type="search" value="{{ $filters['search'] }}"
                       placeholder="Cari kategori atau catatan..."
                       class="field">
            </div>

            <div class="lg:col-span-2">
                <label for="type" class="sr-only">Jenis transaksi</label>
                <select id="type" name="type" class="field">
                    <option value="all" @selected($filters['type'] === 'all')>Semua Jenis</option>
                    <option value="income" @selected($filters['type'] === 'income')>↓ Pemasukan</option>
                    <option value="expense" @selected($filters['type'] === 'expense')>↑ Pengeluaran</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="category-filter" class="sr-only">Kategori</label>
                <select id="category-filter" name="category" class="field">
                    <option value="all" @selected($filters['category'] === 'all')>Semua Kategori</option>
                    @foreach ($availableCategories as $category)
                        <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="month" class="sr-only">Bulan</label>
                <select id="month" name="month" class="field">
                    <option value="all" @selected($filters['month'] === 'all')>Semua Bulan</option>
                    @foreach ($availableMonths as $monthOption)
                        <option value="{{ $monthOption['key'] }}" @selected($filters['month'] === $monthOption['key'])>
                            {{ $monthOption['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="sort" class="sr-only">Urutkan</label>
                <select id="sort" name="sort" class="field">
                    <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                    <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                    <option value="highest" @selected($filters['sort'] === 'highest')>Nominal Terbesar</option>
                    <option value="lowest" @selected($filters['sort'] === 'lowest')>Nominal Terkecil</option>
                </select>
            </div>

            <div class="lg:col-span-1">
                <button type="submit" class="btn btn-primary w-full">Filter</button>
            </div>
        </div>

        @if ($filters['search'] !== '' || $filters['type'] !== 'all' || $filters['month'] !== 'all' || $filters['category'] !== 'all' || $filters['sort'] !== 'latest')
            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-line pt-3 text-xs">
                <span class="inline-flex items-center gap-2 text-muted">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand"></span>
                    Filter aktif diterapkan ({{ $filteredStats['count'] }} transaksi cocok)
                </span>
                <a href="{{ route('transactions.index') }}" class="font-bold text-brand-ink hover:underline">Reset semua filter</a>
            </div>
        @endif
    </form>

    {{-- Filtered stats --}}
    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="card flex items-center justify-between gap-3 p-4">
            <span class="text-xs font-semibold text-muted">Pemasukan (Hasil Filter)</span>
            <span class="text-sm font-extrabold text-success tabular-nums">+{{ 'Rp ' . number_format($filteredStats['income'], 0, ',', '.') }}</span>
        </div>
        <div class="card flex items-center justify-between gap-3 p-4">
            <span class="text-xs font-semibold text-muted">Pengeluaran (Hasil Filter)</span>
            <span class="text-sm font-extrabold text-danger tabular-nums">-{{ 'Rp ' . number_format($filteredStats['expense'], 0, ',', '.') }}</span>
        </div>
        @php $net = $filteredStats['net']; @endphp
        <div class="card flex items-center justify-between gap-3 p-4">
            <span class="text-xs font-semibold text-muted">Total Data ({{ $filteredStats['count'] }} transaksi)</span>
            <span class="text-sm font-extrabold tabular-nums {{ $net < 0 ? 'text-danger' : 'text-info' }}">
                {{ $net < 0 ? '-' : '' }}{{ 'Rp ' . number_format(abs($net), 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- Table --}}
    <section class="mt-5" aria-label="Daftar transaksi">
        <x-transaction-table :transactions="$transactions" redirect-to="history" />
    </section>

    @if ($transactions->hasPages())
        <div class="pagination mt-5 flex justify-center">
            {{ $transactions->links() }}
        </div>
    @endif
</main>

<x-app-footer />
<x-transaction-modals />
@endsection
