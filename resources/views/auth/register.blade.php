@extends('layouts.app')

@section('title', 'Daftar Akun — SakuKampus')

@section('content')
<div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
    {{-- Form column --}}
    <div id="main-content" class="flex flex-col justify-between px-4 py-7 sm:px-8 lg:col-span-6 lg:px-12">
        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="btn btn-ghost text-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Beranda
            </a>
            <x-theme-toggle />
        </div>

        <div class="card reveal mx-auto my-8 w-full max-w-[440px] p-7 sm:p-9">
            <div class="text-center">
                <x-brand-logo variant="soft" size="lg" class="mx-auto" />
                <p class="eyebrow mt-5">Buat akun baru</p>
                <h1 class="mt-2 text-[22px] font-extrabold leading-snug tracking-tight text-ink">
                    SakuKampus — Kelola<br>Uang Saku Kuliah
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Buat akun baru untuk mulai mengatur keuangan dan target tabunganmu.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-bold text-ink">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                           placeholder="Contoh: Raka Pratama"
                           class="field @error('name') field-invalid @enderror">
                    @error('name')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-ink">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                           placeholder="mahasiswa@kampus.ac.id"
                           class="field @error('email') field-invalid @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-bold text-ink">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="field pr-11 @error('password') field-invalid @enderror">
                        <button type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-muted transition hover:text-ink">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-ink">Konfirmasi Password</label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               placeholder="Ulangi kata sandi"
                               class="field pr-11">
                        <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-muted transition hover:text-ink">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full py-3">
                    Daftar Sekarang
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>

            <div class="mt-6 border-t border-line pt-5 text-center text-sm text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-extrabold text-brand-ink hover:underline">Masuk di sini</a>
            </div>
        </div>

        <p class="text-center text-xs text-faint">Gratis selamanya untuk pencatatan keuangan pribadi mahasiswa.</p>
    </div>

    {{-- Showcase panel --}}
    <div class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-[#04382b] via-[#086e4e] to-[#0f8a63] p-12 text-white lg:col-span-6 lg:flex">
        <div class="absolute -top-28 -right-24 h-96 w-96 rounded-full bg-emerald-300/20 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-sky-300/15 blur-3xl"></div>

        <div class="relative flex items-center gap-2.5">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 bg-white/10 backdrop-blur">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                    <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
                </svg>
            </span>
            <span class="text-lg font-extrabold tracking-tight">Saku<span class="text-emerald-200">Kampus</span></span>
        </div>

        <div class="relative my-auto max-w-md space-y-6">
            <p class="text-xs font-extrabold tracking-[0.18em] text-emerald-200 uppercase">Mulai hari ini</p>
            <h2 class="text-4xl leading-tight font-extrabold tracking-tight">
                Mulai Kebiasaan Finansial Cerdas Sejak Masa Kuliah.
            </h2>
            <ul class="space-y-3.5 text-sm text-emerald-50">
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20 text-xs font-extrabold">✓</span>
                    <span>Catat pemasukan & pengeluaran kurang dari 5 detik.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20 text-xs font-extrabold">✓</span>
                    <span>Grafik arus kas 6 bulan & rincian pengeluaran per kategori.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20 text-xs font-extrabold">✓</span>
                    <span>Atur target anggaran bulanan & ekspor riwayat ke Excel (CSV).</span>
                </li>
            </ul>
        </div>

        <p class="relative text-xs text-emerald-100/70">Data tersimpan aman di cloud PostgreSQL Supabase.</p>
    </div>
</div>
@endsection
