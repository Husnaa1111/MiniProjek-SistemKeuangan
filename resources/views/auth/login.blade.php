@extends('layouts.app')

@section('title', 'Masuk — SakuKampus')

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
                <p class="eyebrow mt-5">Selamat datang kembali</p>
                <h1 class="mt-2 text-[22px] font-extrabold leading-snug tracking-tight text-ink">
                    SakuKampus — Kelola<br>Uang Saku Kuliah
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Masuk ke akunmu untuk mencatat pemasukan dan pengeluaran harian.
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-ink">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="mahasiswa@kampus.ac.id"
                           class="field @error('email') field-invalid @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs font-semibold text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-bold text-ink">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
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

                <label class="flex items-center gap-2.5 text-xs font-medium text-muted">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line accent-brand">
                    Ingat sesi saya di perangkat ini
                </label>

                <button type="submit" class="btn btn-primary w-full py-3">
                    Masuk
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>

            <div class="mt-6 border-t border-line pt-5 text-center text-sm text-muted">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-extrabold text-brand-ink hover:underline">Daftar sekarang</a>
            </div>
        </div>

        <div class="card-soft mx-auto flex max-w-[440px] flex-wrap items-center justify-center gap-2 px-3 py-2.5 text-xs text-muted">
            <span class="font-bold text-ink">Demo cepat:</span>
            <code class="rounded-md border border-line bg-surface px-2 py-0.5 text-[11px] font-semibold text-ink">mahasiswa@kampus.ac.id</code>
            <span>/</span>
            <code class="rounded-md border border-line bg-surface px-2 py-0.5 text-[11px] font-semibold text-ink">password123</code>
            <button type="button" id="fill-demo-btn" class="chip border-brand/30 bg-brand-soft font-bold text-brand-ink">Isi Otomatis</button>
        </div>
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
            <p class="text-xs font-extrabold tracking-[0.18em] text-emerald-200 uppercase">Keuangan kampus, lebih tenang</p>
            <h2 class="text-4xl leading-tight font-extrabold tracking-tight">
                Pantau Uang Saku Bulanan Lebih Tenang & Terukur.
            </h2>
            <p class="text-sm leading-relaxed text-emerald-100/90">
                Didesain khusus untuk mahasiswa agar pengeluaran kos, makan, dan keperluan kuliah selalu terkontrol hingga akhir bulan.
            </p>

            <div class="float-slow rounded-2xl border border-white/20 bg-white/10 p-5 backdrop-blur-xl">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-emerald-100">Sisa Saldo Aman Harian</span>
                    <span class="rounded-full bg-amber-300 px-2.5 py-0.5 text-[11px] font-extrabold text-amber-950">Saldo Aman</span>
                </div>
                <p class="mt-2 text-3xl font-extrabold tabular-nums">Rp 65.625 <span class="text-sm font-semibold text-emerald-100">/ hari</span></p>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-white/20">
                    <div class="h-full w-[58%] rounded-full bg-emerald-300"></div>
                </div>
                <p class="mt-2 text-xs text-emerald-100">58% anggaran terpakai • 16 hari tersisa bulan ini</p>
            </div>
        </div>

        <p class="relative text-xs text-emerald-100/70">Terintegrasi dengan Laravel, Supabase PostgreSQL & Vercel Serverless.</p>
    </div>
</div>
@endsection
