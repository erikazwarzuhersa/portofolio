# Galeri dan terjemahan otomatis

Di formulir Karya, unggah hingga lima gambar. Urutan gambar menentukan sampul dan urutan slideshow. Isi deskripsi proyek dalam bahasa Indonesia. Judul, peran, dan deskripsi diterjemahkan otomatis setelah disimpan.

Nama layanan, deskripsi layanan, isi testimoni, FAQ, dan artikel juga masuk antrean terjemahan saat berubah.

## Menjalankan layanan

Dari folder `PROJECT/` jalankan

```sh
docker compose up -d --build app worker translate
docker compose run --rm app php artisan migrate
docker compose run --rm app php artisan portfolio:translate
```

LibreTranslate mengunduh model bahasa saat pertama dijalankan. Worker memproses terjemahan di latar belakang. Periksa log dengan `docker compose logs -f worker translate`.

Selama terjemahan belum tersedia, halaman bahasa Inggris menampilkan teks Indonesia. Hasil terjemahan mesin dapat memerlukan penyuntingan kode atau penyempurnaan bahasa di kemudian hari.
