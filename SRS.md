# Software Requirements Specification (SRS)

## Sistem Rekomendasi Strategi Pembelajaran Berdasarkan Klasifikasi Computational Thinking Menggunakan Algoritma Naive Bayes

---

# 1. Pendahuluan

## 1.1 Tujuan

Dokumen ini menjelaskan kebutuhan perangkat lunak untuk aplikasi berbasis web yang digunakan untuk mengklasifikasikan kemampuan Computational Thinking (CT) siswa SMK menggunakan algoritma Naive Bayes dan memberikan rekomendasi strategi pembelajaran yang sesuai berdasarkan hasil klasifikasi.

## 1.2 Ruang Lingkup

Sistem memiliki kemampuan untuk:

* Mengelola data siswa.
* Mengelola nilai indikator Computational Thinking.
* Melakukan klasifikasi kemampuan siswa menggunakan algoritma Naive Bayes.
* Mengevaluasi performa model menggunakan Confusion Matrix.
* Memberikan rekomendasi strategi pembelajaran berdasarkan kategori kemampuan siswa.
* Menampilkan laporan dan visualisasi data.

---

# 2. Deskripsi Umum Sistem

## 2.1 Aktor Sistem

### Admin

* Mengelola pengguna.
* Mengelola data master.

### Guru

* Mengelola data siswa.
* Menginput nilai Computational Thinking.
* Menjalankan proses klasifikasi.
* Melihat hasil klasifikasi.
* Melihat rekomendasi strategi pembelajaran.
* Mencetak laporan.

### Siswa

* Melihat hasil klasifikasi.
* Melihat rekomendasi strategi pembelajaran.

---

## 2.2 Arsitektur Sistem

```text
Frontend (Bootstrap)
        │
        ▼
Laravel Backend
        │
        ▼
MySQL Database
        │
        ▼
Python Machine Learning
(Scikit-Learn Naive Bayes)
```

---

# 3. Kebutuhan Fungsional

## FR-01 Login

### Deskripsi

Pengguna dapat melakukan autentikasi ke dalam sistem.

### Input

* Username
* Password

### Output

* Dashboard sesuai hak akses.

---

## FR-02 Logout

### Deskripsi

Pengguna dapat keluar dari sistem.

### Output

* Halaman login.

---

## FR-03 Kelola Data Siswa

### Deskripsi

Guru dapat mengelola data siswa.

### Operasi

* Tambah siswa
* Ubah siswa
* Hapus siswa
* Lihat siswa

### Data

* NIS
* Nama
* Kelas
* Jurusan

---

## FR-04 Input Nilai Computational Thinking

### Deskripsi

Guru dapat menginput nilai indikator CT.

### Data

* Decomposition
* Pattern Recognition
* Abstraction
* Algorithmic Thinking

### Rentang Nilai

0 - 100

---

## FR-05 Import Dataset

### Deskripsi

Sistem dapat melakukan import dataset.

### Format

* CSV
* XLSX

---

## FR-06 Training Model Naive Bayes

### Deskripsi

Sistem dapat melakukan pelatihan model menggunakan dataset training.

### Output

* Model Naive Bayes siap digunakan.

---

## FR-07 Klasifikasi Siswa

### Deskripsi

Sistem mengklasifikasikan kemampuan siswa.

### Kategori

* Rendah
* Sedang
* Tinggi

---

## FR-08 Menampilkan Probabilitas

### Deskripsi

Sistem menampilkan probabilitas hasil klasifikasi.

### Contoh

```text
Rendah : 0.10
Sedang : 0.25
Tinggi : 0.65
```

---

## FR-09 Confusion Matrix

### Deskripsi

Sistem menghitung Confusion Matrix untuk evaluasi model.

### Output

* True Positive
* False Positive
* True Negative
* False Negative

---

## FR-10 Accuracy

### Deskripsi

Menghitung tingkat akurasi model.

---

## FR-11 Precision

### Deskripsi

Menghitung nilai precision model.

---

## FR-12 Recall

### Deskripsi

Menghitung nilai recall model.

---

## FR-13 F1-Score

### Deskripsi

Menghitung nilai F1-Score model.

---

## FR-14 Rekomendasi Strategi Pembelajaran

### Deskripsi

Sistem memberikan rekomendasi strategi pembelajaran berdasarkan hasil klasifikasi.

### Kategori Rendah

* Scaffolding
* Demonstrasi
* Pair Programming

### Kategori Sedang

* Cooperative Learning
* Guided Inquiry
* Project Based Learning

### Kategori Tinggi

* Challenge Based Learning
* Problem Based Learning
* Advanced Project Learning

---

## FR-15 Rekomendasi Materi

### Deskripsi

Sistem memberikan rekomendasi materi pembelajaran.

### Rendah

* Variabel
* Operator
* Percabangan

### Sedang

* Perulangan
* Array
* Function

### Tinggi

* Searching
* Sorting
* Object Oriented Programming

---

## FR-16 Dashboard Guru

### Deskripsi

Menampilkan informasi statistik sistem.

### Informasi

* Total siswa
* Total klasifikasi
* Distribusi kategori CT
* Grafik hasil klasifikasi

---

## FR-17 Dashboard Siswa

### Deskripsi

Menampilkan hasil klasifikasi siswa.

### Informasi

* Nilai CT
* Kategori CT
* Strategi pembelajaran
* Materi rekomendasi

---

## FR-18 Cetak Laporan

### Deskripsi

Sistem menghasilkan laporan hasil klasifikasi.

### Format

* PDF
* Excel

---

# 4. Kebutuhan Non Fungsional

## 4.1 Performance

Sistem harus mampu:

* Memproses 100 data siswa dalam waktu kurang dari 5 detik.
* Menampilkan halaman dalam waktu kurang dari 3 detik.

---

## 4.2 Security

Sistem harus menerapkan:

* Password Hashing (Bcrypt)
* Authentication Middleware
* CSRF Protection
* Session Management

---

## 4.3 Reliability

Sistem harus:

* Memiliki validasi input.
* Mengurangi kemungkinan data duplikat.
* Menjaga integritas data.

---

## 4.4 Compatibility

Sistem harus dapat berjalan pada:

* Google Chrome
* Mozilla Firefox
* Microsoft Edge

---

## 4.5 Availability

Sistem dapat diakses:

* 24 jam
* Desktop
* Mobile Device

---

# 5. Kebutuhan Hardware

## Development Environment

### Processor

* Intel Core i5 Gen 8 atau setara

### RAM

* Minimal 8 GB

### Storage

* Minimal 256 GB SSD

---

## Production Server

### CPU

* 2 Core

### RAM

* 4 GB

### Storage

* 40 GB SSD

---

# 6. Kebutuhan Software

## Backend

* PHP 8.3+
* Laravel 11

## Frontend

* HTML5
* CSS3
* Bootstrap 5
* JavaScript

## Database

* MySQL 8

## Machine Learning

* Python 3.12
* Pandas
* NumPy
* Scikit-Learn

---

# 7. Struktur Database

## Tabel Users

| Field    | Tipe    |
| -------- | ------- |
| id       | bigint  |
| name     | varchar |
| username | varchar |
| password | varchar |
| role     | varchar |

---

## Tabel Siswa

| Field   | Tipe    |
| ------- | ------- |
| id      | bigint  |
| nis     | varchar |
| nama    | varchar |
| kelas   | varchar |
| jurusan | varchar |

---

## Tabel Nilai_CT

| Field                | Tipe    |
| -------------------- | ------- |
| id                   | bigint  |
| siswa_id             | bigint  |
| decomposition        | integer |
| pattern_recognition  | integer |
| abstraction          | integer |
| algorithmic_thinking | integer |

---

## Tabel Klasifikasi

| Field        | Tipe     |
| ------------ | -------- |
| id           | bigint   |
| siswa_id     | bigint   |
| kategori     | varchar  |
| probabilitas | double   |
| tanggal      | datetime |

---

## Tabel Strategi

| Field         | Tipe    |
| ------------- | ------- |
| id            | bigint  |
| kategori      | varchar |
| nama_strategi | varchar |
| deskripsi     | text    |

---

## Tabel Rekomendasi

| Field          | Tipe   |
| -------------- | ------ |
| id             | bigint |
| klasifikasi_id | bigint |
| strategi_id    | bigint |

---

# 8. API Endpoint

## Authentication

```http
POST /login
POST /logout
```

---

## Data Siswa

```http
GET /siswa
POST /siswa
PUT /siswa/{id}
DELETE /siswa/{id}
```

---

## Nilai CT

```http
GET /nilai
POST /nilai
PUT /nilai/{id}
DELETE /nilai/{id}
```

---

## Klasifikasi

```http
POST /klasifikasi
GET /hasil-klasifikasi
```

---

## Evaluasi Model

```http
GET /confusion-matrix
GET /accuracy
GET /precision
GET /recall
GET /f1-score
```

---

## Rekomendasi

```http
GET /rekomendasi/{id}
```

---

# 9. Evaluasi Model Machine Learning

## Dataset

Minimal:

```text
100 - 300 Data Siswa
```

### Atribut

* Decomposition
* Pattern Recognition
* Abstraction
* Algorithmic Thinking

### Label

* Rendah
* Sedang
* Tinggi

---

## Metode Training

```text
Train Test Split

80% Training
20% Testing
```

---

## Algoritma

```text
Gaussian Naive Bayes
```

---

## Evaluasi

```text
Confusion Matrix
Accuracy
Precision
Recall
F1 Score
```

---

# 10. Struktur Menu Sistem

```text
LOGIN
│
├── Dashboard
│
├── Data Siswa
│   ├── Tambah
│   ├── Edit
│   ├── Hapus
│   └── Detail
│
├── Nilai Computational Thinking
│
├── Klasifikasi Naive Bayes
│
├── Hasil Klasifikasi
│
├── Evaluasi Model
│   ├── Confusion Matrix
│   ├── Accuracy
│   ├── Precision
│   ├── Recall
│   └── F1 Score
│
├── Rekomendasi Strategi Pembelajaran
│
├── Laporan
│
└── Logout
```

---

# 11. Alur Sistem

```text
Input Nilai CT
        │
        ▼
Preprocessing Data
        │
        ▼
Naive Bayes Classification
        │
        ▼
Kategori CT
(Rendah/Sedang/Tinggi)
        │
        ▼
Confusion Matrix Evaluation
        │
        ▼
Rekomendasi Strategi Pembelajaran
        │
        ▼
Dashboard dan Laporan
```
