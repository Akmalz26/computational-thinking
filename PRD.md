# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Sistem Rekomendasi Strategi Pembelajaran Berdasarkan Klasifikasi Computational Thinking Menggunakan Algoritma Naive Bayes

---

# 1. Informasi Produk

## Nama Produk

CT Learning Recommendation System (CT-LRS)

## Versi

1.0

## Platform

Web Application

## Target Pengguna

* Guru SMK
* Admin Sekolah
* Siswa

---

# 2. Latar Belakang

Kemampuan Computational Thinking (CT) merupakan salah satu kompetensi penting dalam pembelajaran abad ke-21, khususnya pada mata pelajaran Informatika dan Pemrograman.

Setiap siswa memiliki tingkat kemampuan CT yang berbeda, sehingga diperlukan strategi pembelajaran yang sesuai dengan karakteristik dan kemampuan masing-masing siswa.

Penelitian ini menggunakan algoritma Naive Bayes untuk mengklasifikasikan tingkat kemampuan Computational Thinking siswa ke dalam kategori:

* Rendah
* Sedang
* Tinggi

Berdasarkan hasil klasifikasi tersebut, sistem akan memberikan rekomendasi strategi pembelajaran yang sesuai guna membantu guru dalam menentukan pendekatan pembelajaran yang lebih efektif.

---

# 3. Tujuan Produk

Membangun aplikasi berbasis web yang mampu:

1. Mengelola data siswa.
2. Mengelola nilai indikator Computational Thinking.
3. Mengklasifikasikan kemampuan CT siswa menggunakan algoritma Naive Bayes.
4. Menampilkan hasil evaluasi model Machine Learning.
5. Memberikan rekomendasi strategi pembelajaran.
6. Menyediakan laporan hasil klasifikasi dan rekomendasi.

---

# 4. Problem Statement

Guru mengalami kesulitan dalam menentukan strategi pembelajaran yang sesuai untuk setiap siswa karena perbedaan tingkat kemampuan Computational Thinking.

Penentuan strategi pembelajaran secara manual membutuhkan waktu dan berpotensi menghasilkan keputusan yang kurang konsisten.

Diperlukan sistem yang dapat membantu guru mengidentifikasi tingkat kemampuan siswa secara otomatis dan memberikan rekomendasi strategi pembelajaran yang sesuai.

---

# 5. Success Metrics

## Machine Learning

* Accuracy ≥ 80%
* Precision ≥ 80%
* Recall ≥ 80%
* F1-Score ≥ 80%

## Sistem

* Prediksi < 2 detik
* Training model < 10 detik
* Dashboard load < 3 detik

---

# 6. User Roles

## Admin

Hak akses:

* Login
* Kelola pengguna
* Kelola data master
* Import dataset
* Training model
* Evaluasi model
* Melihat laporan

---

## Guru

Hak akses:

* Login
* Kelola data siswa
* Input nilai CT
* Menjalankan klasifikasi
* Melihat rekomendasi
* Cetak laporan

---

## Siswa

Hak akses:

* Login
* Melihat hasil klasifikasi
* Melihat rekomendasi pembelajaran

---

# 7. Dataset Machine Learning

## Dataset

Computational Thinking Dataset

## Total Data

6841 Data Siswa

## Features

* Decomposition
* Pattern Recognition
* Abstraction
* Algorithmic Thinking

## Label Target

* Rendah
* Sedang
* Tinggi

## Algoritma

Gaussian Naive Bayes

## Training Split

80% Training
20% Testing

---

# 8. User Flow

## Training Model

Admin Login
→ Import Dataset
→ Preprocessing
→ Training Naive Bayes
→ Simpan Model
→ Tampilkan Evaluasi

---

## Klasifikasi Siswa

Guru Login
→ Input Nilai CT
→ Jalankan Klasifikasi
→ Prediksi CT
→ Tampilkan Probabilitas
→ Generate Rekomendasi
→ Simpan Riwayat

---

# 9. Fitur Utama

## Authentication

### Login

Input:

* Username
* Password

Output:

* Dashboard sesuai role

---

### Logout

Output:

* Keluar dari sistem

---

## Data Siswa

CRUD:

* Tambah siswa
* Edit siswa
* Hapus siswa
* Detail siswa

Data:

* NIS
* Nama
* Kelas
* Jurusan

---

## Nilai Computational Thinking

Input:

* Decomposition
* Pattern Recognition
* Abstraction
* Algorithmic Thinking

Rentang:

0 – 100

---

## Import Dataset

Format:

* CSV
* XLSX

Fungsi:

* Upload dataset
* Validasi data
* Simpan ke database

---

## Training Machine Learning

Fungsi:

* Split dataset
* Training Gaussian Naive Bayes
* Simpan model .pkl

Output:

* Model siap digunakan

---

## Evaluasi Model

Menampilkan:

### Confusion Matrix

* TP
* TN
* FP
* FN

### Metrics

* Accuracy
* Precision
* Recall
* F1 Score

Visualisasi:

* Heatmap Confusion Matrix
* Performance Cards

---

## Klasifikasi Siswa

Input:

Nilai indikator CT

Output:

* Kategori CT
* Probabilitas prediksi

Contoh:

Kategori : Tinggi

Probabilitas:

* Rendah : 5%
* Sedang : 15%
* Tinggi : 80%

---

# 10. Rekomendasi Strategi Pembelajaran

## CT Rendah

Strategi:

* Scaffolding
* Demonstrasi
* Pair Programming

Materi:

* Variabel
* Operator
* Percabangan

---

## CT Sedang

Strategi:

* Cooperative Learning
* Guided Inquiry
* Project Based Learning

Materi:

* Perulangan
* Array
* Function

---

## CT Tinggi

Strategi:

* Challenge Based Learning
* Problem Based Learning
* Advanced Project Learning

Materi:

* Searching
* Sorting
* Object Oriented Programming

---

# 11. Dashboard

## Dashboard Admin

Widget:

* Total User
* Total Dataset
* Total Training
* Akurasi Model

Grafik:

* Distribusi Dataset
* Distribusi Kategori CT

---

## Dashboard Guru

Widget:

* Total Siswa
* Total Klasifikasi
* Distribusi CT

Grafik:

* Pie Chart Kategori CT
* Trend Hasil Klasifikasi

---

## Dashboard Siswa

Menampilkan:

* Nilai CT
* Kategori CT
* Strategi Pembelajaran
* Materi Rekomendasi

---

# 12. Laporan

Export:

* PDF
* Excel

Isi Laporan:

* Data Siswa
* Nilai CT
* Hasil Klasifikasi
* Probabilitas
* Strategi Pembelajaran
* Materi Rekomendasi

---

# 13. Teknologi

## Backend

* PHP 8.3
* Laravel 11

## Frontend

* Bootstrap 5
* HTML5
* CSS3
* JavaScript

## Database

* MySQL 8

## Machine Learning

* Python 3.12
* Scikit-Learn
* Pandas
* NumPy
* Joblib

---

# 14. Arsitektur Sistem

Frontend (Bootstrap)

↓

Laravel Backend

↓

MySQL Database

↓

Python Machine Learning Service

↓

Gaussian Naive Bayes Model (.pkl)

↓

Recommendation Engine

---

# 15. Future Enhancement

* Random Forest Comparison
* KNN Comparison
* Multi-Class Performance Analysis
* Real-Time Prediction API
* Student Learning Analytics
* Adaptive Learning Recommendation
* Visualization Dashboard Advanced
