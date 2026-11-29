# PRD — Favorite Places

## 1. Masalah

PlaceLog memungkinkan pengguna mencatat tempat yang telah dikunjungi, tetapi belum menyediakan cara untuk menandai tempat favorit. Ketika catatan bertambah, pengguna harus mencari kembali tempat yang disukai dari seluruh daftar.

Fitur Favorite Places memungkinkan pengguna menandai atau membatalkan favorit melalui tombol bintang. Tempat favorit ditampilkan lebih dahulu, dengan tempat yang paling baru ditandai sebagai favorit berada di urutan teratas.

## 2. Penggunanya Siapa

Pengguna PlaceLog yang telah login dan memiliki catatan tempat. Setiap pengguna hanya dapat mengelola status favorit tempat miliknya sendiri.

## 3. Out of Scope

- Pembatasan jumlah tempat favorit.
- Persyaratan rating minimum untuk menjadi favorit.
- Membagikan favorit kepada pengguna lain.
- Rekomendasi tempat secara otomatis.
- Pembuatan halaman favorit terpisah.

## 4. Acceptance Criteria

**AC-01 — Menambahkan favorit**

Ketika pengguna menekan tombol bintang pada tempat nonfavorit miliknya, sistem mengubah `is_favorite` menjadi `true`, mengisi `favorited_at`, dan mengembalikan HTTP 200.

**AC-02 — Membatalkan favorit**

Ketika pengguna menekan tombol bintang pada tempat favorit miliknya, sistem mengubah `is_favorite` menjadi `false`, mengosongkan `favorited_at`, dan mengembalikan HTTP 200.

**AC-03 — Aturan pengurutan favorit**

Ketika daftar tempat diambil melalui `GET /api/places`, seluruh tempat favorit harus tampil sebelum tempat nonfavorit. Di antara tempat favorit, urutan ditentukan oleh `favorited_at` terbaru. Jika waktunya sama, `id` terbesar didahulukan. Tempat nonfavorit diurutkan berdasarkan `created_at` terbaru, kemudian `id` terbesar.

**AC-04 — Perlindungan kepemilikan**

Ketika pengguna mencoba mengubah favorit tempat milik pengguna lain, sistem mengembalikan HTTP 404 tanpa mengubah data.

**AC-05 — Autentikasi**

Ketika pengguna yang belum login mengakses endpoint favorit, sistem mengembalikan HTTP 401 tanpa mengubah data.