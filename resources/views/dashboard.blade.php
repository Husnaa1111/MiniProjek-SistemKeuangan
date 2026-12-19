@extends('layouts.app')

@section('title', 'Dashboard — SakuKampus')

@section('content')
@php
    $firstName = explode(' ', trim($user->name))[0] ?: 'Mahasiswa';
    $statusBadgeClass = match ($summary['status']['tone']) {
        'safe' => 'badge badge-success',
        'warning' => 'badge badge-warning',
        'danger' => 'badge badge-danger',
        default => 'badge badge-neutral',
    };
    $balancePrefix = $summary['balance'] < 0 ? '-Rp ' : 'Rp ';
    $balanceFormatted = $balancePrefix . number_format(abs($summary['balance']), 0, ',', '.');
    $categoryColors = ['var(--app-success)', 'var(--app-info)', 'var(--app-warning)', 'var(--app-danger)', 'var(--app-brand)'];
    $insightTones = [
        'success' => ['class' => 'bg-success-soft text-success', 'icon' => '<path d="M20 6L9 17l-5-5"/>'],
        'warning' => ['class' => 'bg-warning-soft text-warning', 'icon' => '<path d="M12 9v4m0 4h.01"/><path d="M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>'],
        'danger' => ['class' => 'bg-danger-soft text-danger', 'icon' => '<circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>'],
        'info' => ['class' => 'bg-info-soft text-info', 'icon' => '<circle cx="12" cy="12" r="9"/><line x1="12" y1="11" x2="12" y2="16"/><line x1="12" y1="8" x2="12.01" y2="8"/>'],
        'neutral' => ['class' => 'bg-brand-soft text-brand-ink', 'icon' => '<path d="M12 3l2.4 6.6L21 12l-6.6 2.4L12 21l-2.4-6.6L3 12l6.6-2.4z"/>'],
    ];
@endphp

<x-app-navbar :user="$user" active="dashboard" />

<main id="main-content" class="mx-auto max-w-6xl px-4 pt-8 pb-28 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="reveal flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="eyebrow">Ringkasan keuangan</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Halo, <span class="bg-gradient-to-r from-brand-ink to-info bg-clip-text text-transparent">{{ $firstName }}</span>!
            </h1>
            <div class="mt-2 flex flex-wrap items-center gap-2.5 text-sm text-muted">
                <span>Pantau pemasukan, pengeluaran harian, dan sisa uang saku bulan {{ $summary['monthLabel'] }}.</span>

                @if ($availableMonths->count() > 1)
                    <form method="GET" action="{{ route('dashboard') }}" class="inline-flex items-center">
                        <label for="dashboard-month" class="sr-only">Pilih bulan</label>
                        <select id="dashboard-month" name="month" onchange="this.form.submit()"
                                class="chip cursor-pointer bg-surface font-semibold text-ink">
                            @foreach ($availableMonths as $monthOption)
                                <option value="{{ $monthOption['key'] }}" @selected($monthOption['key'] === $summary['monthKey'])>
                                    {{ $monthOption['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="btn btn-secondary">
                <svg class="h-4 w-4 text-danger" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Pengeluaran
            </a>
            <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="btn btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Catat Transaksi
            </a>
        </div>
    </div>

    {{-- KPI Cards --}}
    <section class="reveal mt-7 grid grid-cols-1 gap-4 md:grid-cols-3" style="animation-delay: 60ms" aria-label="Ringkasan keuangan bulan ini">
        <div class="card card-interactive relative overflow-hidden p-5 sm:p-6">
            <div class="absolute top-0 right-0 h-24 w-24 rounded-full bg-success-soft/60 blur-2xl"></div>
            <div class="relative flex items-center justify-between gap-3">
                <span class="text-xs font-bold tracking-wide text-muted uppercase">Total Pemasukan</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-success-soft text-success">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-[26px] font-extrabold tracking-tight text-success tabular-nums sm:text-3xl"
               data-count="{{ $summary['totalIncome'] }}" data-count-prefix="Rp ">{{ 'Rp ' . number_format($summary['totalIncome'], 0, ',', '.') }}</p>
            <p class="relative mt-1.5 text-xs font-medium text-muted">{{ $summary['incomeCount'] }} sumber pemasukan bulan ini</p>
        </div>

        <div class="card card-interactive relative overflow-hidden p-5 sm:p-6">
            <div class="absolute top-0 right-0 h-24 w-24 rounded-full bg-danger-soft/60 blur-2xl"></div>
            <div class="relative flex items-center justify-between gap-3">
                <span class="text-xs font-bold tracking-wide text-muted uppercase">Total Pengeluaran</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-danger-soft text-danger">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/>
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-[26px] font-extrabold tracking-tight text-danger tabular-nums sm:text-3xl"
               data-count="{{ $summary['totalExpense'] }}" data-count-prefix="Rp ">{{ 'Rp ' . number_format($summary['totalExpense'], 0, ',', '.') }}</p>
            <p class="relative mt-1.5 text-xs font-medium text-muted">
                {{ $summary['expenseRatio'] }}% dari total pemasukan ({{ $summary['expenseCount'] }} transaksi)
            </p>
        </div>

        <div class="card card-interactive relative overflow-hidden border-info/20 bg-gradient-to-br from-info-soft to-surface p-5 sm:p-6">
            <div class="relative flex items-center justify-between gap-2">
                <span class="text-xs font-bold tracking-wide text-info uppercase">Sisa Saldo</span>
                <span class="{{ $statusBadgeClass }}">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>
                    </svg>
                    {{ $summary['status']['label'] }}
                </span>
            </div>
            <p class="relative mt-4 text-[26px] font-extrabold tracking-tight tabular-nums sm:text-3xl {{ $summary['balance'] < 0 ? 'text-danger' : 'text-info' }}"
               data-count="{{ $summary['balance'] }}" data-count-prefix="{{ $balancePrefix }}">{{ $balanceFormatted }}</p>
            <p class="relative mt-1.5 text-xs font-medium text-info">
                @if ($summary['isCurrentMonth'])
                    Tersisa untuk {{ $summary['daysRemaining'] }} hari ke depan
                    @if ($summary['dailySafeAllowance'] > 0)
                        • Batas aman <strong class="tabular-nums">{{ 'Rp ' . number_format($summary['dailySafeAllowance'], 0, ',', '.') }}/hari</strong>
                    @endif
                @else
                    Ringkasan periode {{ $summary['monthLabel'] }}
                @endif
            </p>
        </div>
    </section>

    {{-- Smart insights --}}
    <section class="reveal card mt-5 overflow-hidden" style="animation-delay: 100ms" aria-label="Insight cerdas">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-3.5 sm:px-6">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand-ink">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l2.4 6.6L21 12l-6.6 2.4L12 21l-2.4-6.6L3 12l6.6-2.4z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="section-title">Insight Cerdas</h2>
                    <p class="text-[11px] text-muted">Saran otomatis berdasarkan transaksi bulan ini</p>
                </div>
            </div>
            <span class="chip"><span class="h-1.5 w-1.5 rounded-full bg-success"></span> Diperbarui otomatis</span>
        </div>
        <div class="grid grid-cols-1 divide-y divide-line md:grid-cols-3 md:divide-x md:divide-y-0">
            @foreach ($insights as $insight)
                @php $tone = $insightTones[$insight['tone']] ?? $insightTones['neutral']; @endphp
                <div class="flex gap-3 px-5 py-4 sm:px-6">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $tone['class'] }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            {!! $tone['icon'] !!}
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-ink">{{ $insight['label'] }}</p>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ $insight['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Budget progress --}}
    <section class="reveal card mt-5 p-5 sm:p-6" style="animation-delay: 140ms">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="min-w-0 flex-1">
                <h2 class="section-title">Target Anggaran Pengeluaran Bulanan</h2>
                @if ($summary['monthlyBudget'])
                    @php
                        $budgetPercent = min(100, (int) $summary['budgetUsedPercent']);
                        $barTone = $summary['budgetUsedPercent'] >= 100 ? 'danger' : ($summary['budgetUsedPercent'] >= 80 ? 'warning' : 'brand');
                    @endphp
                    <p class="mt-1.5 text-xs leading-relaxed text-muted">
                        Terpakai <strong class="font-bold text-ink tabular-nums">{{ 'Rp ' . number_format($summary['totalExpense'], 0, ',', '.') }}</strong>
                        dari batas <strong class="font-bold text-ink tabular-nums">{{ 'Rp ' . number_format($summary['monthlyBudget'], 0, ',', '.') }}</strong>
                        ({{ $summary['budgetUsedPercent'] }}%)
                        @if ($summary['budgetRemaining'] >= 0)
                            • Sisa kuota belanja <strong class="font-bold text-success tabular-nums">{{ 'Rp ' . number_format($summary['budgetRemaining'], 0, ',', '.') }}</strong>
                        @else
                            • Melebihi target <strong class="font-bold text-danger tabular-nums">{{ 'Rp ' . number_format(abs($summary['budgetRemaining']), 0, ',', '.') }}</strong>
                        @endif
                    </p>
                @else
                    <p class="mt-1.5 text-xs text-muted">
                        Belum menetapkan batas pengeluaran bulanan. Atur target agar pengeluaran lebih terkontrol.
                    </p>
                @endif
            </div>

            <a href="{{ route('profile.edit') }}#budget-setting" class="btn btn-secondary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.9l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.9-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.9.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.9 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.9l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.9.3H10a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.9-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.9V10a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/>
                </svg>
                {{ $summary['monthlyBudget'] ? 'Ubah Target' : 'Atur Target Anggaran' }}
            </a>
        </div>

        @if ($summary['monthlyBudget'])
            <div class="progress-track mt-4" role="progressbar" aria-valuenow="{{ $summary['budgetUsedPercent'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Penggunaan anggaran">
                @if ($barTone === 'brand')
                    <div class="progress-fill" style="width: {{ $budgetPercent }}%"></div>
                @else
                    <div class="h-full rounded-full transition-all duration-700 {{ $barTone === 'danger' ? 'bg-danger' : 'bg-warning' }}" style="width: {{ $budgetPercent }}%"></div>
                @endif
            </div>
        @endif
    </section>

    {{-- Charts --}}
    <section class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12" aria-label="Analisis grafik keuangan">
        <div class="card reveal p-5 sm:p-6 lg:col-span-7" style="animation-delay: 180ms">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="section-title">Tren Arus Kas 6 Bulan</h2>
                    <p class="mt-0.5 text-xs text-muted">Perbandingan pemasukan dan pengeluaran bulanan</p>
                </div>
                <span class="badge badge-success">Interaktif</span>
            </div>
            <div class="mt-5 h-60">
                <canvas id="cashflow-chart" data-chart='@json($monthlyTrend)'></canvas>
            </div>
        </div>

        <div class="card reveal p-5 sm:p-6 lg:col-span-5" style="animation-delay: 220ms">
            <div>
                <h2 class="section-title">Porsi Pengeluaran</h2>
                <p class="mt-0.5 text-xs text-muted">Kategori terbesar di {{ $summary['monthLabel'] }}</p>
            </div>

            @if (count($summary['expenseCategories']) > 0)
                <div class="mt-4 grid grid-cols-1 items-center gap-4 sm:grid-cols-12">
                    <div class="h-44 sm:col-span-5">
                        <canvas id="category-chart" data-chart='@json($summary["expenseCategories"])'></canvas>
                    </div>
                    <ul class="space-y-2.5 sm:col-span-7">
                        @foreach ($summary['expenseCategories'] as $index => $category)
                            <li class="flex items-center justify-between gap-2 text-xs">
                                <div class="flex min-w-0 items-center gap-2">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $categoryColors[$index % count($categoryColors)] }}"></span>
                                    <span class="truncate font-semibold text-ink">{{ $category['category'] }}</span>
                                </div>
                                <div class="shrink-0 text-right tabular-nums">
                                    <span class="font-extrabold text-ink">{{ $category['percentage'] }}%</span>
                                    <span class="ml-1 text-[11px] text-faint">{{ 'Rp ' . number_format($category['amount'], 0, ',', '.') }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="flex h-48 flex-col items-center justify-center text-center">
                    <span class="mb-3 flex h-11 w-11 items-center justify-center rounded-2xl bg-surface-soft text-muted">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </span>
                    <p class="text-sm font-semibold text-ink">Belum ada pengeluaran di bulan ini</p>
                    <p class="mt-1 text-xs text-muted">Grafik kategori akan muncul otomatis setelah pengeluaran dicatat.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Recent transactions --}}
    <section class="mt-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight text-ink">Daftar Transaksi Terbaru</h2>
                <p class="text-xs text-muted">Menampilkan {{ $recentTransactions->count() }} transaksi terakhir</p>
            </div>
            @if ($recentTransactions->isNotEmpty())
                <a href="{{ route('transactions.index') }}" class="btn btn-ghost text-xs">
                    Lihat semua
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            @endif
        </div>

        <x-transaction-table :transactions="$recentTransactions" redirect-to="dashboard" />
    </section>
</main>

<x-app-footer />
<x-transaction-modals />
@endsection
