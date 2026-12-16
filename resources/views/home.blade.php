@extends('layouts.app')

@section('title', 'SakuKampus — Kelola Uang Saku Kuliah Lebih Cerdas')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] text-slate-900">
    {{-- Public Top Navbar --}}
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <x-brand-logo />
                <span class="text-lg font-bold tracking-tight text-slate-900">SakuKampus</span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex" aria-label="Navigasi landing page">
                <a href="#fitur" class="transition hover:text-[#086E4E]">Fitur</a>
                <a href="#cara-kerja" class="transition hover:text-[#086E4E]">Cara Kerja</a>
                <a href="#keunggulan" class="transition hover:text-[#086E4E]">Keunggulan</a>
            </nav>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#086E4E] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#06593F]">
                        <span>Buka Dashboard</span>
                        <span aria-hidden="true">→</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-[#086E4E] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#06593F]">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative overflow-hidden border-b border-slate-200/70 bg-gradient-to-b from-[#ECFDF5]/70 via-[#F8FAFC] to-[#F8FAFC]">
        <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:py-20 lg:px-8">
            <div class="lg:col-span-6">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#047857] shadow-2xs">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <span>Aplikasi Keuangan Mahasiswa • Gratis & Cloud-Ready</span>
                </div>

                <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl lg:text-[44px] lg:leading-[1.15]">
                    Atur Uang Saku Kuliah Tanpa Pusing Akhir Bulan.
                </h1>

                <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    Catat kiriman orang tua, penghasilan freelance, hingga pengeluaran kos dan makan harian dalam hitungan detik. Pantau grafik arus kas dan batas aman belanja harianmu secara real-time.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-[#086E4E] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#06593F]">
                            <span>Masuk ke Dashboard</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-[#086E4E] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#06593F]">
                            <span>Mulai Gratis Sekarang</span>
                            <span aria-hidden="true">→</span>
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 shadow-2xs transition hover:bg-slate-50">
                            <span>Masuk / Akun Demo</span>
                        </a>
                    @endauth
                </div>

                <div class="mt-8 grid grid-cols-3 gap-4 border-t border-slate-200/80 pt-6">
                    <div>
                        <p class="text-lg font-bold text-slate-900">Real-time</p>
                        <p class="text-xs text-slate-500">Hitung saldo & rasio otomatis</p>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-slate-900">Grafik Visual</p>
                        <p class="text-xs text-slate-500">Tren bulanan & kategori</p>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-slate-900">Export CSV</p>
                        <p class="text-xs text-slate-500">Siap olah di Excel/Sheets</p>
                    </div>
                </div>
            </div>

            {{-- Floating App Preview Mockup --}}
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xl">
                    {{-- Mockup Browser Topbar --}}
                    <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                        </div>
                        <span class="rounded-md bg-white px-3 py-0.5 text-[11px] font-medium text-slate-400 shadow-2xs">
                            sakukampus.app/dashboard
                        </span>
                        <span class="text-[11px] font-semibold text-[#086E4E]">Live Preview</span>
                    </div>

                    <div class="p-5 sm:p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-slate-900">Halo, Raka!</p>
                                <p class="text-xs text-slate-500">Ringkasan uang saku bulan ini</p>
                            </div>
                            <span class="rounded-lg bg-[#086E4E] px-3 py-1.5 text-xs font-semibold text-white">+ Catat Transaksi</span>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-2.5">
                            <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3">
                                <p class="text-[11px] font-medium text-slate-500">Pemasukan</p>
                                <p class="mt-1 text-sm font-bold text-[#047857] tabular-nums">Rp 2.500.000</p>
                            </div>
                            <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3">
                                <p class="text-[11px] font-medium text-slate-500">Pengeluaran</p>
                                <p class="mt-1 text-sm font-bold text-[#BE123C] tabular-nums">Rp 1.450.000</p>
                            </div>
                            <div class="rounded-xl border border-sky-200/70 bg-[#EFF6FF] p-3">
                                <div class="flex items-center justify-between gap-1">
                                    <p class="text-[11px] font-semibold text-[#0369A1]">Saldo</p>
                                    <span class="rounded-full bg-[#FEF3C7] px-1.5 py-0.5 text-[9px] font-bold text-[#B45309]">Aman</span>
                                </div>
                                <p class="mt-1 text-sm font-bold text-[#0369A1] tabular-nums">Rp 1.050.000</p>
                            </div>
                        </div>

                        <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50/60 p-3.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-700">Target Anggaran Bulanan</span>
                                <span class="font-bold text-[#086E4E] tabular-nums">72% terpakai</span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                                <div class="h-full w-[72%] rounded-full bg-[#086E4E]"></div>
                            </div>
                            <p class="mt-1.5 text-[11px] text-slate-500">Batas aman harian: <strong class="text-slate-700">Rp 65.625 / hari</strong> untuk 16 hari tersisa</p>
                        </div>

                        <div class="mt-4 space-y-2">
                            <div class="flex items-center justify-between rounded-xl border border-slate-100 px-3.5 py-2.5 text-xs">
                                <div>
                                    <p class="font-semibold text-slate-900">Makan Siang</p>
                                    <p class="text-[11px] text-slate-400">Warteg depan gerbang kampus</p>
                                </div>
                                <span class="font-bold text-[#BE123C] tabular-nums">-Rp 25.000</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-slate-100 px-3.5 py-2.5 text-xs">
                                <div>
                                    <p class="font-semibold text-slate-900">Freelance Desain</p>
                                    <p class="text-[11px] text-slate-400">Poster acara seminar himpunan</p>
                                </div>
                                <span class="font-bold text-[#047857] tabular-nums">+Rp 500.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="fitur" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-[#086E4E]">Fitur Utama</span>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Dirancang Khusus untuk Ritme Keuangan Mahasiswa
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                Tidak perlu spreadsheet rumit. Semua pemasukan, pengeluaran kos, tugas kuliah, hingga target hemat tersedia dalam satu dashboard bersih.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $features = [
                    [
                        'title' => 'Saldo & Batas Aman Harian',
                        'desc' => 'Hitung otomatis berapa sisa uang yang aman dipakai per hari hingga akhir bulan agar tidak kehabisan saldo.',
                        'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
                        'color' => 'bg-sky-50 text-[#0369A1]',
                    ],
                    [
                        'title' => 'Grafik Arus Kas & Kategori',
                        'desc' => 'Visualisasi interaktif perbandingan pemasukan vs pengeluaran 6 bulan terakhir serta rincian kategori terbesar.',
                        'icon' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
                        'color' => 'bg-[#ECFDF5] text-[#047857]',
                    ],
                    [
                        'title' => 'Target Anggaran Bulanan',
                        'desc' => 'Atur batas maksimal pengeluaran per bulan di halaman Profil dan dapatkan peringatan dini saat mendekati limit.',
                        'icon' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
                        'color' => 'bg-amber-50 text-amber-700',
                    ],
                    [
                        'title' => 'Catat Transaksi Super Cepat',
                        'desc' => 'Lengkapi kategori dalam satu klik menggunakan saran cepat seperti Kiriman Ortu, Sewa Kos, Makan Siang, dan Print Tugas.',
                        'icon' => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
                        'color' => 'bg-emerald-50 text-[#086E4E]',
                    ],
                    [
                        'title' => 'Filter Riwayat & Export CSV',
                        'desc' => 'Cari catatan transaksi lama berdasarkan kata kunci, jenis, kategori, atau bulan lalu ekspor langsung ke file CSV.',
                        'icon' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
                        'color' => 'bg-violet-50 text-violet-700',
                    ],
                    [
                        'title' => 'Cloud Database Supabase',
                        'desc' => 'Backend Laravel terhubung aman dengan PostgreSQL Supabase dan siap dijalankan secara serverless di Vercel.',
                        'icon' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>',
                        'color' => 'bg-rose-50 text-[#BE123C]',
                    ],
                ];
            @endphp

            @foreach ($features as $feature)
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl {{ $feature['color'] }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            {!! $feature['icon'] !!}
                        </svg>
                    </span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">{{ $feature['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- How It Works --}}
    <section id="cara-kerja" class="border-y border-slate-200/80 bg-white py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-xs font-bold uppercase tracking-wider text-[#086E4E]">Cara Kerja</span>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Tiga Langkah Menuju Dompet Lebih Sehat
                </h2>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#086E4E] text-sm font-bold text-white">01</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Buat Akun & Atur Anggaran</h3>
                    <p class="mt-2 text-sm text-slate-600">Daftar gratis dalam hitungan detik dan tentukan target batas pengeluaran bulananmu.</p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#086E4E] text-sm font-bold text-white">02</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Catat Pemasukan & Pengeluaran</h3>
                    <p class="mt-2 text-sm text-slate-600">Input setiap uang masuk dan keluar harian lengkap dengan kategori serta catatan singkat.</p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#086E4E] text-sm font-bold text-white">03</span>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Pantau Grafik & Sisa Saldo</h3>
                    <p class="mt-2 text-sm text-slate-600">Lihat sisa saldo harian, tren bulanan, dan unduh laporan CSV kapan saja dibutuhkan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section id="keunggulan" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-br from-[#064E3B] via-[#086E4E] to-[#047857] p-8 text-white shadow-lg sm:p-12">
            <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                <div class="max-w-xl">
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Siap Mengontrol Uang Saku Bulan Ini?</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-emerald-100 sm:text-base">
                        Mulai catat pengeluaran harianmu sekarang atau masuk menggunakan akun demo untuk langsung mencoba seluruh fitur SakuKampus.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#086E4E] shadow-xs transition hover:bg-emerald-50">
                        Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}"
                       class="rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                        Coba Akun Demo
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <x-brand-logo class="h-7 w-7 rounded-lg" />
                <span class="text-sm font-bold text-slate-800">SakuKampus</span>
                <span>— Kelola Uang Saku Kuliah</span>
            </div>
            <p>© {{ date('Y') }} SakuKampus • Dibangun dengan Laravel, Supabase & Vercel</p>
        </div>
    </footer>
</div>
@endsection
