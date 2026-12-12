# Pengujian Black Box
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## 1. Modul Beranda Customer

**Objek:** Fungsi tampilan halaman utama website yang diakses oleh customer.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-01 | Buka halaman beranda | Halaman Beranda | — | Halaman beranda tampil dengan judul hero, statistik, dan navigasi | Halaman beranda tampil dengan judul hero, statistik, dan navigasi | Valid |
| TC-02 | Statistik sistem tampil | Halaman Beranda | — | Jumlah kerusakan, gejala, aturan, dan konsultasi tampil sesuai data | Jumlah kerusakan, gejala, aturan, dan konsultasi tampil sesuai data | Valid |
| TC-03 | Tombol Mulai Konsultasi | Halaman Beranda | Klik tombol "Mulai Konsultasi" | Diarahkan ke halaman konsultasi | Diarahkan ke halaman konsultasi | Valid |
| TC-04 | Tombol Cara Penggunaan | Halaman Beranda | Klik tombol "Cara Penggunaan" | Diarahkan ke halaman panduan | Diarahkan ke halaman panduan | Valid |
| TC-05 | Navigasi menu | Halaman Beranda | Klik menu Panduan / Info Kerusakan | Diarahkan ke halaman yang sesuai, menu aktif berubah warna | Diarahkan ke halaman yang sesuai, menu aktif berubah warna | Valid |

---

## 2. Modul Autentikasi

**Objek:** Fungsi login, logout, dan reset password admin.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-06 | Login berhasil | Halaman Login Admin | Username: `admin` / Password: benar | Masuk ke halaman dashboard admin | Masuk ke halaman dashboard admin | Valid |
| TC-07 | Login gagal — password salah | Halaman Login Admin | Username: `admin` / Password: salah | Pesan "Username atau password salah" tampil | Pesan "Username atau password salah" tampil | Valid |
| TC-08 | Login gagal — username tidak terdaftar | Halaman Login Admin | Username: `xxxxx` / Password: bebas | Pesan "Username atau password salah" tampil | Pesan "Username atau password salah" tampil | Valid |
| TC-09 | Login gagal — form kosong | Halaman Login Admin | Username & password dikosongkan | Pesan validasi "wajib diisi" tampil | Pesan validasi "wajib diisi" tampil | Valid |
| TC-10 | Logout | Halaman Dashboard Admin | Klik tombol "Keluar" | Sesi terhapus, diarahkan ke halaman login | Sesi terhapus, diarahkan ke halaman login | Valid |
| TC-11 | Lupa password — email terdaftar | Halaman Lupa Password | Email admin terdaftar | OTP 6 digit terkirim ke email admin | OTP 6 digit terkirim ke email admin | Valid |
| TC-12 | Lupa password — email tidak terdaftar | Halaman Lupa Password | Email yang tidak ada di sistem | Pesan "Email tidak terdaftar" tampil | Pesan "Email tidak terdaftar" tampil | Valid |
| TC-13 | Verifikasi OTP benar | Halaman Verifikasi OTP | Kode OTP yang sesuai dalam 2 menit | Diarahkan ke form buat password baru | Diarahkan ke form buat password baru | Valid |
| TC-14 | Verifikasi OTP salah | Halaman Verifikasi OTP | Kode OTP yang tidak sesuai | Pesan "Kode verifikasi salah" tampil | Pesan "Kode verifikasi salah" tampil | Valid |
| TC-15 | Ganti password berhasil | Halaman Password Baru | Password baru & konfirmasi yang cocok | Password diperbarui, diarahkan ke login | Password diperbarui, diarahkan ke login | Valid |

---

## 3. Modul Dashboard Admin

**Objek:** Fungsi tampilan statistik dan ringkasan data pada dashboard admin.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-16 | Tampil statistik | Halaman Dashboard Admin | — | Jumlah kerusakan, gejala, aturan, dan konsultasi tampil sesuai data | Jumlah kerusakan, gejala, aturan, dan konsultasi tampil sesuai data | Valid |
| TC-17 | Riwayat konsultasi terbaru | Halaman Dashboard Admin | — | 5 konsultasi terbaru tampil dengan tanggal dan status diagnosis | 5 konsultasi terbaru tampil dengan tanggal dan status diagnosis | Valid |
| TC-18 | Top kerusakan terdiagnosis | Halaman Dashboard Admin | — | 3 kerusakan paling sering terdiagnosis tampil beserta jumlahnya | 3 kerusakan paling sering terdiagnosis tampil beserta jumlahnya | Valid |

---

## 4. Modul Panduan dan Informasi MacBook

**Objek:** Fungsi tampilan halaman panduan penggunaan dan informasi kerusakan MacBook.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-19 | Buka halaman panduan | Halaman Panduan | — | Langkah-langkah penggunaan sistem tampil dengan benar | Langkah-langkah penggunaan sistem tampil dengan benar | Valid |
| TC-20 | Daftar kerusakan tampil | Halaman Informasi Kerusakan | — | Seluruh data kerusakan MacBook tampil dalam bentuk kartu | Seluruh data kerusakan MacBook tampil dalam bentuk kartu | Valid |
| TC-21 | Penyebab tampil per baris | Halaman Informasi Kerusakan | — | Deskripsi penyebab tampil per baris sesuai Enter yang diinput admin | Deskripsi penyebab tampil per baris sesuai Enter yang diinput admin | Valid |
| TC-22 | Solusi tampil per baris | Halaman Informasi Kerusakan | — | Langkah solusi tampil per baris sesuai Enter yang diinput admin | Langkah solusi tampil per baris sesuai Enter yang diinput admin | Valid |

---

## 5. Modul Konsultasi

**Objek:** Fungsi pemilihan gejala, pencarian gejala, dan pemrosesan konsultasi diagnosis.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-23 | Daftar gejala tampil | Halaman Konsultasi | — | Seluruh gejala tampil dengan checkbox dan kode gejala | Seluruh gejala tampil dengan checkbox dan kode gejala | Valid |
| TC-24 | Pilih gejala | Halaman Konsultasi | Centang satu atau lebih gejala | Checkbox tercentang dan counter jumlah dipilih bertambah | Checkbox tercentang dan counter jumlah dipilih bertambah | Valid |
| TC-25 | Submit tanpa gejala | Halaman Konsultasi | Klik "Diagnosa" tanpa memilih gejala | Pesan error "Pilih minimal satu gejala" tampil, tidak diproses | Pesan error "Pilih minimal satu gejala" tampil, tidak diproses | Valid |
| TC-26 | Input model MacBook opsional | Halaman Konsultasi | Isi kolom model MacBook lalu submit | Model MacBook tersimpan dan tampil di halaman hasil | Model MacBook tersimpan dan tampil di halaman hasil | Valid |
| TC-27 | Pencarian gejala — kata ditemukan | Halaman Konsultasi | Ketik "panas" di kolom pencarian | Hanya gejala yang mengandung kata "panas" yang tampil | Hanya gejala yang mengandung kata "panas" yang tampil | Valid |
| TC-28 | Pencarian gejala — kata tidak ditemukan | Halaman Konsultasi | Ketik kata yang tidak ada di gejala | Pesan "Gejala tidak ditemukan" tampil | Pesan "Gejala tidak ditemukan" tampil | Valid |
| TC-29 | Pencarian tidak menghapus pilihan | Halaman Konsultasi | Centang gejala, lalu ketik kata kunci baru | Gejala yang sudah dicentang tetap terpilih meski tersembunyi | Gejala yang sudah dicentang tetap terpilih meski tersembunyi | Valid |
| TC-30 | Hapus kata pencarian | Halaman Konsultasi | Kosongkan kolom pencarian | Seluruh daftar gejala tampil kembali | Seluruh daftar gejala tampil kembali | Valid |

---

## 6. Modul Hasil Diagnosis

**Objek:** Fungsi tampilan hasil diagnosis berdasarkan metode Forward Chaining.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-31 | Satu diagnosis ditemukan | Halaman Hasil Diagnosis | Pilih gejala yang cocok tepat satu aturan | Satu kerusakan tampil dengan penyebab dan solusi | Satu kerusakan tampil dengan penyebab dan solusi | Valid |
| TC-32 | Lebih dari satu diagnosis ditemukan | Halaman Hasil Diagnosis | Pilih gejala yang cocok lebih dari satu aturan | Semua kerusakan yang aturannya terpenuhi tampil dengan nomor urut | Semua kerusakan yang aturannya terpenuhi tampil dengan nomor urut | Valid |
| TC-33 | Diagnosis tidak ditemukan | Halaman Hasil Diagnosis | Pilih gejala yang tidak cocok aturan manapun | Pesan "Diagnosis Tidak Ditemukan" tampil beserta gejala yang dipilih | Pesan "Diagnosis Tidak Ditemukan" tampil beserta gejala yang dipilih | Valid |
| TC-34 | Gejala yang dipilih tampil | Halaman Hasil Diagnosis | — | Badge gejala yang dipilih customer tampil di halaman hasil | Badge gejala yang dipilih customer tampil di halaman hasil | Valid |
| TC-35 | Penyebab dan solusi per baris | Halaman Hasil Diagnosis | — | Deskripsi penyebab dan solusi tampil per baris sesuai data admin | Deskripsi penyebab dan solusi tampil per baris sesuai data admin | Valid |
| TC-36 | Tombol konsultasi ulang | Halaman Hasil Diagnosis | Klik "Konsultasi Ulang" | Diarahkan kembali ke halaman konsultasi | Diarahkan kembali ke halaman konsultasi | Valid |

---

## 7. Modul Cetak Hasil

**Objek:** Fungsi mencetak hasil diagnosis sebagai dokumen.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-37 | Tombol cetak muncul | Halaman Hasil Diagnosis | Diagnosis berhasil ditemukan | Tombol "Cetak Hasil" tampil di halaman | Tombol "Cetak Hasil" tampil di halaman | Valid |
| TC-38 | Dialog cetak muncul | Halaman Hasil Diagnosis | Klik tombol "Cetak Hasil" | Dialog cetak browser muncul | Dialog cetak browser muncul | Valid |
| TC-39 | Tampilan pratinjau cetak | Pratinjau Cetak Browser | — | Navbar, tombol aksi, dan elemen non-konten tersembunyi saat cetak | Navbar, tombol aksi, dan elemen non-konten tersembunyi saat cetak | Valid |

---

## 8. Modul Pengelolaan Data

**Objek:** Fungsi CRUD data kerusakan, gejala, penyebab, solusi, dan aturan diagnosis beserta pengurutan data terbaru.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-40 | Tambah kerusakan | Form Tambah Kerusakan | Data kerusakan lengkap | Data tersimpan dan muncul di urutan pertama daftar | Data tersimpan dan muncul di urutan pertama daftar | Valid |
| TC-41 | Edit kerusakan | Form Edit Kerusakan | Data kerusakan yang diubah | Data berhasil diperbarui | Data berhasil diperbarui | Valid |
| TC-42 | Hapus kerusakan | Daftar Kerusakan | Klik tombol hapus dan konfirmasi | Data terhapus dari daftar | Data terhapus dari daftar | Valid |
| TC-43 | Urutan kerusakan terbaru di atas | Daftar Kerusakan | Tambah data kerusakan baru | Data baru tampil di baris pertama tabel | Data baru tampil di baris pertama tabel | Valid |
| TC-44 | Tambah gejala | Form Tambah Gejala | Data gejala lengkap | Data tersimpan dan muncul di urutan pertama daftar | Data tersimpan dan muncul di urutan pertama daftar | Valid |
| TC-45 | Edit gejala | Form Edit Gejala | Data gejala yang diubah | Data berhasil diperbarui | Data berhasil diperbarui | Valid |
| TC-46 | Hapus gejala | Daftar Gejala | Klik tombol hapus dan konfirmasi | Data terhapus dari daftar | Data terhapus dari daftar | Valid |
| TC-47 | Urutan gejala terbaru di atas | Daftar Gejala | Tambah data gejala baru | Data baru tampil di baris pertama tabel | Data baru tampil di baris pertama tabel | Valid |
| TC-48 | Tambah penyebab per baris | Form Tambah Penyebab | Deskripsi ditulis dengan Enter antar baris | Data tersimpan, penyebab tampil per baris di halaman customer | Data tersimpan, penyebab tampil per baris di halaman customer | Valid |
| TC-49 | Urutan penyebab terbaru di atas | Daftar Penyebab | Tambah data penyebab baru | Data baru tampil di baris pertama tabel | Data baru tampil di baris pertama tabel | Valid |
| TC-50 | Tambah solusi per baris | Form Tambah Solusi | Langkah solusi ditulis dengan Enter antar baris | Data tersimpan, solusi tampil per baris di halaman customer | Data tersimpan, solusi tampil per baris di halaman customer | Valid |
| TC-51 | Urutan solusi terbaru di atas | Daftar Solusi | Tambah data solusi baru | Data baru tampil di baris pertama tabel | Data baru tampil di baris pertama tabel | Valid |
| TC-52 | Tambah aturan diagnosis | Form Tambah Aturan | Pilih kerusakan dan centang gejala kondisi | Aturan tersimpan, tampil di urutan pertama, diagnosis mengikuti aturan baru | Aturan tersimpan, tampil di urutan pertama, diagnosis mengikuti aturan baru | Valid |
| TC-53 | Tambah aturan tanpa gejala | Form Tambah Aturan | Simpan tanpa mencentang gejala | Pesan "Pilih minimal satu gejala" tampil, data tidak tersimpan | Pesan "Pilih minimal satu gejala" tampil, data tidak tersimpan | Valid |
| TC-54 | Edit aturan diagnosis | Form Edit Aturan | Ubah gejala kondisi pada aturan | Perubahan tersimpan, diagnosis mengikuti aturan yang sudah diedit | Perubahan tersimpan, diagnosis mengikuti aturan yang sudah diedit | Valid |
| TC-55 | Hapus aturan diagnosis | Daftar Aturan | Klik tombol hapus dan konfirmasi | Aturan terhapus, kerusakan terkait tidak lagi muncul saat diagnosis | Aturan terhapus, kerusakan terkait tidak lagi muncul saat diagnosis | Valid |

---

## 9. Modul Riwayat Konsultasi

**Objek:** Fungsi tampilan dan detail riwayat konsultasi customer.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-56 | Daftar riwayat tampil | Halaman Riwayat Konsultasi | — | Semua riwayat konsultasi tampil dengan tanggal, model MacBook, dan status diagnosis | Semua riwayat konsultasi tampil dengan tanggal, model MacBook, dan status diagnosis | Valid |
| TC-57 | Detail riwayat — terdiagnosis | Halaman Detail Riwayat | Klik detail riwayat yang terdiagnosis | Gejala dipilih, kerusakan, penyebab, dan solusi tampil | Gejala dipilih, kerusakan, penyebab, dan solusi tampil | Valid |
| TC-58 | Detail riwayat — tidak terdiagnosis | Halaman Detail Riwayat | Klik detail riwayat yang tidak terdiagnosis | Gejala dipilih tampil, status "Tidak Terdiagnosis" tampil | Gejala dipilih tampil, status "Tidak Terdiagnosis" tampil | Valid |

---

## 10. Modul Tampilan dan Aksesibilitas

**Objek:** Fungsi dark mode, tombol WhatsApp floating, dan tampilan responsif.

| ID | Skenario | Tampilan Website | Input | Hasil yang Diharapkan | Hasil Pengujian | Status |
|----|----------|-----------------|-------|----------------------|-----------------|--------|
| TC-59 | Aktifkan dark mode | Semua Halaman Customer | Klik tombol ikon bulan di navbar | Seluruh tampilan beralih ke mode gelap | Seluruh tampilan beralih ke mode gelap | Valid |
| TC-60 | Nonaktifkan dark mode | Semua Halaman Customer | Klik tombol ikon matahari di navbar | Tampilan kembali ke mode terang | Tampilan kembali ke mode terang | Valid |
| TC-61 | Persistensi dark mode | Semua Halaman Customer | Aktifkan dark mode, pindah halaman, refresh | Mode gelap tetap aktif sesuai pilihan terakhir | Mode gelap tetap aktif sesuai pilihan terakhir | Valid |
| TC-62 | Default mode terang | Semua Halaman Customer | Buka website pertama kali tanpa riwayat | Tampilan default mode terang | Tampilan default mode terang | Valid |
| TC-63 | Tombol WhatsApp tampil | Semua Halaman Customer | — | Tombol WhatsApp mengambang tampil di pojok kanan bawah | Tombol WhatsApp mengambang tampil di pojok kanan bawah | Valid |
| TC-64 | Klik tombol WhatsApp | Semua Halaman Customer | Klik tombol WhatsApp | Aplikasi WhatsApp terbuka dengan nomor yang dikonfigurasi admin | Aplikasi WhatsApp terbuka dengan nomor yang dikonfigurasi admin | Valid |
| TC-65 | Geser tombol WhatsApp | Semua Halaman Customer | Drag tombol WhatsApp ke posisi lain | Tombol berpindah posisi, posisi tersimpan saat reload | Tombol berpindah posisi, posisi tersimpan saat reload | Valid |

---

## Ringkasan Hasil Pengujian

| No | Modul | Jumlah Pengujian | Valid | Tidak Valid |
|----|-------|-----------------|-------|-------------|
| 1 | Beranda Customer | 5 | 5 | 0 |
| 2 | Autentikasi | 10 | 10 | 0 |
| 3 | Dashboard Admin | 3 | 3 | 0 |
| 4 | Panduan dan Informasi MacBook | 4 | 4 | 0 |
| 5 | Konsultasi | 8 | 8 | 0 |
| 6 | Hasil Diagnosis | 6 | 6 | 0 |
| 7 | Cetak Hasil | 3 | 3 | 0 |
| 8 | Pengelolaan Data | 16 | 16 | 0 |
| 9 | Riwayat Konsultasi | 3 | 3 | 0 |
| 10 | Tampilan dan Aksesibilitas | 7 | 7 | 0 |
| | **Total** | **65** | **65** | **0** |

---

> **Kesimpulan:** Seluruh 65 skenario pengujian black box pada 10 modul Sistem Pakar Diagnosis Kerusakan MacBook anaMac Komputer (aMK) menunjukkan hasil **Valid**. Sistem berjalan sesuai fungsionalitas yang dirancang.
