# Pengujian Black Box
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## 1. Modul Autentikasi

**Objek:** Fungsi login, logout, dan reset password admin.

| ID | Skenario | Tampilan Website | Input | Expected Result | Actual Result | Status |
|----|----------|-----------------|-------|-----------------|---------------|--------|
| TC-01 | Login berhasil | Halaman Login Admin | Username: `admin` / Password: benar | Masuk ke halaman dashboard admin | Masuk ke halaman dashboard admin | Valid |
| TC-02 | Password salah | Halaman Login Admin | Username: `admin` / Password: salah | Pesan "Username atau password salah" tampil | Pesan "Username atau password salah" tampil | Valid |
| TC-03 | Username tidak terdaftar | Halaman Login Admin | Username: `xxxxx` / Password: bebas | Pesan "Username atau password salah" tampil | Pesan "Username atau password salah" tampil | Valid |
| TC-04 | Form kosong | Halaman Login Admin | Username & password dikosongkan | Pesan validasi "wajib diisi" tampil | Pesan validasi "wajib diisi" tampil | Valid |
| TC-05 | Logout | Halaman Dashboard Admin | Klik tombol "Keluar" | Sesi terhapus, diarahkan ke halaman login | Sesi terhapus, diarahkan ke halaman login | Valid |
| TC-06 | Kirim OTP lupa password | Halaman Lupa Password | Email admin terdaftar | OTP 6 digit terkirim ke email | OTP 6 digit terkirim ke email | Valid |
| TC-07 | Email tidak terdaftar | Halaman Lupa Password | Email yang tidak ada di sistem | Pesan "Email tidak terdaftar" tampil | Pesan "Email tidak terdaftar" tampil | Valid |
| TC-08 | OTP benar | Halaman Verifikasi OTP | Kode OTP yang sesuai dalam 2 menit | Diarahkan ke form buat password baru | Diarahkan ke form buat password baru | Valid |
| TC-09 | OTP salah | Halaman Verifikasi OTP | Kode OTP yang tidak sesuai | Pesan "Kode verifikasi salah" tampil | Pesan "Kode verifikasi salah" tampil | Valid |
| TC-10 | Ganti password berhasil | Halaman Password Baru | Password baru & konfirmasi yang cocok | Password diperbarui, diarahkan ke login | Password diperbarui, diarahkan ke login | Valid |

---

## 2. Modul Dashboard

**Objek:** Fungsi tampilan statistik dan ringkasan data pada dashboard admin.

| ID | Skenario | Tampilan Website | Input | Expected Result | Actual Result | Status |
|----|----------|-----------------|-------|-----------------|---------------|--------|
| TC-11 | Tampil statistik | Halaman Dashboard | — | Jumlah kerusakan, gejala, aturan, dan konsultasi tampil | Jumlah kerusakan, gejala, aturan, dan konsultasi tampil | Valid |
| TC-12 | Riwayat terbaru | Halaman Dashboard | — | 5 konsultasi terbaru tampil dengan status diagnosis | 5 konsultasi terbaru tampil dengan status diagnosis | Valid |
| TC-13 | Top kerusakan | Halaman Dashboard | — | 3 kerusakan paling sering terdiagnosis tampil | 3 kerusakan paling sering terdiagnosis tampil | Valid |

---

## 3. Modul Panduan dan Informasi MacBook

**Objek:** Fungsi tampilan halaman panduan penggunaan dan informasi kerusakan MacBook.

| ID | Skenario | Tampilan Website | Input | Expected Result | Actual Result | Status |
|----|----------|-----------------|-------|-----------------|---------------|--------|
| TC-14 | Buka halaman panduan | Halaman Panduan | — | Langkah-langkah penggunaan sistem tampil | Langkah-langkah penggunaan sistem tampil | Valid |
| TC-15 | Buka info kerusakan | Halaman Informasi Kerusakan | — | Daftar kerusakan MacBook tampil dalam bentuk kartu | Daftar kerusakan MacBook tampil dalam bentuk kartu | Valid |
| TC-16 | Detail penyebab | Halaman Informasi Kerusakan | — | Penyebab tampil per baris sesuai data yang diinput admin | Penyebab tampil per baris sesuai data yang diinput admin | Valid |
| TC-17 | Detail solusi | Halaman Informasi Kerusakan | — | Solusi tampil per baris sesuai data yang diinput admin | Solusi tampil per baris sesuai data yang diinput admin | Valid |

---

## 4. Modul Konsultasi

**Objek:** Fungsi pemilihan gejala dan pemrosesan konsultasi diagnosis.

| ID | Skenario | Tampilan Website | Input | Expected Result | Actual Result | Status |
|----|----------|-----------------|-------|-----------------|---------------|--------|
| TC-18 | Buka halaman konsultasi | Halaman Konsultasi | — | Daftar gejala dengan checkbox tampil lengkap | Daftar gejala dengan checkbox tampil lengkap | Valid |
| TC-19 | Pilih gejala | Halaman Konsultasi | Centang satu atau lebih gejala | Checkbox berubah menjadi tercentang | Checkbox berubah menjadi tercentang | Valid |
| TC-20 | Submit tanpa gejala | Halaman Konsultasi | Klik "Diagnosis" tanpa memilih gejala | Pesan error "Pilih minimal satu gejala" tampil | Pesan error "Pilih minimal satu gejala" tampil | Valid |
| TC-21 | Input model MacBook | Halaman Konsultasi | Isi kolom model MacBook (opsional) | Input diterima dan tersimpan bersama konsultasi | Input diterima dan tersimpan bersama konsultasi | Valid |

---

## 5. Modul Hasil Diagnosis

**Objek:** Fungsi tampilan hasil diagnosis berdasarkan metode Forward Chaining.

| ID | Skenario | Tampilan Website | Input | Expected Result | Actual Result | Status |
|----|----------|-----------------|-------|-----------------|---------------|--------|
| TC-22 | Diagnosis ditemukan | Halaman Hasil Diagnosis | Kombinasi gejala yang sesuai aturan | Nama kerusakan, penyebab, dan solusi tampil | Nama kerusakan, penyebab, dan solusi tampil | Valid |
| TC-23 | Diagnosis tidak ditemukan | Halaman Hasil Diagnosis | Gejala yang tidak cocok aturan manapun | Pesan "Diagnosis Tidak Ditemukan" tampil | Pesan "Diagnosis Tidak Ditemukan" tampil | Valid |
| TC-24 | Tampil gejala dipilih | Halaman Hasil Diagnosis | — | Daftar gejala yang dipilih tampil sebagai badge | Daftar gejala yang dipilih tampil sebagai badge | Valid |
| TC-25 | Konsultasi ulang | Halaman Hasil Diagnosis | Klik tombol "Konsultasi Ulang" | Diarahkan kembali ke halaman konsultasi | Diarahkan kembali ke halaman konsultasi | Valid |

---

## 6. Modul Cetak Hasil

**Objek:** Fungsi mencetak hasil diagnosis sebagai dokumen.

| ID | Skenario | Tampilan Website | Input | Expected Result | Actual Result | Status |
|----|----------|-----------------|-------|-----------------|---------------|--------|
| TC-26 | Cetak hasil | Halaman Hasil Diagnosis | Klik tombol "Cetak Hasil" | Dialog cetak browser muncul | Dialog cetak browser muncul | Valid |
| TC-27 | Tampilan cetak | Pratinjau Cetak | — | Navbar, tombol, dan elemen non-konten tersembunyi | Navbar, tombol, dan elemen non-konten tersembunyi | Valid |

---

## 7. Modul Pengelolaan Data

**Objek:** Fungsi CRUD data kerusakan, gejala, penyebab, solusi, dan aturan diagnosis.

| ID | Skenario | Tampilan Website | Input | Expected Result | Actual Result | Status |
|----|----------|-----------------|-------|-----------------|---------------|--------|
| TC-28 | Tambah kerusakan | Form Tambah Kerusakan | Data kerusakan lengkap | Data tersimpan dan tampil di daftar | Data tersimpan dan tampil di daftar | Valid |
| TC-29 | Edit kerusakan | Form Edit Kerusakan | Data kerusakan yang diubah | Data berhasil diperbarui | Data berhasil diperbarui | Valid |
| TC-30 | Hapus kerusakan | Daftar Kerusakan | Klik tombol hapus dan konfirmasi | Data terhapus dari daftar | Data terhapus dari daftar | Valid |
| TC-31 | Tambah gejala | Form Tambah Gejala | Data gejala lengkap | Data tersimpan dan tampil di daftar | Data tersimpan dan tampil di daftar | Valid |
| TC-32 | Edit gejala | Form Edit Gejala | Data gejala yang diubah | Data berhasil diperbarui | Data berhasil diperbarui | Valid |
| TC-33 | Hapus gejala | Daftar Gejala | Klik tombol hapus dan konfirmasi | Data terhapus dari daftar | Data terhapus dari daftar | Valid |
| TC-34 | Tambah penyebab | Form Tambah Penyebab | Deskripsi penyebab per baris (Enter) | Penyebab tampil per baris di halaman customer | Penyebab tampil per baris di halaman customer | Valid |
| TC-35 | Tambah solusi | Form Tambah Solusi | Langkah solusi per baris (Enter) | Solusi tampil per baris di halaman customer | Solusi tampil per baris di halaman customer | Valid |
| TC-36 | Tambah aturan diagnosis | Form Tambah Aturan | Pilih kerusakan dan centang gejala kondisi | Aturan tersimpan, diagnosis mengikuti aturan baru | Aturan tersimpan, diagnosis mengikuti aturan baru | Valid |
| TC-37 | Validasi aturan tanpa gejala | Form Tambah Aturan | Simpan tanpa mencentang gejala | Pesan "Pilih minimal satu gejala" tampil | Pesan "Pilih minimal satu gejala" tampil | Valid |
| TC-38 | Edit aturan | Form Edit Aturan | Ubah gejala kondisi pada aturan | Perubahan tersimpan, diagnosis mengikuti aturan baru | Perubahan tersimpan, diagnosis mengikuti aturan baru | Valid |
| TC-39 | Hapus aturan | Daftar Aturan | Klik tombol hapus dan konfirmasi | Aturan terhapus, kerusakan terkait tidak lagi terdiagnosis | Aturan terhapus, kerusakan terkait tidak lagi terdiagnosis | Valid |

---

## 8. Modul Riwayat Konsultasi

**Objek:** Fungsi tampilan dan detail riwayat konsultasi customer.

| ID | Skenario | Tampilan Website | Input | Expected Result | Actual Result | Status |
|----|----------|-----------------|-------|-----------------|---------------|--------|
| TC-40 | Daftar riwayat | Halaman Riwayat Konsultasi | — | Semua riwayat tampil dengan tanggal dan status diagnosis | Semua riwayat tampil dengan tanggal dan status diagnosis | Valid |
| TC-41 | Detail riwayat | Halaman Detail Riwayat | Klik tombol detail salah satu riwayat | Gejala dipilih, hasil diagnosis, dan model MacBook tampil | Gejala dipilih, hasil diagnosis, dan model MacBook tampil | Valid |

---

## Ringkasan Hasil Pengujian

| No | Modul | Jumlah Pengujian | Valid | Tidak Valid |
|----|-------|-----------------|-------|-------------|
| 1 | Autentikasi | 10 | 10 | 0 |
| 2 | Dashboard | 3 | 3 | 0 |
| 3 | Panduan dan Informasi MacBook | 4 | 4 | 0 |
| 4 | Konsultasi | 4 | 4 | 0 |
| 5 | Hasil Diagnosis | 4 | 4 | 0 |
| 6 | Cetak Hasil | 2 | 2 | 0 |
| 7 | Pengelolaan Data | 12 | 12 | 0 |
| 8 | Riwayat Konsultasi | 2 | 2 | 0 |
| | **Total** | **41** | **41** | **0** |

---

> **Kesimpulan:** Seluruh 41 skenario pengujian black box pada 8 modul Sistem Pakar Diagnosis Kerusakan MacBook anaMac Komputer (aMK) menunjukkan hasil **Valid**. Sistem berjalan sesuai fungsionalitas yang dirancang.
