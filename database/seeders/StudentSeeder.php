<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentSeeder extends Seeder
{
    /**
     * Seed students from the field dataset CSV.
     */
    public function run(): void
    {
        $csvPath = base_path('Data Set Lapangan.csv');

        if (! file_exists($csvPath)) {
            $this->command->warn('CSV file Data Set Lapangan.csv not found.');

            return;
        }

        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle, 0, ';', '"', '\\');

        if ($header === false) {
            fclose($handle);
            $this->command->warn('CSV file is empty or invalid.');

            return;
        }

        $header = array_map(function ($column) {
            $value = trim((string) $column);

            return preg_replace('/^\xEF\xBB\xBF/', '', $value);
        }, $header);
        $nisCounter = 2026001;

        while (($row = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
            $row = array_map(function ($value) {
                return trim((string) $value);
            }, $row);

            if (count($row) < count($header)) {
                $row = array_pad($row, count($header), '');
            }

            $data = [];
            foreach ($header as $index => $key) {
                $data[$key] = $row[$index] ?? '';
            }

            $nama = trim((string) ($data['Nama Siswa'] ?? $data['nama siswa'] ?? ''));

            if ($nama === '') {
                continue;
            }
            $nis = (string) $nisCounter;
            $nisCounter++;

            $student = Student::updateOrCreate(
                ['nis' => $nis],
                [
                    'nis' => $nis,
                    'nama' => $nama,
                    'kelas' => 'X TKJ',
                    'jurusan' => 'Teknik Komputer dan Jaringan',
                ]
            );

            $baseUsername = Str::slug($nama, '');
            $username = $baseUsername !== '' ? $baseUsername : 'siswa' . $nis;

            if (User::where('username', $username)->exists() && $username !== 'siswa' . $nis) {
                $username = $username . $nis;
            }

            $emailLocal = Str::slug($nama, '');
            $email = $emailLocal !== '' ? $emailLocal . $nis . '@gmail.com' : 'siswa' . $nis . '@gmail.com';

            User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $nama,
                    'email' => $email,
                    'password' => Hash::make('siswa123'),
                    'role' => 'student',
                    'student_id' => $student->id,
                ]
            );
        }

        fclose($handle);
    }
}
