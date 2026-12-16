@extends('layouts.app')

@section('title', 'Profil & Pengaturan — SakuKampus')

@section('content')
<x-app-navbar :user="$user" active="profile" />

<main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Profil & Pengaturan Anggaran</h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola informasi akun mahasiswa, batas pengeluaran bulanan, dan keamanan kata sandi.
            </p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-[#086E4E] hover:underline">
            ← Kembali ke Dashboard
        </a>
    </div>

    {{-- Account Lifetime Summary --}}
    <section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Total Transaksi Tercatat</p>
            <p class="mt-1.5 text-2xl font-bold text-slate-900 tabular-nums">{{ number_format($stats['totalTransactions'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Bergabung {{ $user->created_at?->locale('id')->translatedFormat('d M Y') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Akumulasi Pemasukan</p>
            <p class="mt-1.5 text-2xl font-bold text-[#047857] tabular-nums">Rp {{ number_format($stats['lifetimeIncome'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Sepanjang waktu</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Akumulasi Pengeluaran</p>
            <p class="mt-1.5 text-2xl font-bold text-[#BE123C] tabular-nums">Rp {{ number_format($stats['lifetimeExpense'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Sepanjang waktu</p>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Profile & Budget Form --}}
        <section id="budget-setting" class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs lg:col-span-7">
            <h2 class="text-base font-bold text-slate-900">Informasi Akun & Target Anggaran</h2>
            <p class="mt-1 text-xs text-slate-500">Target anggaran akan tampil sebagai progress bar pemantauan di Dashboard.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-800">Nama Lengkap</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                    @error('name')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}"
                           class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                    @error('email')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="monthly_budget" class="block text-sm font-semibold text-slate-800">Target Batas Pengeluaran Bulanan (Opsional)</label>
                    <div class="mt-1.5 flex overflow-hidden rounded-xl border border-slate-200 bg-white focus-within:border-[#086E4E] focus-within:ring-4 focus-within:ring-[#086E4E]/15">
                        <span class="flex items-center border-r border-slate-200 bg-slate-50 px-3.5 text-sm font-semibold text-slate-600">Rp</span>
                        <input id="monthly_budget" name="monthly_budget" type="number" min="0" step="1000"
                               value="{{ old('monthly_budget', $user->monthly_budget) }}"
                               placeholder="Contoh: 2000000"
                               class="block w-full bg-white px-3 py-2.5 text-sm font-medium text-slate-900 tabular-nums focus:outline-none">
                    </div>
                    <p class="mt-1 text-xs text-slate-400">Kosongkan jika belum ingin menetapkan batas pengeluaran bulanan.</p>
                    @error('monthly_budget')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="rounded-xl bg-[#086E4E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#06593F]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        {{-- Change Password Form --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs lg:col-span-5">
            <h2 class="text-base font-bold text-slate-900">Ubah Kata Sandi</h2>
            <p class="mt-1 text-xs text-slate-500">Gunakan minimal 8 karakter agar akun tetap aman.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-semibold text-slate-800">Kata Sandi Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required
                           class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                    @error('current_password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-semibold text-slate-800">Kata Sandi Baru</label>
                    <input id="new_password" name="password" type="password" required
                           placeholder="Minimal 8 karakter"
                           class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-semibold text-slate-800">Konfirmasi Kata Sandi Baru</label>
                    <input id="new_password_confirmation" name="password_confirmation" type="password" required
                           placeholder="Ulangi kata sandi baru"
                           class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#086E4E] focus:ring-4 focus:ring-[#086E4E]/15 focus:outline-none">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </section>
    </div>
</main>

<x-app-footer />
@endsection
