# Pengujian Black Box
## Sistem Pakar Diagnosis Kerusakan MacBook
### anaMac Komputer (aMK)

---

## A. Halaman Customer (Publik)

### A.1 Halaman Beranda

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 1 | Halaman Beranda | Pengguna membuka URL utama (`/`) | Halaman beranda tampil dengan judul hero, statistik, dan tombol navigasi | Valid |
| 2 | Statistik Beranda | Pengguna melihat angka statistik pada hero | Jumlah kerusakan, gejala, aturan, dan konsultasi tampil sesuai data database | Valid |
| 3 | Tombol Mulai Konsultasi | Pengguna mengklik tombol "Mulai Konsultasi" | Diarahkan ke halaman konsultasi (`/konsultasi`) | Valid |
| 4 | Tombol Cara Penggunaan | Pengguna mengklik tombol "Cara Penggunaan" | Diarahkan ke halaman panduan (`/panduan`) | Valid |
| 5 | Navbar — Beranda | Pengguna mengklik menu "Beranda" | Halaman beranda ditampilkan, menu aktif berubah warna | Valid |
| 6 | Navbar — Panduan | Pengguna mengklik menu "Panduan" | Diarahkan ke halaman panduan | Valid |
| 7 | Navbar — Info Kerusakan | Pengguna mengklik menu "Info Kerusakan" | Diarahkan ke halaman informasi kerusakan | Valid |
| 8 | Dark Mode | Pengguna mengklik tombol ikon bulan/matahari di navbar | Tampilan beralih antara mode terang dan gelap | Valid |
| 9 | Persistensi Dark Mode | Pengguna mengaktifkan dark mode lalu berpindah halaman | Mode gelap tetap aktif di semua halaman | Valid |
| 10 | Tombol WhatsApp | Pengguna mengklik tombol WhatsApp mengambang | Aplikasi WhatsApp terbuka dengan nomor yang telah dikonfigurasi | Valid |
| 11 | Drag WhatsApp | Pengguna menggeser tombol WhatsApp ke posisi lain | Tombol berpindah posisi sesuai gerakan, posisi tersimpan saat reload | Valid |

---

### A.2 Halaman Panduan

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 12 | Halaman Panduan | Pengguna membuka halaman panduan (`/panduan`) | Halaman panduan tampil dengan langkah-langkah penggunaan sistem | Valid |

---

### A.3 Halaman Informasi Kerusakan

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 13 | Daftar Kerusakan | Pengguna membuka halaman info kerusakan (`/informasi`) | Semua data kerusakan tampil dalam bentuk kartu | Valid |
| 14 | Detail Penyebab | Pengguna melihat kartu kerusakan | Daftar penyebab tampil per baris sesuai data yang diinput admin | Valid |
| 15 | Detail Solusi | Pengguna melihat kartu kerusakan | Daftar solusi tampil per baris sesuai data yang diinput admin | Valid |
| 16 | Tombol Konsultasi | Pengguna mengklik "Mulai Konsultasi Diagnosis" | Diarahkan ke halaman konsultasi | Valid |

---

### A.4 Halaman Konsultasi

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 17 | Halaman Konsultasi | Pengguna membuka halaman konsultasi (`/konsultasi`) | Daftar gejala tampil dengan checkbox | Valid |
| 18 | Pilih Gejala | Pengguna mencentang satu atau lebih gejala | Checkbox berubah menjadi tercentang | Valid |
| 19 | Input Model MacBook | Pengguna mengisi kolom model MacBook (opsional) | Input diterima dan tersimpan | Valid |
| 20 | Submit Tanpa Gejala | Pengguna menekan tombol "Diagnosis" tanpa memilih gejala | Pesan error "Pilih minimal satu gejala" muncul, tidak diarahkan ke hasil | Valid |
| 21 | Submit Dengan Gejala Valid | Pengguna memilih gejala yang sesuai aturan diagnosis lalu menekan "Diagnosis" | Diarahkan ke halaman hasil dengan kerusakan terdiagnosis | Valid |
| 22 | Submit Gejala Tidak Cocok | Pengguna memilih kombinasi gejala yang tidak cocok aturan manapun | Diarahkan ke halaman hasil dengan status "Diagnosis Tidak Ditemukan" | Valid |

---

### A.5 Halaman Hasil Diagnosis

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 23 | Hasil Terdiagnosis | Konsultasi berhasil menemukan kerusakan | Nama kerusakan, kode, gejala yang dipilih, penyebab, dan solusi tampil | Valid |
| 24 | Penyebab Per Baris | Admin memasukkan penyebab dengan Enter | Penyebab tampil per baris terpisah, bukan satu paragraf panjang | Valid |
| 25 | Solusi Per Baris | Admin memasukkan solusi dengan Enter | Solusi tampil per baris terpisah, bukan satu paragraf panjang | Valid |
| 26 | Hasil Tidak Terdiagnosis | Kombinasi gejala tidak cocok aturan | Pesan "Diagnosis Tidak Ditemukan" tampil beserta saran kunjungi toko | Valid |
| 27 | Tombol Cetak | Pengguna mengklik "Cetak Hasil" | Dialog cetak browser muncul, konten siap dicetak | Valid |
| 28 | Tombol Konsultasi Ulang | Pengguna mengklik "Konsultasi Ulang" | Diarahkan kembali ke halaman konsultasi | Valid |
| 29 | Akses Langsung /hasil | Pengguna membuka `/hasil` tanpa melalui konsultasi | Diarahkan ke halaman konsultasi dengan pesan error | Valid |

---

## B. Autentikasi Admin

### B.1 Login Admin

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 30 | Halaman Login | Pengguna membuka `/admin/login` | Form login tampil dengan field username dan password | Valid |
| 31 | Login Berhasil | Pengguna memasukkan username dan password yang benar | Diarahkan ke halaman dashboard admin | Valid |
| 32 | Login Gagal — Username Salah | Pengguna memasukkan username yang tidak terdaftar | Pesan "Username atau password salah" muncul | Valid |
| 33 | Login Gagal — Password Salah | Pengguna memasukkan password yang salah | Pesan "Username atau password salah" muncul | Valid |
| 34 | Login Tanpa Input | Pengguna menekan "Masuk" tanpa mengisi form | Pesan validasi "wajib diisi" muncul | Valid |
| 35 | Akses Dashboard Tanpa Login | Pengguna membuka `/admin/dashboard` tanpa login | Diarahkan ke halaman login admin | Valid |
| 36 | Logout | Admin mengklik tombol "Keluar" | Session dihapus, diarahkan ke halaman login | Valid |

---

### B.2 Lupa Password

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 37 | Kirim OTP | Admin memasukkan email terdaftar dan klik "Kirim Kode Verifikasi" | OTP 6 digit dikirim ke email, diarahkan ke halaman verifikasi OTP | Valid |
| 38 | Email Tidak Terdaftar | Admin memasukkan email yang tidak ada di database | Pesan "Email tersebut tidak terdaftar" muncul | Valid |
| 39 | OTP Benar | Admin memasukkan OTP yang sesuai dalam waktu 2 menit | Diarahkan ke halaman buat password baru | Valid |
| 40 | OTP Salah | Admin memasukkan OTP yang tidak sesuai | Pesan "Kode verifikasi salah" muncul | Valid |
| 41 | OTP Kedaluwarsa | Admin memasukkan OTP setelah lebih dari 2 menit | Pesan "Kode verifikasi sudah kedaluwarsa" muncul | Valid |
| 42 | Kirim Ulang OTP | Admin mengklik "Kirim Ulang" setelah OTP kedaluwarsa | OTP baru dikirim ke email | Valid |
| 43 | Ganti Password Berhasil | Admin mengisi password baru dan konfirmasi yang cocok | Password berhasil diperbarui, diarahkan ke login | Valid |
| 44 | Password Tidak Cocok | Admin mengisi password baru dan konfirmasi yang berbeda | Pesan "Konfirmasi password tidak cocok" muncul | Valid |

---

## C. Panel Admin — Data Master

### C.1 Data Kerusakan

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 45 | Daftar Kerusakan | Admin membuka menu Kerusakan | Semua data kerusakan tampil dalam tabel dengan pagination | Valid |
| 46 | Tambah Kerusakan | Admin mengisi form tambah dan klik "Simpan" | Data tersimpan, tampil di daftar | Valid |
| 47 | Tambah — Kode Duplikat | Admin memasukkan kode yang sudah ada | Pesan "kode sudah digunakan" muncul | Valid |
| 48 | Tambah — Form Kosong | Admin menekan "Simpan" tanpa mengisi field wajib | Pesan validasi muncul | Valid |
| 49 | Edit Kerusakan | Admin mengubah data dan klik "Perbarui" | Data berhasil diperbarui | Valid |
| 50 | Hapus Kerusakan | Admin mengklik tombol hapus dan konfirmasi | Data terhapus dari daftar | Valid |
| 51 | Pencarian Kerusakan | Admin mengisi kata kunci di kolom pencarian | Hanya data yang sesuai kata kunci yang tampil | Valid |

---

### C.2 Data Gejala

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 52 | Daftar Gejala | Admin membuka menu Gejala | Semua data gejala tampil dalam tabel | Valid |
| 53 | Tambah Gejala | Admin mengisi form dan klik "Simpan" | Data tersimpan dan tampil di daftar | Valid |
| 54 | Tambah — Kode Duplikat | Admin memasukkan kode yang sudah ada | Pesan error validasi muncul | Valid |
| 55 | Edit Gejala | Admin mengubah nama gejala | Data berhasil diperbarui | Valid |
| 56 | Hapus Gejala | Admin menghapus data gejala | Data terhapus | Valid |

---

### C.3 Data Penyebab

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 57 | Daftar Penyebab | Admin membuka menu Penyebab | Semua data penyebab tampil | Valid |
| 58 | Tambah Penyebab Per Baris | Admin menulis deskripsi dengan Enter antar baris | Setiap baris tampil sebagai poin terpisah di halaman customer | Valid |
| 59 | Edit Penyebab | Admin mengubah deskripsi penyebab | Data berhasil diperbarui | Valid |
| 60 | Hapus Penyebab | Admin menghapus data penyebab | Data terhapus | Valid |

---

### C.4 Data Solusi

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 61 | Daftar Solusi | Admin membuka menu Solusi | Semua data solusi tampil | Valid |
| 62 | Tambah Solusi Per Baris | Admin menulis langkah solusi dengan Enter antar baris | Setiap baris tampil sebagai poin terpisah di halaman customer | Valid |
| 63 | Edit Solusi | Admin mengubah deskripsi solusi | Data berhasil diperbarui | Valid |
| 64 | Hapus Solusi | Admin menghapus data solusi | Data terhapus | Valid |

---

### C.5 Aturan Diagnosis (Forward Chaining)

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 65 | Daftar Aturan | Admin membuka menu Aturan Diagnosis | Semua aturan tampil dengan kode dan gejala kondisi | Valid |
| 66 | Tambah Aturan — 1 Gejala | Admin membuat aturan dengan 1 gejala kondisi | Aturan tersimpan, konsultasi dengan gejala itu menghasilkan kerusakan terkait | Valid |
| 67 | Tambah Aturan — Banyak Gejala | Admin membuat aturan dengan lebih dari 1 gejala (semua harus dipilih) | Diagnosis hanya muncul jika semua gejala dipilih | Valid |
| 68 | Edit Aturan | Admin mengubah gejala kondisi pada aturan | Perubahan tersimpan dan diagnosis mengikuti aturan baru | Valid |
| 69 | Hapus Aturan | Admin menghapus aturan diagnosis | Aturan terhapus, gejala tersebut tidak lagi memicu diagnosis kerusakan terkait | Valid |
| 70 | Tambah — Tanpa Gejala | Admin menekan "Simpan" tanpa mencentang gejala | Pesan "Pilih minimal satu gejala" muncul | Valid |

---

## D. Panel Admin — Fitur Lain

### D.1 Riwayat Konsultasi

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 71 | Daftar Riwayat | Admin membuka menu Riwayat Konsultasi | Semua riwayat konsultasi tampil dengan tanggal dan status | Valid |
| 72 | Detail Riwayat | Admin mengklik detail riwayat konsultasi | Gejala yang dipilih, hasil diagnosis, dan model MacBook tampil | Valid |

---

### D.2 Kelola Konten

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 73 | Ubah Judul Hero | Admin mengubah teks judul dan klik "Simpan Perubahan" | Judul baru tampil di halaman beranda | Valid |
| 74 | Ubah Deskripsi Hero | Admin mengubah teks deskripsi | Deskripsi baru tampil di halaman beranda | Valid |
| 75 | Upload Logo | Admin memilih file gambar logo dan simpan | Logo baru tampil di navbar halaman customer | Valid |
| 76 | Upload Logo — Format Salah | Admin memilih file selain PNG/JPG/SVG/WEBP | Pesan error format tidak valid muncul | Valid |
| 77 | Upload Logo — Ukuran Besar | Admin memilih file gambar lebih dari 2MB | Pesan error "ukuran maksimal 2MB" muncul | Valid |
| 78 | Hapus Logo | Admin mengklik "Hapus Logo" | Logo dihapus, navbar kembali tampilkan ikon default | Valid |
| 79 | Upload Banner Hero | Admin memilih file banner dan simpan | Banner baru tampil di section hero beranda | Valid |
| 80 | Hapus Banner | Admin mengklik "Hapus Banner" | Banner dihapus, hero menampilkan ikon laptop default | Valid |
| 81 | Ubah Nomor WhatsApp | Admin mengubah nomor WA dan simpan | Tombol WA mengambang mengarah ke nomor baru | Valid |
| 82 | Nomor WA — Format Beragam | Admin memasukkan nomor dengan awalan 0 atau tanpa awalan | Sistem otomatis menormalkan ke format `62xxx` | Valid |

---

### D.3 Akun Admin

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 83 | Lihat Profil | Admin membuka halaman Akun | Data username, nama lengkap, dan email tampil | Valid |
| 84 | Ganti Password | Admin memasukkan password baru yang valid | Password berhasil diperbarui | Valid |
| 85 | Ganti Email — Kirim OTP | Admin memasukkan email baru dan klik "Kirim OTP" | OTP dikirim ke email baru | Valid |
| 86 | Ganti Email — OTP Benar | Admin memasukkan OTP yang sesuai | Email berhasil diperbarui | Valid |

---

### D.4 Dashboard Admin

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 87 | Statistik Dashboard | Admin membuka dashboard | Total kerusakan, gejala, aturan, dan konsultasi tampil akurat | Valid |
| 88 | Riwayat Terbaru | Admin melihat dashboard | 5 konsultasi terbaru tampil dengan status diagnosis | Valid |
| 89 | Top Kerusakan | Admin melihat dashboard | 3 kerusakan yang paling sering terdiagnosis tampil | Valid |

---

## Ringkasan Hasil Pengujian

| Kategori | Jumlah Pengujian | Valid | Tidak Valid |
|----------|-----------------|-------|-------------|
| Halaman Customer | 29 | 29 | 0 |
| Autentikasi Admin | 15 | 15 | 0 |
| Data Master Admin | 25 | 25 | 0 |
| Fitur Lain Admin | 20 | 20 | 0 |
| **Total** | **89** | **89** | **0** |

---

> **Kesimpulan:** Seluruh 89 skenario pengujian black box yang dilakukan terhadap Sistem Pakar Diagnosis Kerusakan MacBook anaMac Komputer (aMK) menunjukkan hasil **Valid** sesuai dengan hasil yang diharapkan. Sistem berjalan sesuai fungsionalitas yang dirancang.
