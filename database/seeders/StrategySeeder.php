<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Strategy;

class StrategySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $strategies = [
            // Rendah - Strategies
            [
                'kategori' => 'Rendah',
                'tipe' => 'strategy',
                'nama' => 'Scaffolding',
                'deskripsi' => 'Memberikan bantuan terstruktur di awal pembelajaran, kemudian menguranginya secara bertahap seiring bertambahnya kemandirian siswa.',
                'urutan' => 1
            ],
            [
                'kategori' => 'Rendah',
                'tipe' => 'strategy',
                'nama' => 'Demonstrasi',
                'deskripsi' => 'Menunjukkan cara menyelesaikan masalah CT langkah demi langkah secara visual sebelum meminta siswa mencobanya.',
                'urutan' => 2
            ],
            [
                'kategori' => 'Rendah',
                'tipe' => 'strategy',
                'nama' => 'Pair Programming',
                'deskripsi' => 'Memasangkan siswa untuk bekerja bersama pada satu komputer, di mana satu orang menulis kode dan yang lainnya meninjau.',
                'urutan' => 3
            ],
            // Rendah - Materials
            [
                'kategori' => 'Rendah',
                'tipe' => 'material',
                'nama' => 'Variabel',
                'deskripsi' => 'Konsep penyimpanan data dalam memori program menggunakan tipe data dasar seperti integer, float, string, dan boolean.',
                'urutan' => 1
            ],
            [
                'kategori' => 'Rendah',
                'tipe' => 'material',
                'nama' => 'Operator',
                'deskripsi' => 'Penggunaan operator aritmatika (+, -, *, /), perbandingan (==, >, <), dan logika (AND, OR, NOT) untuk manipulasi data.',
                'urutan' => 2
            ],
            [
                'kategori' => 'Rendah',
                'tipe' => 'material',
                'nama' => 'Percabangan',
                'deskripsi' => 'Pengambilan keputusan dalam program menggunakan struktur kontrol IF, IF-ELSE, dan nested IF berdasarkan kondisi tertentu.',
                'urutan' => 3
            ],

            // Sedang - Strategies
            [
                'kategori' => 'Sedang',
                'tipe' => 'strategy',
                'nama' => 'Cooperative Learning',
                'deskripsi' => 'Belajar dalam kelompok kecil yang heterogen untuk mendiskusikan dan memecahkan masalah CT bersama-sama.',
                'urutan' => 1
            ],
            [
                'kategori' => 'Sedang',
                'tipe' => 'strategy',
                'nama' => 'Guided Inquiry',
                'deskripsi' => 'Membimbing siswa dalam melakukan penyelidikan mandiri terarah untuk menemukan sendiri konsep-konsep CT.',
                'urutan' => 2
            ],
            [
                'kategori' => 'Sedang',
                'tipe' => 'strategy',
                'nama' => 'Project Based Learning',
                'deskripsi' => 'Siswa belajar melalui pengerjaan proyek praktis tingkat menengah untuk memecahkan masalah semi-terstruktur.',
                'urutan' => 3
            ],
            // Sedang - Materials
            [
                'kategori' => 'Sedang',
                'tipe' => 'material',
                'nama' => 'Perulangan',
                'deskripsi' => 'Otomatisasi eksekusi blok kode berulang menggunakan struktur perulangan FOR, WHILE, dan DO-WHILE.',
                'urutan' => 1
            ],
            [
                'kategori' => 'Sedang',
                'tipe' => 'material',
                'nama' => 'Array',
                'deskripsi' => 'Penyimpanan dan manipulasi sekumpulan data yang sejenis dalam satu nama variabel terstruktur satu dimensi dan multi dimensi.',
                'urutan' => 2
            ],
            [
                'kategori' => 'Sedang',
                'tipe' => 'material',
                'nama' => 'Function',
                'deskripsi' => 'Pembuatan blok kode modular (fungsi/prosedur) yang dapat dipanggil kembali untuk meningkatkan reusabilitas kode.',
                'urutan' => 3
            ],

            // Tinggi - Strategies
            [
                'kategori' => 'Tinggi',
                'tipe' => 'strategy',
                'nama' => 'Challenge Based Learning',
                'deskripsi' => 'Siswa ditantang untuk mengidentifikasi dan memecahkan masalah dunia nyata yang relevan dan berskala global.',
                'urutan' => 1
            ],
            [
                'kategori' => 'Tinggi',
                'tipe' => 'strategy',
                'nama' => 'Problem Based Learning',
                'deskripsi' => 'Fokus pada penyelesaian masalah terbuka yang kompleks, tidak terstruktur, dan membutuhkan analisis mendalam.',
                'urutan' => 2
            ],
            [
                'kategori' => 'Tinggi',
                'tipe' => 'strategy',
                'nama' => 'Advanced Project Learning',
                'deskripsi' => 'Pengembangan proyek aplikasi mandiri berskala besar dengan arsitektur yang lebih kompleks dan modular.',
                'urutan' => 3
            ],
            // Tinggi - Materials
            [
                'kategori' => 'Tinggi',
                'tipe' => 'material',
                'nama' => 'Searching',
                'deskripsi' => 'Algoritma pencarian elemen dalam himpunan data, meliputi Linear Search dan Binary Search beserta analisis kompleksitasnya.',
                'urutan' => 1
            ],
            [
                'kategori' => 'Tinggi',
                'tipe' => 'material',
                'nama' => 'Sorting',
                'deskripsi' => 'Algoritma pengurutan data seperti Bubble Sort, Selection Sort, Insertion Sort, Merge Sort, dan Quick Sort.',
                'urutan' => 2
            ],
            [
                'kategori' => 'Tinggi',
                'tipe' => 'material',
                'nama' => 'Object Oriented Programming',
                'deskripsi' => 'Konsep pemrograman berorientasi objek tingkat lanjut, mencakup Class, Object, Encapsulation, Inheritance, dan Polymorphism.',
                'urutan' => 3
            ],
        ];

        foreach ($strategies as $strategy) {
            Strategy::updateOrCreate(
                [
                    'kategori' => $strategy['kategori'],
                    'tipe' => $strategy['tipe'],
                    'nama' => $strategy['nama']
                ],
                $strategy
            );
        }
    }
}
