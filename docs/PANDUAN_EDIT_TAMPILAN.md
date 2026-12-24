# Panduan struktur dan cara mengedit tampilan

Semua kode Laravel berada di `PROJECT/`. Mulailah dari file Blade jika ingin mengubah susunan halaman. Gunakan panel admin untuk mengubah data karya dan layanan.

## Peta folder

```text
PROJECT/
├── resources/
│   ├── views/
│   │   ├── layouts/portfolio.blade.php
│   │   ├── portfolio/
│   │   │   ├── home.blade.php
│   │   │   ├── work.blade.php
│   │   │   ├── gallery.blade.php
│   │   │   ├── work-image.blade.php
│   │   │   ├── karya.blade.php
│   │   │   ├── blog.blade.php
│   │   │   ├── artikel.blade.php
│   │   │   ├── showreel.blade.php
│   │   │   └── art.blade.php
│   │   └── livewire/contact-form.blade.php
│   ├── css/
│   │   ├── app.css
│   │   ├── work.css
│   │   └── contact.css
│   └── js/
│       ├── app.js
│       └── portfolio-work.js
├── lang/
│   ├── id/portfolio.php
│   └── en/portfolio.php
├── app/
│   ├── Filament/Resources/
│   ├── Http/Controllers/PortfolioController.php
│   └── Livewire/ContactForm.php
└── routes/web.php
```

## Cari file berdasarkan perubahan

| Yang ingin diubah | File di dalam `PROJECT/` |
| --- | --- |
| Susunan beranda, judul utama, urutan bagian | `resources/views/portfolio/home.blade.php` |
| Logo, menu, header dan footer | `resources/views/layouts/portfolio.blade.php` |
| Kartu portofolio dan jendela saat diklik | `resources/views/portfolio/work.blade.php` |
| Slideshow dan gambar sampul | `resources/views/portfolio/gallery.blade.php` dan `work-image.blade.php` |
| Halaman detail karya | `resources/views/portfolio/karya.blade.php` |
| Daftar blog dan detail artikel | `resources/views/portfolio/blog.blade.php` dan `artikel.blade.php` |
| Ilustrasi dan showreel di bagian atas | `resources/views/portfolio/art.blade.php` dan `showreel.blade.php` |
| Warna, ukuran, jarak dan tampilan ponsel | `resources/css/app.css` |
| Gaya kartu dan slideshow | `resources/css/work.css` |
| Gaya formulir kontak | `resources/css/contact.css` |
| Perilaku menu dan tema | `resources/js/app.js` |
| Perilaku filter dan galeri | `resources/js/portfolio-work.js` |
| Teks antarmuka Indonesia dan Inggris | `lang/id/portfolio.php` dan `lang/en/portfolio.php` |
| Susunan kolom dan formulir admin | `app/Filament/Resources/` |

## Cara membaca Blade

`@extends('layouts.portfolio')` memakai layout bersama. `@section('content')` mengisi bagian utama layout. `@include('portfolio.work')` menampilkan isi file `portfolio/work.blade.php` di lokasi tersebut.

Contoh mengubah judul utama, buka `home.blade.php` dan ubah teks dalam elemen `<h1>`. Untuk mengubah teks yang dipanggil dengan `__('portfolio.hero.intro')`, cari bagian `hero` dan kunci `intro` di kedua file bahasa. Pertahankan nama kuncinya agar pemanggilan tetap berjalan.

Contoh mengubah warna aksen, buka `resources/css/app.css` dan cari `--accent` pada bagian `:root` dan `:root[data-theme="dark"]`. Sebagian elemen memiliki warna sendiri, sehingga perubahan warna elemen tertentu mungkin perlu dilakukan pada kelas CSS terkait.

## Konten dan tampilan

Judul, deskripsi dan gambar karya dapat diedit melalui panel admin di `/admin`. Blade menampilkan data tersebut melalui variabel seperti `$item` dan pemanggilan `localized('judul')`. Terjemahan konten database diproses oleh layanan terjemahan dan worker. Teks antarmuka tetap dikelola melalui file bahasa.

Controller mengambil data untuk halaman, sedangkan `routes/web.php` menghubungkan alamat dengan halaman. Untuk perubahan visual biasa, mulai dari Blade dan CSS.

## Melihat hasil perubahan

Jalankan perintah berikut dari root repositori.

```sh
cd PROJECT
docker compose up -d
docker compose run --rm app npm run build
```

Buka http://localhost:8000 dan muat ulang halaman. Perubahan Blade dan file bahasa biasanya terlihat setelah muat ulang. Jalankan kembali build setelah mengubah CSS atau JavaScript. Untuk membersihkan cache tampilan jika diperlukan, jalankan perintah berikut dari `PROJECT/`.

```sh
docker compose run --rm app php artisan view:clear
```

Periksa halaman beranda, kartu dan slideshow karya, serta tampilan ponsel dan tema gelap setelah mengubah gaya.
