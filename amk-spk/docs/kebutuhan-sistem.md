# Kebutuhan Sistem
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## A. Kebutuhan Fungsional

### 1. Modul Autentikasi

| Kode | Kebutuhan Fungsional |
|------|----------------------|
| KF-01 | Sistem harus dapat memverifikasi identitas admin melalui username dan password. |
| KF-02 | Sistem harus menampilkan pesan kesalahan jika username atau password yang dimasukkan tidak valid. |
| KF-03 | Sistem harus memvalidasi bahwa form login tidak boleh dikosongkan. |
| KF-04 | Sistem harus dapat mengakhiri sesi admin (logout) dan menghapus data sesi. |
| KF-05 | Sistem harus menyediakan fitur lupa password dengan pengiriman kode OTP 6 digit ke email admin. |
| KF-06 | Sistem harus memvalidasi kode OTP dengan batas waktu kedaluwarsa 2 menit. |
| KF-07 | Sistem harus menampilkan pesan kesalahan jika kode OTP yang dimasukkan tidak sesuai. |
| KF-08 | Sistem harus memungkinkan admin membuat password baru setelah OTP berhasil diverifikasi. |

---

### 2. Modul Dashboard

| Kode | Kebutuhan Fungsional |
|------|----------------------|
| KF-09 | Sistem harus menampilkan statistik jumlah data kerusakan, gejala, aturan, dan konsultasi secara real-time. |
| KF-10 | Sistem harus menampilkan 5 riwayat konsultasi terbaru beserta tanggal dan status diagnosis. |
| KF-11 | Sistem harus menampilkan 3 kerusakan yang paling sering terdiagnosis beserta jumlahnya. |
| KF-12 | Sistem harus memungkinkan admin melihat dan mengubah informasi profil (username, nama lengkap, email). |
| KF-13 | Sistem harus memungkinkan admin mengganti password akun melalui halaman profil. |
| KF-14 | Sistem harus memungkinkan admin mengganti alamat email dengan verifikasi OTP. |
| KF-15 | Sistem harus memungkinkan admin mengubah judul dan deskripsi hero pada halaman beranda. |
| KF-16 | Sistem harus memungkinkan admin mengunggah, mengganti, dan menghapus logo toko. |
| KF-17 | Sistem harus memungkinkan admin mengunggah, mengganti, dan menghapus banner hero halaman beranda. |
| KF-18 | Sistem harus memungkinkan admin mengubah nomor WhatsApp yang tampil di tombol floating customer. |

---

### 3. Modul Panduan dan Informasi MacBook

| Kode | Kebutuhan Fungsional |
|------|----------------------|
| KF-19 | Sistem harus menampilkan halaman panduan berisi langkah-langkah penggunaan sistem diagnosis. |
| KF-20 | Sistem harus menampilkan daftar kerusakan MacBook dalam bentuk kartu pada halaman informasi. |
| KF-21 | Sistem harus menampilkan penyebab kerusakan per baris sesuai format yang diinput admin. |
| KF-22 | Sistem harus menampilkan solusi penanganan per baris sesuai format yang diinput admin. |

---

### 4. Modul Konsultasi

| Kode | Kebutuhan Fungsional |
|------|----------------------|
| KF-23 | Sistem harus menampilkan seluruh daftar gejala kerusakan MacBook dengan checkbox. |
| KF-24 | Sistem harus menampilkan counter jumlah gejala yang telah dipilih secara real-time. |
| KF-25 | Sistem harus menyediakan fitur pencarian gejala secara real-time berdasarkan kata kunci. |
| KF-26 | Sistem harus menampilkan pesan "Gejala tidak ditemukan" jika kata kunci tidak cocok dengan gejala manapun. |
| KF-27 | Sistem harus mempertahankan gejala yang sudah dipilih meskipun kata kunci pencarian diubah atau dihapus. |
| KF-28 | Sistem harus memvalidasi bahwa customer memilih minimal satu gejala sebelum proses diagnosis dijalankan. |
| KF-29 | Sistem harus menyediakan kolom opsional untuk memasukkan model MacBook. |

---

### 5. Modul Hasil Diagnosis

| Kode | Kebutuhan Fungsional |
|------|----------------------|
| KF-30 | Sistem harus memproses gejala yang dipilih menggunakan metode Forward Chaining. |
| KF-31 | Sistem harus mencocokkan gejala dengan aturan secara AND logic — semua kondisi gejala dalam satu aturan harus terpenuhi. |
| KF-32 | Sistem harus menampilkan seluruh kerusakan yang aturannya terpenuhi jika lebih dari satu aturan cocok. |
| KF-33 | Sistem harus menampilkan pesan "Diagnosis Tidak Ditemukan" apabila tidak ada aturan yang terpenuhi. |
| KF-34 | Sistem harus menampilkan nama kerusakan, kode kerusakan, penyebab, dan solusi penanganan awal. |
| KF-35 | Sistem harus menampilkan daftar gejala yang dipilih customer pada halaman hasil diagnosis. |
| KF-36 | Sistem harus menyimpan riwayat konsultasi beserta gejala dan hasil diagnosis ke database. |
| KF-37 | Sistem harus menyediakan tombol untuk melakukan konsultasi ulang. |

---

### 6. Modul Cetak Hasil

| Kode | Kebutuhan Fungsional |
|------|----------------------|
| KF-38 | Sistem harus menampilkan tombol cetak hasil hanya jika diagnosis berhasil ditemukan. |
| KF-39 | Sistem harus menyediakan fitur cetak hasil diagnosis yang dapat dicetak melalui dialog cetak browser. |
| KF-40 | Sistem harus menyembunyikan elemen navigasi, tombol aksi, dan elemen non-konten saat halaman dicetak. |

---

### 7. Modul Pengelolaan Data

| Kode | Kebutuhan Fungsional |
|------|----------------------|
| KF-41 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus data kerusakan. |
| KF-42 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus data gejala. |
| KF-43 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus data penyebab kerusakan. |
| KF-44 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus data solusi kerusakan. |
| KF-45 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus aturan diagnosis. |
| KF-46 | Sistem harus menyediakan fitur pencarian gejala real-time pada form tambah dan edit aturan diagnosis. |
| KF-47 | Sistem harus mencegah penambahan data dengan nama yang sama pada setiap modul data. |
| KF-48 | Sistem harus menampilkan data terbaru di urutan paling atas pada setiap daftar data. |
| KF-49 | Sistem harus memvalidasi bahwa aturan diagnosis memiliki minimal satu gejala kondisi. |

---

### 8. Modul Riwayat Konsultasi

| Kode | Kebutuhan Fungsional |
|------|----------------------|
| KF-50 | Sistem harus menampilkan seluruh riwayat konsultasi beserta tanggal, model MacBook, dan status diagnosis. |
| KF-51 | Sistem harus menampilkan detail riwayat konsultasi mencakup gejala yang dipilih, hasil kerusakan, penyebab, dan solusi. |
| KF-52 | Sistem harus membedakan tampilan detail antara riwayat yang terdiagnosis dan tidak terdiagnosis. |

---

## B. Kebutuhan Non-Fungsional

### 1. Modul Autentikasi

| Kode | Kebutuhan Non-Fungsional |
|------|--------------------------|
| KNF-01 | Password admin harus disimpan dalam bentuk terenkripsi menggunakan algoritma bcrypt. |
| KNF-02 | Halaman admin harus dilindungi autentikasi — pengguna yang belum login tidak dapat mengakses halaman admin. |
| KNF-03 | Kode OTP harus memiliki batas waktu kedaluwarsa 2 menit untuk menjaga keamanan akun. |
| KNF-04 | Sistem harus menggunakan token CSRF pada setiap formulir untuk mencegah serangan Cross-Site Request Forgery. |

---

### 2. Modul Dashboard

| Kode | Kebutuhan Non-Fungsional |
|------|--------------------------|
| KNF-05 | Statistik pada dashboard harus mencerminkan data terkini dari database secara akurat. |
| KNF-06 | File gambar yang diunggah (logo dan banner) harus divalidasi format (PNG, JPG, SVG, WEBP) dan ukuran maksimal. |
| KNF-07 | Halaman dashboard harus dapat dimuat dalam waktu tidak lebih dari 5 detik. |

---

### 3. Modul Panduan dan Informasi MacBook

| Kode | Kebutuhan Non-Fungsional |
|------|--------------------------|
| KNF-08 | Halaman panduan dan informasi harus dapat diakses tanpa login oleh customer. |
| KNF-09 | Tampilan informasi kerusakan harus responsif pada perangkat desktop dan smartphone. |

---

### 4. Modul Konsultasi

| Kode | Kebutuhan Non-Fungsional |
|------|--------------------------|
| KNF-10 | Fitur pencarian gejala harus merespons secara real-time tanpa jeda yang terasa oleh pengguna. |
| KNF-11 | Daftar gejala harus dapat discroll dengan nyaman pada layar kecil (smartphone). |
| KNF-12 | Halaman konsultasi harus dapat diakses tanpa login atau pendaftaran akun oleh customer. |

---

### 5. Modul Hasil Diagnosis

| Kode | Kebutuhan Non-Fungsional |
|------|--------------------------|
| KNF-13 | Proses diagnosis Forward Chaining harus selesai dan menampilkan hasil dalam waktu tidak lebih dari 3 detik. |
| KNF-14 | Riwayat konsultasi harus tersimpan secara permanen di database meskipun terjadi gangguan sesi. |
| KNF-15 | Halaman hasil harus menampilkan peringatan bahwa hasil diagnosis bersifat perkiraan awal. |

---

### 6. Modul Cetak Hasil

| Kode | Kebutuhan Non-Fungsional |
|------|--------------------------|
| KNF-16 | Tampilan cetak harus bersih dan hanya menampilkan konten diagnosis tanpa elemen antarmuka website. |
| KNF-17 | Fitur cetak harus kompatibel dengan fungsi cetak bawaan browser (Chrome, Firefox, Edge). |

---

### 7. Modul Pengelolaan Data

| Kode | Kebutuhan Non-Fungsional |
|------|--------------------------|
| KNF-18 | Sistem harus memvalidasi seluruh input sebelum diproses untuk mencegah data tidak valid masuk ke database. |
| KNF-19 | Operasi hapus data harus mempertimbangkan relasi antar tabel agar tidak merusak integritas data. |
| KNF-20 | Daftar data harus mendukung pagination untuk memudahkan navigasi data yang banyak. |

---

### 8. Modul Riwayat Konsultasi

| Kode | Kebutuhan Non-Fungsional |
|------|--------------------------|
| KNF-21 | Data riwayat konsultasi harus ditampilkan dalam urutan terbaru ke terlama. |
| KNF-22 | Halaman riwayat harus hanya dapat diakses oleh admin yang sudah login. |

---

## Ringkasan

| No | Modul | KF | KNF |
|----|-------|----|-----|
| 1 | Autentikasi | 8 | 4 |
| 2 | Dashboard | 10 | 3 |
| 3 | Panduan dan Informasi MacBook | 4 | 2 |
| 4 | Konsultasi | 7 | 3 |
| 5 | Hasil Diagnosis | 8 | 3 |
| 6 | Cetak Hasil | 3 | 2 |
| 7 | Pengelolaan Data | 9 | 3 |
| 8 | Riwayat Konsultasi | 3 | 2 |
| | **Total** | **52** | **22** |
