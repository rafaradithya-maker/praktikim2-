# Praktikum 2 - Vercel Deployment

Aplikasi PHP sederhana untuk login, dashboard, dan manajemen catatan dengan fallback data BPS.

## Struktur Proyek

- `index.php` - halaman login/register
- `dashboard.php` - halaman dashboard dan data BPS
- `dashnoard.php` - isi dashboard sebenarnya
- `profil.php` / `profile.php` - manajemen catatan pengguna
- `logout.php` - logout
- `config.php` - konfigurasi koneksi MySQL
- `database/schema.sql` - skema database MySQL
- `api/data.php` - serverless endpoint PHP untuk data indikator
- `vercel.json` - konfigurasi deployment Vercel PHP
- `bps-sample.json` - data sample BPS fallback

## Deploy ke Vercel

1. Push kode ini ke GitHub.
2. Masuk ke `https://vercel.com`.
3. Klik `Add New` -> `Project`.
4. Pilih repository GitHub Anda.
5. Pilih `Framework Preset` -> `Other`.
6. Deploy.

## Keterangan

- Vercel akan menjalankan PHP pada `api/*.php` sesuai `vercel.json`.
- Jika runtime `vercel-php@0.7.1` error, bisa ganti ke `vercel-php@0.9.0`.
- `api/data.php` menyediakan data indikator BPS sample untuk dashboard.
