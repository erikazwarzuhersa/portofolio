# Cadangan database harian

Skrip membuat dump MariaDB terkompresi. Tentukan direktori tujuan pada media atau penyimpanan di luar homeserver yang sudah terpasang di host.

Jalankan dari root repositori setelah layanan database aktif.

```sh
BACKUP_DIR=/path/ke/penyimpanan-eksternal/portofolio bash PROJECT/scripts/backup-database.sh
```

Skrip mencetak lokasi berkas ketika selesai. Jalankan `gzip -t` pada berkas hasil untuk memeriksa format kompresinya.

Untuk menjalankan setiap hari, jadwalkan perintah yang sama melalui cron di host. Contoh berikut perlu disesuaikan dengan lokasi repositori, direktori tujuan, dan PATH Docker pada host. Jam mengikuti zona waktu host.

```cron
0 2 * * * BACKUP_DIR=/path/ke/penyimpanan-eksternal/portofolio /bin/bash /path/ke/portofolio/PROJECT/scripts/backup-database.sh
```

Periksa bahwa penyimpanan eksternal terpasang sebelum jadwal berjalan. Retensi dan pemulihan belum diotomatisasi.
