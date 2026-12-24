# PRD Landing Page Portofolio

Erik Azwar Zuhersa · 24 Desember 2026

## Ringkasan

Website portofolio satu halaman utama plus blog untuk menampilkan empat keahlian secara setara: video dan motion graphic, multimedia event, website dan server, serta servis laptop dan komputer. Erik berpengalaman 4 tahun dan melayani area Papua Barat.

## Tujuan dan target

- Mendatangkan klien, mendukung lamaran kerja, dan membangun personal branding.
- Pengunjung sasaran: EO dan panitia acara, UMKM dan perusahaan, instansi dan sekolah, perorangan, serta perekrut.
- Tindakan utama: chat WhatsApp ke [081340460657](https://wa.me/6281340460657).

Ukuran keberhasilan awal (usulan): ada chat WhatsApp dari web pada bulan pertama, dan halaman nyaman dibuka di HP dengan koneksi seluler.

## Struktur halaman

| Bagian | Isi |
| --- | --- |
| Beranda | Nama, judul “Multimedia Creator & IT Support”, showreel, tombol WhatsApp |
| Tentang saya | Profil, 4 tahun pengalaman, area layanan |
| Layanan | Empat layanan dengan porsi setara, tanpa harga |
| Portofolio | Kartu karya dengan filter per layanan |
| Homelab | Perangkat, sistem, catatan eksperimen server dan AI agent |
| Testimoni dan klien | Disembunyikan sampai ada isinya |
| FAQ | Area layanan, cara memesan, lama pengerjaan, layanan jarak jauh |
| Kontak | Formulir dan tombol WhatsApp |

Blog berada di halaman terpisah.

## Desain

- Minimalis, banyak ruang kosong, warna aksen biru.
- Pengunjung bisa berganti tema terang dan gelap.
- Dua bahasa: Indonesia (utama) dan Inggris.
- Mengutamakan tampilan HP.

## Kebutuhan fitur

| Fitur | Syarat selesai |
| --- | --- |
| Showreel | Video disematkan dari YouTube dan baru dimuat saat diputar |
| Filter portofolio | Karya tersaring tanpa memuat ulang halaman |
| Formulir kontak | Berisi nama, kontak, layanan, pesan; ada anti-spam; pesan tersimpan di admin |
| Dua bahasa | Tombol ID/EN di semua halaman |
| Blog | Tulis, ubah, dan terbitkan artikel dari admin |
| Halaman admin | Login aman untuk mengubah karya, layanan, FAQ, dan testimoni |

## Teknis dan hosting

- **Stack:** Laravel dengan Filament untuk admin, MariaDB, dan Docker. Filament mempercepat pembuatan CRUD sehingga target 1 minggu masih mungkin, meski padat.
- **Hosting:** homeserver sendiri, diakses lewat Cloudflare Tunnel agar tidak perlu IP publik atau membuka port router.
- **Domain:** akan dibeli, misalnya erikazwar.com (ketersediaan belum dicek).
- **Keamanan:** HTTPS, sandi kuat, autentikasi dua langkah untuk admin, pembaruan rutin.
- **Cadangan:** backup harian ke lokasi di luar homeserver.

## Jadwal 1 minggu

Target rilis: 31 Desember 2026.

| Hari | Pekerjaan |
| --- | --- |
| 1 | Beli domain, siapkan server, Docker, dan tunnel |
| 2 | Kumpulkan foto, video, dan teks |
| 3–4 | Desain dan bagian halaman utama |
| 5 | Portofolio, filter, formulir, blog |
| 6 | Versi Inggris dan tema gelap |
| 7 | Uji di HP, backup, rilis |

Jika waktu tidak cukup, versi Inggris dan blog ditunda ke tahap kedua.

## Risiko

| Risiko | Penanganan |
| --- | --- |
| Bahan belum ada | Mulai dengan 3 karya, boleh berupa proyek contoh yang diberi label jelas |
| Listrik atau internet rumah putus | Pakai UPS; siapkan hosting cadangan bila sering mati |
| Server diretas | Pisahkan web dari perangkat lain di jaringan rumah |

## Yang masih perlu dilengkapi

- [ ] Alamat email dan akun media sosial
- [ ] Foto profil dan logo
- [ ] Minimal 3 karya dan 1 showreel
- [ ] Nama klien atau testimoni yang sudah diizinkan tampil
- [ ] Pilihan nama domain

## Use case diagram

*Diagram: Use case pengunjung dan admin (use case diagram)*

+ Pengunjung melihat dan menghubungi, admin mengelola isi
+ Pengunjung
+ Admin
+ Lihat dan filter portofolio
+ Putar showreel
+ Baca blog dan FAQ
+ Ganti bahasa dan tema
+ Kirim formulir kontak
+ Chat WhatsApp
+ Login 1 langkah
+ Kelola karya dan layanan
+ Tulis artikel blog
+ Baca pesan masuk
+ Pengunjung — Lihat dan filter portofolio, Putar showreel, Baca blog dan FAQ, Ganti bahasa dan tema, Kirim formulir kontak, Chat WhatsApp
+ Admin — Login 1 langkah, Kelola karya dan layanan, Tulis artikel blog, Baca pesan masuk

## Flowchart pengunjung

*Diagram: Alur pengunjung sampai menghubungi (flowchart pengunjung)*

+ Setiap pengunjung diarahkan ke WhatsApp atau formulir
+ Buka website
+ Lihat layanan dan karya
+ Tertarik?
+ Pilih cara menghubungi
+ Tombol WhatsApp
+ Isi formulir
+ Valid dan bukan spam?
+ Chat terbuka
+ ya: simpan di admin, tampilkan sukses
+ Buka website → Lihat layanan dan karya
+ Lihat layanan dan karya → Tertarik?
+ Tertarik? → Pilih cara menghubungi: ya
+ Tertarik? → Lihat layanan dan karya: belum, baca lagi
+ Pilih cara menghubungi → Tombol WhatsApp
+ Pilih cara menghubungi → Isi formulir
+ Isi formulir → Valid dan bukan spam?
+ Tombol WhatsApp → Chat terbuka
+ Valid dan bukan spam? → Isi formulir: tidak

## Arsitektur deployment

*Diagram: Arsitektur deployment di homeserver (arsitektur deployment)*

+ Web berjalan di rumah tanpa membuka port router
+ Homeserver (Docker)
  + cloudflared
  + Laravel
  + MariaDB
  + Backup ke luar
+ Pengunjung
+ Cloudflare HTTPS
+ Pengunjung → Cloudflare HTTPS
+ cloudflared → Cloudflare HTTPS: tunnel keluar
+ cloudflared → Laravel
+ Laravel → MariaDB
+ MariaDB → Backup ke luar

## Relasi data

*Diagram: Relasi data konten (relasi data)*

+ Layanan menjadi pusat: karya dan pesan merujuk ke sana
+ Karya · judul, peran, tahun · gambar, video, tautan · layanan\_id
+ Layanan · nama, deskripsi · urutan
+ Pesan · nama, kontak, isi · tanggal, layanan\_id
+ Testimoni · nama, isi, izin tampil · karya\_id (opsional)
+ FAQ · pertanyaan, jawaban
+ Artikel · judul, isi, tanggal
+ Karya — Layanan: N : 1
+ Layanan — Pesan: 1 : N
+ Karya — Testimoni: 1 : N

## Sitemap

- Beranda `/`: hero dan showreel, tentang, layanan, portofolio, homelab, testimoni, FAQ, kontak
- Detail karya `/karya/{slug}`
- Blog `/blog` dan artikel `/blog/{slug}`
- Versi Inggris `/en/`
- Admin `/admin`

## Panduan untuk Codex

Simpan PRD ini sebagai `docs/PRD.md` di proyek. Buat juga `AGENTS.md` berisi aturan berikut.

```markdown
# AGENTS.md
- Baca docs/PRD.md sebelum bekerja.
- Stack: Laravel (versi stabil terbaru), Filament, Blade, Tailwind, MariaDB, Docker Compose.
- Ikuti konvensi Laravel: migration, Eloquent, Form Request.
- Rahasia hanya di .env (tidak di-commit). APP_DEBUG=false di produksi.
- Validasi semua input, pakai CSRF dan rate limit.
- Desain mobile-first, minimalis, aksen biru, tema terang/gelap.
- Teks antarmuka memakai file bahasa id dan en.
- Kerjakan satu tugas, tulis tes, jelaskan cara mengujinya, lalu berhenti.
```

Pakai prompt ini satu per satu, dan uji hasilnya sebelum lanjut.

1. Buat proyek Laravel dengan docker-compose.yml untuk aplikasi, MariaDB, dan cloudflared, beserta .env.example.
2. Buat migration dan model: Layanan, Karya, Testimoni, FAQ, Pesan, Artikel. Relasi: Karya dan Pesan milik Layanan; Testimoni boleh terhubung ke Karya.
3. Pasang Filament, buat resource admin untuk semua model, dan aktifkan autentikasi dua langkah.
4. Buat beranda dengan Blade dan Tailwind sesuai tabel struktur halaman.
5. Tambahkan filter portofolio, showreel YouTube yang dimuat saat diklik, dan tombol WhatsApp ke 6281340460657.
6. Buat formulir kontak dengan Form Request, honeypot, dan rate limit; simpan sebagai Pesan.
7. Tambahkan blog, dua bahasa (ID/EN) untuk antarmuka dan konten, dan tombol tema terang/gelap.
8. Buat skrip backup harian, lalu periksa keamanan dan tampilan di HP.
