# Use Case
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## Aktor

| Aktor | Deskripsi |
|-------|-----------|
| **Customer** | Pengguna umum yang mengakses sistem untuk melakukan konsultasi diagnosis kerusakan MacBook tanpa perlu login. |
| **Admin** | Pengelola sistem yang bertanggung jawab mengelola data, aturan diagnosis, dan konten website. |

---

## Daftar Use Case

### Customer

| Kode | Use Case | Deskripsi |
|------|----------|-----------|
| UC-01 | Melihat Beranda | Customer membuka halaman utama dan melihat informasi sistem serta statistik. |
| UC-02 | Melihat Panduan | Customer membuka halaman panduan untuk memahami cara penggunaan sistem. |
| UC-03 | Melihat Informasi Kerusakan | Customer melihat daftar kerusakan MacBook beserta penyebab dan solusi. |
| UC-04 | Melakukan Konsultasi | Customer memilih gejala yang dialami MacBook dan mengirimkan form konsultasi. |
| UC-05 | Mencari Gejala | Customer mencari gejala tertentu menggunakan kolom pencarian real-time. |
| UC-06 | Melihat Hasil Diagnosis | Customer melihat hasil diagnosis beserta kerusakan, penyebab, dan solusi penanganan. |
| UC-07 | Mencetak Hasil Diagnosis | Customer mencetak halaman hasil diagnosis sebagai referensi. |
| UC-08 | Menghubungi via WhatsApp | Customer mengklik tombol WhatsApp untuk menghubungi anaMac Komputer langsung. |

---

### Admin

| Kode | Use Case | Deskripsi |
|------|----------|-----------|
| UC-09 | Login | Admin masuk ke sistem menggunakan username dan password. |
| UC-10 | Logout | Admin keluar dari sistem dan mengakhiri sesi. |
| UC-11 | Lupa Password | Admin meminta kode OTP untuk mereset password melalui email. |
| UC-12 | Melihat Dashboard | Admin melihat statistik sistem, riwayat konsultasi terbaru, dan top kerusakan. |
| UC-13 | Mengelola Profil | Admin mengubah informasi akun dan mengganti email dengan verifikasi OTP. |
| UC-14 | Kelola Konten | Admin mengubah judul, deskripsi, logo, banner, dan nomor WhatsApp website. |
| UC-15 | Kelola Data Kerusakan | Admin menambah, mengubah, dan menghapus data kerusakan MacBook. |
| UC-16 | Kelola Data Gejala | Admin menambah, mengubah, dan menghapus data gejala kerusakan. |
| UC-17 | Kelola Data Penyebab | Admin menambah, mengubah, dan menghapus data penyebab kerusakan. |
| UC-18 | Kelola Data Solusi | Admin menambah, mengubah, dan menghapus data solusi penanganan. |
| UC-19 | Kelola Aturan Diagnosis | Admin menambah, mengubah, dan menghapus aturan Forward Chaining. |
| UC-20 | Melihat Riwayat Konsultasi | Admin melihat seluruh riwayat konsultasi dan detailnya. |

---

## Detail Use Case

---

### UC-01 — Melihat Beranda

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Customer |
| **Deskripsi** | Customer membuka halaman utama website dan melihat informasi sistem. |
| **Pra-kondisi** | Customer mengakses URL website. |
| **Alur Normal** | 1. Customer membuka URL website. 2. Sistem menampilkan halaman beranda dengan judul hero, statistik, dan navigasi. |
| **Pasca-kondisi** | Halaman beranda tampil dengan data statistik yang akurat. |

---

### UC-02 — Melihat Panduan

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Customer |
| **Deskripsi** | Customer mengakses halaman panduan untuk memahami cara menggunakan sistem. |
| **Pra-kondisi** | Customer berada di halaman beranda. |
| **Alur Normal** | 1. Customer mengklik menu "Panduan". 2. Sistem menampilkan halaman panduan berisi langkah-langkah penggunaan. |
| **Pasca-kondisi** | Halaman panduan tampil dengan lengkap. |

---

### UC-03 — Melihat Informasi Kerusakan

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Customer |
| **Deskripsi** | Customer melihat daftar kerusakan MacBook beserta penyebab dan solusi. |
| **Pra-kondisi** | Customer mengakses menu "Info Kerusakan". |
| **Alur Normal** | 1. Customer mengklik menu "Info Kerusakan". 2. Sistem menampilkan kartu kerusakan beserta penyebab dan solusi per baris. |
| **Pasca-kondisi** | Daftar informasi kerusakan tampil sesuai data yang diinput admin. |

---

### UC-04 — Melakukan Konsultasi

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Customer |
| **Deskripsi** | Customer memilih gejala yang dialami MacBook dan menjalankan proses diagnosis. |
| **Pra-kondisi** | Customer membuka halaman konsultasi. |
| **Alur Normal** | 1. Customer membuka halaman konsultasi. 2. Sistem menampilkan daftar gejala. 3. Customer mencentang satu atau lebih gejala. 4. Customer mengklik tombol "Diagnosa Sekarang". 5. Sistem memproses gejala menggunakan Forward Chaining. 6. Sistem menampilkan hasil diagnosis. |
| **Alur Alternatif** | Jika customer tidak memilih gejala, sistem menampilkan pesan "Pilih minimal satu gejala". |
| **Pasca-kondisi** | Hasil diagnosis tersimpan di database dan ditampilkan ke customer. |

---

### UC-05 — Mencari Gejala

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Customer |
| **Deskripsi** | Customer mencari gejala tertentu menggunakan kolom pencarian real-time. |
| **Pra-kondisi** | Customer berada di halaman konsultasi. |
| **Alur Normal** | 1. Customer mengetik kata kunci di kolom pencarian. 2. Sistem memfilter daftar gejala secara real-time. 3. Gejala yang cocok ditampilkan. |
| **Alur Alternatif** | Jika tidak ada gejala yang cocok, sistem menampilkan pesan "Gejala tidak ditemukan". |
| **Pasca-kondisi** | Daftar gejala terfilter sesuai kata kunci, pilihan sebelumnya tetap tersimpan. |

---

### UC-06 — Melihat Hasil Diagnosis

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Customer |
| **Deskripsi** | Customer melihat hasil diagnosis setelah proses konsultasi selesai. |
| **Pra-kondisi** | Customer telah menyelesaikan proses konsultasi (UC-04). |
| **Alur Normal** | 1. Sistem menampilkan halaman hasil. 2. Jika aturan terpenuhi: tampil nama kerusakan, gejala dipilih, penyebab, solusi. 3. Jika tidak ada aturan terpenuhi: tampil pesan "Diagnosis Tidak Ditemukan". |
| **Pasca-kondisi** | Hasil diagnosis ditampilkan sesuai aturan Forward Chaining. |

---

### UC-07 — Mencetak Hasil Diagnosis

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Customer |
| **Deskripsi** | Customer mencetak halaman hasil diagnosis sebagai referensi kunjungan ke teknisi. |
| **Pra-kondisi** | Diagnosis berhasil ditemukan (UC-06). |
| **Alur Normal** | 1. Customer mengklik tombol "Cetak Hasil". 2. Browser menampilkan dialog cetak. 3. Customer memilih printer atau simpan sebagai PDF. |
| **Pasca-kondisi** | Halaman hasil tercetak tanpa elemen navigasi dan tombol aksi. |

---

### UC-08 — Menghubungi via WhatsApp

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Customer |
| **Deskripsi** | Customer menghubungi anaMac Komputer langsung melalui tombol WhatsApp. |
| **Pra-kondisi** | Customer berada di halaman manapun pada website. |
| **Alur Normal** | 1. Customer mengklik tombol WhatsApp yang mengambang. 2. Aplikasi WhatsApp terbuka dengan nomor yang dikonfigurasi admin. |
| **Pasca-kondisi** | Customer terhubung ke WhatsApp anaMac Komputer. |

---

### UC-09 — Login

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Admin |
| **Deskripsi** | Admin masuk ke sistem menggunakan username dan password. |
| **Pra-kondisi** | Admin membuka halaman login admin. |
| **Alur Normal** | 1. Admin memasukkan username dan password. 2. Admin mengklik tombol "Masuk". 3. Sistem memverifikasi kredensial. 4. Sistem mengarahkan ke halaman dashboard. |
| **Alur Alternatif** | Jika username/password salah, sistem menampilkan pesan kesalahan. |
| **Pasca-kondisi** | Admin berhasil masuk dan sesi aktif. |

---

### UC-10 — Logout

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Admin |
| **Deskripsi** | Admin keluar dari sistem dan mengakhiri sesi aktif. |
| **Pra-kondisi** | Admin sudah login. |
| **Alur Normal** | 1. Admin mengklik tombol "Keluar". 2. Sistem menghapus sesi. 3. Sistem mengarahkan ke halaman login. |
| **Pasca-kondisi** | Sesi admin terhapus, halaman admin tidak dapat diakses tanpa login ulang. |

---

### UC-11 — Lupa Password

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Admin |
| **Deskripsi** | Admin mereset password melalui verifikasi OTP yang dikirim ke email. |
| **Pra-kondisi** | Admin berada di halaman login. |
| **Alur Normal** | 1. Admin mengklik "Lupa Password". 2. Admin memasukkan email terdaftar. 3. Sistem mengirim OTP 6 digit ke email. 4. Admin memasukkan OTP yang benar dalam 2 menit. 5. Admin membuat password baru. 6. Sistem memperbarui password dan mengarahkan ke login. |
| **Alur Alternatif** | Jika email tidak terdaftar, sistem menampilkan pesan kesalahan. Jika OTP salah atau kedaluwarsa, sistem menampilkan pesan kesalahan. |
| **Pasca-kondisi** | Password admin berhasil diperbarui. |

---

### UC-12 — Melihat Dashboard

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Admin |
| **Deskripsi** | Admin melihat ringkasan statistik dan aktivitas terbaru sistem. |
| **Pra-kondisi** | Admin sudah login. |
| **Alur Normal** | 1. Admin membuka halaman dashboard. 2. Sistem menampilkan statistik jumlah data, 5 konsultasi terbaru, dan 3 kerusakan paling sering terdiagnosis. |
| **Pasca-kondisi** | Dashboard menampilkan data terkini dari database. |

---

### UC-13 — Mengelola Profil

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Admin |
| **Deskripsi** | Admin melihat informasi akun dan mengubah alamat email dengan verifikasi OTP. |
| **Pra-kondisi** | Admin sudah login. |
| **Alur Normal** | 1. Admin membuka halaman Akun. 2. Sistem menampilkan informasi akun (username, nama lengkap, email) yang hanya bisa dilihat. 3. Admin memasukkan email baru pada form ubah email. 4. Sistem mengirim OTP verifikasi ke email baru. 5. Admin memasukkan OTP yang benar. 6. Email berhasil diperbarui. |
| **Alur Alternatif** | Jika OTP salah atau kedaluwarsa, sistem menampilkan pesan kesalahan. |
| **Pasca-kondisi** | Alamat email admin berhasil diperbarui, informasi akun lainnya tidak berubah. |

---

### UC-14 — Kelola Konten

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Admin |
| **Deskripsi** | Admin mengelola konten dinamis website termasuk teks, gambar, dan nomor WhatsApp. |
| **Pra-kondisi** | Admin sudah login. |
| **Alur Normal** | 1. Admin membuka halaman Kelola Konten. 2. Admin mengubah judul, deskripsi, mengunggah logo/banner, atau mengubah nomor WA. 3. Admin mengklik "Simpan Perubahan". 4. Perubahan tampil di halaman customer. |
| **Alur Alternatif** | Jika format/ukuran file tidak valid, sistem menampilkan pesan kesalahan. |
| **Pasca-kondisi** | Konten website diperbarui sesuai perubahan yang disimpan admin. |

---

### UC-15 s/d UC-19 — Kelola Data Master

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Admin |
| **Deskripsi** | Admin menambah, mengubah, dan menghapus data kerusakan, gejala, penyebab, solusi, dan aturan diagnosis. |
| **Pra-kondisi** | Admin sudah login. |
| **Alur Normal** | 1. Admin membuka menu data yang diinginkan. 2. Admin memilih aksi: tambah, edit, atau hapus. 3. Admin mengisi atau mengubah data pada form. 4. Admin menyimpan perubahan. 5. Sistem memvalidasi dan menyimpan data ke database. |
| **Alur Alternatif** | Jika data dengan nama yang sama sudah ada, sistem menampilkan pesan bahwa data sudah ada. Jika form tidak lengkap, sistem menampilkan pesan validasi. |
| **Pasca-kondisi** | Data berhasil ditambah, diperbarui, atau dihapus dari database. |

---

### UC-20 — Melihat Riwayat Konsultasi

| Komponen | Keterangan |
|----------|------------|
| **Aktor** | Admin |
| **Deskripsi** | Admin melihat seluruh riwayat konsultasi customer beserta detailnya. |
| **Pra-kondisi** | Admin sudah login. |
| **Alur Normal** | 1. Admin membuka menu Riwayat Konsultasi. 2. Sistem menampilkan daftar riwayat dengan tanggal, model MacBook, dan status. 3. Admin mengklik detail salah satu riwayat. 4. Sistem menampilkan gejala dipilih, kerusakan terdiagnosis, penyebab, dan solusi. |
| **Pasca-kondisi** | Admin dapat melihat seluruh history konsultasi customer. |
