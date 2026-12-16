@extends('layouts.app')

@section('title', 'Masuk — SakuKampus')

@section('content')
<div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
    {{-- Left Form Column --}}
    <div class="flex flex-col justify-between px-4 py-8 sm:px-8 lg:col-span-6 lg:px-12">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-slate-900">
                <span aria-hidden="true">←</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <div class="mx-auto my-8 w-full max-w-[440px] rounded-2xl border border-slate-200/90 bg-white p-7 shadow-xs sm:p-9">
            <div class="text-center">
                <x-brand-logo variant="soft" size="lg" class="mx-auto" />
                <h1 class="mt-5 text-[22px] font-bold leading-snug tracking-tight text-slate-900">
                    SakuKampus — Kelola<br>Uang Saku Kuliah
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                    Masuk ke akunmu untuk mencatat pemasukan dan pengeluaran harian.
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="mahasiswa@kampus.ac.id"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-[#086E4E] focus:ring-[#086E4E]/15' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-4 focus:outline-none">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800">Password</label>
                    <div class="relative mt-1.5">
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               class="block w-full rounded-xl border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-[#086E4E] focus:ring-[#086E4E]/15' }} bg-white px-3.5 py-2.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-4 focus:outline-none">
                        <button type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#086E4E] focus:ring-[#086E4E]">
                    <span>Ingat sesi saya di perangkat ini</span>
                </label>

                <button type="submit"
                        class="mt-2 flex w-full items-center justify-center rounded-xl bg-[#086E4E] px-4 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-[#06593F] focus:ring-4 focus:ring-[#086E4E]/20 focus:outline-none">
                    Masuk
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#086E4E] hover:underline">
                    Daftar sekarang
                </a>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-2 text-xs text-slate-500">
            <span>Demo cepat:</span>
            <code class="rounded-md border border-slate-200 bg-white px-2 py-0.5 text-slate-700">mahasiswa@kampus.ac.id</code>
            <span>/</span>
            <code class="rounded-md border border-slate-200 bg-white px-2 py-0.5 text-slate-700">password123</code>
            <button type="button" id="fill-demo-btn"
                    class="rounded-md bg-emerald-50 px-2.5 py-1 font-semibold text-[#086E4E] transition hover:bg-emerald-100">
                Isi Otomatis
            </button>
        </div>
    </div>

    {{-- Right Showcase Panel --}}
    <div class="hidden flex-col justify-between bg-gradient-to-br from-[#064E3B] via-[#086E4E] to-[#047857] p-12 text-white lg:col-span-6 lg:flex">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 backdrop-blur">
                <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                    <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
                </svg>
            </span>
            <span class="text-lg font-bold tracking-tight">SakuKampus</span>
        </div>

        <div class="my-auto max-w-md space-y-6">
            <h2 class="text-3xl font-bold leading-snug tracking-tight">
                Pantau Uang Saku Bulanan Lebih Tenang & Terukur.
            </h2>
            <p class="text-sm leading-relaxed text-emerald-100">
                Didesain khusus untuk mahasiswa agar pengeluaran kos, makan, dan keperluan kuliah selalu terkontrol hingga akhir bulan.
            </p>

            <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-emerald-100">Sisa Saldo Aman Harian</span>
                    <span class="rounded-full bg-[#FEF3C7] px-2.5 py-0.5 text-[11px] font-bold text-[#B45309]">Saldo Aman</span>
                </div>
                <p class="mt-2 text-2xl font-bold tabular-nums">Rp 65.625 / hari</p>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-white/20">
                    <div class="h-full w-[58%] rounded-full bg-emerald-300"></div>
                </div>
                <p class="mt-2 text-xs text-emerald-100">58% anggaran terpakai • 16 hari tersisa bulan ini</p>
            </div>
        </div>

        <p class="text-xs text-emerald-100/80">
            Terintegrasi dengan Laravel, Supabase PostgreSQL & Vercel Serverless.
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('fill-demo-btn')?.addEventListener('click', () => {
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        if (email) email.value = 'mahasiswa@kampus.ac.id';
        if (password) password.value = 'password123';
    });
</script>
@endpush
