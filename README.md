# Sistem Rekomendasi Strategi Pembelajaran Berdasarkan Klasifikasi Computational Thinking Menggunakan Algoritma Naive Bayes (CT-LRS)

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
  <span style="font-size: 3rem; margin: 0 20px; font-weight: 300; vertical-align: middle;">+</span>
  <img src="https://upload.wikimedia.org/wikipedia/commons/c/c3/Python-logo-notext.svg" width="80" alt="Python Logo" style="vertical-align: middle;">
</p>

---

## 🎓 Tentang Aplikasi & Konteks Akademik

Aplikasi **CT-LRS (Computational Thinking Learning Recommendation System)** ini dirancang dan dibangun khusus untuk memenuhi kebutuhan penelitian Tugas Akhir / Skripsi.

* **Judul Penelitian**: Sistem Rekomendasi Strategi Pembelajaran Berdasarkan Klasifikasi Computational Thinking Menggunakan Algoritma Naive Bayes
* **Nama Pembuat / Peneliti**: Nadia
* **Program Studi**: Teknik Informatika / Sistem Informasi / Kependidikan Terkait

Sistem ini mengintegrasikan framework **Laravel** sebagai core sistem web manajemen dan API, dengan engine **Python (Gaussian Naive Bayes)** yang bertugas memproses data latih (*dataset*) serta menghasilkan prediksi tingkat kemampuan berpikir komputasional (*Computational Thinking*) siswa ke dalam 3 kategori: **Rendah**, **Sedang**, dan **Tinggi**. Berdasarkan hasil klasifikasi tersebut, sistem secara otomatis memberikan rekomendasi strategi belajar dan aktivitas pengayaan yang sesuai.

---

## 🏗️ Fitur Utama Aplikasi

1. **Dashboard Multi-Role (Role-Based Access Control)**:
   * **Admin**: Mengelola pengguna, memonitor grafik dataset, mengimpor dataset baru (format CSV/Excel), melakukan *training* model Naive Bayes secara real-time, serta memantau metrik evaluasi model (Accuracy, Precision, Recall, F1-Score dan Confusion Matrix).
   * **Guru**: Mengelola data siswa, memasukkan nilai aspek CT (Decomposition, Pattern Recognition, Abstraction, Algorithmic Thinking), memicu klasifikasi otomatis, memantau grafik sebaran tingkat CT, serta mengekspor laporan klasifikasi dalam format PDF dan Excel.
   * **Siswa**: Melihat profil kemampuan CT mandiri melalui grafik radar (*radar chart*), melihat probabilitas kelas dari algoritma Naive Bayes, serta mengakses materi rekomendasi pembelajaran & aktivitas pengayaan.
2. **Engine Naive Bayes Terintegrasi**:
   * Melakukan pemisahan dataset latih & uji secara otomatis (80/20).
   * Melatih klasifikator *Gaussian Naive Bayes* secara langsung dari menu Admin panel.
   * Menyimpan metadata model (`.pkl`) secara aman pada direktori storage.
3. **Ekspor & Cetak Laporan**:
   * Cetak rapor hasil penilaian CT individu siswa (format PDF rapi dengan tanda tangan).
   * Ekspor rekapitulasi data klasifikasi kelas (format PDF Landscape & file Excel Spreadsheet).
   * Dilengkapi sistem filter pencarian parsial berdasarkan kelas dan jurusan.

---

## ⚙️ Arsitektur & Teknologi

* **Framework Web**: Laravel 11.x (PHP 8.2+)
* **Engine Klasifikasi**: Python 3.x (dengan library `scikit-learn`, `pandas`, `numpy`, `joblib`)
* **Database**: MySQL / MariaDB
* **Desain UI/UX**: AdminLTE 3, Bootstrap 5, FontAwesome 6, dan Chart.js 4 (Doughnut, Line, & Radar Charts)
* **Pola Desain**: Service-Repository Pattern & Clean Architecture

---

## 🚀 Panduan Instalasi Lengkap

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di lingkungan lokal Anda (Local Development).

### 📋 Prasyarat Sistem
Pastikan perangkat Anda sudah terinstal:
* PHP versi `8.2` atau yang lebih baru.
* Composer (Dependency Manager untuk PHP).
* Node.js & NPM.
* Python versi `3.10` ke atas (beserta `pip`).
* Database Server (MySQL/MariaDB) seperti XAMPP, Laragon, atau MAMP.

---

### Langkah 1: Kloning Repositori
Buka terminal/command prompt, lalu arahkan ke direktori server Anda dan klon proyek ini:
```bash
git clone https://github.com/username-anda/computational-thinking.git
cd computational-thinking
```

### Langkah 2: Instalasi Dependensi PHP & Javascript
Jalankan perintah berikut untuk mengunduh semua library package yang diperlukan:

1. **Dependensi Laravel (PHP)**:
   ```bash
   composer install
   ```
2. **Dependensi Frontend (Node.js)**:
   ```bash
   npm install
   ```

### Langkah 3: Konfigurasi File Lingkungan (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` yang baru dibuat menggunakan text editor (VS Code, Notepad, dll), lalu sesuaikan konfigurasi database dan Python Anda:

```ini
# Konfigurasi Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ct_lrs
DB_USERNAME=root
DB_PASSWORD=

# Konfigurasi Path Python (Sesuaikan dengan lokasi Python virtual environment)
PYTHON_PATH=/Users/Documents/Laravel/computational-thinking/venv/bin/python
```
*(Catatan: Sesuaikan `PYTHON_PATH` dengan path file eksekusi python di komputer Anda. Pada Windows biasanya mengarah ke `venv/Scripts/python.exe`).*

Generate encryption key Laravel:
```bash
php artisan key:generate
```

---

### Langkah 4: Pembuatan Virtual Environment Python & Library ML
Aplikasi ini membutuhkan modul Python untuk menjalankan perhitungan Naive Bayes. Setup virtual environment di dalam direktori proyek:

1. **Buat Virtual Environment**:
   ```bash
   python3 -m venv venv
   ```
2. **Aktifkan Virtual Environment**:
   * **macOS/Linux**:
     ```bash
     source venv/bin/activate
     ```
   * **Windows (Command Prompt)**:
     ```cmd
     venv\Scripts\activate.bat
     ```
   * **Windows (PowerShell)**:
     ```powershell
     venv\Scripts\Activate.ps1
     ```
3. **Instal Library Machine Learning**:
   ```bash
   pip install --upgrade pip
   pip install scikit-learn pandas numpy joblib
   ```
4. Setelah instalasi selesai, Anda dapat menonaktifkan venv di terminal dengan mengetik: `deactivate`.

---

### Langkah 5: Migrasi Database & Seeding Data Utama
Buat database baru di MySQL dengan nama `ct_lrs` (atau sesuai konfigurasi di `.env`). Setelah itu, jalankan migrasi tabel beserta pengisian data awal (*seeding* akun default dan data rekomendasi pembelajaran):

```bash
php artisan migrate --seed
```

Data utama yang otomatis terisi oleh seeder:
* **Hak Akses**: Admin, Teacher, Student.
* **Akun Demo**:
  * **Administrator** (Admin): Username: `admin` / Password: `admin123`
  * **Guru Informatika** (Guru): Username: `guru` / Password: `guru123`
  * **Siswa** (Siswa 1 s/d 5): Username: `siswa1` s/d `siswa5` / Password: `siswa123`
* **Rekomendasi**: 10+ set strategi pembelajaran dan aktivitas pengayaan untuk setiap level kemampuan CT.
* **Siswa Contoh**: 20 data profil siswa SMK (kelas X & XI, Jurusan RPL & TKJ).

---

### Langkah 6: Inisialisasi Model Machine Learning (Naive Bayes)
Untuk melatih model Naive Bayes pertama kali menggunakan dataset dasar bawaan (`Dataset_CT_SMK_50_35_15.csv` berisi **6.841 baris data**), jalankan perintah artisan berikut:

```bash
php artisan ml:init-run
```
Perintah ini akan membaca dataset, melatih model klasifikasi via python, menampilkan akurasi awal (sekitar **90.87%**), serta menyimpan file model biner `.pkl` ke dalam direktori `storage/app/ml/`.

---

### Langkah 7: Menjalankan Aplikasi
Setelah seluruh konfigurasi selesai, jalankan server pengembangan lokal Anda:

1. **Jalankan Server Laravel**:
   ```bash
   php artisan serve
   ```
   Aplikasi akan dapat diakses secara default di web browser melalui alamat: [http://127.0.0.1:8000](http://127.0.0.1:8000)

2. **Jalankan Vite Server (untuk asset Javascript & CSS)**:
   Buka tab terminal baru (tetap di direktori proyek) dan jalankan:
   ```bash
   npm run dev
   ```

---

## 🧪 Menjalankan Unit/Feature Testing (Opsional)
Untuk memastikan seluruh fungsi validasi form, hak akses middleware, dan sistem login proyek ini berjalan dengan baik, Anda dapat mengeksekusi test suite bawaan:
```bash
php artisan test
```

---

## 👩‍🎓 Kontak & Hak Cipta
Aplikasi ini dikembangkan oleh **Nadia** sebagai bagian dari pemenuhan syarat kelulusan gelar Sarjana. Jika terdapat pertanyaan mengenai rancangan arsitektur sistem atau pembagian dataset latih Naive Bayes ini, silakan hubungi kontak akademik peneliti yang bersangkutan.

*Framework Laravel dilisensikan di bawah [MIT license](https://opensource.org/licenses/MIT).*
