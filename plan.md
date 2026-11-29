# Implementation Plan — Favorite Places

## Tujuan

Mengimplementasikan fitur Favorite Places pada PlaceLog menggunakan Laravel, Vue, dan MySQL, dengan pendekatan pengujian sebelum implementasi backend.

Setiap langkah menghasilkan satu commit terpisah. Langkah berikutnya hanya dimulai setelah langkah sebelumnya selesai dan di-commit.

## Langkah 1 — Dokumentasi Kebutuhan dan Perencanaan

Pekerjaan:
- Membuat `PRD.md` berisi kebutuhan fitur dan acceptance criteria.
- Membuat `plan.md` berisi urutan implementasi.

Kriteria selesai: kedua dokumen tersedia, PRD memiliki empat bagian, dan plan memiliki enam langkah dengan kriteria selesai yang dapat diperiksa.

Commit: `docs: define favorite places requirements and plan`

## Langkah 2 — Desain Database dan Migration

Pekerjaan:
- Membuat `erd.md` yang menjelaskan tabel, kolom, constraint, dan relasi.
- Membuat migration untuk menambahkan `is_favorite` dan `favorited_at` pada tabel `places`.
- Memastikan `is_favorite` memiliki default `false` dan tidak nullable, sedangkan `favorited_at` nullable.
- Memvalidasi struktur migration tanpa menjalankan perubahan skema pada database pengujian utama.

Kriteria selesai: `erd.md` sesuai dengan migration dan file migration dapat diperiksa secara sintaksis.

Commit: `feat(db): define favorite places database schema`

## Langkah 3 — Dokumentasi Kontrak API

Pekerjaan:
- Membuat `openapi.yaml`.
- Mendokumentasikan `PATCH /api/places/{place}/favorite`.
- Mendokumentasikan request, respons sukses, respons error, serta pengurutan pada `GET /api/places`.

Kriteria selesai: file OpenAPI valid dan memuat kontrak untuk HTTP 200, 401, 404, serta respons validasi yang relevan.

Commit: `docs(api): define favorite places API contract`

## Langkah 4 — Menulis Pengujian (RED)

Pekerjaan:
- Membuat Laravel Feature Test berdasarkan acceptance criteria.
- Menguji penambahan dan pembatalan favorit, pengurutan, kepemilikan, serta autentikasi.
- Menjalankan migration pada database khusus pengujian.
- Menjalankan tes sebelum implementasi fitur.
- Mendokumentasikan hasil RED tanpa mengubah assertion agar lulus.

Kriteria selesai: tes tersimpan di repository dan setidaknya satu tes gagal karena perilaku favorit belum diimplementasikan, bukan akibat kesalahan konfigurasi lingkungan.

Commit: `test: add favorite places acceptance tests`

## Langkah 5 — Implementasi Backend (GREEN)

Pekerjaan:
- Menambahkan route favorit dengan autentikasi Sanctum.
- Mengimplementasikan logika toggle favorit pada Laravel.
- Menyesuaikan model Place dan pengurutan pada endpoint daftar tempat.
- Menjalankan ulang pengujian yang sama.

Kriteria selesai: seluruh tes fitur favorit lulus tanpa melonggarkan assertion dari commit sebelumnya.

Commit: `feat(api): implement favorite places`

## Langkah 6 — Integrasi Frontend dan Docker

Pekerjaan:
- Menambahkan tombol bintang pada daftar tempat di Vue.
- Menghubungkan tombol dengan endpoint Laravel.
- Memperbarui tampilan favorit dan urutan daftar setelah tindakan berhasil.
- Menjalankan aplikasi melalui Docker Compose dan menguji penambahan serta pembatalan favorit.

Kriteria selesai: fitur dapat digunakan melalui frontend, status tersimpan dalam database, dan hasilnya konsisten setelah halaman dimuat ulang.

Commit: `feat(ui): integrate favorite places`

## Bukti Pengujian dan Dokumentasi

Bukti yang dikumpulkan untuk laporan P11b:
- Screenshot tes RED sebelum implementasi backend.
- Screenshot tes GREEN setelah implementasi backend.
- Screenshot `git log` yang menunjukkan enam commit sesuai rencana.
- Screenshot fitur berjalan pada frontend melalui Docker Compose.
- Penjelasan satu usulan AI yang ditolak atau dimodifikasi, beserta alasan dan alternatifnya.

Setiap perubahan di luar rencana harus dievaluasi sebelum langkah terkait dikerjakan dan dicatat secara jelas agar riwayat pengerjaan tetap dapat ditelusuri.