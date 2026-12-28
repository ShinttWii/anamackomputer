# Arsitektur Sistem
## Sistem Pakar Diagnosis Kerusakan MacBook — anaMac Komputer (aMK)

---

## 1. Gambaran Umum

Sistem Pakar Diagnosis Kerusakan MacBook anaMac Komputer (aMK) dibangun menggunakan arsitektur **Model-View-Controller (MVC)** berbasis framework **Laravel 11**. Sistem terdiri dari dua sisi pengguna yaitu **Customer** (publik) dan **Admin** (terautentikasi), yang keduanya berinteraksi dengan satu aplikasi web terpusat yang terhubung ke database MySQL.

---

## 2. Arsitektur MVC

```
┌─────────────────────────────────────────────────────────────┐
│                        BROWSER                              │
│              (Customer / Admin)                             │
└──────────────────────┬──────────────────────────────────────┘
                       │ HTTP Request
                       ▼
┌─────────────────────────────────────────────────────────────┐
│                    LARAVEL APPLICATION                      │
│                                                             │
│  ┌──────────────┐    ┌──────────────┐    ┌──────────────┐  │
│  │    ROUTES    │───▶│  CONTROLLER  │───▶│     VIEW     │  │
│  │  web.php     │    │              │    │  (Blade)     │  │
│  └──────────────┘    └──────┬───────┘    └──────────────┘  │
│                             │                               │
│                      ┌──────▼───────┐                       │
│                      │    MODEL     │                       │
│                      │  (Eloquent)  │                       │
│                      └──────┬───────┘                       │
│                             │                               │
│                      ┌──────▼───────┐                       │
│                      │   SERVICE    │                       │
│                      │ ForwardChain │                       │
│                      └──────────────┘                       │
└──────────────────────────────┬──────────────────────────────┘
                               │
                               ▼
┌─────────────────────────────────────────────────────────────┐
│                       DATABASE                              │
│                       MySQL                                 │
└─────────────────────────────────────────────────────────────┘
```

---

## 3. Komponen Arsitektur

### 3.1 Layer Presentasi (View)

Layer presentasi menangani tampilan antarmuka yang dilihat pengguna. Dibangun menggunakan **Blade Template Engine** bawaan Laravel.

| Komponen | Lokasi | Deskripsi |
|----------|--------|-----------|
| Layout Customer | `resources/views/layouts/customer.blade.php` | Template utama halaman customer (navbar, footer, WA button, dark mode) |
| Layout Admin | `resources/views/layouts/admin.blade.php` | Template utama panel admin (sidebar, header) |
| Views Customer | `resources/views/customer/` | Beranda, panduan, informasi, konsultasi, hasil diagnosis |
| Views Admin | `resources/views/admin/` | Dashboard, CRUD data, riwayat konsultasi, kelola konten |
| Views Auth | `resources/views/auth/` | Login, lupa password, verifikasi OTP, password baru |

---

### 3.2 Layer Kontrol (Controller)

Layer kontrol menangani logika request dari pengguna dan memberikan respons yang sesuai.

| Controller | Lokasi | Fungsi |
|------------|--------|--------|
| `AdminAuthController` | `Http/Controllers/Auth/` | Login, logout admin |
| `AdminForgotPasswordController` | `Http/Controllers/Auth/` | Lupa password, kirim OTP, verifikasi OTP |
| `AdminResetPasswordController` | `Http/Controllers/Auth/` | Reset password admin |
| `BerandaController` | `Http/Controllers/Customer/` | Halaman beranda customer |
| `PanduanController` | `Http/Controllers/Customer/` | Halaman panduan |
| `InformasiController` | `Http/Controllers/Customer/` | Halaman informasi kerusakan |
| `KonsultasiController` | `Http/Controllers/Customer/` | Form konsultasi, proses diagnosis |
| `HasilController` | `Http/Controllers/Customer/` | Halaman hasil diagnosis |
| `DashboardController` | `Http/Controllers/Admin/` | Dashboard statistik admin |
| `KerusakanController` | `Http/Controllers/Admin/` | CRUD data kerusakan |
| `GejalaController` | `Http/Controllers/Admin/` | CRUD data gejala |
| `PenyebabController` | `Http/Controllers/Admin/` | CRUD data penyebab |
| `SolusiController` | `Http/Controllers/Admin/` | CRUD data solusi |
| `AturanController` | `Http/Controllers/Admin/` | CRUD aturan diagnosis |
| `RiwayatController` | `Http/Controllers/Admin/` | Riwayat konsultasi |
| `KontenController` | `Http/Controllers/Admin/` | Kelola konten website |
| `AccountController` | `Http/Controllers/Admin/` | Profil admin, ganti email |

---

### 3.3 Layer Model (Model)

Layer model menangani interaksi dengan database menggunakan **Eloquent ORM**.

| Model | Tabel | Relasi |
|-------|-------|--------|
| `Admin` | `admins` | — |
| `Kerusakan` | `kerusakans` | HasMany Penyebab, Solusi, Aturan |
| `Gejala` | `gejalas` | BelongsToMany Aturan, Konsultasi |
| `Penyebab` | `penyebabs` | BelongsTo Kerusakan |
| `Solusi` | `solusis` | BelongsTo Kerusakan |
| `Aturan` | `aturans` | BelongsTo Kerusakan, BelongsToMany Gejala |
| `Konsultasi` | `konsultasis` | BelongsTo Kerusakan, BelongsToMany Gejala, BelongsToMany Kerusakan |
| `SiteSetting` | `site_settings` | — |

---

### 3.4 Layer Service

Layer service menangani logika bisnis kompleks yang dipisahkan dari controller.

| Service | Lokasi | Fungsi |
|---------|--------|--------|
| `ForwardChainingService` | `app/Services/` | Memproses inferensi Forward Chaining — mencocokkan gejala dengan aturan secara AND logic untuk menghasilkan diagnosis kerusakan |

---

### 3.5 Middleware

| Middleware | Lokasi | Fungsi |
|------------|--------|--------|
| `AdminAuth` | `Http/Middleware/` | Melindungi halaman admin — redirect ke login jika belum terautentikasi |

---

## 4. Arsitektur Database

Database menggunakan **MySQL** dengan skema relasional sebagai berikut:

```
admins
├── id
├── username
├── password
├── nama_lengkap
├── email
├── email_pending
├── email_verify_token
├── email_verify_expires_at
├── email_change_otp
└── email_change_otp_expires_at

kerusakans                    gejalas
├── id                        ├── id
├── kode                      ├── kode
├── nama                      ├── nama
└── deskripsi                 └── deskripsi

penyebabs                     solusis
├── id                        ├── id
├── kode                      ├── kode
├── kerusakan_id (FK)         ├── kerusakan_id (FK)
└── deskripsi                 └── deskripsi

aturans                       aturan_gejalas (pivot)
├── id                        ├── id
├── kode                      ├── aturan_id (FK)
└── kerusakan_id (FK)         └── gejala_id (FK)

konsultasis                   konsultasi_gejalas (pivot)
├── id                        ├── id
├── model_macbook             ├── konsultasi_id (FK)
├── hasil_kerusakan_id (FK)   └── gejala_id (FK)
└── status_diagnosis

konsultasi_kerusakans (pivot) site_settings
├── id                        ├── id
├── konsultasi_id (FK)        ├── kunci
└── kerusakan_id (FK)         ├── nilai
                              ├── tipe
                              └── label

admin_password_resets
├── email
├── token
├── otp_code
├── expires_at
└── created_at
```

---

## 5. Alur Proses Utama

### 5.1 Alur Konsultasi Diagnosis

```
Customer                  Controller              Service              Database
   │                          │                      │                    │
   │── Pilih Gejala ─────────▶│                      │                    │
   │                          │── Validasi Input      │                    │
   │                          │── diagnosa(gejalaIds)▶│                    │
   │                          │                      │── Ambil Aturan ───▶│
   │                          │                      │◀── Data Aturan ────│
   │                          │                      │                    │
   │                          │                      │  Forward Chaining  │
   │                          │                      │  (AND logic per    │
   │                          │                      │   aturan)          │
   │                          │◀── Hasil Diagnosis ──│                    │
   │                          │── Simpan Konsultasi ─────────────────────▶│
   │◀── Halaman Hasil ────────│                      │                    │
```

### 5.2 Alur Autentikasi Admin

```
Admin                     Controller              Middleware           Database
  │                           │                      │                    │
  │── POST /admin/login ─────▶│                      │                    │
  │                           │── Cek username/pw ──────────────────────▶│
  │                           │◀── Data Admin ───────────────────────────│
  │                           │── Hash::check()       │                    │
  │                           │── Set Session         │                    │
  │◀── Redirect Dashboard ───│                      │                    │
  │                           │                      │                    │
  │── GET /admin/dashboard ──────────────────────────▶│                    │
  │                           │                      │── Cek Session      │
  │                           │◀─────────────────────│ (jika valid)       │
  │◀── Halaman Dashboard ────│                      │                    │
```

---

## 6. Teknologi yang Digunakan

| Komponen | Teknologi | Versi |
|----------|-----------|-------|
| Backend Framework | Laravel | 11.x |
| Bahasa Pemrograman | PHP | 8.3 |
| Database | MySQL / MariaDB | 8.0 / 10.4 |
| Template Engine | Blade | — |
| CSS Framework | Bootstrap | 5.3.2 |
| Icon Library | Bootstrap Icons | — |
| Font | Inter (Google Fonts) | — |
| Email Service | Resend API | — |
| Deployment | Railway | — |
| Version Control | Git / GitHub | — |

---

## 7. Arsitektur Deployment

```
┌──────────────────────────────────────────────────────────────┐
│                        RAILWAY CLOUD                         │
│                                                              │
│  ┌─────────────────────┐      ┌─────────────────────┐       │
│  │   Laravel Service   │      │    MySQL Service     │       │
│  │                     │      │                      │       │
│  │  PHP 8.3 + Nginx    │◀────▶│   Database Railway   │       │
│  │  amk-spk/           │      │   (mysql.railway     │       │
│  │  public/index.php   │      │    .internal)        │       │
│  └──────────┬──────────┘      └─────────────────────┘       │
│             │                                                │
└─────────────┼────────────────────────────────────────────────┘
              │ HTTPS
              ▼
┌─────────────────────────┐       ┌─────────────────────────┐
│       Browser           │       │      Resend API          │
│  (Customer / Admin)     │       │  (Email OTP Service)     │
└─────────────────────────┘       └─────────────────────────┘
```

| Komponen | Keterangan |
|----------|------------|
| **Laravel Service** | Menjalankan aplikasi Laravel via PHP built-in server di port yang ditentukan Railway |
| **MySQL Service** | Database cloud Railway terhubung via private network internal (`mysql.railway.internal`) |
| **Resend API** | Layanan pengiriman email untuk OTP lupa password dan verifikasi email admin |
| **GitHub** | Repository source code yang terhubung ke Railway untuk auto-deploy setiap push |
