@extends('layouts.app')

@section('title', 'Dashboard — SakuKampus')

@section('content')
@php
    $firstName = explode(' ', trim($user->name))[0] ?: 'Mahasiswa';
    $statusBadgeClass = match ($summary['status']['tone']) {
        'safe' => 'bg-[#FEF3C7] text-[#B45309]',
        'warning' => 'bg-orange-100 text-orange-800',
        'danger' => 'bg-rose-100 text-[#BE123C]',
        default => 'bg-slate-100 text-slate-600',
    };
    $balancePrefix = $summary['balance'] < 0 ? '-Rp ' : 'Rp ';
    $balanceFormatted = $balancePrefix . number_format(abs($summary['balance']), 0, ',', '.');
    $categoryColors = ['#086E4E', '#0369A1', '#D97706', '#E11D48', '#7C3AED'];
@endphp

<x-app-navbar :user="$user" active="dashboard" />

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    {{-- Header Greeting & Quick Actions --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[26px]">
                Halo, {{ $firstName }}!
            </h1>
            <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <span>Pantau pemasukan, pengeluaran harian, dan sisa uang saku bulan {{ $summary['monthLabel'] }}.</span>

                @if ($availableMonths->count() > 1)
                    <form method="GET" action="{{ route('dashboard') }}" class="inline-flex items-center">
                        <select name="month" onchange="this.form.submit()" aria-label="Pilih bulan"
                                class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 focus:border-[#086E4E] focus:outline-none">
                            @foreach ($availableMonths as $m)
                                <option value="{{ $m['key'] }}" @selected($m['key'] === $summary['monthKey'])>
                                    {{ $m['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('transactions.create', ['type' => 'expense']) }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-[#BE123C] transition hover:bg-rose-50">
                <span>↑ Pengeluaran</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'income']) }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#086E4E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#06593F] focus:ring-4 focus:ring-[#086E4E]/20 focus:outline-none">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>+ Catat Transaksi</span>
            </a>
        </div>
    </div>

    {{-- 3 Summary KPI Cards --}}
    <section class="mt-7 grid grid-cols-1 gap-5 md:grid-cols-3" aria-label="Ringkasan keuangan bulan ini">
        {{-- Card 1: Total Pemasukan --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-600">Total Pemasukan</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#ECFDF5] text-[#059669]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                        <polyline points="17 6 23 6 23 12"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#047857] tabular-nums">
                Rp {{ number_format($summary['totalIncome'], 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs font-medium text-slate-500">
                {{ $summary['incomeCount'] }} sumber pemasukan bulan ini
            </p>
        </div>

        {{-- Card 2: Total Pengeluaran --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-600">Total Pengeluaran</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#FFF1F2] text-[#E11D48]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/>
                        <polyline points="17 18 23 18 23 12"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold tracking-tight text-[#BE123C] tabular-nums">
                Rp {{ number_format($summary['totalExpense'], 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs font-medium text-slate-500">
                {{ $summary['expenseRatio'] }}% dari total pemasukan ({{ $summary['expenseCount'] }} transaksi)
            </p>
        </div>

        {{-- Card 3: Sisa Saldo + Batas Aman Harian --}}
        <div class="rounded-2xl border border-sky-200/70 bg-gradient-to-br from-[#F0F9FF] to-[#EFF6FF] p-6 shadow-xs">
            <div class="flex items-center justify-between gap-2">
                <span class="text-sm font-semibold text-[#0369A1]">Sisa Saldo</span>
                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusBadgeClass }}">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <span>{{ $summary['status']['label'] }}</span>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold tracking-tight tabular-nums {{ $summary['balance'] < 0 ? 'text-[#BE123C]' : 'text-[#0369A1]' }}">
                {{ $balanceFormatted }}
            </p>
            <p class="mt-2 text-xs font-medium text-[#0369A1]/85">
                @if ($summary['isCurrentMonth'])
                    Tersisa untuk {{ $summary['daysRemaining'] }} hari ke depan
                    @if ($summary['dailySafeAllowance'] > 0)
                        • Batas aman <strong class="tabular-nums">Rp {{ number_format($summary['dailySafeAllowance'], 0, ',', '.') }}/hari</strong>
                    @endif
                @else
                    Ringkasan periode {{ $summary['monthLabel'] }}
                @endif
            </p>
        </div>
    </section>

    {{-- Target Anggaran Bulanan Bar --}}
    <section class="mt-5 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Target Anggaran Pengeluaran Bulanan</h2>
                @if ($summary['monthlyBudget'])
                    @php
                        $pct = min(100, (int) $summary['budgetUsedPercent']);
                        $barColor = $summary['budgetUsedPercent'] >= 100
                            ? 'bg-[#BE123C]'
                            : ($summary['budgetUsedPercent'] >= 80 ? 'bg-amber-500' : 'bg-[#086E4E]');
                    @endphp
                    <p class="mt-0.5 text-xs text-slate-500">
                        Terpakai <strong class="text-slate-800 tabular-nums">Rp {{ number_format($summary['totalExpense'], 0, ',', '.') }}</strong>
                        dari batas <strong class="text-slate-800 tabular-nums">Rp {{ number_format($summary['monthlyBudget'], 0, ',', '.') }}</strong>
                        ({{ $summary['budgetUsedPercent'] }}%)
                        @if ($summary['budgetRemaining'] >= 0)
                            • Sisa kuota belanja <strong class="text-[#047857] tabular-nums">Rp {{ number_format($summary['budgetRemaining'], 0, ',', '.') }}</strong>
                        @else
                            • Melebihi target <strong class="text-[#BE123C] tabular-nums">Rp {{ number_format(abs($summary['budgetRemaining']), 0, ',', '.') }}</strong>
                        @endif
                    </p>
                @else
                    <p class="mt-0.5 text-xs text-slate-500">
                        Belum menetapkan batas pengeluaran bulanan. Atur target agar pengeluaran lebih terkontrol.
                    </p>
                @endif
            </div>

            <a href="{{ route('profile.edit') }}#budget-setting"
               class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                {{ $summary['monthlyBudget'] ? 'Ubah Target' : 'Atur Target Anggaran' }}
            </a>
        </div>

        @if ($summary['monthlyBudget'])
            <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $pct }}%"></div>
            </div>
        @endif
    </section>

    {{-- Interactive Charts Section --}}
    <section class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12" aria-label="Analisis grafik keuangan">
        {{-- 6-Month Cashflow Bar Chart --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs lg:col-span-7">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Tren Arus Kas 6 Bulan</h2>
                    <p class="text-xs text-slate-500">Perbandingan pemasukan dan pengeluaran bulanan</p>
                </div>
                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Interaktif</span>
            </div>
            <div class="mt-4 h-60">
                <canvas id="cashflow-chart" data-chart='@json($monthlyTrend)'></canvas>
            </div>
        </div>

        {{-- Category Breakdown Doughnut Chart --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs lg:col-span-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Porsi Pengeluaran</h2>
                    <p class="text-xs text-slate-500">Kategori terbesar di {{ $summary['monthLabel'] }}</p>
                </div>
            </div>

            @if (count($summary['expenseCategories']) > 0)
                <div class="mt-4 grid grid-cols-1 items-center gap-4 sm:grid-cols-12">
                    <div class="h-44 sm:col-span-5">
                        <canvas id="category-chart" data-chart='@json($summary["expenseCategories"])'></canvas>
                    </div>
                    <ul class="space-y-2.5 sm:col-span-7">
                        @foreach ($summary['expenseCategories'] as $idx => $cat)
                            <li class="flex items-center justify-between gap-2 text-xs">
                                <div class="flex min-w-0 items-center gap-2">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $categoryColors[$idx % count($categoryColors)] }}"></span>
                                    <span class="truncate font-medium text-slate-700">{{ $cat['category'] }}</span>
                                </div>
                                <div class="shrink-0 text-right tabular-nums">
                                    <span class="font-bold text-slate-900">{{ $cat['percentage'] }}%</span>
                                    <span class="ml-1 text-[11px] text-slate-400">Rp {{ number_format($cat['amount'], 0, ',', '.') }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="flex h-48 flex-col items-center justify-center text-center">
                    <p class="text-sm font-medium text-slate-500">Belum ada pengeluaran di bulan ini</p>
                    <p class="mt-1 text-xs text-slate-400">Grafik kategori akan muncul otomatis setelah pengeluaran dicatat.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Recent Transactions Table --}}
    <section class="mt-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-bold tracking-tight text-slate-900">Daftar Transaksi Terbaru</h2>
            <div class="flex items-center gap-3 text-xs font-medium text-slate-500">
                <span>Menampilkan {{ $recentTransactions->count() }} transaksi terakhir</span>
                @if ($recentTransactions->isNotEmpty())
                    <a href="{{ route('transactions.index') }}" class="font-semibold text-[#086E4E] hover:underline">
                        Lihat semua →
                    </a>
                @endif
            </div>
        </div>

        <x-transaction-table :transactions="$recentTransactions" redirect-to="dashboard" />
    </section>
</main>

<x-app-footer />
<x-transaction-modals />
@endsection
