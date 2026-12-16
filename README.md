# SakuKampus — Kelola Uang Saku Kuliah

Aplikasi web pencatatan pemasukan, pengeluaran harian, dan pemantauan sisa uang saku mahasiswa yang dibangun menggunakan **Laravel** (backend), **Supabase PostgreSQL** (database), **Tailwind CSS + Vite** (antarmuka), dan dikonfigurasi untuk deployment serverless di **Vercel**.

---

## Fitur Utama

- **Autentikasi Mahasiswa**: Daftar akun baru (`Register`), masuk (`Login`), dan keluar (`Logout`) dengan hashing Bcrypt dan proteksi CSRF.
- **Dashboard Ringkas & Informatif**:
  - Total Pemasukan bulanan + jumlah sumber pemasukan.
  - Total Pengeluaran bulanan + persentase rasio terhadap pemasukan.
  - Sisa Saldo otomatis lengkap dengan indikator status (`Saldo Aman`, `Perlu Hemat`, `Saldo Kritis`) dan sisa hari bulan berjalan.
  - Daftar 6 transaksi terbaru dengan aksi cepat **Detail** (modal), **Edit**, dan **Hapus** (konfirmasi modal).
- **Catat & Edit Transaksi**: Pilihan jenis transaksi (`Pemasukan` / `Pengeluaran`), kategori dengan saran cepat (*quick chips*), nominal Rupiah, tanggal, dan catatan opsional.
- **Riwayat Transaksi Lengkap**: Pencarian kategori/catatan, filter jenis & bulan, ringkasan hasil filter, paginasi, dan **Export CSV** (kompatibel dengan Microsoft Excel).
- **Endpoint Health Check**: `GET /health` untuk memverifikasi status aplikasi & koneksi database Supabase PostgreSQL.

---

## Menjalankan Secara Lokal

Mode lokal bawaan menggunakan SQLite agar aplikasi bisa langsung dicoba tanpa kredensial eksternal:

```bash
composer install
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

**Akun Demo (hasil seeder):**
- Email: `mahasiswa@kampus.ac.id`
- Password: `password123`

---

## Menghubungkan ke Database Supabase (PostgreSQL)

1. Buat project baru di [Supabase](https://supabase.com).
2. Buka **SQL Editor** di Supabase Dashboard, lalu jalankan isi file [`supabase/schema.sql`](supabase/schema.sql) **atau** jalankan `php artisan migrate --force` dari lokal dengan kredensial Supabase.
3. Ambil kredensial **Connection String (Transaction Pooler, port `6543`)** dari **Project Settings -> Database**, lalu sesuaikan `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<password-database-anda>
DB_SSLMODE=require
DB_PGSQL_EMULATE_PREPARES=true
```

---

## Deployment ke Vercel

Proyek ini sudah dilengkapi `vercel.json`, `api/index.php`, `.vercelignore`, serta penyesuaian storage `/tmp` di `bootstrap/app.php`.

1. Push repository ke GitHub/GitLab/Bitbucket, atau gunakan Vercel CLI (`vercel --prod`).
2. Di **Vercel Project Settings -> Environment Variables**, tambahkan variabel berikut:
   - `APP_KEY` (salin dari `php artisan key:generate --show`)
   - `APP_URL` (contoh: `https://sakukampus.vercel.app`)
   - `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD` (dari Supabase Transaction Pooler)
   - Opsional: `DB_URL` jika ingin memakai connection string penuh.
3. Deploy — Vercel akan menjalankan `npm run build` untuk aset Tailwind/Vite dan mengarahkan request dinamis ke `api/index.php` (`vercel-php@0.9.0`).
4. Verifikasi koneksi database melalui `https://<domain-vercel-anda>/health`.
"# MiniProjek-SistemKeuangan" 
