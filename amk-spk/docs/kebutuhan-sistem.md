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
| KF-39 | Sistem harus menyediakan fitur cetak hasil diagnosis melalui dialog cetak browser. |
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

| Kode | Aspek | Kebutuhan Non-Fungsional |
|------|-------|--------------------------|
| KNF-01 | Keamanan | Password admin harus disimpan dalam bentuk terenkripsi menggunakan algoritma bcrypt. |
| KNF-02 | Keamanan | Halaman admin harus dilindungi autentikasi — pengguna yang belum login tidak dapat mengakses halaman admin. |
| KNF-03 | Keamanan | Kode OTP harus memiliki batas waktu kedaluwarsa 2 menit untuk menjaga keamanan akun. |
| KNF-04 | Keamanan | Sistem harus menggunakan token CSRF pada setiap formulir untuk mencegah serangan Cross-Site Request Forgery. |
| KNF-05 | Keamanan | File gambar yang diunggah harus divalidasi format dan ukuran sebelum disimpan ke server. |
| KNF-06 | Kinerja | Halaman website harus dapat dimuat dalam waktu tidak lebih dari 5 detik pada koneksi internet normal. |
| KNF-07 | Kinerja | Proses diagnosis Forward Chaining harus selesai dan menampilkan hasil dalam waktu tidak lebih dari 3 detik. |
| KNF-08 | Kinerja | Fitur pencarian gejala harus merespons secara real-time tanpa jeda yang terasa oleh pengguna. |
| KNF-09 | Kegunaan | Antarmuka sistem harus intuitif dan mudah digunakan tanpa pelatihan khusus. |
| KNF-10 | Kegunaan | Sistem harus menampilkan pesan kesalahan yang jelas untuk setiap input yang tidak valid. |
| KNF-11 | Kegunaan | Sistem harus menyediakan fitur mode gelap yang dapat diaktifkan dan dinonaktifkan oleh pengguna. |
| KNF-12 | Kegunaan | Preferensi mode tampilan pengguna harus tersimpan dan diterapkan secara otomatis pada kunjungan berikutnya. |
| KNF-13 | Keandalan | Sistem harus mampu menangani kesalahan input tanpa menyebabkan sistem berhenti bekerja. |
| KNF-14 | Keandalan | Data konsultasi harus tersimpan secara permanen di database meskipun terjadi gangguan sesi. |
| KNF-15 | Keandalan | Operasi hapus data harus mempertimbangkan relasi antar tabel agar tidak merusak integritas data. |
| KNF-16 | Responsivitas | Tampilan sistem harus responsif dan dapat diakses dengan baik pada perangkat desktop, tablet, dan smartphone. |
| KNF-17 | Responsivitas | Elemen antarmuka harus menyesuaikan ukuran layar secara otomatis tanpa mengurangi fungsionalitas. |
| KNF-18 | Pemeliharaan | Sistem harus dibangun menggunakan framework Laravel 11 dengan arsitektur MVC. |
| KNF-19 | Pemeliharaan | Struktur database harus dikelola menggunakan Laravel Migration untuk memudahkan perubahan skema. |
| KNF-20 | Portabilitas | Sistem harus dapat dijalankan di lingkungan lokal (XAMPP) maupun di platform cloud (Railway). |
| KNF-21 | Portabilitas | Sistem harus kompatibel dengan PHP versi 8.2 ke atas dan MySQL/MariaDB. |
| KNF-22 | Aksesibilitas | Sistem dapat diakses tanpa login atau pendaftaran akun oleh customer. |

---

## Ringkasan

| Kategori | Jumlah |
|----------|--------|
| Kebutuhan Fungsional | 52 |
| Kebutuhan Non-Fungsional | 22 |
| **Total** | **74** |
