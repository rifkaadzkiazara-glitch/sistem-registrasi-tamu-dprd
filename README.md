# Sistem Registrasi Tamu DPRD Kota Bogor

Aplikasi Laravel untuk registrasi tamu, pengelolaan kunjungan, dokumentasi foto,
dan rekap kunjungan PDF. Lingkungan lokal menggunakan Docker Compose dengan
PHP 8.1, MySQL 8.0, dan MinIO untuk penyimpanan foto.

## 1. Siapkan kebutuhan

- Git.
- Docker Desktop dengan Docker Compose. Jalankan Docker Desktop sebelum melanjutkan.
- Koneksi internet untuk mengunduh image dan dependensi saat build pertama.
- Port lokal `8000`, `9100`, dan `9101` tersedia.

PHP, Composer, MySQL, dan Node.js tidak perlu dipasang di komputer untuk menjalankan
aplikasi melalui Docker. Dependensi PHP dipasang saat build image.

Periksa Docker melalui terminal:

```sh
docker version
docker compose version
```

Pastikan `docker version` menampilkan bagian Client dan Server tanpa error koneksi.

## 2. Ambil proyek

Untuk menggunakan perubahan Docker yang tersedia di branch PR:

```sh
git clone --branch feat/docker-minio-ui https://github.com/Shofyan/sistem-registrasi-tamu-dprd.git
cd sistem-registrasi-tamu-dprd
```

Jika proyek sudah ada di komputer, buka terminal di direktori proyek yang berisi
`compose.yaml`. Setelah PR digabungkan, perubahan juga dapat diambil dari branch
`main` repository asal.

Tidak perlu menyalin `.env.example` ke `.env` di komputer. Container otomatis
menyiapkan `.env` dan `APP_KEY` di volume `app_config`; konfigurasi database dan
MinIO diberikan oleh Compose.

## 3. Build dan jalankan container

```sh
docker compose up -d --build
```

Build pertama memerlukan waktu untuk mengunduh image dan memasang dependensi.
Compose akan menjalankan:

| Service | Fungsi |
| --- | --- |
| `db` | Database MySQL dengan volume persisten |
| `minio` | Penyimpanan foto melalui API S3 |
| `minio-init` | Membuat bucket `dokumentasi` dan mengatur akses baca foto |
| `app` | Menyiapkan APP_KEY, menjalankan migrasi, dan menjalankan Laravel |

Periksa status dan log:

```sh
docker compose ps -a
docker compose logs --tail=50 app minio-init
```

`db` dan `minio` harus berstatus `healthy`, serta `app` berstatus `Up`.
`minio-init` berstatus `Exited (0)` adalah normal: tugas persiapannya sudah selesai.
Tunggu sampai log aplikasi menampilkan `Server running` sebelum menjalankan seed.

## 4. Isi data contoh (seed)

```sh
docker compose exec app php artisan db:seed --force
```

Seeder menambahkan **3 tamu dan 3 kunjungan contoh** dengan status Terdaftar dan
Terlaksana. Seed aman dijalankan ulang: data contoh yang sama tidak digandakan.
Seeder tidak membuat file dokumentasi; foto dapat diunggah melalui aplikasi.
Migrasi dijalankan otomatis setiap container aplikasi dimulai, tanpa menghapus data.

Untuk melihat status migrasi:

```sh
docker compose exec app php artisan migrate:status
```

## 5. Buka aplikasi dan login

| Halaman | Alamat |
| --- | --- |
| Beranda | http://localhost:8000 |
| Registrasi tamu | http://localhost:8000/registrasi |
| Login admin | http://localhost:8000/admin/login |
| Dashboard | http://localhost:8000/admin/dashboard |
| Data tamu | http://localhost:8000/admin/tamu |
| Data kunjungan | http://localhost:8000/admin/kunjungan |
| Dokumentasi | http://localhost:8000/admin/dokumentasi |
| Rekap | http://localhost:8000/admin/rekap |

Login admin menggunakan:

- Email: `admin@dprd.go.id`
- Password: `admin123`

Akun ini sudah ditentukan di `AdminController`, bukan dibuat oleh seeder.

Untuk mencoba penyimpanan MinIO, buka **Dokumentasi**, pilih kunjungan, unggah foto,
dan pastikan foto muncul. Format yang diterima: JPG, JPEG, PNG, atau WEBP, dengan
batas validasi aplikasi 5 MB. Batas upload PHP container juga berlaku.

## 6. Buka MinIO

- Console: http://localhost:9101
- Username: `minioadmin`
- Password: `minio_local_password`
- Bucket: `dokumentasi`

File yang diunggah melalui aplikasi tersimpan pada prefix `dokumentasi/` di dalam
bucket. Aplikasi mengakses API melalui endpoint internal `http://minio:9000`,
sedangkan browser mengakses file melalui `http://localhost:9100/dokumentasi/<path>`.
Upload, URL foto, dan penghapusan file mengikuti disk S3 Laravel.

Bucket mengizinkan pembacaan foto publik; upload dan hapus memerlukan kredensial.
Konfigurasi ini untuk pengembangan lokal, dengan port layanan dibatasi ke localhost.
Image MinIO menggunakan mirror `dappros/minio` rilis `RELEASE.2025-09-07T16-13-09Z`
yang dikunci dengan digest di Compose karena registry upstream gagal diakses saat
penyiapan proyek.

## 7. Hentikan dan jalankan kembali

Hentikan container tanpa menghapus data:

```sh
docker compose down
```

Jalankan kembali:

```sh
docker compose up -d
```

MySQL, objek MinIO, penyimpanan lokal Laravel, dan APP_KEY disimpan dalam volume
Docker. Jangan gunakan `docker compose down -v` jika data masih diperlukan karena
opsi `-v` menghapus volume beserta data tersebut.

## 8. Terapkan perubahan kode

Kode aplikasi disalin ke image saat build. Setelah mengubah kode atau mengambil
perubahan Git, build ulang agar perubahan digunakan container:

```sh
git pull --ff-only
docker compose up -d --build
```

Seed tidak perlu dijalankan ulang kecuali ingin menambahkan kembali data contoh.
Jika browser masih menampilkan desain lama, gunakan **Cmd + Shift + R** di macOS
atau **Ctrl + Shift + R** di Windows/Linux.

## 9. Ubah port atau kredensial MinIO (opsional)

Buat file `.env.docker` di komputer untuk override Compose:

```dotenv
APP_PORT=8080
MINIO_PORT=9200
MINIO_CONSOLE_PORT=9201
MINIO_ROOT_USER=minioadmin
MINIO_ROOT_PASSWORD=ganti_password_lokal_anda
```

Jalankan dengan file tersebut:

```sh
docker compose --env-file .env.docker up -d --build
```

Dengan contoh ini, aplikasi tersedia di http://localhost:8080 dan console MinIO di
http://localhost:9201. Endpoint internal tetap `http://minio:9000`; Compose otomatis
menyesuaikan URL file publik dan kredensial aplikasi.

Gunakan opsi `--env-file .env.docker` yang sama pada perintah Compose berikutnya,
termasuk `exec`, `logs`, dan `down`. File `.env.docker` diabaikan Git melalui aturan
`.gitignore`; jangan menyimpan kredensial pribadi dalam repository.

## Pemecahan masalah

| Masalah | Langkah pemeriksaan |
| --- | --- |
| Tidak dapat terhubung ke Docker daemon | Jalankan Docker Desktop, lalu ulangi `docker version`. |
| Port sudah digunakan | Ubah port melalui `.env.docker` seperti contoh di atas. |
| Aplikasi belum bisa dibuka | Periksa `docker compose ps -a` dan `docker compose logs --tail=100 app db`. |
| Bucket belum siap atau upload gagal | Periksa `docker compose logs --tail=100 minio minio-init app`. |
| Foto tidak tampil | Pastikan port API MinIO dapat diakses dan URL file memakai port `MINIO_PORT` yang sesuai. |
| Upload ditolak karena ukuran | Periksa batas `upload_max_filesize` dan `post_max_size` PHP, selain batas validasi aplikasi. |
| Perubahan kode belum terlihat | Jalankan `docker compose up -d --build`, lalu refresh browser. |

Untuk membaca log secara langsung:

```sh
docker compose logs -f app
```

Tekan **Ctrl + C** untuk keluar dari tampilan log; container tetap berjalan.

## Pemeriksaan aplikasi

```sh
docker compose config --quiet
docker compose exec app php artisan test
```

## Lisensi

Proyek menggunakan Laravel, yang tersedia di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
