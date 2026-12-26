# Kebutuhan Sistem
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## A. Kebutuhan Fungsional

Kebutuhan fungsional mendeskripsikan fungsi-fungsi yang harus dimiliki oleh sistem.

---

### 1. Modul Autentikasi Admin

| Kode | Kebutuhan |
|------|-----------|
| KF-01 | Sistem harus dapat memverifikasi identitas admin melalui username dan password. |
| KF-02 | Sistem harus menampilkan pesan kesalahan jika username atau password yang dimasukkan tidak valid. |
| KF-03 | Sistem harus dapat mengakhiri sesi admin (logout) dan menghapus data sesi. |
| KF-04 | Sistem harus menyediakan fitur lupa password dengan pengiriman kode OTP 6 digit ke email admin. |
| KF-05 | Sistem harus memvalidasi kode OTP dengan batas waktu 2 menit. |
| KF-06 | Sistem harus memungkinkan admin mengganti password baru setelah OTP terverifikasi. |

---

### 2. Modul Beranda Customer

| Kode | Kebutuhan |
|------|-----------|
| KF-07 | Sistem harus menampilkan halaman beranda dengan informasi jumlah kerusakan, gejala, aturan, dan konsultasi. |
| KF-08 | Sistem harus menampilkan tombol navigasi menuju halaman konsultasi dan panduan. |
| KF-09 | Sistem harus menampilkan konten hero yang dapat dikelola oleh admin (judul, deskripsi, logo, banner). |

---

### 3. Modul Panduan dan Informasi MacBook

| Kode | Kebutuhan |
|------|-----------|
| KF-10 | Sistem harus menampilkan halaman panduan berisi langkah-langkah penggunaan sistem diagnosis. |
| KF-11 | Sistem harus menampilkan daftar kerusakan MacBook beserta penyebab dan solusi dalam halaman informasi. |
| KF-12 | Sistem harus menampilkan deskripsi penyebab dan solusi per baris sesuai format yang diinput admin. |

---

### 4. Modul Konsultasi

| Kode | Kebutuhan |
|------|-----------|
| KF-13 | Sistem harus menampilkan seluruh daftar gejala kerusakan MacBook dengan checkbox. |
| KF-14 | Sistem harus menyediakan fitur pencarian gejala secara real-time berdasarkan kata kunci. |
| KF-15 | Sistem harus memvalidasi bahwa customer memilih minimal satu gejala sebelum proses diagnosis. |
| KF-16 | Sistem harus menyediakan kolom opsional untuk memasukkan model MacBook. |
| KF-17 | Sistem harus mempertahankan gejala yang sudah dipilih meskipun kata kunci pencarian diubah. |

---

### 5. Modul Diagnosis Forward Chaining

| Kode | Kebutuhan |
|------|-----------|
| KF-18 | Sistem harus memproses seluruh gejala yang dipilih customer menggunakan metode Forward Chaining. |
| KF-19 | Sistem harus mencocokkan gejala dengan aturan yang tersimpan di database secara AND logic — semua kondisi gejala dalam satu aturan harus terpenuhi. |
| KF-20 | Sistem harus menampilkan seluruh kerusakan yang aturannya terpenuhi jika lebih dari satu aturan cocok. |
| KF-21 | Sistem harus menampilkan pesan "Diagnosis Tidak Ditemukan" apabila tidak ada aturan yang terpenuhi. |
| KF-22 | Sistem harus menyimpan riwayat konsultasi beserta gejala yang dipilih dan hasil diagnosis ke database. |

---

### 6. Modul Hasil Diagnosis

| Kode | Kebutuhan |
|------|-----------|
| KF-23 | Sistem harus menampilkan nama kerusakan, kode kerusakan, penyebab, dan solusi penanganan awal. |
| KF-24 | Sistem harus menampilkan daftar gejala yang dipilih customer pada halaman hasil. |
| KF-25 | Sistem harus menyediakan tombol untuk melakukan konsultasi ulang. |

---

### 7. Modul Cetak Hasil

| Kode | Kebutuhan |
|------|-----------|
| KF-26 | Sistem harus menyediakan fitur cetak hasil diagnosis dalam format yang dapat dicetak oleh browser. |
| KF-27 | Sistem harus menyembunyikan elemen navigasi dan tombol aksi saat halaman dicetak. |

---

### 8. Modul Pengelolaan Data Master

| Kode | Kebutuhan |
|------|-----------|
| KF-28 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus data kerusakan. |
| KF-29 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus data gejala. |
| KF-30 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus data penyebab kerusakan. |
| KF-31 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus data solusi kerusakan. |
| KF-32 | Sistem harus memungkinkan admin menambah, mengubah, dan menghapus aturan diagnosis. |
| KF-33 | Sistem harus mencegah penambahan data dengan nama yang sama (duplikat) pada setiap modul data. |
| KF-34 | Sistem harus menampilkan data terbaru di urutan paling atas pada setiap daftar data. |
| KF-35 | Sistem harus menyediakan fitur pencarian gejala real-time pada form tambah dan edit aturan diagnosis. |

---

### 9. Modul Riwayat Konsultasi

| Kode | Kebutuhan |
|------|-----------|
| KF-36 | Sistem harus menampilkan seluruh riwayat konsultasi beserta tanggal, model MacBook, dan status diagnosis. |
| KF-37 | Sistem harus menampilkan detail riwayat konsultasi mencakup gejala dipilih, hasil diagnosis, penyebab, dan solusi. |

---

### 10. Modul Kelola Konten

| Kode | Kebutuhan |
|------|-----------|
| KF-38 | Sistem harus memungkinkan admin mengubah judul dan deskripsi hero pada halaman beranda. |
| KF-39 | Sistem harus memungkinkan admin mengunggah, mengganti, dan menghapus logo toko. |
| KF-40 | Sistem harus memungkinkan admin mengunggah, mengganti, dan menghapus banner hero. |
| KF-41 | Sistem harus memungkinkan admin mengubah nomor WhatsApp yang tampil di tombol floating. |

---

### 11. Modul Profil Admin

| Kode | Kebutuhan |
|------|-----------|
| KF-42 | Sistem harus menampilkan informasi profil admin (username, nama lengkap, email). |
| KF-43 | Sistem harus memungkinkan admin mengganti password akun. |
| KF-44 | Sistem harus memungkinkan admin mengganti alamat email dengan verifikasi OTP. |

---

## B. Kebutuhan Non-Fungsional

Kebutuhan non-fungsional mendeskripsikan batasan dan kualitas sistem di luar fungsi utamanya.

---

### 1. Kegunaan (Usability)

| Kode | Kebutuhan |
|------|-----------|
| KNF-01 | Antarmuka sistem harus intuitif dan mudah digunakan tanpa pelatihan khusus oleh customer maupun admin. |
| KNF-02 | Sistem harus menyediakan pesan kesalahan yang jelas dan informatif untuk setiap input yang tidak valid. |
| KNF-03 | Sistem harus menyediakan fitur mode gelap (dark mode) yang dapat diaktifkan dan dinonaktifkan oleh pengguna. |
| KNF-04 | Preferensi mode tampilan pengguna harus tersimpan dan diterapkan secara otomatis pada kunjungan berikutnya. |

---

### 2. Keandalan (Reliability)

| Kode | Kebutuhan |
|------|-----------|
| KNF-05 | Sistem harus mampu menangani kesalahan input tanpa menyebabkan sistem berhenti bekerja. |
| KNF-06 | Data konsultasi harus tersimpan secara permanen di database meskipun terjadi gangguan sesi. |
| KNF-07 | Sistem harus memvalidasi seluruh input sebelum diproses untuk mencegah data tidak valid masuk ke database. |

---

### 3. Kinerja (Performance)

| Kode | Kebutuhan |
|------|-----------|
| KNF-08 | Halaman website harus dapat dimuat dalam waktu tidak lebih dari 5 detik pada koneksi internet normal. |
| KNF-09 | Proses diagnosis Forward Chaining harus selesai dan menampilkan hasil dalam waktu tidak lebih dari 3 detik. |
| KNF-10 | Fitur pencarian gejala harus merespons secara real-time tanpa jeda yang terasa oleh pengguna. |

---

### 4. Keamanan (Security)

| Kode | Kebutuhan |
|------|-----------|
| KNF-11 | Halaman admin harus dilindungi autentikasi — pengguna yang belum login tidak dapat mengakses halaman admin. |
| KNF-12 | Password admin harus disimpan dalam bentuk terenkripsi menggunakan algoritma bcrypt. |
| KNF-13 | Sistem harus menggunakan token CSRF pada setiap formulir untuk mencegah serangan Cross-Site Request Forgery. |
| KNF-14 | Kode OTP harus memiliki batas waktu kedaluwarsa 2 menit untuk menjaga keamanan akun admin. |
| KNF-15 | File yang diunggah harus divalidasi format dan ukurannya sebelum disimpan ke server. |

---

### 5. Pemeliharaan (Maintainability)

| Kode | Kebutuhan |
|------|-----------|
| KNF-16 | Sistem harus dibangun menggunakan framework Laravel 11 dengan arsitektur MVC untuk kemudahan pemeliharaan. |
| KNF-17 | Struktur database harus dikelola menggunakan Laravel Migration untuk memudahkan perubahan skema. |
| KNF-18 | Kode program harus terstruktur dengan pemisahan logika bisnis, controller, dan tampilan yang jelas. |

---

### 6. Portabilitas (Portability)

| Kode | Kebutuhan |
|------|-----------|
| KNF-19 | Sistem harus dapat dijalankan di lingkungan lokal (XAMPP) maupun di platform cloud (Railway). |
| KNF-20 | Sistem harus kompatibel dengan PHP versi 8.2 ke atas dan MySQL/MariaDB. |

---

### 7. Responsivitas (Responsiveness)

| Kode | Kebutuhan |
|------|-----------|
| KNF-21 | Tampilan sistem harus responsif dan dapat diakses dengan baik pada perangkat desktop, tablet, dan smartphone. |
| KNF-22 | Elemen antarmuka harus menyesuaikan ukuran layar secara otomatis tanpa mengurangi fungsionalitas. |

---

### 8. Aksesibilitas (Accessibility)

| Kode | Kebutuhan |
|------|-----------|
| KNF-23 | Sistem harus menyediakan tombol WhatsApp floating yang dapat dihubungi langsung dari seluruh halaman customer. |
| KNF-24 | Sistem dapat diakses tanpa login atau pendaftaran akun oleh customer. |
