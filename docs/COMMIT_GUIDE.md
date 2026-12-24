# Panduan commit per prompt

Jalankan perintah dari root repositori. Perubahan prompt 4 sampai 7 berbagi beberapa berkas, sehingga bagian berkas bersama perlu dipilih dengan `git add -p`. Tinjau `git diff --cached` sebelum setiap commit.

Untuk berkas baru yang perlu dibagi, jalankan `git add -N <berkas>` lalu `git add -p <berkas>`. Pilih `s` untuk membagi bagian yang ditampilkan atau `e` untuk menyunting patch yang akan masuk ke commit. Berkas baru yang utuh dapat langsung ditambahkan dengan `git add`.

## Prompt 1 dan 2

Kerangka Laravel dan model sudah tercakup dalam commit `8ec4c1d`.

## Prompt 3

Paket, resource konten, dan tes pemetaan tersedia. Panel dan pengaturan akun admin masih belum selesai. Tinjau perubahan Composer secara terpisah sebelum memasukkannya.

```sh
git add -p PROJECT/composer.json
git add PROJECT/composer.lock
git add -N PROJECT/app/Filament/Resources
git add -p PROJECT/app/Filament/Resources
git add PROJECT/tests/Feature/PortfolioResourcesTest.php
git diff --cached
git commit -m "Tambahkan resource konten Filament"
```

Tunda bagian kolom terjemahan pada resource sampai prompt 7. Commit ini menandai resource konten yang sudah dibuat.

## Prompt 4

Tambahkan tampilan beranda dan tesnya. Pada berkas bersama, pilih bagian beranda dan tata letak terlebih dahulu. Tunda integrasi formulir, blog, bahasa Inggris, dan filter.

```sh
git add PROJECT/resources/views/portfolio/art.blade.php
git add -N PROJECT/resources/views/layouts/portfolio.blade.php PROJECT/app/Http/Controllers/PortfolioController.php PROJECT/resources/views/portfolio/home.blade.php PROJECT/resources/views/portfolio/work.blade.php PROJECT/lang/id/portfolio.php
git add -p PROJECT/resources/views/layouts/portfolio.blade.php PROJECT/app/Http/Controllers/PortfolioController.php PROJECT/resources/views/portfolio/home.blade.php PROJECT/resources/views/portfolio/work.blade.php PROJECT/lang/id/portfolio.php
git add -p PROJECT/routes/web.php PROJECT/resources/css/app.css PROJECT/resources/js/app.js
git add PROJECT/tests/Feature/PortfolioHomeTest.php
git diff --cached
git commit -m "Bangun beranda portofolio responsif"
```

Untuk berkas baru yang sudah memakai terjemahan, patch tahap ini perlu disunting dengan `e` agar memakai teks Indonesia dan rute beranda saja. Periksa rute yang dirujuk sebelum commit.

## Prompt 5

Masukkan detail karya, filter, showreel, konfigurasi WhatsApp, dan tesnya. Pilih bagian terkait dari berkas bersama.

```sh
git add PROJECT/config/portfolio.php PROJECT/resources/js/portfolio-work.js PROJECT/resources/css/work.css
git add PROJECT/resources/views/portfolio/karya.blade.php PROJECT/resources/views/portfolio/work-image.blade.php PROJECT/resources/views/portfolio/showreel.blade.php
git add PROJECT/tests/Feature/PortfolioWorkTest.php
git add -p PROJECT/.env.example PROJECT/routes/web.php PROJECT/app/Http/Controllers/PortfolioController.php PROJECT/resources/views/portfolio/home.blade.php PROJECT/resources/views/portfolio/work.blade.php PROJECT/resources/css/app.css PROJECT/resources/js/app.js
git diff --cached
git commit -m "Tambahkan filter karya dan showreel"
```

## Prompt 6

Masukkan formulir, penyimpanan pesan, dan tesnya. Kontrol anti-spam yang diminta PRD belum diterapkan.

```sh
git add PROJECT/app/Http/Requests/StorePesanRequest.php PROJECT/app/Livewire/ContactForm.php
git add PROJECT/resources/views/livewire/contact-form.blade.php PROJECT/resources/css/contact.css PROJECT/tests/Feature/ContactFormTest.php
git add -p PROJECT/resources/views/portfolio/home.blade.php PROJECT/resources/css/app.css
git diff --cached
git commit -m "Tambahkan formulir kontak dan penyimpanan pesan"
```

## Prompt 7

Masukkan blog, terjemahan antarmuka dan konten, serta perubahan tema yang belum masuk. Tinjau seluruh sisa perubahan.

```sh
git add PROJECT/app/Http/Middleware/SetPortfolioLocale.php PROJECT/app/Models/Concerns/HasPortfolioTranslations.php
git add PROJECT/database/migrations/2026_12_25_000001_add_english_content_columns.php PROJECT/lang/en/portfolio.php
git add PROJECT/tests/Feature/PortfolioLanguageTest.php PROJECT/resources/views/portfolio/blog.blade.php PROJECT/resources/views/portfolio/artikel.blade.php
git add PROJECT/database/seeders/DatabaseSeeder.php PROJECT/database/seeders/LayananSeeder.php PROJECT/tests/Feature/LayananSeederTest.php
git add -p PROJECT/app/Models PROJECT/app/Filament/Resources PROJECT/routes/web.php PROJECT/app/Http/Controllers/PortfolioController.php
git add -p PROJECT/resources/views PROJECT/resources/css PROJECT/app/Livewire PROJECT/app/Http/Requests PROJECT/lang
git diff --cached
git commit -m "Tambahkan blog dan bahasa Indonesia Inggris"
```

## Prompt 8

```sh
git add PROJECT/scripts/backup-database.sh docs/BACKUP.md docs/COMMIT_GUIDE.md
git diff --cached
git commit -m "Tambahkan skrip cadangan database harian"
```

Pemeriksaan tampilan ponsel telah dilakukan. Pemeriksaan keamanan belum dilakukan. Penjadwalan cadangan ke penyimpanan luar memerlukan lokasi tujuan di host.

## Pemeriksaan

Sebelum commit, jalankan `git diff --cached --stat` dan `git diff --cached`. Berkas yang masih memiliki perubahan untuk prompt berikutnya tetap terlihat di `git diff`. Jika bagian dari berkas bersama terlalu bercampur untuk dipisahkan dengan `git add -p`, gunakan `e` untuk menyesuaikan patch dan periksa hasilnya.

Tes proyek dapat dijalankan dari folder `PROJECT` dengan `docker compose run --rm app php artisan test`. Tes tersebut membaca berkas di working tree. Untuk menguji persis isi commit, jalankan tes setelah checkout commit pada salinan proyek terpisah.
