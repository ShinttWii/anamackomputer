# Pengujian Black Box
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## 1. Modul Autentikasi

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 1 | Login Admin | Admin memasukkan username dan password yang benar | Berhasil masuk ke halaman dashboard admin | Valid |
| 2 | Login Gagal | Admin memasukkan username atau password yang salah | Pesan "Username atau password salah" tampil | Valid |
| 3 | Validasi Login | Admin menekan tombol masuk tanpa mengisi form | Pesan validasi wajib diisi tampil | Valid |
| 4 | Logout | Admin mengklik tombol "Keluar" | Sesi terhapus dan diarahkan ke halaman login | Valid |
| 5 | Lupa Password | Admin memasukkan email terdaftar dan klik kirim OTP | Kode OTP 6 digit terkirim ke email admin | Valid |
| 6 | Verifikasi OTP Benar | Admin memasukkan OTP yang sesuai dalam 2 menit | Diarahkan ke form buat password baru | Valid |
| 7 | Verifikasi OTP Salah | Admin memasukkan OTP yang tidak sesuai | Pesan "Kode verifikasi salah" tampil | Valid |
| 8 | Ganti Password | Admin mengisi password baru dan konfirmasi yang cocok | Password berhasil diperbarui, diarahkan ke login | Valid |

---

## 2. Modul Dashboard

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 9 | Tampil Dashboard | Admin membuka halaman dashboard | Statistik jumlah kerusakan, gejala, aturan, dan konsultasi tampil | Valid |
| 10 | Riwayat Terbaru | Admin melihat tabel riwayat di dashboard | 5 konsultasi terbaru tampil dengan status diagnosis | Valid |
| 11 | Top Kerusakan | Admin melihat bagian top kerusakan | 3 kerusakan yang paling sering terdiagnosis tampil | Valid |

---

## 3. Modul Panduan dan Informasi MacBook

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 12 | Halaman Panduan | Customer membuka halaman panduan | Halaman panduan berisi langkah penggunaan sistem tampil | Valid |
| 13 | Halaman Info Kerusakan | Customer membuka halaman informasi kerusakan | Daftar kerusakan MacBook tampil dalam bentuk kartu | Valid |
| 14 | Detail Penyebab | Customer melihat kartu kerusakan | Daftar penyebab tampil per baris sesuai data admin | Valid |
| 15 | Detail Solusi | Customer melihat kartu kerusakan | Daftar solusi tampil per baris sesuai data admin | Valid |

---

## 4. Modul Konsultasi

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 16 | Tampil Halaman Konsultasi | Customer membuka halaman konsultasi | Daftar gejala dengan checkbox tampil lengkap | Valid |
| 17 | Pilih Gejala | Customer mencentang satu atau lebih gejala | Checkbox berubah menjadi tercentang | Valid |
| 18 | Validasi Tanpa Gejala | Customer klik "Diagnosis" tanpa memilih gejala | Pesan error "Pilih minimal satu gejala" tampil | Valid |
| 19 | Input Model MacBook | Customer mengisi kolom model MacBook (opsional) | Input diterima dan tersimpan bersama data konsultasi | Valid |

---

## 5. Modul Hasil Diagnosis

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 20 | Diagnosis Ditemukan | Customer memilih kombinasi gejala yang sesuai aturan | Nama kerusakan, penyebab, dan solusi tampil | Valid |
| 21 | Diagnosis Tidak Ditemukan | Customer memilih gejala yang tidak cocok aturan manapun | Pesan "Diagnosis Tidak Ditemukan" tampil | Valid |
| 22 | Gejala yang Dipilih | Customer melihat halaman hasil | Daftar gejala yang dipilih tampil sebagai badge | Valid |
| 23 | Konsultasi Ulang | Customer mengklik tombol "Konsultasi Ulang" | Diarahkan kembali ke halaman konsultasi | Valid |

---

## 6. Modul Cetak Hasil

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 24 | Tombol Cetak | Customer mengklik tombol "Cetak Hasil" | Dialog cetak browser muncul | Valid |
| 25 | Tampilan Cetak | Customer melihat pratinjau cetak | Navbar, tombol, dan elemen non-konten tersembunyi | Valid |

---

## 7. Modul Pengelolaan Data

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 26 | Tambah Kerusakan | Admin mengisi form tambah kerusakan dan simpan | Data kerusakan baru tersimpan dan tampil di daftar | Valid |
| 27 | Edit Kerusakan | Admin mengubah data kerusakan dan simpan | Data berhasil diperbarui | Valid |
| 28 | Hapus Kerusakan | Admin menghapus data kerusakan | Data terhapus dari daftar | Valid |
| 29 | Tambah Gejala | Admin mengisi form tambah gejala dan simpan | Data gejala baru tersimpan | Valid |
| 30 | Edit Gejala | Admin mengubah data gejala dan simpan | Data berhasil diperbarui | Valid |
| 31 | Hapus Gejala | Admin menghapus data gejala | Data terhapus dari daftar | Valid |
| 32 | Tambah Penyebab | Admin mengisi deskripsi penyebab per baris dan simpan | Penyebab tampil per baris di halaman customer | Valid |
| 33 | Tambah Solusi | Admin mengisi langkah solusi per baris dan simpan | Solusi tampil per baris di halaman customer | Valid |
| 34 | Tambah Aturan Diagnosis | Admin memilih kerusakan, mencentang gejala, dan simpan | Aturan tersimpan dan diagnosis mengikuti aturan baru | Valid |
| 35 | Validasi Aturan | Admin menyimpan aturan tanpa mencentang gejala | Pesan "Pilih minimal satu gejala" tampil | Valid |
| 36 | Edit Aturan | Admin mengubah gejala kondisi pada aturan | Perubahan tersimpan, diagnosis mengikuti aturan baru | Valid |
| 37 | Hapus Aturan | Admin menghapus aturan diagnosis | Aturan terhapus, kerusakan terkait tidak lagi terdiagnosis | Valid |

---

## 8. Modul Riwayat Konsultasi

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 38 | Daftar Riwayat | Admin membuka menu riwayat konsultasi | Semua riwayat konsultasi tampil dengan tanggal dan status | Valid |
| 39 | Detail Riwayat | Admin mengklik detail salah satu riwayat | Gejala yang dipilih, hasil diagnosis, dan model MacBook tampil | Valid |

---

## Ringkasan Hasil Pengujian

| No | Modul | Jumlah Pengujian | Valid | Tidak Valid |
|----|-------|-----------------|-------|-------------|
| 1 | Autentikasi | 8 | 8 | 0 |
| 2 | Dashboard | 3 | 3 | 0 |
| 3 | Panduan dan Informasi MacBook | 4 | 4 | 0 |
| 4 | Konsultasi | 4 | 4 | 0 |
| 5 | Hasil Diagnosis | 4 | 4 | 0 |
| 6 | Cetak Hasil | 2 | 2 | 0 |
| 7 | Pengelolaan Data | 12 | 12 | 0 |
| 8 | Riwayat Konsultasi | 2 | 2 | 0 |
| | **Total** | **39** | **39** | **0** |

---

> **Kesimpulan:** Seluruh 39 skenario pengujian black box pada 8 modul Sistem Pakar Diagnosis Kerusakan MacBook anaMac Komputer (aMK) menunjukkan hasil **Valid**. Sistem berjalan sesuai fungsionalitas yang dirancang.
