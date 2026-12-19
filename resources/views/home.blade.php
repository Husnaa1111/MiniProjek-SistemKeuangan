@extends('layouts.app')

@section('title', 'SakuKampus — Kelola Uang Saku Kuliah Lebih Cerdas')

@section('content')
<div id="main-content" class="min-h-screen">
    {{-- Public navbar --}}
    <header class="glass sticky top-0 z-40 border-b border-line">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="SakuKampus — Beranda">
                <x-brand-logo />
                <span class="text-[17px] font-extrabold tracking-tight text-ink">Saku<span class="text-brand-ink">Kampus</span></span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi landing page">
                <a href="#fitur" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-muted transition hover:bg-surface-soft hover:text-ink">Fitur</a>
                <a href="#cara-kerja" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-muted transition hover:bg-surface-soft hover:text-ink">Cara Kerja</a>
                <a href="#keunggulan" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-muted transition hover:bg-surface-soft hover:text-ink">Keunggulan</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <x-theme-toggle />
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary hidden sm:inline-flex">
                        Buka Dashboard
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary hidden sm:inline-flex">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="mesh-bg relative overflow-hidden border-b border-line">
        <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:py-24 lg:px-8">
            <div class="reveal lg:col-span-6">
                <span class="chip border-brand/25 bg-surface/80 px-3 py-1.5 font-bold text-brand-ink">
                    <span class="h-2 w-2 rounded-full bg-success"></span>
                    Aplikasi Keuangan Mahasiswa • Gratis & Cloud-Ready
                </span>

                <h1 class="mt-6 text-4xl font-extrabold leading-[1.12] tracking-tight text-ink sm:text-5xl lg:text-[52px]">
                    Atur Uang Saku Kuliah
                    <span class="block bg-gradient-to-r from-brand-ink via-info to-brand bg-clip-text text-transparent">Tanpa Pusing Akhir Bulan.</span>
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-muted sm:text-lg">
                    Catat kiriman orang tua, penghasilan freelance, hingga pengeluaran kos dan makan harian dalam hitungan detik. Pantau grafik arus kas dan batas aman belanja harianmu secara real-time.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary px-6 py-3.5">
                            Masuk ke Dashboard
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary px-6 py-3.5">
                            Mulai Gratis Sekarang
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-secondary px-6 py-3.5">Masuk / Akun Demo</a>
                    @endauth
                </div>

                <div class="mt-9 grid max-w-lg grid-cols-3 gap-4 border-t border-line pt-6">
                    <div>
                        <p class="text-lg font-extrabold text-ink">Real-time</p>
                        <p class="text-[11px] text-muted">Hitung saldo & rasio otomatis</p>
                    </div>
                    <div>
                        <p class="text-lg font-extrabold text-ink">Grafik Visual</p>
                        <p class="text-[11px] text-muted">Tren bulanan & kategori</p>
                    </div>
                    <div>
                        <p class="text-lg font-extrabold text-ink">Export CSV</p>
                        <p class="text-[11px] text-muted">Siap olah di Excel/Sheets</p>
                    </div>
                </div>
            </div>

            {{-- App preview --}}
            <div class="reveal lg:col-span-6" style="animation-delay: 120ms">
                <div class="card float-slow overflow-hidden">
                    <div class="flex items-center justify-between border-b border-line bg-surface-soft px-4 py-3">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-danger/70"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-warning/70"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-success/70"></span>
                        </div>
                        <span class="rounded-md border border-line bg-surface px-3 py-0.5 text-[11px] font-medium text-muted">sakukampus.app/dashboard</span>
                        <span class="badge badge-success">Live</span>
                    </div>

                    <div class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-extrabold text-ink">Halo, Raka!</p>
                                <p class="text-[11px] text-muted">Ringkasan uang saku bulan ini</p>
                            </div>
                            <span class="btn btn-primary pointer-events-none px-3 py-1.5 text-[11px]">+ Catat Transaksi</span>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-2.5">
                            <div class="card-soft p-3">
                                <p class="text-[11px] font-semibold text-muted">Pemasukan</p>
                                <p class="mt-1 text-xs font-extrabold text-success tabular-nums sm:text-sm">Rp 2.500.000</p>
                            </div>
                            <div class="card-soft p-3">
                                <p class="text-[11px] font-semibold text-muted">Pengeluaran</p>
                                <p class="mt-1 text-xs font-extrabold text-danger tabular-nums sm:text-sm">Rp 1.450.000</p>
                            </div>
                            <div class="rounded-xl border border-info/20 bg-info-soft p-3">
                                <div class="flex items-center justify-between gap-1">
                                    <p class="text-[11px] font-bold text-info">Saldo</p>
                                    <span class="badge bg-amber-300 text-[9px] text-amber-950">Aman</span>
                                </div>
                                <p class="mt-1 text-xs font-extrabold text-info tabular-nums sm:text-sm">Rp 1.050.000</p>
                            </div>
                        </div>

                        <div class="card-soft mt-4 p-3.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-ink">Target Anggaran Bulanan</span>
                                <span class="font-extrabold text-brand-ink tabular-nums">72% terpakai</span>
                            </div>
                            <div class="progress-track mt-2"><div class="progress-fill w-[72%]"></div></div>
                            <p class="mt-2 text-[11px] text-muted">Batas aman harian: <strong class="text-ink">Rp 65.625 / hari</strong> untuk 16 hari tersisa</p>
                        </div>

                        <div class="mt-4 space-y-2">
                            <div class="card-soft flex items-center justify-between px-3.5 py-2.5 text-xs">
                                <div>
                                    <p class="font-bold text-ink">Makan Siang</p>
                                    <p class="text-[11px] text-faint">Warteg depan gerbang kampus</p>
                                </div>
                                <span class="font-extrabold text-danger tabular-nums">-Rp 25.000</span>
                            </div>
                            <div class="card-soft flex items-center justify-between px-3.5 py-2.5 text-xs">
                                <div>
                                    <p class="font-bold text-ink">Freelance Desain</p>
                                    <p class="text-[11px] text-faint">Poster acara seminar himpunan</p>
                                </div>
                                <span class="font-extrabold text-success tabular-nums">+Rp 500.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="fitur" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Fitur Utama</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Dirancang Khusus untuk Ritme Keuangan Mahasiswa
            </h2>
            <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">
                Tidak perlu spreadsheet rumit. Semua pemasukan, pengeluaran kos, tugas kuliah, hingga target hemat tersedia dalam satu dashboard bersih.
            </p>
        </div>

        @php
            $features = [
                ['title' => 'Saldo & Batas Aman Harian', 'desc' => 'Hitung otomatis berapa sisa uang yang aman dipakai per hari hingga akhir bulan agar tidak kehabisan saldo.', 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>', 'class' => 'bg-info-soft text-info'],
                ['title' => 'Grafik Arus Kas & Kategori', 'desc' => 'Visualisasi interaktif perbandingan pemasukan vs pengeluaran 6 bulan terakhir serta rincian kategori terbesar.', 'icon' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>', 'class' => 'bg-success-soft text-success'],
                ['title' => 'Target Anggaran Bulanan', 'desc' => 'Atur batas maksimal pengeluaran per bulan dan dapatkan peringatan dini saat mendekati limit.', 'icon' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>', 'class' => 'bg-warning-soft text-warning'],
                ['title' => 'Catat Transaksi Super Cepat', 'desc' => 'Lengkapi kategori dalam satu klik menggunakan saran cepat seperti Kiriman Ortu, Sewa Kos, dan Makan Siang.', 'icon' => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>', 'class' => 'bg-brand-soft text-brand-ink'],
                ['title' => 'Filter Riwayat & Export CSV', 'desc' => 'Cari catatan berdasarkan kata kunci, jenis, kategori, atau bulan lalu ekspor langsung ke file CSV.', 'icon' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>', 'class' => 'bg-danger-soft text-danger'],
                ['title' => 'Insight Otomatis & Command Palette', 'desc' => 'Dapatkan saran keuangan otomatis dan akses semua halaman dalam hitungan tombol Ctrl/Cmd + K.', 'icon' => '<path d="M12 3l2.4 6.6L21 12l-6.6 2.4L12 21l-2.4-6.6L3 12l6.6-2.4z"/>', 'class' => 'bg-info-soft text-info'],
            ];
        @endphp

        <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $feature)
                <div class="card card-interactive p-6">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl {{ $feature['class'] }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            {!! $feature['icon'] !!}
                        </svg>
                    </span>
                    <h3 class="mt-4 text-base font-extrabold text-ink">{{ $feature['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- How it works --}}
    <section id="cara-kerja" class="border-y border-line bg-surface/60 py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow">Cara Kerja</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Tiga Langkah Menuju Dompet Lebih Sehat</h2>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-3">
                @foreach ([
                    ['01', 'Buat Akun & Atur Anggaran', 'Daftar gratis dalam hitungan detik dan tentukan target batas pengeluaran bulananmu.'],
                    ['02', 'Catat Pemasukan & Pengeluaran', 'Input setiap uang masuk dan keluar harian lengkap dengan kategori serta catatan singkat.'],
                    ['03', 'Pantau Grafik & Sisa Saldo', 'Lihat sisa saldo harian, tren bulanan, insight otomatis, dan unduh laporan CSV kapan saja.'],
                ] as $step)
                    <div class="card p-6">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand to-brand-strong text-sm font-extrabold text-white">{{ $step[0] }}</span>
                        <h3 class="mt-4 text-base font-extrabold text-ink">{{ $step[1] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section id="keunggulan" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#04382b] via-[#086e4e] to-[#0f8a63] p-8 text-white shadow-lg sm:p-12">
            <div class="absolute -top-24 -right-16 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
            <div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                <div class="max-w-xl">
                    <p class="text-xs font-extrabold tracking-[0.18em] text-emerald-200 uppercase">Mulai sekarang</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Siap Mengontrol Uang Saku Bulan Ini?</h2>
                    <p class="mt-3 text-sm leading-relaxed text-emerald-100/90 sm:text-base">
                        Mulai catat pengeluaran harianmu sekarang atau masuk menggunakan akun demo untuk langsung mencoba seluruh fitur SakuKampus.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn bg-white px-5 py-3 font-extrabold text-brand-ink transition hover:bg-emerald-50">Daftar Sekarang</a>
                    <a href="{{ route('login') }}" class="btn border border-white/30 bg-white/10 px-5 py-3 font-bold text-white transition hover:bg-white/20">Coba Akun Demo</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
