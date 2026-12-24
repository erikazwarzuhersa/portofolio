# AGENTS.md

- Baca docs/PRD.md sebelum bekerja.
- Stack: Laravel (versi stabil terbaru), Filament, Blade, Tailwind, MariaDB, Docker Compose.
- Ikuti konvensi Laravel: migration, Eloquent, Form Request.
- Rahasia hanya di .env (tidak di-commit). APP_DEBUG=false di produksi.
- Validasi semua input, pakai CSRF dan rate limit.
- Desain mobile-first, minimalis, aksen biru, tema terang/gelap.
- Teks antarmuka memakai file bahasa id dan en.
- Kode Laravel ada di folder PROJECT/. Jalankan perintah artisan, composer, dan npm di dalamnya, lewat Docker.
- Kerjakan satu tugas, tulis tes, jelaskan cara mengujinya, lalu berhenti.
