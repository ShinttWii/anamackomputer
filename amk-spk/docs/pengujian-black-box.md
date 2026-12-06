# Pengujian Black Box
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## Tabel Pengujian Black Box

| No | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|----|-------|-------------------|----------------------|--------|
| 1 | Halaman Beranda | Customer membuka halaman beranda | Halaman beranda tampil dengan benar | Valid |
| 2 | Halaman Panduan | Customer membuka halaman panduan | Halaman panduan tampil dengan benar | Valid |
| 3 | Halaman Info Kerusakan | Customer membuka halaman informasi kerusakan | Daftar kerusakan beserta penyebab dan solusi tampil | Valid |
| 4 | Halaman Konsultasi | Customer membuka halaman konsultasi | Daftar gejala dengan checkbox tampil | Valid |
| 5 | Proses Diagnosis | Customer memilih gejala yang sesuai aturan lalu klik "Diagnosis" | Hasil diagnosis kerusakan tampil dengan penyebab dan solusi | Valid |
| 6 | Diagnosis Tidak Ditemukan | Customer memilih gejala yang tidak cocok aturan manapun | Pesan "Diagnosis Tidak Ditemukan" tampil | Valid |
| 7 | Validasi Konsultasi | Customer klik "Diagnosis" tanpa memilih gejala | Pesan error "Pilih minimal satu gejala" tampil | Valid |
| 8 | Cetak Hasil | Customer mengklik tombol "Cetak Hasil" | Dialog cetak browser muncul | Valid |
| 9 | Login Admin | Admin memasukkan username dan password yang benar | Berhasil masuk ke dashboard admin | Valid |
| 10 | Login Gagal | Admin memasukkan username atau password yang salah | Pesan "Username atau password salah" tampil | Valid |
| 11 | Logout Admin | Admin mengklik tombol "Keluar" | Session terhapus dan diarahkan ke halaman login | Valid |
| 12 | Lupa Password | Admin memasukkan email terdaftar dan klik kirim OTP | Kode OTP 6 digit terkirim ke email | Valid |
| 13 | Verifikasi OTP | Admin memasukkan OTP yang benar dalam 2 menit | Diarahkan ke form buat password baru | Valid |
| 14 | OTP Salah | Admin memasukkan OTP yang tidak sesuai | Pesan "Kode verifikasi salah" tampil | Valid |
| 15 | Tambah Data Kerusakan | Admin mengisi form tambah kerusakan dan simpan | Data kerusakan baru tersimpan dan tampil di daftar | Valid |
| 16 | Edit Data Kerusakan | Admin mengubah data kerusakan dan simpan | Data berhasil diperbarui | Valid |
| 17 | Hapus Data Kerusakan | Admin menghapus data kerusakan | Data terhapus dari daftar | Valid |
| 18 | Tambah Data Gejala | Admin mengisi form tambah gejala dan simpan | Data gejala baru tersimpan | Valid |
| 19 | Tambah Data Penyebab | Admin mengisi deskripsi penyebab per baris dan simpan | Penyebab tampil per baris di halaman customer | Valid |
| 20 | Tambah Data Solusi | Admin mengisi langkah solusi per baris dan simpan | Solusi tampil per baris di halaman customer | Valid |
| 21 | Tambah Aturan Diagnosis | Admin memilih kerusakan, mencentang gejala, dan simpan | Aturan tersimpan dan sistem diagnosis mengikuti aturan baru | Valid |
| 22 | Validasi Aturan | Admin menyimpan aturan tanpa mencentang gejala | Pesan "Pilih minimal satu gejala" tampil | Valid |
| 23 | Riwayat Konsultasi | Admin membuka menu riwayat konsultasi | Daftar riwayat konsultasi tampil dengan status diagnosis | Valid |
| 24 | Kelola Konten | Admin mengubah judul, deskripsi, dan nomor WA lalu simpan | Perubahan tampil di halaman customer | Valid |
| 25 | Upload Logo | Admin mengupload gambar logo | Logo baru tampil di navbar halaman customer | Valid |
| 26 | Dark Mode | Customer mengklik tombol mode gelap | Tampilan beralih ke mode gelap dan tersimpan saat reload | Valid |
| 27 | Tombol WhatsApp | Customer mengklik tombol WhatsApp mengambang | WhatsApp terbuka dengan nomor yang dikonfigurasi admin | Valid |

---

## Ringkasan

| Kategori | Jumlah | Valid | Tidak Valid |
|----------|--------|-------|-------------|
| Halaman Customer | 8 | 8 | 0 |
| Autentikasi Admin | 5 | 5 | 0 |
| Pengelolaan Data | 9 | 9 | 0 |
| Fitur Tambahan | 5 | 5 | 0 |
| **Total** | **27** | **27** | **0** |

---

> **Kesimpulan:** Seluruh 27 skenario pengujian black box menunjukkan hasil **Valid**. Sistem berjalan sesuai fungsionalitas yang dirancang.
