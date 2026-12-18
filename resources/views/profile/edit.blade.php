@extends('layouts.app')

@section('title', 'Profil & Pengaturan — SakuKampus')

@section('content')
@php
    $initials = collect(preg_split('/\s+/', trim($user->name)))->map(fn ($word) => mb_substr($word, 0, 1))->take(2)->implode('');
@endphp

<x-app-navbar :user="$user" active="profile" />

<main id="main-content" class="mx-auto max-w-5xl px-4 pt-8 pb-28 sm:px-6 lg:px-8">
    <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Pengaturan akun</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Profil & Anggaran</h1>
            <p class="mt-2 max-w-xl text-sm text-muted">
                Kelola informasi akun mahasiswa, batas pengeluaran bulanan, dan keamanan kata sandi.
            </p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-ghost text-sm">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali ke Dashboard
        </a>
    </div>

    {{-- Profile header + lifetime stats --}}
    <section class="card reveal mt-7 overflow-hidden" style="animation-delay: 60ms">
        <div class="flex flex-col gap-5 border-b border-line bg-gradient-to-br from-brand-soft to-surface p-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-brand to-brand-strong text-xl font-extrabold text-white shadow-lg shadow-brand/25">
                    {{ mb_strtoupper($initials) }}
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-xl font-extrabold text-ink">{{ $user->name }}</h2>
                    <p class="truncate text-sm text-muted">{{ $user->email }}</p>
                    <p class="mt-1 text-[11px] font-semibold text-brand-ink">Mahasiswa • Bergabung {{ $user->created_at?->locale('id')->translatedFormat('d M Y') }}</p>
                </div>
            </div>
            <span class="chip self-start bg-surface/70"><span class="h-1.5 w-1.5 rounded-full bg-success"></span> Akun aktif</span>
        </div>

        <div class="grid grid-cols-1 divide-y divide-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="p-5">
                <p class="text-[11px] font-bold tracking-wide text-muted uppercase">Total Transaksi</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink tabular-nums">{{ number_format($stats['totalTransactions'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-faint">Sepanjang waktu</p>
            </div>
            <div class="p-5">
                <p class="text-[11px] font-bold tracking-wide text-muted uppercase">Akumulasi Pemasukan</p>
                <p class="mt-1.5 text-2xl font-extrabold text-success tabular-nums">{{ 'Rp ' . number_format($stats['lifetimeIncome'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-faint">Sepanjang waktu</p>
            </div>
            <div class="p-5">
                <p class="text-[11px] font-bold tracking-wide text-muted uppercase">Akumulasi Pengeluaran</p>
                <p class="mt-1.5 text-2xl font-extrabold text-danger tabular-nums">{{ 'Rp ' . number_format($stats['lifetimeExpense'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-faint">Sepanjang waktu</p>
            </div>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12">
        {{-- Profile & budget --}}
        <section id="budget-setting" class="card reveal p-6 lg:col-span-7" style="animation-delay: 100ms">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-soft text-brand-ink">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/></svg>
                </span>
                <div>
                    <h2 class="section-title">Informasi Akun & Target Anggaran</h2>
                    <p class="text-xs text-muted">Target anggaran tampil sebagai progress bar di Dashboard.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-bold text-ink">Nama Lengkap</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                           class="field @error('name') field-invalid @enderror">
                    @error('name')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-ink">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}"
                           class="field @error('email') field-invalid @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="monthly_budget" class="mb-1.5 block text-sm font-bold text-ink">Target Batas Pengeluaran Bulanan</label>
                    <div class="field-group @error('monthly_budget') field-invalid @enderror">
                        <span class="field-prefix">Rp</span>
                        <input id="monthly_budget" name="monthly_budget" type="number" min="0" step="1000"
                               value="{{ old('monthly_budget', $user->monthly_budget) }}" placeholder="Contoh: 2000000">
                    </div>
                    <p class="mt-1.5 text-xs text-muted">Kosongkan jika belum ingin menetapkan batas pengeluaran bulanan.</p>
                    @error('monthly_budget')
                        <p class="mt-1 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-line pt-5">
                    <button type="submit" class="btn btn-primary">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        {{-- Password --}}
        <section class="card reveal p-6 lg:col-span-5" style="animation-delay: 140ms">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-danger-soft text-danger">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                </span>
                <div>
                    <h2 class="section-title">Ubah Kata Sandi</h2>
                    <p class="text-xs text-muted">Gunakan minimal 8 karakter agar akun tetap aman.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-sm font-bold text-ink">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <input id="current_password" name="current_password" type="password" required class="field pr-11">
                        <button type="button" data-toggle-password="current_password" aria-label="Tampilkan kata sandi saat ini"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-muted transition hover:text-ink">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="mb-1.5 block text-sm font-bold text-ink">Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="new_password" name="password" type="password" required placeholder="Minimal 8 karakter" class="field pr-11">
                        <button type="button" data-toggle-password="new_password" aria-label="Tampilkan kata sandi baru"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-muted transition hover:text-ink">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password_confirmation" class="mb-1.5 block text-sm font-bold text-ink">Konfirmasi Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="new_password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi baru" class="field pr-11">
                        <button type="button" data-toggle-password="new_password_confirmation" aria-label="Tampilkan konfirmasi kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-muted transition hover:text-ink">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <div class="border-t border-line pt-5">
                    <button type="submit" class="btn btn-secondary w-full">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </section>
    </div>

    {{-- Appearance --}}
    <section class="card reveal mt-6 flex flex-wrap items-center justify-between gap-4 p-6" style="animation-delay: 180ms">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-info-soft text-info">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
            </span>
            <div>
                <h2 class="section-title">Tampilan Aplikasi</h2>
                <p class="text-xs text-muted">Pilih tema terang atau gelap. Preferensi tersimpan di perangkat ini.</p>
            </div>
        </div>
        <x-theme-toggle />
    </section>
</main>

<x-app-footer />
@endsection
