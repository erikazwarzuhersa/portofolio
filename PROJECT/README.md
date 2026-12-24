# Laravel Portofolio

Kerangka Laravel 13 dengan MariaDB dan Docker Compose. Semua perintah Artisan, Composer, dan npm dijalankan melalui layanan `app`.

## Menjalankan secara lokal

Jalankan dari folder `PROJECT/` setelah Docker Desktop atau Docker Engine aktif.

```sh
cp .env.example .env
docker compose build app
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose run --rm app npm install
docker compose run --rm app npm run build
docker compose run --rm app php artisan migrate
docker compose up -d
```

Buka http://localhost:8000. Halaman bawaan Laravel akan tampil. Untuk melihat status layanan dan log aplikasi, gunakan perintah berikut.

```sh
docker compose ps
docker compose logs app
```

Hentikan layanan dengan `docker compose down`. Data MariaDB tetap tersimpan dalam volume Compose.

## Cloudflared opsional

Layanan `cloudflared` hanya dijalankan melalui profile `tunnel`. Isi `CLOUDFLARE_TUNNEL_TOKEN` pada `.env` lokal dengan token tunnel milikmu sebelum menjalankannya. Token asli tidak disimpan di `.env.example`.

```sh
docker compose --profile tunnel up -d
```

Untuk menjalankan aplikasi lokal saja, cukup gunakan `docker compose up -d`.
