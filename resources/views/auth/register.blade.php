@extends('layouts.app')

@section('title', 'Daftar Akun — SakuKampus')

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
                    Buat akun baru untuk mulai mengatur keuangan dan target tabunganmu.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-800">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                           placeholder="Contoh: Raka Pratama"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-[#086E4E] focus:ring-[#086E4E]/15' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-4 focus:outline-none">
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                           placeholder="mahasiswa@kampus.ac.id"
                           class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-[#086E4E] focus:ring-[#086E4E]/15' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-4 focus:outline-none">
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800">Password</label>
                    <div class="relative mt-1.5">
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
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

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-800">Konfirmasi Password</label>
                    <div class="relative mt-1.5">
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               placeholder="Ulangi kata sandi"
                               class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                        <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="mt-2 flex w-full items-center justify-center rounded-xl bg-[#086E4E] px-4 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-[#06593F] focus:ring-4 focus:ring-[#086E4E]/20 focus:outline-none">
                    Daftar Sekarang
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#086E4E] hover:underline">
                    Masuk di sini
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-slate-400">
            Gratis selamanya untuk pencatatan keuangan pribadi mahasiswa.
        </p>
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

        <div class="my-auto max-w-md space-y-5">
            <h2 class="text-3xl font-bold leading-snug tracking-tight">
                Mulai Kebiasaan Finansial Cerdas Sejak Masa Kuliah.
            </h2>
            <ul class="space-y-3.5 text-sm text-emerald-50">
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20 text-xs font-bold">✓</span>
                    <span>Catat pemasukan & pengeluaran kurang dari 5 detik.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20 text-xs font-bold">✓</span>
                    <span>Grafik arus kas 6 bulan & rincian pengeluaran per kategori.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20 text-xs font-bold">✓</span>
                    <span>Atur target anggaran bulanan & ekspor riwayat ke Excel (CSV).</span>
                </li>
            </ul>
        </div>

        <p class="text-xs text-emerald-100/80">
            Data tersimpan aman di cloud PostgreSQL Supabase.
        </p>
    </div>
</div>
@endsection
