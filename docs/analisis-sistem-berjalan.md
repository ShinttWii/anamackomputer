# Analisis Sistem Berjalan
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## 1. Gambaran Umum Sistem Berjalan

Sebelum adanya Sistem Pakar Diagnosis Kerusakan MacBook berbasis web, proses diagnosis kerusakan MacBook di anaMac Komputer dilakukan secara **manual dan konvensional**. Seluruh proses bergantung pada komunikasi langsung antara customer dan teknisi, baik secara tatap muka maupun melalui pesan teks via WhatsApp.

---

## 2. Prosedur Sistem Berjalan

### 2.1 Proses Konsultasi Kerusakan

```
Customer                        Teknisi / Admin Toko
   │                                    │
   │── Datang langsung ke toko ────────▶│
   │   atau hubungi via WhatsApp        │
   │                                    │
   │◀── Teknisi bertanya gejala ────────│
   │    satu per satu secara lisan      │
   │                                    │
   │── Menyebutkan gejala ─────────────▶│
   │                                    │
   │                            Teknisi menganalisis
   │                            berdasarkan pengalaman
   │                            dan pengetahuan pribadi
   │                                    │
   │◀── Perkiraan kerusakan ────────────│
   │    disampaikan secara lisan        │
   │                                    │
   │◀── Estimasi biaya perbaikan ───────│
   │    (jika diperlukan)               │
```

---

### 2.2 Alur Sistem Berjalan Secara Lengkap

| No | Tahap | Pelaku | Keterangan |
|----|-------|--------|------------|
| 1 | Customer menghubungi toko | Customer | Datang langsung ke toko atau mengirim pesan WhatsApp |
| 2 | Teknisi menanyakan gejala | Teknisi | Bertanya satu per satu secara lisan atau via chat |
| 3 | Customer menjelaskan gejala | Customer | Menjelaskan kondisi MacBook berdasarkan yang dirasakan |
| 4 | Teknisi melakukan analisis | Teknisi | Menganalisis berdasarkan pengalaman dan pengetahuan pribadi |
| 5 | Teknisi menyampaikan perkiraan | Teknisi | Memberikan perkiraan kerusakan secara lisan |
| 6 | Pemeriksaan fisik MacBook | Teknisi | MacBook dibawa ke toko untuk diperiksa langsung |
| 7 | Konfirmasi kerusakan | Teknisi | Kerusakan dipastikan setelah pemeriksaan fisik |
| 8 | Penyampaian solusi dan biaya | Teknisi | Teknisi menyampaikan solusi dan estimasi biaya perbaikan |

---

## 3. Identifikasi Masalah Sistem Berjalan

### 3.1 Ketergantungan pada Teknisi

| Masalah | Dampak |
|---------|--------|
| Diagnosis sepenuhnya bergantung pada pengetahuan dan pengalaman teknisi | Hasil diagnosis bisa berbeda tergantung teknisi yang menangani |
| Tidak ada standar baku dalam proses diagnosis | Konsistensi hasil diagnosis tidak terjamin |
| Jika teknisi tidak tersedia, customer tidak bisa mendapat informasi awal | Customer harus menunggu atau datang kembali |

### 3.2 Keterbatasan Waktu dan Tempat

| Masalah | Dampak |
|---------|--------|
| Customer harus datang langsung ke toko untuk konsultasi | Tidak efisien, terutama bagi customer yang jauh dari toko |
| Konsultasi via WhatsApp memakan waktu lama karena proses tanya jawab | Customer harus menunggu balasan dari teknisi |
| Tidak ada layanan konsultasi di luar jam operasional toko | Customer tidak bisa mendapat informasi di luar jam kerja |

### 3.3 Tidak Ada Dokumentasi

| Masalah | Dampak |
|---------|--------|
| Riwayat konsultasi tidak tercatat secara sistematis | Tidak ada data historis untuk evaluasi |
| Pengetahuan diagnosis hanya tersimpan dalam ingatan teknisi | Jika teknisi tidak aktif, pengetahuan ikut hilang |
| Tidak ada basis data kerusakan dan gejala yang terstruktur | Sulit melakukan pengembangan pengetahuan secara sistematis |

### 3.4 Efisiensi Operasional

| Masalah | Dampak |
|---------|--------|
| Teknisi harus meluangkan waktu untuk setiap konsultasi awal | Waktu teknisi tidak efisien, banyak dihabiskan untuk konsultasi dasar |
| Banyak konsultasi awal yang bisa diselesaikan tanpa perlu teknisi | Sumber daya manusia tidak dioptimalkan |
| Tidak ada media informasi kerusakan MacBook yang bisa diakses mandiri | Customer tidak bisa mencari informasi sendiri sebelum ke toko |

---

## 4. Analisis Kelemahan Sistem Berjalan

| No | Aspek | Kondisi Sistem Berjalan | Kelemahan |
|----|-------|------------------------|-----------|
| 1 | Aksesibilitas | Hanya bisa diakses tatap muka atau WhatsApp | Terbatas waktu dan lokasi |
| 2 | Kecepatan | Proses tanya jawab memakan waktu lama | Tidak efisien |
| 3 | Konsistensi | Bergantung pada pengetahuan teknisi | Hasil tidak konsisten |
| 4 | Ketersediaan | Hanya tersedia saat jam operasional | Tidak 24 jam |
| 5 | Dokumentasi | Tidak ada pencatatan riwayat konsultasi | Tidak ada data historis |
| 6 | Skalabilitas | Dibatasi jumlah teknisi yang tersedia | Tidak bisa melayani banyak customer sekaligus |
| 7 | Informasi | Tidak ada media informasi kerusakan | Customer tidak bisa belajar mandiri |

---

## 5. Usulan Pemecahan Masalah

Berdasarkan analisis kelemahan sistem berjalan di atas, diusulkan pembangunan **Sistem Pakar Diagnosis Kerusakan MacBook berbasis web** menggunakan metode **Forward Chaining** yang dapat:

| No | Solusi | Mengatasi Masalah |
|----|--------|-------------------|
| 1 | Diagnosis otomatis berbasis aturan | Ketergantungan pada teknisi |
| 2 | Dapat diakses kapan saja dan di mana saja | Keterbatasan waktu dan tempat |
| 3 | Hasil diagnosis konsisten berdasarkan basis pengetahuan | Inkonsistensi diagnosis |
| 4 | Tersedia 24 jam tanpa perlu teknisi | Keterbatasan jam operasional |
| 5 | Menyimpan riwayat konsultasi otomatis | Tidak ada dokumentasi |
| 6 | Dapat melayani banyak customer secara bersamaan | Keterbatasan sumber daya manusia |
| 7 | Menyediakan halaman informasi kerusakan MacBook | Tidak ada media informasi mandiri |

---

## 6. Perbandingan Sistem Berjalan dan Sistem Usulan

| Aspek | Sistem Berjalan (Manual) | Sistem Usulan (Website) |
|-------|--------------------------|-------------------------|
| Cara konsultasi | Tatap muka / WhatsApp | Melalui website |
| Waktu layanan | Jam operasional toko | 24 jam |
| Lokasi | Harus ke toko atau chat | Di mana saja |
| Proses diagnosis | Manual oleh teknisi | Otomatis via Forward Chaining |
| Konsistensi hasil | Bergantung teknisi | Konsisten berdasarkan basis pengetahuan |
| Riwayat konsultasi | Tidak tercatat | Tersimpan di database |
| Informasi kerusakan | Hanya dari teknisi | Tersedia di halaman informasi |
| Waktu diagnosis | Menit hingga jam | Detik |
