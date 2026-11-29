# ERD — Favorite Places

## 1. Deskripsi

Fitur Favorite Places memungkinkan pengguna menandai tempat
miliknya sebagai favorit melalui tombol bintang.

Tempat favorit ditampilkan sebelum tempat nonfavorit.
Di antara tempat favorit, tempat yang paling baru ditandai
akan ditampilkan terlebih dahulu.

## 2. Tabel users (Existing)

| Kolom | Keterangan |
|---|---|
| id | Primary key |
| name | Nama pengguna |
| email | Email pengguna |
| email_verified_at | Waktu verifikasi email, nullable |
| password | Password pengguna |
| remember_token |Token untuk fitur remember me pada autentikasi |
| created_at | Waktu pembuatan akun |
| updated_at | Waktu perubahan akun |


## 3. Tabel places (Existing + Perubahan)

| Kolom | Keterangan |
|---|---|
| id | Primary key |
| user_id | Foreign key ke users.id |
| name | Nama tempat |
| category | Kategori tempat |
| rating | Rating tempat |
| description | Deskripsi tempat |
| address | Alamat tempat |
| latitude | Koordinat latitude |
| longitude | Koordinat longitude |
| visit_date | Tanggal kunjungan |
| is_favorite | BOOLEAN, NOT NULL, DEFAULT FALSE (baru) |
| favorited_at | TIMESTAMP, NULLABLE (baru) |
| created_at | Waktu pembuatan |
| updated_at | Waktu pembaruan |

## 4. Relasi

users (1) ---- (N) places

Setiap tempat dimiliki oleh satu pengguna melalui user_id.
Satu pengguna dapat memiliki banyak tempat.

Fitur favorit tidak membutuhkan tabel relasi baru karena
setiap tempat sudah memiliki satu pemilik.

## 5. Aturan dan Constraint

1. Tabel users menggunakan id sebagai primary key.
2. Tabel places menggunakan id sebagai primary key.
3. Kolom places.user_id merupakan foreign key
   yang mengacu pada users.id.
4. Kolom is_favorite bertipe BOOLEAN, NOT NULL,
   dengan DEFAULT FALSE.
5. Kolom favorited_at bertipe TIMESTAMP dan
   diperbolehkan bernilai NULL.
6. Constraint lain yang sudah ada pada tabel
   users dan places tetap dipertahankan.


## 6. Aturan Bisnis

1. Pengguna hanya dapat mengubah status favorit
   tempat miliknya sendiri.
2. Pengguna dapat menandai atau membatalkan
   favorit menggunakan tombol bintang.
3. Saat tempat ditandai sebagai favorit,
   is_favorite menjadi TRUE dan favorited_at
   diisi waktu penandaan.
4. Saat favorit dibatalkan, is_favorite menjadi
   FALSE dan favorited_at dikosongkan.
5. Tempat favorit ditampilkan sebelum tempat
   nonfavorit.
6. Tempat favorit diurutkan berdasarkan
   favorited_at DESC, kemudian id DESC.
7. Tempat nonfavorit diurutkan berdasarkan
   created_at DESC, kemudian id DESC.
8. Tidak ada batas jumlah favorit maupun
   persyaratan rating minimum.

Aturan kepemilikan, perubahan status, dan pengurutan
diterapkan pada backend Laravel.
