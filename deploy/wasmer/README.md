# Deploy cadangan ke Wasmer Edge (tanpa Anybuild)

Jalur ini dipakai **hanya** saat builder Anybuild milik Wasmer rusak (mis. bug mise/ubi, wasmer#7259).
Workflow `wasmer-fallback-deploy` berjalan **manual saja** dan tidak mengganggu deploy otomatis Wasmer yang ada.
Paket dibangun di GitHub Actions (composer + npm build), lalu diunggah dengan `wasmer deploy`.

Berkas terkait: `.github/workflows/wasmer-fallback-deploy.yml`, `deploy/wasmer/wasmer.toml`,
`deploy/wasmer/app.yaml`, `deploy/wasmer/prepare.sh`. Berkas ini sengaja tidak ada di root repo
supaya Anybuild tidak ikut membacanya.

## 1. Membuat WASMER_TOKEN
1. Masuk ke dashboard Wasmer (https://wasmer.io) dengan akun pemilik app.
2. Buka Settings, menu Access Tokens, buat token baru (beri nama mis. `github-fallback`).
3. Di GitHub: Settings repo, Secrets and variables, Actions, New repository secret, nama `WASMER_TOKEN`, isi dengan token tadi.
4. Token jangan ditempel di chat/issue. Cabut token dari dashboard bila bocor atau jalur ini tidak dipakai lagi.

## 2. Menyiapkan app tujuan (sekali saja)
Env dan secret **tidak** ikut dari repo. Isi di app tujuan (dashboard Wasmer, atau `wasmer app secrets create NAMA NILAI`):
`APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, kredensial database (`DB_*`),
`SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`, kredensial Google Drive/S3 bila dipakai,
dan untuk Login with Google: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`,
`GOOGLE_REDIRECT_URI=https://www.lettelittle.com/auth/google/callback`
(daftarkan URL yang sama di Google Cloud Console).
Disarankan juga `LOG_CHANNEL=stderr` (filesystem paket bersifat baca-saja) dan `INERTIA_SSR_ENABLED=false`
bila tidak ada proses SSR. Samakan nilainya dengan app produksi saat ini.

## 3. Menjalankan workflow
GitHub, tab Actions, `wasmer-fallback-deploy`, Run workflow. Masukan:
- `dry_run` (bawaan **true**): hanya membangun dan memvalidasi paket (`wasmer package build`), tanpa token. Jalankan ini dulu.
- `owner`, `app_name`: bawaan `slamets24` dan `lette-little-fallback`, yaitu app **baru** sehingga produksi tidak tersentuh.
  Cek hasilnya di `https://lette-little-fallback.wasmer.app`.
- `activate` (bawaan false): bila false versi diunggah dengan `--no-default` (tidak menjadi versi aktif).
- `run_migrations` (bawaan false): bila true, job post-deployment menjalankan `php artisan migrate --force`.

Urutan aman: (1) dry run, (2) deploy ke `lette-little-fallback` dengan env disalin, uji situs dan login Google,
(3) baru cutover: isi `app_name` dengan nama app produksi, `dry_run=false`, `activate=true`.

## 4. Migrasi dan seeder
- Migrasi baru yang belum jalan di produksi: `2026_12_16_000000_add_google_id_to_users_table` (kolom `google_id`).
  Jalankan dengan `run_migrations=true` **atau** manual dari mesin yang punya akses database:
  `php artisan migrate --force` dengan `DB_*` produksi. Cadangkan database dulu.
- Seeder katalog (`CatalogSeeder`, berubah di PR #10) tidak dijalankan otomatis. Jalankan hanya bila perlu dan
  setelah paham efeknya pada data: `php artisan db:seed --class=CatalogSeeder --force`.
- Jangan menjalankan migrasi ke database produksi dari app uji sebelum ada cadangan.

## 5. Rollback
- Deploy dengan `activate=false` tidak mengubah versi aktif: tidak perlu rollback, cukup abaikan versi itu.
- Bila sudah `activate=true`: di dashboard Wasmer, app, Deployments, pilih versi sebelumnya, Set as active/Rollback.
- Kembali ke jalur Anybuild: setelah Anybuild 0.34.1 rilis, tekan Retry pada deployment di dashboard. Workflow ini boleh dibiarkan atau dihapus.
- Migrasi database tidak otomatis ter-rollback; `php artisan migrate:rollback --step=1` hanya bila migrasi terakhir memang harus dibatalkan.

## 6. Batasan yang perlu diketahui
- Belum pernah diuji dengan token dan runtime asli Wasmer; mulai dari app uji.
- Memakai PHP 8.4 lewat paket `phpix/phpix-84-64bit@=0.3.1`. Ekstensi PHP yang tersedia di phpix belum diverifikasi
  terhadap kebutuhan aplikasi (pdo_pgsql, intl, gd, zip, bcmath).
- Tidak ada `config:cache` saat build (env baru ada saat runtime). Daemon SSR Inertia tidak berjalan.
- Paket diberi `private = true`, tetapi tetap tidak boleh berisi rahasia: `.env` dikecualikan oleh `prepare.sh`.
