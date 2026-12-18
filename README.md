# Toko Buku

Aplikasi toko buku berbasis Laravel. Proyek ini menggunakan Laravel Sail dan Docker Compose untuk menjalankan aplikasi serta database MySQL.

## Teknologi

- Laravel
- PHP 8.5 melalui image `sail-8.5/app`
- MySQL 8.4
- Laravel Sail
- Docker Compose
- Node.js dan Vite untuk aset frontend

## Layanan Docker

Konfigurasi ada di `compose.yaml`:

| Layanan | Kegunaan | Port host |
|---|---|---:|
| `laravel.test` | Aplikasi Laravel | `80` |
| `laravel.test` | Vite | `5173` |
| `mysql` | Database MySQL | `3307` |

Port dapat diatur melalui file `.env`. Periksa nilai `APP_PORT`, `VITE_PORT`, dan `FORWARD_DB_PORT` jika port default sedang digunakan.

## Persiapan

Pastikan Docker dan Docker Compose sudah terpasang dan berjalan. Proyek juga menggunakan Laravel Sail yang tersedia di `vendor/bin/sail`.

Jika file `.env` belum tersedia, buat salinannya dari `.env.example`:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi `.env` bila diperlukan. Berdasarkan konfigurasi proyek, database dijalankan dalam container MySQL; gunakan port host `3307` bila menghubungkan klien database dari komputer lokal. Aplikasi di dalam jaringan Docker berkomunikasi dengan layanan database bernama `mysql`.

## Menjalankan proyek

Dari folder utama proyek, jalankan:

```bash
./vendor/bin/sail up -d
```

Periksa status layanan:

```bash
docker compose ps
```

Jika semua layanan berjalan, buka aplikasi di:

```text
http://localhost
```

Untuk menghentikan layanan:

```bash
./vendor/bin/sail down
```

Perintah `down` menghentikan dan menghapus container serta jaringan proyek. Volume database bernama `sail-mysql` tidak dihapus oleh perintah tersebut.

## Perintah Laravel

Jalankan perintah Artisan melalui Sail, misalnya:

```bash
./vendor/bin/sail artisan
./vendor/bin/sail artisan migrate
```

Jalankan tes:

```bash
./vendor/bin/sail artisan test
```

## Aset frontend

Pasang dependensi Node.js jika diperlukan:

```bash
npm install
```

Jalankan Vite dalam mode pengembangan:

```bash
npm run dev
```

Buat aset untuk produksi:

```bash
npm run build
```

## Catatan

- Jangan masukkan file `.env` atau kredensial database ke repositori publik.
- Jika aplikasi gagal dimulai karena port sedang digunakan, ubah port terkait di `.env`, lalu jalankan kembali `./vendor/bin/sail up -d`.
- Lihat `compose.yaml` dan `.env.example` untuk detail konfigurasi layanan dan variabel lingkungan.